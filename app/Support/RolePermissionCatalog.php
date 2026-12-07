<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\UserRole;

final class RolePermissionCatalog
{
    /**
     * @return array<string, array{label: string, description: string}>
     */
    public static function permissions(): array
    {
        return [
            'dashboard.view' => [
                'label' => 'View dashboard',
                'description' => 'Open the role dashboard.',
            ],
            'academic.view' => [
                'label' => 'View classes and subjects',
                'description' => 'Open class and subject information.',
            ],
            'students.view' => [
                'label' => 'View students',
                'description' => 'View assigned students or linked children.',
            ],
            'attendance.view' => [
                'label' => 'View attendance',
                'description' => 'View attendance records.',
            ],
            'attendance.manage' => [
                'label' => 'Manage attendance',
                'description' => 'Record or update attendance.',
            ],
            'assignments.view' => [
                'label' => 'View assignments',
                'description' => 'View assignments and their details.',
            ],
            'assignments.manage' => [
                'label' => 'Manage assignments',
                'description' => 'Create and manage assignments.',
            ],
            'results.view' => [
                'label' => 'View subject results',
                'description' => 'View subject results available to this role.',
            ],
            'results.manage' => [
                'label' => 'Manage subject results',
                'description' => 'Create subject results for assigned classes.',
            ],
            'report-cards.view' => [
                'label' => 'View report cards',
                'description' => 'View report cards available to this role.',
            ],
            'exams.view' => [
                'label' => 'View exams',
                'description' => 'View exam schedules and details.',
            ],
            'exams.manage' => [
                'label' => 'Manage exams',
                'description' => 'Create and update exam schedules for permitted classes.',
            ],
            'timetable.view' => [
                'label' => 'View timetable',
                'description' => 'View the student timetable.',
            ],
            'finance.view' => [
                'label' => 'View finance',
                'description' => 'View financial records and reports.',
            ],
            'finance.manage' => [
                'label' => 'Manage finance',
                'description' => 'Create and update financial records.',
            ],
            'invoices.view' => [
                'label' => 'View invoices',
                'description' => 'View invoices and receipts.',
            ],
            'invoices.manage' => [
                'label' => 'Manage invoices',
                'description' => 'Create and update invoices.',
            ],
            'payments.view' => [
                'label' => 'View payments',
                'description' => 'View payment records and receipts.',
            ],
            'payments.manage' => [
                'label' => 'Manage payments',
                'description' => 'Create or process payments.',
            ],
            'transactions.view' => [
                'label' => 'View transactions',
                'description' => 'View transaction history.',
            ],
            'leaves.manage' => [
                'label' => 'Manage leave requests',
                'description' => 'Create and manage leave requests.',
            ],
            'announcements.view' => [
                'label' => 'View announcements',
                'description' => 'Read announcements.',
            ],
            'announcements.manage' => [
                'label' => 'Manage announcements',
                'description' => 'Create and update announcements.',
            ],
            'notifications.view' => [
                'label' => 'View notifications',
                'description' => 'Read and manage personal notifications.',
            ],
            'search.use' => [
                'label' => 'Use portal search',
                'description' => 'Search information available to this role.',
            ],
        ];
    }

    /**
     * @return array<string, array{label: string, description: string}>
     */
    public static function forRole(UserRole $role): array
    {
        $keys = match ($role) {
            UserRole::Admin => [],
            UserRole::Accountant => [
                'dashboard.view', 'search.use', 'notifications.view', 'finance.view',
                'finance.manage', 'invoices.view', 'invoices.manage', 'payments.view',
                'payments.manage', 'transactions.view', 'leaves.manage',
                'announcements.view', 'announcements.manage',
            ],
            UserRole::Staff => [
                'dashboard.view', 'search.use', 'notifications.view', 'leaves.manage',
                'announcements.view', 'announcements.manage', 'exams.view', 'exams.manage',
            ],
            UserRole::Teacher => [
                'dashboard.view', 'search.use', 'notifications.view', 'academic.view',
                'students.view', 'attendance.view', 'attendance.manage', 'assignments.view',
                'assignments.manage', 'results.view', 'results.manage', 'report-cards.view',
                'leaves.manage', 'announcements.view', 'announcements.manage',
                'exams.view', 'exams.manage',
            ],
            UserRole::Parent => [
                'dashboard.view', 'search.use', 'notifications.view', 'students.view',
                'attendance.view', 'assignments.view', 'results.view', 'report-cards.view',
                'invoices.view', 'payments.view', 'payments.manage', 'announcements.view',
                'exams.view',
            ],
            UserRole::Student => [
                'dashboard.view', 'search.use', 'notifications.view', 'academic.view',
                'attendance.view', 'assignments.view', 'results.view', 'report-cards.view',
                'exams.view', 'timetable.view', 'invoices.view', 'payments.view',
                'announcements.view',
            ],
        };
        $catalog = self::permissions();

        return array_intersect_key($catalog, array_flip($keys));
    }

