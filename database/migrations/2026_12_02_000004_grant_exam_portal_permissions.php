<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $grants = [];

        foreach ([
            'staff' => ['exams.view', 'exams.manage'],
            'teacher' => ['exams.view', 'exams.manage'],
            'parent' => ['exams.view'],
        ] as $role => $permissions) {
            foreach ($permissions as $permission) {
                $grants[] = [
                    'role' => $role,
                    'permission' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('role_permissions')->insertOrIgnore($grants);
    }

    public function down(): void
    {
        DB::table('role_permissions')
            ->whereIn('role', ['staff', 'teacher'])
            ->whereIn('permission', ['exams.view', 'exams.manage'])
            ->delete();

        DB::table('role_permissions')
            ->where('role', 'parent')
            ->where('permission', 'exams.view')
            ->delete();
    }
};
