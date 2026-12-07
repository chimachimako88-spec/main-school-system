<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\LeavePriority;
use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Enums\UserRole;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class BulkDevelopmentDataSeeder extends Seeder
{
    private const TARGET_ROWS = 1000;

    private const EXCLUDED_TABLES = [
        'cache',
        'cache_locks',
        'failed_jobs',
        'job_batches',
        'jobs',
        'migrations',
        'password_reset_tokens',
        'payments',
        'sessions',
    ];

    private const PROFILE_ROLES = [
        'accountants' => 'accountant',
        'parent_guardians' => 'parent',
        'staffs' => 'staff',
        'students' => 'student',
        'teachers' => 'teacher',
    ];

    private const TABLE_ORDER = [
        'academic_years',
        'school_classes',
        'subjects',
        'expense_categories',
        'fee_categories',
        'users',
        'admissions',
        'student_enrollments',
        'accountants',
        'staffs',
        'parent_guardians',
        'students',
        'teachers',
        'assignments',
        'attendances',
        'attendance_reports',
        'events',
        'exams',
        'expense_structures',
        'fee_structures',
        'financial_reports',
        'invoices',
        'leaves',
        'report_cards',
        'subject_results',
        'fees',
        'expenses',
        'transactions',
        'attendance_records',
        'leave_histories',
        'timetables',
        'exam_classes',
        'exam_subjects',
        'school_class_subject',
        'report_card_results',
        'school_notifications',
        'notifications',
        'user_logins',
        'user_activities',
        'user_notifications',
        'settings',
    ];

    /**
     * @var array<string, list<mixed>>
     */
    private array $existingValues = [];

    public function run(): void
    {
        $this->assertSafeTarget();

        $password = getenv('BULK_TEST_PASSWORD');
        if ($password === false || $password === '') {
            throw new RuntimeException(
                'Set BULK_TEST_PASSWORD for the generated local test accounts.'
            );
        }

        $database = (string) config('database.connections.mysql.database');
        $tables = $this->businessTables($database);
        $faker = Factory::create();
        $passwordHash = Hash::make($password);

        DB::transaction(function () use ($faker, $passwordHash, $tables): void {
            $roleUsernames = $this->createProfileUsers($tables, $passwordHash);
            $this->repairGeneratedLeaveData($faker);
            $tableOrder = array_values(array_unique([
                ...array_filter(self::TABLE_ORDER, fn (string $table): bool => in_array($table, $tables, true)),
                ...$tables,
            ]));

            foreach ($tableOrder as $table) {
                $currentCount = DB::table($table)->count();
                $missingCount = max(0, self::TARGET_ROWS - $currentCount);

                if ($table === 'users') {
                    $missingCount = max(0, self::TARGET_ROWS - $currentCount);
                }

                if ($missingCount === 0) {
                    continue;
                }

                $this->fillTable($table, $missingCount, $faker, $roleUsernames);
                $this->command?->info("{$table}: filled to ".DB::table($table)->count().' rows.');
            }
        });
    }

    private function repairGeneratedLeaveData(Generator $faker): void
    {
        $employeeIds = DB::table('users')
            ->whereIn('role', [
                UserRole::Accountant->value,
                UserRole::Staff->value,
                UserRole::Teacher->value,
            ])
            ->pluck('id')
            ->all();

        if ($employeeIds === []) {
            throw new RuntimeException('Cannot repair leave requests without employee users.');
        }

        foreach (DB::table('leaves')->get() as $index => $leave) {
            $isGenerated = $leave->reason === 'Generated local test data for leaves.';
            $type = $this->leaveType((string) $leave->leave_type);
            $status = $this->leaveStatus((string) $leave->status);
            $priority = $this->leavePriority((string) $leave->priority);
            $startDate = \DateTimeImmutable::createFromFormat('Y-m-d', (string) $leave->start_date);
            $endDate = \DateTimeImmutable::createFromFormat('Y-m-d', (string) $leave->end_date);
            $validDateRange = $startDate !== false
                && $endDate !== false
                && $endDate >= $startDate;
            $expectedDays = $validDateRange
                ? (int) $startDate->diff($endDate)->format('%a') + 1
                : 0;
            $ownerIsEmployee = in_array((int) $leave->user_id, $employeeIds, true);

            if (
                $type !== null
                && $status !== null
                && $priority !== null
                && $type->value === $leave->leave_type
                && $status->value === $leave->status
                && $priority->value === $leave->priority
                && $expectedDays === (int) $leave->days
                && ($ownerIsEmployee || ! $isGenerated)
            ) {
                continue;
            }

            if (! $isGenerated && ($type === null || $status === null || $priority === null)) {
                continue;
            }

            $row = [
                'updated_at' => now(),
            ];

            if ($type?->value !== $leave->leave_type) {
                $row['leave_type'] = $type?->value ?? LeaveType::Annual->value;
            }
            if ($status?->value !== $leave->status) {
                $row['status'] = $status?->value ?? LeaveStatus::Pending->value;
            }
            if ($priority?->value !== $leave->priority) {
                $row['priority'] = $priority?->value ?? LeavePriority::Medium->value;
            }
            if ($isGenerated && ! $ownerIsEmployee) {
                $row['user_id'] = $employeeIds[$index % count($employeeIds)];
            }

            if (! $validDateRange) {
                $start = $faker->dateTimeBetween('-30 days', '+30 days');
                $end = (clone $start)->modify('+'.random_int(0, 14).' days');
                $row['start_date'] = $start->format('Y-m-d');
                $row['end_date'] = $end->format('Y-m-d');
                $row['days'] = (int) $start->diff($end)->format('%a') + 1;
            } elseif ($expectedDays !== (int) $leave->days) {
                $row['days'] = $expectedDays;
            }

            DB::table('leaves')->where('id', $leave->id)->update($row);
        }

        $leaves = DB::table('leaves')
            ->get(['id', 'user_id', 'leave_type', 'start_date', 'end_date', 'days', 'status'])
            ->keyBy('id');

        foreach (DB::table('leave_histories')->get() as $history) {
            $leave = $leaves->get($history->leave_id);
            if ($leave === null) {
                throw new RuntimeException("Leave history {$history->id} has no related leave request.");
            }

            $status = $this->leaveStatus((string) $leave->status)
                ?? LeaveStatus::Pending;
            $action = match ($status) {
                LeaveStatus::Pending => 'submitted',
                LeaveStatus::Approved => 'approved',
                LeaveStatus::Rejected => 'rejected',
                LeaveStatus::Cancelled => 'cancelled',
            };
            $fromStatus = $status === LeaveStatus::Pending
                ? null
                : LeaveStatus::Pending->value;
            $valid = $history->to_status === $status->value
                && $history->leave_type === $leave->leave_type
                && $history->from_status === $fromStatus
                && $history->action === $action
                && (int) $history->user_id === (int) $leave->user_id
                && (string) $history->start_date === (string) $leave->start_date
                && (string) $history->end_date === (string) $leave->end_date
                && (int) $history->days === (int) $leave->days;

            if ($valid) {
                continue;
            }

            DB::table('leave_histories')->where('id', $history->id)->update([
                'user_id' => $leave->user_id,
                'action' => $action,
                'from_status' => $fromStatus,
                'to_status' => $status->value,
                'leave_type' => $leave->leave_type,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'days' => $leave->days,
                'updated_at' => now(),
            ]);
        }
    }

    private function assertSafeTarget(): void
    {
        if (
            app()->environment() !== 'local'
            || config('database.default') !== 'mysql'
            || config('database.connections.mysql.database') !== 'main_school_system'
        ) {
            throw new RuntimeException(
                'This seeder only runs against the local MySQL main_school_system database.'
            );
        }
    }

    /**
     * @return list<string>
     */
    private function businessTables(string $database): array
    {
        $tables = DB::select(
            "SELECT TABLE_NAME FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = 'BASE TABLE'
             ORDER BY TABLE_NAME",
            [$database]
        );

        return array_values(array_map(
            fn (object $table): string => (string) $table->TABLE_NAME,
            array_filter(
                $tables,
                fn (object $table): bool => ! in_array($table->TABLE_NAME, self::EXCLUDED_TABLES, true)
            )
        ));
    }

    /**
     * @param  list<string>  $tables
     * @return array<string, list<int>>
     */
    private function createProfileUsers(array $tables, string $passwordHash): array
    {
        $userRows = [];
        $usernamesByRole = [];

        foreach (self::PROFILE_ROLES as $table => $role) {
            if (! in_array($table, $tables, true)) {
                continue;
            }

            $missingProfiles = max(0, self::TARGET_ROWS - DB::table($table)->count());
            for ($index = 0; $index < $missingProfiles; $index++) {
                $token = Str::lower(Str::random(16));
                $username = "bulk-{$role}-{$token}";
                $usernamesByRole[$role][] = $username;
                $userRows[] = [
                    'first_name' => 'Bulk',
                    'last_name' => Str::headline($role).' '.($index + 1),
                    'email' => "{$username}@example.test",
                    'username' => $username,
                    'password' => $passwordHash,
                    'role' => $role,
                    'status' => 'active',
                    'gender' => Gender::Male->value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $userCount = DB::table('users')->count();
        $extraUsers = max(0, self::TARGET_ROWS - ($userCount + count($userRows)));
        for ($index = 0; $index < $extraUsers; $index++) {
            $token = Str::lower(Str::random(16));
            $username = "bulk-admin-{$token}";
            $usernamesByRole['admin'][] = $username;
            $userRows[] = [
                'first_name' => 'Bulk',
                'last_name' => 'Administrator '.($index + 1),
                'email' => "{$username}@example.test",
                'username' => $username,
                'password' => $passwordHash,
                'role' => UserRole::Admin->value,
                'status' => 'active',
                'gender' => Gender::Male->value,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($userRows, 250) as $batch) {
            DB::table('users')->insert($batch);
        }

        $allUsernames = [];
        foreach ($usernamesByRole as $usernames) {
            array_push($allUsernames, ...$usernames);
        }

        $createdUsers = $allUsernames === []
            ? collect()
            : DB::table('users')->whereIn('username', $allUsernames)->get(['id', 'username']);

        $userIdsByRole = [];
        foreach ($createdUsers as $user) {
            $parts = explode('-', (string) $user->username, 3);
            $role = $parts[1] ?? '';
            $userIdsByRole[$role][] = (int) $user->id;
        }

        return $userIdsByRole;
    }

    /**
     * @param  array<string, list<int>>  $roleUserIds
     */
    private function fillTable(
        string $table,
        int $missingCount,
        Generator $faker,
        array $roleUserIds
    ): void {
        $columns = $this->columns($table);
        $foreignKeys = $this->foreignKeys($table);
        $uniqueIndexes = $this->uniqueIndexes($table);
        $uniqueValues = $this->loadUniqueValues($table, $uniqueIndexes);
        $references = [];
        $referenceOffsets = [];
        $leaveRequests = $table === 'leave_histories'
            ? DB::table('leaves')->get([
                'id',
                'user_id',
                'leave_type',
                'start_date',
                'end_date',
                'days',
                'status',
            ])->keyBy('id')
            : collect();
        $profileRole = self::PROFILE_ROLES[$table] ?? null;
        $profileUserOffset = 0;
        $leaveUserIds = $table === 'leaves'
            ? DB::table('users')
                ->whereIn('role', [
                    UserRole::Accountant->value,
                    UserRole::Staff->value,
                    UserRole::Teacher->value,
                ])
                ->pluck('id')
                ->all()
            : [];
        $leaveUserOffset = 0;
        $batch = [];

        for ($index = 0; $index < $missingCount; $index++) {
            $attempt = 0;
            $profileUserId = null;
            if ($profileRole !== null) {
                $userIds = $roleUserIds[$profileRole] ?? [];
                if (! isset($userIds[$profileUserOffset])) {
                    throw new RuntimeException("Missing generated {$profileRole} users for {$table}.");
                }
                $profileUserId = $userIds[$profileUserOffset];
            }

            do {
                if (++$attempt > 100) {
                    throw new RuntimeException("Unable to create a unique bulk row for {$table}.");
                }

                $row = $this->makeRow(
                    $table,
                    $columns,
                    $foreignKeys,
                    $references,
                    $referenceOffsets,
                    $faker
                );

                if ($profileUserId !== null && isset($row['user_id'])) {
                    $row['user_id'] = $profileUserId;
                }

                if ($table === 'leaves') {
                    if ($leaveUserIds === []) {
                        throw new RuntimeException('Cannot seed leave requests without employee users.');
                    }

                    $row['user_id'] = $leaveUserIds[$leaveUserOffset % count($leaveUserIds)];
                    $this->setLeaveDates($row, $faker);
                } elseif ($table === 'leave_histories') {
                    $leave = $leaveRequests->get($row['leave_id'] ?? null);
                    if ($leave === null) {
                        throw new RuntimeException('Cannot seed leave history without a related leave request.');
                    }

                    $this->syncLeaveHistory($row, $leave);
                }
            } while ($this->hasUniqueCollision($row, $uniqueIndexes, $uniqueValues));

            if ($profileUserId !== null) {
                $profileUserOffset++;
            }
            if ($table === 'leaves') {
                $leaveUserOffset++;
            }

            $this->recordUniqueValues($row, $uniqueIndexes, $uniqueValues);
            $batch[] = $row;

            if (count($batch) === 100) {
                DB::table($table)->insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            DB::table($table)->insert($batch);
        }
    }

    /**
     * @param  array<string, object>  $columns
     * @param  list<object>  $foreignKeys
     * @param  array<string, list<mixed>>  $references
     * @param  array<string, int>  $referenceOffsets
     * @return array<string, mixed>
     */
    private function makeRow(
        string $table,
        array $columns,
        array $foreignKeys,
        array &$references,
        array &$referenceOffsets,
        Generator $faker
    ): array {
        $row = [];

        foreach ($columns as $name => $column) {
            if (str_contains((string) $column->EXTRA, 'auto_increment')) {
                continue;
            }

            $foreignKey = $foreignKeys[$name] ?? null;
            if ($foreignKey !== null) {
                $referenceTable = (string) $foreignKey->REFERENCED_TABLE_NAME;
                $referenceColumn = (string) $foreignKey->REFERENCED_COLUMN_NAME;
                $cacheKey = "{$referenceTable}.{$referenceColumn}";

                if (! array_key_exists($cacheKey, $references)) {
                    $references[$cacheKey] = DB::table($referenceTable)
                        ->pluck($referenceColumn)
                        ->all();
                }

                if ($references[$cacheKey] === []) {
                    throw new RuntimeException(
                        "Cannot seed {$table}; referenced table {$referenceTable} has no rows."
                    );
                }

                $offset = $referenceOffsets[$cacheKey] ?? 0;
                $row[$name] = $references[$cacheKey][$offset % count($references[$cacheKey])];
                $referenceOffsets[$cacheKey] = $offset + 1;

                continue;
            }

            if (in_array($name, ['created_at', 'updated_at'], true)) {
                $row[$name] = now();

                continue;
            }

            if ($column->COLUMN_DEFAULT !== null || $column->IS_NULLABLE === 'YES') {
                continue;
            }

            $value = $this->valueForColumn($table, $name, $column, $faker);
            if (
                is_string($value)
                && $column->CHARACTER_MAXIMUM_LENGTH !== null
            ) {
                $value = mb_substr($value, 0, (int) $column->CHARACTER_MAXIMUM_LENGTH);
            }
            $row[$name] = $value;
        }

        return $row;
    }

    private function valueForColumn(
        string $table,
        string $name,
        object $column,
        Generator $faker
    ): mixed {
        $type = strtolower((string) $column->DATA_TYPE);
        $token = Str::lower(Str::random(12));

        if ($name === 'leave_type') {
            return LeaveType::cases()[array_rand(LeaveType::cases())]->value;
        }

        if ($name === 'priority' && $table === 'leaves') {
            return LeavePriority::cases()[array_rand(LeavePriority::cases())]->value;
        }

        if ($name === 'status' && $table === 'leaves') {
            return LeaveStatus::cases()[array_rand(LeaveStatus::cases())]->value;
        }

        if ($type === 'enum' || $type === 'set') {
            preg_match_all("/'([^']*)'/", (string) $column->COLUMN_TYPE, $matches);

            return $matches[1][array_rand($matches[1])];
        }

        if (in_array($type, ['date'], true)) {
            return match ($name) {
                'date_of_birth' => now()->subYears(18)->toDateString(),
                'end_date', 'due_date', 'assigned_date' => now()->addDays(30)->toDateString(),
                default => now()->toDateString(),
            };
        }

        if (in_array($type, ['datetime', 'timestamp'], true)) {
            return now();
        }

        if ($type === 'time') {
            return str_contains($name, 'end') ? '10:00:00' : '09:00:00';
        }

        if (in_array($type, ['json'], true)) {
            return json_encode(['message' => 'Generated local test data'], JSON_THROW_ON_ERROR);
        }

        if (in_array($type, ['tinyint', 'smallint', 'mediumint', 'int', 'integer', 'bigint'], true)) {
            if (str_contains($name, 'score') || str_contains($name, 'mark')) {
                return 50;
            }

            return 1;
        }

        if (in_array($type, ['decimal', 'float', 'double'], true)) {
            return 100;
        }

        if ($type === 'year') {
            return now()->year;
        }

        if ($name === 'id' && ! in_array($type, ['tinyint', 'smallint', 'mediumint', 'int', 'integer', 'bigint'], true)) {
            return (string) Str::uuid();
        }

        if (str_contains($name, 'email')) {
            return "{$token}@example.test";
        }

        if ($name === 'password') {
            throw new RuntimeException('Passwords must be supplied through the generated-user flow.');
        }

        if ($name === 'gender') {
            return Gender::cases()[array_rand(Gender::cases())]->value;
        }

        if ($name === 'role') {
            return UserRole::cases()[array_rand(UserRole::cases())]->value;
        }

        if ($name === 'type' && $table === 'transactions') {
            return random_int(0, 1) === 0 ? 'income' : 'expense';
        }

        if (in_array($name, [
            'status',
            'type',
            'category',
            'audience',
            'frequency',
            'applicable_to',
            'recipient',
            'term',
            'method',
            'payment_method',
            'period',
        ], true)) {
            $cacheKey = "{$table}.{$name}";
            if (! array_key_exists($cacheKey, $this->existingValues)) {
                $this->existingValues[$cacheKey] = DB::table($table)
                    ->distinct()
                    ->whereNotNull($name)
                    ->limit(100)
                    ->pluck($name)
                    ->all();
            }

            if ($this->existingValues[$cacheKey] !== []) {
                $values = $this->existingValues[$cacheKey];

                return $values[array_rand($values)];
            }
        }

        if ($name === 'status') {
            return 'active';
        }

        if ($name === 'audience') {
            return 'all';
        }

        if (str_contains($name, 'phone')) {
            return '+1555'.random_int(1000000, 9999999);
        }

        if (str_contains($name, 'first_name')) {
            return $faker->firstName();
        }

        if (str_contains($name, 'last_name')) {
            return $faker->lastName();
        }

        if (str_contains($name, 'name') || str_contains($name, 'title')) {
            return 'Bulk '.Str::headline($table).' '.$token;
        }

        if (
            str_contains($name, 'number')
            || str_contains($name, '_no')
            || str_contains($name, 'code')
            || str_contains($name, '_id')
        ) {
            return Str::upper(substr($table, 0, 5)).'-'.$token;
        }

        if (str_contains($name, 'message') || str_contains($name, 'description') || str_contains($name, 'reason')) {
            return 'Generated local test data for '.$table.'.';
        }

        if (str_contains($name, 'city')) {
            return $faker->city();
        }

        if (str_contains($name, 'state')) {
            return $faker->state();
        }

        if ($name === 'day_of_week') {
            return 'Monday';
        }

        if ($name === 'term') {
            return 'First Term';
        }

        if (str_contains($name, 'method')) {
            return 'cash';
        }

        if (str_contains($name, 'category')) {
            return 'general';
        }

        if (str_contains($name, 'period') || str_contains($name, 'frequency')) {
            return 'monthly';
        }

        if (str_contains($name, 'level')) {
            return 'Grade 1';
        }

        if (str_contains($name, 'section')) {
            return 'A';
        }

        if (str_contains($name, 'qualification')) {
            return 'Test qualification';
        }

        if (str_contains($name, 'department')) {
            return 'General';
        }

        if (str_contains($name, 'recipient')) {
            return 'all';
        }

        if (str_contains($name, 'data')) {
            return json_encode(['message' => 'Generated local test data'], JSON_THROW_ON_ERROR);
        }

        return $faker->words(3, true);
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function setLeaveDates(array &$row, Generator $faker): void
    {
        $startDate = $faker->dateTimeBetween('-30 days', '+30 days');
        $endDate = (clone $startDate)->modify('+'.random_int(0, 14).' days');

        $row['start_date'] = $startDate->format('Y-m-d');
        $row['end_date'] = $endDate->format('Y-m-d');
        $row['days'] = (int) $startDate->diff($endDate)->format('%a') + 1;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function syncLeaveHistory(array &$row, object $leave): void
    {
        $status = $this->leaveStatus((string) $leave->status)
            ?? LeaveStatus::Pending;

        $row['user_id'] = $leave->user_id;
        $row['action'] = match ($status) {
            LeaveStatus::Pending => 'submitted',
            LeaveStatus::Approved => 'approved',
            LeaveStatus::Rejected => 'rejected',
            LeaveStatus::Cancelled => 'cancelled',
        };
        $row['from_status'] = $status === LeaveStatus::Pending
            ? null
            : LeaveStatus::Pending->value;
        $row['to_status'] = $status->value;
        $row['leave_type'] = $leave->leave_type;
        $row['start_date'] = $leave->start_date;
        $row['end_date'] = $leave->end_date;
        $row['days'] = $leave->days;
    }

    private function leaveType(string $value): ?LeaveType
    {
        foreach (LeaveType::cases() as $type) {
            if (strcasecmp($type->value, $value) === 0) {
                return $type;
            }
        }

        return null;
    }

    private function leaveStatus(string $value): ?LeaveStatus
    {
        foreach (LeaveStatus::cases() as $status) {
            if (strcasecmp($status->value, $value) === 0) {
                return $status;
            }
        }

        return null;
    }

    private function leavePriority(string $value): ?LeavePriority
    {
        foreach (LeavePriority::cases() as $priority) {
            if (strcasecmp($priority->value, $value) === 0) {
                return $priority;
            }
        }

        return null;
    }

    /**
     * @return array<string, object>
     */
    private function columns(string $table): array
    {
        $columns = DB::select(
            'SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA,
                    CHARACTER_MAXIMUM_LENGTH
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
             ORDER BY ORDINAL_POSITION',
            [$table]
        );

        $result = [];
        foreach ($columns as $column) {
            $result[(string) $column->COLUMN_NAME] = $column;
        }

        return $result;
    }

    /**
     * @return array<string, object>
     */
    private function foreignKeys(string $table): array
    {
        $keys = DB::select(
            'SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
             AND REFERENCED_TABLE_NAME IS NOT NULL',
            [$table]
        );

        $result = [];
        foreach ($keys as $key) {
            $result[(string) $key->COLUMN_NAME] = $key;
        }

        return $result;
    }

    /**
     * @return array<string, list<string>>
     */
    private function uniqueIndexes(string $table): array
    {
        $indexes = DB::select(
            'SELECT INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS COLUMNS_IN_INDEX
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND NON_UNIQUE = 0
             GROUP BY INDEX_NAME',
            [$table]
        );

        $result = [];
        foreach ($indexes as $index) {
            $result[(string) $index->INDEX_NAME] = explode(',', (string) $index->COLUMNS_IN_INDEX);
        }

        return $result;
    }

    /**
     * @param  array<string, list<string>>  $indexes
     * @return array<string, array<string, true>>
     */
    private function loadUniqueValues(string $table, array $indexes): array
    {
        $columns = array_values(array_unique(array_merge([], ...array_values($indexes))));
        $existing = DB::table($table)->get($columns);
        $values = [];

        foreach ($indexes as $name => $indexColumns) {
            $values[$name] = [];
            foreach ($existing as $record) {
                $key = $this->uniqueKey((array) $record, $indexColumns);
                if ($key !== null) {
                    $values[$name][$key] = true;
                }
            }
        }

        return $values;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, list<string>>  $indexes
     * @param  array<string, array<string, true>>  $values
     */
    private function hasUniqueCollision(array $row, array $indexes, array $values): bool
    {
        foreach ($indexes as $name => $columns) {
            $key = $this->uniqueKey($row, $columns);
            if ($key !== null && isset($values[$name][$key])) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, list<string>>  $indexes
     * @param  array<string, array<string, true>>  $values
     */
    private function recordUniqueValues(array $row, array $indexes, array &$values): void
    {
        foreach ($indexes as $name => $columns) {
            $key = $this->uniqueKey($row, $columns);
            if ($key !== null) {
                $values[$name][$key] = true;
            }
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<string>  $columns
     */
    private function uniqueKey(array $row, array $columns): ?string
    {
        $values = [];
        foreach ($columns as $column) {
            if (! array_key_exists($column, $row) || $row[$column] === null) {
                return null;
            }
            $values[] = $row[$column];
        }

        return json_encode($values, JSON_THROW_ON_ERROR);
    }
}