    /**
     * Resolve the permission used by a route in a non-administrator portal.
     */
    public static function forRoute(UserRole $role, ?string $routeName, string $method): ?string
    {
        if ($routeName === null) {
            return null;
        }

        if ($routeName === 'dashboard') {
            return 'dashboard.view';
        }

        if ($routeName === 'portal.search') {
            return 'search.use';
        }

        if ($routeName === 'announcements.feed') {
            return 'announcements.view';
        }

        if (str_starts_with($routeName, 'payments.receipt.')) {
            return 'payments.view';
        }

        if (str_starts_with($routeName, 'invoices.receipt')) {
            return 'invoices.view';
        }

        if ($routeName === 'payments.paystack.initialize') {
            return 'payments.manage';
        }

        $parts = explode('.', $routeName);
        if (in_array($parts[0], array_map(
            fn (UserRole $item): string => $item->value,
            UserRole::cases()
        ), true)) {
            array_shift($parts);
        } elseif ($parts[0] === 'admin' && ($parts[1] ?? null) === 'announcements') {
            array_shift($parts);
        }

        $feature = $parts[0] ?? null;
        $action = $parts[array_key_last($parts)] ?? null;
        $requiresManagement = ! in_array(strtoupper($method), ['GET', 'HEAD'], true)
            || in_array($action, ['create', 'edit'], true);

        return match ($feature) {
            'dashboard' => 'dashboard.view',
            'classes', 'subjects' => 'academic.view',
            'students', 'children' => 'students.view',
            'attendances' => $role === UserRole::Teacher && $requiresManagement
                ? 'attendance.manage'
                : 'attendance.view',
            'assignments' => $role === UserRole::Teacher && $requiresManagement
                ? 'assignments.manage'
                : 'assignments.view',
            'subject-results' => $role === UserRole::Teacher && $requiresManagement
                ? 'results.manage'
                : 'results.view',
            'report-cards' => 'report-cards.view',
            'exams' => $requiresManagement ? 'exams.manage' : 'exams.view',
            'timetable' => 'timetable.view',
            'invoices' => $role === UserRole::Accountant && $requiresManagement
                ? 'invoices.manage'
                : 'invoices.view',
            'payments' => in_array($role, [UserRole::Accountant, UserRole::Parent], true)
                && $requiresManagement
                    ? 'payments.manage'
                    : 'payments.view',
            'expenses', 'expense-categories', 'expense-structures', 'fees',
            'fee-categories', 'fee-structures', 'finance-report' => $requiresManagement
                ? 'finance.manage'
                : 'finance.view',
            'transactions' => $requiresManagement ? 'finance.manage' : 'transactions.view',
            'leaves', 'leave-history' => 'leaves.manage',
            'announcements' => $requiresManagement
                ? 'announcements.manage'
                : 'announcements.view',
            'notifications', 'notify' => 'notifications.view',
            default => null,
        };
    }

    public static function permissionForSearchResult(string $type): ?string
    {
        return match ($type) {
            'Profile' => null,
            'Notification' => 'notifications.view',
            'Student', 'Parent' => 'students.view',
            'Class', 'Subject' => 'academic.view',
            'Assignment' => 'assignments.view',
            'Exam' => 'exams.view',
            'Invoice' => 'invoices.view',
            'Payment' => 'payments.view',
            'Fee record', 'Fee category', 'Expense', 'Financial report' => 'finance.view',
            'Leave request' => 'leaves.manage',
            'Announcement' => 'announcements.view',
            'Attendance' => 'attendance.view',
            'Subject result' => 'results.view',
            'Timetable' => 'timetable.view',
            default => null,
        };
    }
}
