<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Accountant;
use App\Models\Admission;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\AttendanceReport;
use App\Models\Event;
use App\Models\Exam;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpenseStructure;
use App\Models\Fee;
use App\Models\FeeCategory;
use App\Models\FeeStructure;
use App\Models\FinancialReport;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\SubjectResult;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminBulkDeleteController extends Controller
{
    /**
     * @return array<string, class-string<Model>>
     */
    public static function resources(): array
    {
        return [
            'users' => User::class,
            'notify' => UserNotification::class,
            'academic-years' => AcademicYear::class,
            'accountants' => Accountant::class,
            'admissions' => Admission::class,
            'announcements' => Announcement::class,
            'assignments' => Assignment::class,
            'attendances' => Attendance::class,
            'attendance-records' => AttendanceRecord::class,
            'attendanceReport' => AttendanceReport::class,
            'classes' => SchoolClass::class,
            'finance-report' => FinancialReport::class,
            'timetables' => Timetable::class,
            'events' => Event::class,
            'exams' => Exam::class,
            'expenses' => Expense::class,
            'expense-categories' => ExpenseCategory::class,
            'expense-structures' => ExpenseStructure::class,
            'fees' => Fee::class,
            'fee-categories' => FeeCategory::class,
            'fee-structures' => FeeStructure::class,
            'invoices' => Invoice::class,
            'notifications' => Notification::class,
            'parents' => ParentGuardian::class,
            'payments' => Payment::class,
            'report-cards' => ReportCard::class,
            'staff' => Staff::class,
            'students' => Student::class,
            'studentEnrollment' => StudentEnrollment::class,
            'subject-results' => SubjectResult::class,
            'subjects' => Subject::class,
            'teachers' => Teacher::class,
            'transactions' => Transaction::class,
        ];
    }

    public static function supports(string $resource): bool
    {
        return array_key_exists($resource, self::resources());
    }

    public function destroy(Request $request, string $resource): RedirectResponse
    {
        $modelClass = self::resources()[$resource] ?? abort(404);
        $model = new $modelClass;
        $deleteAll = $request->boolean('delete_all');

        $validated = $request->validate([
            'delete_all' => ['nullable', 'boolean'],
            'ids' => $deleteAll
                ? ['nullable', 'array', 'max:500']
                : ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => [
                'required',
                $resource === 'notify' ? 'string' : 'integer',
                'distinct',
                'exists:'.$model->getTable().','.$model->getKeyName(),
            ],
        ]);

        $ids = $validated['ids'] ?? [];
        if ($resource !== 'notify') {
            $ids = array_map('intval', $ids);
        }
        $allowedUserRoles = [
            UserRole::Accountant->value,
            UserRole::Staff->value,
            UserRole::Teacher->value,
            UserRole::Student->value,
            UserRole::Parent->value,
        ];

        $query = $modelClass::query();

        if ($resource === 'users') {
            $query->whereIn('role', $allowedUserRoles)
                ->where($model->getKeyName(), '!=', $request->user()->getAuthIdentifier());
        }

        if ($resource === 'notify') {
            $query->where('notifiable_type', $request->user()->getMorphClass())
                ->where('notifiable_id', $request->user()->getAuthIdentifier());
        }

        if (! $deleteAll) {
            $query->whereKey($ids);

            if ($resource === 'users' && $query->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'ids' => 'Administrator and signed-in accounts cannot be deleted here.',
                ]);
            }
        }

        $incomingForeignKeys = $this->incomingForeignKeys($model->getTable());
        $deleted = 0;
        $skipped = 0;
        $photos = [];

        $query->chunkById(100, function ($records) use (
            $incomingForeignKeys,
            &$deleted,
            &$skipped,
            &$photos
        ): void {
            foreach ($records as $record) {
                if ($this->hasDependents($record, $incomingForeignKeys)) {
                    $skipped++;

                    continue;
                }

                try {
                    $photo = $record instanceof User ? $record->photo : null;

                    if (! $record->delete()) {
                        $skipped++;

                        continue;
                    }

                    if ($photo) {
                        $photos[] = $photo;
                    }

                    $deleted++;
                } catch (QueryException $exception) {
                    Log::warning('Bulk delete skipped a record with database dependencies.', [
                        'model' => $record::class,
                        'record_id' => $record->getKey(),
                        'error' => $exception->getMessage(),
                    ]);
                    $skipped++;
                }
            }
        }, $model->getKeyName());

        if ($photos !== []) {
            Storage::disk('public')->delete($photos);
        }

        $message = "{$deleted} record(s) deleted.";

        if ($skipped > 0) {
            $message .= " {$skipped} record(s) were kept because they are linked to other data or could not be deleted safely.";
        }

        return redirect()
            ->route('admin.'.$resource.'.index')
            ->with('status', $message);
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    private function incomingForeignKeys(string $targetTable): array
    {
        $incoming = [];

        foreach (Schema::getTables() as $table) {
            $tableName = $table['name'];

            foreach (Schema::getForeignKeys($tableName) as $foreignKey) {
                if (($foreignKey['foreign_table'] ?? null) === $targetTable) {
                    $incoming[$tableName][] = $foreignKey;
                }
            }
        }

        return $incoming;
    }

    /**
     * @param  array<string, list<array<string, mixed>>>  $incomingForeignKeys
     */
    private function hasDependents(Model $record, array $incomingForeignKeys): bool
    {
        foreach ($incomingForeignKeys as $table => $foreignKeys) {
            foreach ($foreignKeys as $foreignKey) {
                $query = DB::table($table);

                foreach ($foreignKey['columns'] as $index => $column) {
                    $referencedColumn = $foreignKey['foreign_columns'][$index] ?? null;

                    if ($referencedColumn === null) {
                        continue 2;
                    }

                    $query->where($column, $record->getAttribute($referencedColumn));
                }

                if ($query->exists()) {
                    return true;
                }
            }
        }

        return false;
    }
}
