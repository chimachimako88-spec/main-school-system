<?php

namespace Tests\Feature;

use App\Enums\ExamStatus;
use App\Enums\Gender;
use App\Enums\LeavePriority;
use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Enums\Term;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\LeaveRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_records_and_get_a_result_link(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $record = $this->createUser(UserRole::Staff, 'Searchable');

        $this->actingAs($admin)
            ->get(route('portal.search', ['q' => 'Searchable']))
            ->assertOk()
            ->assertSee('Search results')
            ->assertSee($record->full_name)
            ->assertSee(route('admin.users.show', $record), false);
    }

    public function test_admin_search_handles_fee_terms_stored_as_display_labels(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
        ]);
        $schoolClass = SchoolClass::create([
            'class_name' => 'JSS 1',
            'code' => 'JSS1-A',
            'level' => 'JSS 1',
            'section' => 'A',
            'academic_year_id' => $year->id,
        ]);
        $student = $this->createStudentProfile($this->createUser(UserRole::Student, 'Chima'), 'Chima');
        $fee = Fee::create([
            'student_id' => $student->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $year->id,
            'term' => Term::FirstTerm,
            'subtotal' => 100,
        ]);
        DB::table('fees')->where('id', $fee->id)->update(['term' => 'First Term']);

        $this->actingAs($admin)
            ->get(route('portal.search', ['q' => 'Chima']))
            ->assertOk()
            ->assertSee('Chima Learner')
            ->assertSee('First Term');
    }

    public function test_admin_user_index_can_show_all_records_and_keeps_a_toggle(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');

        for ($index = 0; $index < 16; $index++) {
            $this->createUser(UserRole::Staff, sprintf('Bulk %02d', $index));
        }

        $lastUser = User::query()->orderBy('first_name')->orderBy('last_name')->get()->last();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('View all records')
            ->assertDontSee($lastUser->email);

        $this->get(route('admin.users.index', ['per_page' => 'all']))
            ->assertOk()
            ->assertSee('Show paginated results')
            ->assertSee($lastUser->email);

        $this->get(route('admin.users.index', ['search' => 'Bulk 15']))
            ->assertOk()
            ->assertSee('bulk 15@example.test');
    }

    public function test_default_pagination_uses_numeric_links_without_arrow_svgs(): void
    {
        $paginator = new LengthAwarePaginator(
            range(1, 15),
            45,
            15,
            1,
            ['path' => '/test']
        );

        $html = $paginator->links()->toHtml();

        $this->assertStringNotContainsString('<svg', $html);
        $this->assertStringContainsString('Go to page 2', $html);
        $this->assertStringContainsString('numeric-pagination__current', $html);
    }

    public function test_admin_user_index_shows_global_status_totals_and_can_filter_active_users(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $activeUser = $this->createUser(UserRole::Staff, 'Active');
        $inactiveUser = $this->createUser(UserRole::Teacher, 'Inactive');
        $inactiveUser->update(['status' => UserStatus::Inactive]);
        $suspendedUser = $this->createUser(UserRole::Accountant, 'Suspended');
        $suspendedUser->update(['status' => UserStatus::Suspended]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Total Users')
            ->assertSee('Active Users')
            ->assertSee('Inactive Users')
            ->assertSee('Suspended Users')
            ->assertSee('Accounts currently active')
            ->assertSee('Accounts currently inactive');

        $this->get(route('admin.users.index', ['status' => UserStatus::Active->value]))
            ->assertOk()
            ->assertSee($activeUser->email)
            ->assertDontSee($inactiveUser->email)
            ->assertDontSee($suspendedUser->email);
    }

    public function test_admin_user_index_counts_and_filters_recent_portal_activity(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $onlineUser = $this->createUser(UserRole::Teacher, 'OnlineTeacher');
        $offlineUser = $this->createUser(UserRole::Parent, 'OfflineParent');

        UserActivity::query()->create([
            'user_id' => $onlineUser->id,
            'route_name' => 'teacher.dashboard',
            'method' => 'GET',
            'path' => 'teacher/dashboard',
            'status_code' => 200,
            'accessed_at' => now()->subMinute(),
        ]);
        UserActivity::query()->create([
            'user_id' => $offlineUser->id,
            'route_name' => 'parent.dashboard',
            'method' => 'GET',
            'path' => 'parent/dashboard',
            'status_code' => 200,
            'accessed_at' => now()->subMinutes(6),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('In Portal')
            ->assertSee('Not In Portal')
            ->assertSee('Activity within the last 5 minutes')
            ->assertSee($onlineUser->email)
            ->assertSee($offlineUser->email)
            ->assertViewHas('onlineUsers', 1)
            ->assertViewHas('offlineUsers', 2);

        $this->get(route('admin.users.index', ['presence' => 'online']))
            ->assertOk()
            ->assertSee($onlineUser->email)
            ->assertDontSee($offlineUser->email);

        $this->get(route('admin.users.index', ['presence' => 'offline']))
            ->assertOk()
            ->assertSee($offlineUser->email)
            ->assertDontSee($onlineUser->email);
    }

    public function test_profile_header_shows_uploaded_photo_or_default_person_icon(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');

        $this->actingAs($admin)
            ->get(route('portal.search', ['q' => 'Admin']))
            ->assertOk()
            ->assertSee(route('profile.show'), false)
            ->assertSee('Default profile icon');

        Storage::disk('public')->put('profile-photos/admin.png', 'image');
        $admin->update(['photo' => 'profile-photos/admin.png']);

        $this->get(route('portal.search', ['q' => 'Admin']))
            ->assertOk()
            ->assertSee('/storage/profile-photos/admin.png')
            ->assertSee('Admin User profile photo')
            ->assertDontSee('Default profile icon');
    }

    public function test_exam_search_finds_matches_outside_the_current_page(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
        ]);

        Exam::create([
            'name' => 'Unique Searchable Exam',
            'academic_year_id' => $year->id,
            'term' => Term::FirstTerm,
            'status' => ExamStatus::Scheduled,
            'start_date' => '2026-09-01',
            'end_date' => '2026-09-02',
        ]);

        for ($index = 0; $index < 16; $index++) {
            Exam::create([
                'name' => "Other Exam {$index}",
                'academic_year_id' => $year->id,
                'term' => Term::FirstTerm,
                'status' => ExamStatus::Scheduled,
                'start_date' => '2026-10-01',
                'end_date' => '2026-10-02',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.exams.index'))
            ->assertOk()
            ->assertDontSee('Unique Searchable Exam');

        $this->get(route('admin.exams.index', ['search' => 'Unique Searchable']))
            ->assertOk()
            ->assertSee('Unique Searchable Exam');
    }

    public function test_student_index_search_uses_the_full_scoped_dataset(): void
    {
        $studentUser = $this->createUser(UserRole::Student, 'ClassSearch');
        $student = $this->createStudentProfile($studentUser, 'Class Search');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
        ]);
        $schoolClass = SchoolClass::create([
            'class_name' => 'Searchable Class',
            'code' => 'SRC-01',
            'level' => 'JSS 1',
            'section' => 'A',
            'academic_year_id' => $year->id,
        ]);
        $student->update([
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $year->id,
        ]);

        $this->actingAs($studentUser)
            ->get(route('student.classes.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Class');
    }

    public function test_admin_attendance_search_finds_sessions_on_other_pages(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $year = AcademicYear::create([
            'name' => '2026-2027',
            'status' => 'active',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
        ]);
        $searchableClass = SchoolClass::create([
            'class_name' => 'Searchable Attendance Class',
            'code' => 'SAC-01',
            'level' => 'JSS 1',
            'section' => 'A',
            'academic_year_id' => $year->id,
        ]);
        Attendance::create([
            'attendance_date' => today()->subDays(100),
            'academic_year_id' => $year->id,
            'school_class_id' => $searchableClass->id,
        ]);

        for ($index = 0; $index < 16; $index++) {
            $schoolClass = SchoolClass::create([
                'class_name' => "Other Class {$index}",
                'code' => sprintf('OC-%02d', $index),
                'level' => 'JSS 1',
                'section' => 'A',
                'academic_year_id' => $year->id,
            ]);
            Attendance::create([
                'attendance_date' => today()->subDays($index),
                'academic_year_id' => $year->id,
                'school_class_id' => $schoolClass->id,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.attendances.index'))
            ->assertOk()
            ->assertDontSee('Searchable Attendance Class');

        $this->get(route('admin.attendances.index', ['search' => 'Searchable Attendance']))
            ->assertOk()
            ->assertSee('Searchable Attendance Class');
    }

    public function test_staff_search_only_includes_their_own_leave_requests(): void
    {
        $staff = $this->createUser(UserRole::Staff, 'Staff');
        $otherStaff = $this->createUser(UserRole::Staff, 'Other');
        $this->createLeave($staff, 'Staff-only medical leave');
        $this->createLeave($otherStaff, 'Confidential other request');

        $this->actingAs($staff)
            ->get(route('portal.search', ['q' => 'Confidential']))
            ->assertOk()
            ->assertSee('No matching records found')
            ->assertDontSee('Confidential other request');

        $this->get(route('portal.search', ['q' => 'medical']))
            ->assertOk()
            ->assertSee('Staff-only medical leave');
    }

    public function test_student_search_does_not_expose_another_student_profile(): void
    {
        $student = $this->createUser(UserRole::Student, 'Student');
        $otherStudent = $this->createUser(UserRole::Student, 'Restricted');
        $this->createStudentProfile($student, 'Current student');
        $this->createStudentProfile($otherStudent, 'Restricted student');

        $this->actingAs($student)
            ->get(route('portal.search', ['q' => 'Restricted']))
            ->assertOk()
            ->assertSee('No matching records found')
            ->assertDontSee('Restricted student');
    }

    private function createUser(UserRole $role, string $name): User
    {
        return User::create([
            'first_name' => $name,
            'last_name' => 'User',
            'email' => strtolower($name).'@example.test',
            'password' => 'password',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }

    private function createLeave(User $user, string $reason): LeaveRequest
    {
        return LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type' => LeaveType::Annual,
            'start_date' => today()->addDays(3),
            'end_date' => today()->addDays(4),
            'priority' => LeavePriority::Medium,
            'status' => LeaveStatus::Pending,
            'reason' => $reason,
        ]);
    }

    private function createStudentProfile(User $user, string $name): Student
    {
        return Student::create([
            'user_id' => $user->id,
            'student_no' => str_replace(' ', '-', strtoupper($name)),
            'first_name' => $name,
            'last_name' => 'Learner',
            'gender' => Gender::Male,
            'date_of_birth' => '2012-01-01',
            'place_of_birth' => '2012-01-01',
            'username' => strtolower(str_replace(' ', '-', $name)),
            'city' => 'Lagos',
            'state' => 'Lagos',
            'relation_with_guardian' => 'Parent',
        ]);
    }
}
