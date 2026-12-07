<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Support\RolePermissionCatalog;
use PHPUnit\Framework\TestCase;

class RolePermissionCatalogTest extends TestCase
{
    public function test_teacher_result_writes_use_manage_permission_but_reads_use_view_permission(): void
    {
        $this->assertSame(
            'results.manage',
            RolePermissionCatalog::forRoute(
                UserRole::Teacher,
                'teacher.subject-results.create',
                'GET'
            )
        );

        $this->assertSame(
            'results.view',
            RolePermissionCatalog::forRoute(
                UserRole::Teacher,
                'teacher.subject-results.index',
                'GET'
            )
        );
    }

    public function test_admin_routes_are_not_resolved_as_role_portal_permissions(): void
    {
        $this->assertNull(
            RolePermissionCatalog::forRoute(
                UserRole::Teacher,
                'admin.users.index',
                'GET'
            )
        );
    }

    public function test_permission_options_are_limited_to_features_available_to_each_role(): void
    {
        $teacherPermissions = RolePermissionCatalog::forRole(UserRole::Teacher);
        $parentPermissions = RolePermissionCatalog::forRole(UserRole::Parent);

        $this->assertArrayHasKey('results.manage', $teacherPermissions);
        $this->assertArrayNotHasKey('finance.manage', $teacherPermissions);
        $this->assertArrayHasKey('payments.manage', $parentPermissions);
        $this->assertArrayNotHasKey('results.manage', $parentPermissions);
    }

    public function test_exam_management_is_limited_to_staff_and_teachers_while_parents_can_view(): void
    {
        $this->assertSame(
            'exams.manage',
            RolePermissionCatalog::forRoute(UserRole::Teacher, 'teacher.exams.create', 'GET')
        );
        $this->assertSame(
            'exams.view',
            RolePermissionCatalog::forRoute(UserRole::Teacher, 'teacher.exams.index', 'GET')
        );
        $this->assertSame(
            'exams.view',
            RolePermissionCatalog::forRoute(UserRole::Parent, 'parent.exams.index', 'GET')
        );
        $this->assertArrayHasKey('exams.manage', RolePermissionCatalog::forRole(UserRole::Staff));
        $this->assertArrayNotHasKey('exams.manage', RolePermissionCatalog::forRole(UserRole::Parent));
    }
}
