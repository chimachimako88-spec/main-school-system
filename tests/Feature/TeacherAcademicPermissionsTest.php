<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AttendanceRecordStatus;
use App\Enums\ExamStatus;
use App\Enums\Gender;
use App\Enums\SubjectLevel;
use App\Enums\SubjectResultStatus;
use App\Enums\SubjectStatus;
use App\Enums\SubjectType;
use App\Enums\Term;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectResult;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAcademicPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_class_teacher_and_subject_assignment_unlocks_teacher_workflows(): void
    {
        [$teacherUser, $teacher, $year, $originalClass, $subject, $originalStudent] = $this->createAssignedClass();
        $admin = $this->createUser(
            UserRole::Admin,
            'Administrator',
            'assignment-admin@example.com'
        );

        $this->actingAs($admin)
            ->post(route('admin.classes.store'), [
                'class_name' => '7thgrade',
                'code' => 'G7-MATH-A',
                'level' => 'Grade 7',
                'section' => 'A',
                'capacity' => 30,
                'status' => 'active',
                'academic_year_id' => $year->id,
                'teacher_id' => '',
                'subject_ids' => [],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.classes.index'));

        $assignedClass = SchoolClass::query()
            ->where('code', 'G7-MATH-A')
            ->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.classes.update', $assignedClass), [
                'class_name' => $assignedClass->class_name,
                'code' => $assignedClass->code,
                'level' => $assignedClass->level,
                'section' => $assignedClass->section,
                'capacity' => $assignedClass->capacity,
                'status' => 'active',
                'academic_year_id' => $year->id,
                'teacher_id' => $teacher->id,
                'subject_ids' => [],
            ])
            ->assertSessionHasErrors('subject_ids');

        $this->actingAs($admin)
            ->put(route('admin.classes.update', $assignedClass), [
                'class_name' => $assignedClass->class_name,
                'code' => $assignedClass->code,
                'level' => $assignedClass->level,
                'section' => $assignedClass->section,
                'room' => $assignedClass->room,
                'capacity' => $assignedClass->capacity,
                'description' => $assignedClass->description,
                'status' => 'active',
                'academic_year_id' => $year->id,
                'teacher_id' => $teacher->id,
                'subject_ids' => [$subject->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.classes.show', $assignedClass));

        $student = $this->createStudent($assignedClass, $year, 'NewClassStudent');
        $unassignedClass = SchoolClass::create([
            'class_name' => '8thgrade',
            'code' => 'G8-UNASSIGNED',
            'level' => 'Grade 8',
            'section' => 'B',
            'academic_year_id' => $year->id,
        ]);
        $unassignedStudent = $this->createStudent($unassignedClass, $year, 'Unassigned');

        $this->assertDatabaseHas('school_classes', [
            'id' => $assignedClass->id,
            'teacher_id' => $teacher->id,
        ]);
        $this->assertDatabaseHas('school_class_subject', [
            'school_class_id' => $assignedClass->id,
            'subject_id' => $subject->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.teachers.show', $teacher))
            ->assertOk()
            ->assertSee($originalClass->class_name)
            ->assertSee($assignedClass->class_name)
            ->assertSee($subject->name)
            ->assertSee($originalStudent->full_name)
            ->assertSee($student->full_name)
            ->assertDontSee($unassignedClass->class_name)
            ->assertDontSee($unassignedStudent->full_name);

        $this->actingAs($teacherUser)
            ->get(route('teacher.assignments.create'))
            ->assertOk()
            ->assertSee($assignedClass->class_name)
            ->assertSee($subject->name)
            ->assertSee(route('teacher.assignments.create'), false)
            ->assertSee(route('teacher.attendances.create'), false)
            ->assertSee(route('teacher.leaves.create'), false);

        $this->get(route('teacher.attendances.create'))
            ->assertOk()
            ->assertSee($assignedClass->class_name)
            ->assertSee($student->full_name);

        $this->post(route('teacher.assignments.store'), [
            'class_id' => $assignedClass->id,
            'subject_id' => $subject->id,
            'title' => 'Assigned class worksheet',
            'total_marks' => 50,
            'assigned_date' => today()->toDateString(),
            'due_date' => today()->addWeek()->toDateString(),
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('teacher.assignments.index'));

        $this->post(route('teacher.attendances.store'), [
            'class_id' => $assignedClass->id,
            'subject_id' => $subject->id,
            'attendance_date' => today()->toDateString(),
            'records' => [
                $student->id => [
                    'student_id' => $student->id,
                    'status' => AttendanceRecordStatus::Present->value,
                ],
            ],
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('teacher.attendances.index'));

        $this->assertDatabaseHas('assignments', [
            'title' => 'Assigned class worksheet',
            'teacher_id' => $teacher->id,
            'school_class_id' => $assignedClass->id,
            'subject_id' => $subject->id,
        ]);
        $this->assertDatabaseHas('attendances', [
            'teacher_id' => $teacher->id,
            'school_class_id' => $assignedClass->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_teacher_workflows_explain_when_assigned_class_has_no_subjects(): void
    {
        [$user, , , $schoolClass] = $this->createAssignedClass();
        $schoolClass->subjects()->detach();

        $this->actingAs($user)
            ->get(route('teacher.assignments.create'))
            ->assertOk()
            ->assertSee('Your assigned class has no subjects yet')
            ->assertSee('edit the class')
            ->assertSee(route('teacher.classes.index'), false);

        $this->get(route('teacher.attendances.create'))
            ->assertOk()
            ->assertSee('Your assigned class has no subjects yet')
            ->assertSee('recording attendance')
            ->assertSee(route('teacher.classes.index'), false);

        $this->get(route('teacher.subject-results.create'))
            ->assertOk()
            ->assertSee('Complete assessment setup to continue')
            ->assertSee(route('teacher.classes.index'), false);

        $this->get(route('teacher.leaves.create'))
            ->assertOk()
            ->assertSee('Create Leave Request');
    }

    public function test_teacher_can_create_assigned_work_and_only_view_class_report_cards(): void
    {
        [
            $user,
            $teacher,
            $year,
            $schoolClass,
            $subject,
            $student,
        ] = $this->createAssignedClass();
        $otherClass = SchoolClass::create([
            'class_name' => 'JSS 2',
            'code' => 'JSS2-B',
            'level' => 'JSS 2',
            'section' => 'B',
            'academic_year_id' => $year->id,
        ]);
        $otherStudent = $this->createStudent($otherClass, $year, 'Other');

        $this->actingAs($user)
            ->get(route('teacher.assignments.create'))
            ->assertOk()
            ->assertSee($schoolClass->class_name)
            ->assertSee($subject->name);

        $this->post(route('teacher.assignments.store'), [
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'title' => 'Fractions worksheet',
            'total_marks' => 100,
            'assigned_date' => today()->toDateString(),
            'due_date' => today()->addWeek()->toDateString(),
            'instructions' => 'Complete questions 1–10.',
        ])->assertRedirect(route('teacher.assignments.index'));

        $this->assertDatabaseHas('assignments', [
            'title' => 'Fractions worksheet',
            'school_class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'academic_year_id' => $year->id,
        ]);

        $this->from(route('teacher.assignments.create'))
            ->post(route('teacher.assignments.store'), [
                'class_id' => $otherClass->id,
                'subject_id' => $subject->id,
                'title' => 'Unauthorized assignment',
                'total_marks' => 100,
                'assigned_date' => today()->toDateString(),
                'due_date' => today()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('teacher.assignments.create'))
            ->assertSessionHasErrors('class_id');

        $this->get(route('teacher.attendances.create'))
            ->assertOk()
            ->assertSee($student->full_name)
            ->assertDontSee($otherStudent->full_name);

        $this->post(route('teacher.attendances.store'), [
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'attendance_date' => today()->toDateString(),
            'records' => [
                $student->id => [
                    'student_id' => $student->id,
                    'status' => AttendanceRecordStatus::Present->value,
                ],
            ],
        ])->assertRedirect(route('teacher.attendances.index'));

        $attendance = Attendance::query()->firstOrFail();
        $this->assertSame($teacher->id, $attendance->teacher_id);
        $this->assertDatabaseHas('attendance_records', [
            'attendance_id' => $attendance->id,
            'student_id' => $student->id,
            'status' => AttendanceRecordStatus::Present->value,
        ]);

        $exam = Exam::create([
            'name' => 'First term examination',
            'academic_year_id' => $year->id,
            'term' => Term::FirstTerm,
            'status' => ExamStatus::Scheduled,
            'start_date' => today(),
            'end_date' => today()->addWeek(),
        ]);
        $exam->classes()->attach($schoolClass->id);
        $exam->subjects()->attach($subject->id, [
            'exam_date' => today()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
        ]);

        $this->get(route('teacher.subject-results.create'))
            ->assertOk()
            ->assertSee($student->full_name)
            ->assertSee($subject->name)
            ->assertSee($exam->name)
            ->assertSee('Assessment details')
            ->assertSee('Only your assigned classes');

        $this->post(route('teacher.subject-results.store'), [
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'student_id' => $student->id,
            'exam_id' => $exam->id,
            'ca_score' => 20,
            'exam_score' => 70,
        ])->assertRedirect(route('teacher.subject-results.index'));

        $this->from(route('teacher.subject-results.create'))
            ->post(route('teacher.subject-results.store'), [
                'class_id' => $otherClass->id,
                'subject_id' => $subject->id,
                'student_id' => $otherStudent->id,
                'exam_id' => $exam->id,
                'ca_score' => 20,
                'exam_score' => 70,
            ])
            ->assertRedirect(route('teacher.subject-results.create'))
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseHas('subject_results', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'exam_id' => $exam->id,
            'status' => SubjectResultStatus::Draft->value,
        ]);

        $reportCard = ReportCard::create([
            'student_id' => $student->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $year->id,
            'term' => Term::FirstTerm,
            'teacher_id' => $teacher->id,
        ]);
        $reportCard->subjectResults()->attach(
            SubjectResult::query()
                ->where('student_id', $student->id)
                ->where('subject_id', $subject->id)
                ->where('exam_id', $exam->id)
                ->value('id')
        );
        $otherReportCard = ReportCard::create([
            'student_id' => $otherStudent->id,
            'school_class_id' => $otherClass->id,
            'academic_year_id' => $year->id,
            'term' => Term::FirstTerm,
        ]);

        $this->get(route('teacher.report-cards.index'))
            ->assertOk()
            ->assertSee($student->full_name)
            ->assertDontSee($otherStudent->full_name);

        $this->get(route('teacher.report-cards.show', $reportCard))
            ->assertOk()
            ->assertSee($student->full_name)
            ->assertSee($subject->name);

        $this->get(route('teacher.report-cards.show', $otherReportCard))
            ->assertNotFound();
    }

    private function createAssignedClass(): array
    {
        $user = $this->createUser(UserRole::Teacher, 'Teacher');

        $staff = Staff::create([
            'user_id' => $user->id,
            'first_name' => 'Taylor',
            'last_name' => 'Teacher',
            'gender' => Gender::Female->value,
            'email' => $user->email,
            'phone_number' => '08000000000',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'qualification' => 'B.Ed',
        ]);

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'staff_id' => $staff->id,
            'employment_number' => 'TCH-001',
            'join_date' => today()->toDateString(),
            'first_name' => 'Taylor',
            'last_name' => 'Teacher',
            'gender' => Gender::Female->value,
            'date_of_birth' => '1990-01-01',
            'email' => $user->email,
            'phone_number' => '08000000000',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'qualification' => 'B.Ed',
            'department' => 'Mathematics',
        ]);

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
            'teacher_id' => $teacher->id,
        ]);
        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-01',
            'category' => 'Core',
            'level' => SubjectLevel::cases()[0],
            'type' => SubjectType::Compulsory,
            'pass_mark' => 40,
            'status' => SubjectStatus::Active,
        ]);
        $schoolClass->subjects()->attach($subject->id);
        $student = $this->createStudent($schoolClass, $year, 'Assigned');

        return [$user, $teacher, $year, $schoolClass, $subject, $student];
    }

    private function createStudent(SchoolClass $schoolClass, AcademicYear $year, string $firstName): Student
    {
        $user = $this->createUser(
            UserRole::Student,
            $firstName,
            strtolower($firstName).'-student@example.com'
        );

        return Student::create([
            'user_id' => $user->id,
            'student_no' => 'STU-'.strtoupper($firstName),
            'first_name' => $firstName,
            'last_name' => 'Learner',
            'gender' => Gender::Female->value,
            'date_of_birth' => '2012-01-01',
            'place_of_birth' => '2012-01-01',
            'username' => strtolower($firstName).'-learner',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'academic_year_id' => $year->id,
            'school_class_id' => $schoolClass->id,
            'relation_with_guardian' => 'Parent',
        ]);
    }

    private function createUser(UserRole $role, string $firstName, ?string $email = null): User
    {
        $email ??= strtolower($firstName).'-teacher@example.com';

        return User::create([
            'first_name' => $firstName,
            'last_name' => 'User',
            'email' => $email,
            'username' => str_replace(['@', '.'], '-', $email),
            'password' => 'Password123',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }
}
