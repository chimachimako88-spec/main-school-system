<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\SchoolClassStatus;
use App\Enums\StudentEnrollmentStatus;
use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassAssignmentSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_updating_an_enrollment_assigns_its_student_to_the_selected_class(): void
    {
        $records = $this->createAssignmentRecords();

        $this->actingAs($records['admin'])
            ->put(route('admin.studentEnrollment.update', $records['enrollment']), [
                'academic_year_id' => $records['academicYear']->id,
                'school_class_id' => $records['newClass']->id,
                'section' => 'B',
                'enrollment_date' => '2026-10-01',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Student enrollment updated successfully.')
            ->assertRedirect(route('admin.studentEnrollment.index'));

        $this->assertDatabaseHas('student_enrollments', [
            'id' => $records['enrollment']->id,
            'school_class_id' => $records['newClass']->id,
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $records['student']->id,
            'school_class_id' => $records['newClass']->id,
            'academic_year_id' => $records['academicYear']->id,
            'section' => 'B',
        ]);
    }

    public function test_updating_a_students_class_updates_the_linked_enrollment(): void
    {
        $records = $this->createAssignmentRecords();

        $this->actingAs($records['admin'])
            ->put(route('admin.students.update', $records['student']), [
                'first_name' => $records['student']->first_name,
                'last_name' => $records['student']->last_name,
                'gender' => Gender::Male->value,
                'academic_year_id' => $records['academicYear']->id,
                'school_class_id' => $records['newClass']->id,
                'section' => 'B',
                'status' => StudentStatus::Active->value,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.students.show', $records['student']));

        $this->assertDatabaseHas('student_enrollments', [
            'id' => $records['enrollment']->id,
            'school_class_id' => $records['newClass']->id,
            'academic_year_id' => $records['academicYear']->id,
            'section' => 'B',
        ]);
    }

    public function test_student_creation_accepts_a_text_birthplace_and_generates_a_name_username(): void
    {
        $records = $this->createAssignmentRecords();
        $studentUser = User::create([
            'first_name' => 'Amina',
            'last_name' => 'Conteh',
            'email' => 'amina.conteh@example.com',
            'password' => 'password',
            'role' => UserRole::Student,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($records['admin'])
            ->post(route('admin.students.store'), [
                'user_id' => $studentUser->id,
                'first_name' => 'Amina',
                'last_name' => 'Conteh',
                'gender' => Gender::Female->value,
                'date_of_birth' => '2012-02-02',
                'place_of_birth' => 'Abidjan',
                'email' => 'amina.conteh@example.com',
                'phone_number' => '+1234567890',
                'address' => '12 Main Street',
                'city' => 'Monrovia',
                'state' => 'Montserrado',
                'academic_year_id' => $records['academicYear']->id,
                'school_class_id' => $records['currentClass']->id,
                'section' => 'A',
                'status' => StudentStatus::Active->value,
                'relation_with_guardian' => 'Parent',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.students.index'));

        $student = Student::query()->where('user_id', $studentUser->id)->firstOrFail();

        $this->assertSame('Abidjan', $student->place_of_birth);
        $this->assertMatchesRegularExpression('/^aminaconteh\d{2}$/', $student->username);
        $this->assertSame($student->username, $studentUser->fresh()->username);
    }

    /** @return array<string, mixed> */
    private function createAssignmentRecords(): array
    {
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $academicYear = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-06-30',
        ]);

        $classData = [
            'level' => 'Grade 7',
            'academic_year_id' => $academicYear->id,
            'status' => SchoolClassStatus::Active,
            'capacity' => 30,
        ];

        $currentClass = SchoolClass::create($classData + [
            'class_name' => '7thgrade',
            'code' => 'G7-A',
            'section' => 'A',
        ]);

        $newClass = SchoolClass::create($classData + [
            'class_name' => '8thgrade',
            'code' => 'G8-B',
            'section' => 'B',
        ]);

        $enrollment = StudentEnrollment::create([
            'enrollment_no' => 'ENR-2026-001',
            'academic_year_id' => $academicYear->id,
            'school_class_id' => $currentClass->id,
            'section' => 'A',
            'enrollment_date' => '2026-09-01',
            'status' => StudentEnrollmentStatus::Active,
        ]);

        $studentUser = User::create([
            'first_name' => 'Casey',
            'last_name' => 'Student',
            'email' => 'student@example.com',
            'password' => 'password',
            'role' => UserRole::Student,
            'status' => UserStatus::Active,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
            'student_no' => 'STU-2026-0001',
            'student_enrollment_id' => $enrollment->id,
            'first_name' => 'Casey',
            'last_name' => 'Student',
            'gender' => Gender::Male,
            'date_of_birth' => '2012-01-01',
            'place_of_birth' => '2012-01-01',
            'username' => 'casey.student',
            'city' => 'Springfield',
            'state' => 'Illinois',
            'academic_year_id' => $academicYear->id,
            'school_class_id' => $currentClass->id,
            'section' => 'A',
            'status' => StudentStatus::Active,
            'relation_with_guardian' => 'Parent',
        ]);

        return compact(
            'admin',
            'academicYear',
            'currentClass',
            'newClass',
            'enrollment',
            'student'
        );
    }
}
