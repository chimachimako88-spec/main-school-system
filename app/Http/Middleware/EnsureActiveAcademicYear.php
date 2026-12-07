<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\AcademicYear;
use App\Models\Admission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\FeeStructure;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAcademicYear
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('POST')) {
            return $next($request);
        }

        $hasAcademicYear = $request->exists('academic_year_id');
        $contextFields = [
            'school_class_id' => SchoolClass::class,
            'class_id' => SchoolClass::class,
            'admission_id' => Admission::class,
            'student_enrollment_id' => StudentEnrollment::class,
            'attendance_id' => Attendance::class,
            'fee_structure_id' => FeeStructure::class,
            'exam_id' => Exam::class,
        ];
        $relatedYears = [];
        $hasRelatedContext = false;

        foreach ($contextFields as $field => $modelClass) {
            if (! $request->exists($field)) {
                continue;
            }

            $hasRelatedContext = true;
            if ($request->filled($field) && is_scalar($request->input($field))) {
                $record = $modelClass::query()
                    ->whereKey($request->input($field))
                    ->first(['id', 'academic_year_id']);

                if ($record !== null) {
                    $relatedYears[$field] = $record->academic_year_id;
                }
            }
        }

        $studentIds = [];
        foreach (['student_id', 'student_ids'] as $field) {
            if ($request->exists($field)) {
                $studentIds = array_merge(
                    $studentIds,
                    $this->numericIds($request->input($field)),
                );
            }
        }

        $records = $request->input('records', []);
        $recordStudentIds = collect(is_array($records) ? $records : [])
            ->pluck('student_id')
            ->all();
        $studentIds = array_values(array_unique(array_merge(
            $studentIds,
            $this->numericIds($recordStudentIds),
        )));
        $studentYears = [];
        $studentClassMismatch = false;
        $studentErrorField = $request->exists('records')
            ? 'records'
            : ($request->exists('student_ids') ? 'student_ids' : 'student_id');

        if ($studentIds !== []) {
            $students = Student::query()
                ->whereKey($studentIds)
                ->get(['id', 'academic_year_id', 'school_class_id']);

            foreach ($students as $student) {
                $studentYears[] = $student->academic_year_id;

                foreach (['school_class_id', 'class_id'] as $classField) {
                    if ($request->filled($classField)) {
                        if ((int) $student->school_class_id !== (int) $request->input($classField)) {
                            $studentClassMismatch = true;
                        }
                    }
                }
            }
        }

        $hasAcademicYearContext = $hasAcademicYear
            || $hasRelatedContext
            || $relatedYears !== []
            || $request->exists('school_class_id')
            || $request->exists('class_id')
            || $request->exists('student_id')
            || $request->exists('student_ids')
            || $request->exists('records');

        if (! $hasAcademicYearContext) {
            return $next($request);
        }

        $activeYears = AcademicYear::active()
            ->orderByDesc('start_date')
            ->limit(2)
            ->get(['id']);

        if ($activeYears->count() !== 1) {
            $field = 'academic_year_id';
            if (! $hasAcademicYear) {
                foreach ([
                    'school_class_id',
                    'class_id',
                    'admission_id',
                    'student_enrollment_id',
                    'attendance_id',
                    'fee_structure_id',
                    'exam_id',
                    'student_id',
                    'student_ids',
                    'records',
                ] as $contextField) {
                    if ($request->exists($contextField)) {
                        $field = $contextField;
                        break;
                    }
                }
            }

            $message = $activeYears->isEmpty()
                ? 'No academic year is active today. Ask an administrator to set valid start and end dates before creating records.'
                : 'Multiple academic years are active today. Ask an administrator to correct the overlapping dates before creating records.';

            throw ValidationException::withMessages([$field => $message]);
        }

        $activeYearId = (int) $activeYears->first()->id;
        $errors = [];

        if (
            $hasAcademicYear
            && ! $this->matchesYear($request->input('academic_year_id'), $activeYearId)
        ) {
            $errors['academic_year_id'] = 'Only the academic year active today can be selected when creating records.';
        }

        foreach ($relatedYears as $field => $yearId) {
            if ((int) $yearId !== $activeYearId) {
                $errors[$field] = 'The selected record must belong to the academic year active today.';
            }
        }

        foreach ($studentYears as $yearId) {
            if ((int) $yearId !== $activeYearId) {
                $errors[$studentErrorField] = 'Each selected student must belong to the academic year active today.';
                break;
            }
        }

        if ($studentClassMismatch) {
            $errors[$studentErrorField] = 'Each selected student must belong to the selected class and academic year.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $next($request);
    }

    /**
     * @return list<int>
     */
    private function numericIds(mixed $value): array
    {
        $values = is_array($value) ? $value : [$value];

        return array_values(array_unique(array_map(
            'intval',
            array_filter($values, static fn ($id): bool => is_scalar($id) && ctype_digit((string) $id)),
        )));
    }

    private function matchesYear(mixed $yearId, int $activeYearId): bool
    {
        return is_scalar($yearId)
            && ctype_digit((string) $yearId)
            && (int) $yearId === $activeYearId;
    }
}
