<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('role', 30);
            $table->string('permission', 100);
            $table->timestamps();
            $table->unique(['role', 'permission']);
        });

        $defaults = [
            'accountant' => [
                'dashboard.view', 'finance.view', 'finance.manage', 'invoices.view',
                'invoices.manage', 'payments.view', 'payments.manage', 'transactions.view',
                'leaves.manage', 'announcements.view', 'announcements.manage',
                'notifications.view', 'search.use',
            ],
            'staff' => [
                'dashboard.view', 'leaves.manage', 'announcements.view', 'announcements.manage',
                'notifications.view', 'search.use',
            ],
            'teacher' => [
                'dashboard.view', 'academic.view', 'students.view', 'attendance.view',
                'attendance.manage', 'assignments.view', 'assignments.manage', 'results.view',
                'results.manage', 'report-cards.view', 'leaves.manage', 'announcements.view',
                'announcements.manage', 'notifications.view', 'search.use',
            ],
            'parent' => [
                'dashboard.view', 'students.view', 'attendance.view', 'assignments.view',
                'results.view', 'report-cards.view', 'invoices.view', 'payments.view',
                'payments.manage', 'announcements.view', 'notifications.view', 'search.use',
            ],
            'student' => [
                'dashboard.view', 'academic.view', 'assignments.view', 'attendance.view',
                'results.view', 'report-cards.view', 'exams.view', 'timetable.view',
                'invoices.view', 'payments.view', 'announcements.view',
                'notifications.view', 'search.use',
            ],
        ];

        $now = now();
        $grants = [];

        foreach ($defaults as $role => $permissions) {
            foreach ($permissions as $permission) {
                $grants[] = [
                    'role' => $role,
                    'permission' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('role_permissions')->insert($grants);
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
