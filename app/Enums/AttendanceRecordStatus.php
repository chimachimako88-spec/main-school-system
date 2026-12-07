<?php

namespace App\Enums;

enum AttendanceRecordStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
    case Excused = 'excused';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Present',
            self::Absent => 'Absent',
            self::Late => 'Late',
            self::Excused => 'Excused',
        };
    }

    public function isPresent(): bool
    {
        return $this === self::Present;
    }

    public function isAbsent(): bool
    {
        return $this === self::Absent;
    }

    public function isLate(): bool
    {
        return $this === self::Late;
    }

    public function isExcused(): bool
    {
        return $this === self::Excused;
    }
}
