<?php

namespace App\Models;

use App\Enums\Term;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceReport extends Model
{
    protected $fillable = [
        'academic_year_id',
        'term',
        'school_class_id',
        'section',
        'start_date',
        'end_date',
        'report_title',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }
}
