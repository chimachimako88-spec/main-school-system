<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Str;

class StudentPortalContext
{
    public function student(): Student
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $student = Student::query()
            ->where('user_id', $user->id)
            ->first();

        if ($student === null) {
            $identifier = Str::lower((string) $user->username);
            $student = Student::query()
                ->whereRaw('LOWER(student_no) = ?', [$identifier])
                ->orWhereRaw('LOWER(username) = ?', [$identifier])
                ->when($user->email, fn ($query) => $query->orWhereRaw(
                    'LOWER(email) = ?',
                    [Str::lower($user->email)]
                ))
                ->first();

            if ($student !== null && $student->user_id === null) {
                $student->forceFill(['user_id' => $user->id])->save();
            }
        }

        abort_if($student === null, 403, 'No student profile is linked to this account.');

        return $student->loadMissing([
            'schoolClass.academicYear',
            'schoolClass.subjects',
            'enrollment.schoolClass.academicYear',
            'enrollment.schoolClass.subjects',
        ]);
    }

    public function schoolClass(Student $student): ?SchoolClass
    {
        return $student->schoolClass ?? $student->enrollment?->schoolClass;
    }
}
