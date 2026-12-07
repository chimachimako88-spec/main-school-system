<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReportCardConduct;
use App\Enums\Term;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read bool $is_published Virtual attribute backed by published_at.
 */
class ReportCard extends Model
{
    use HasFactory;

    /**
     * "is_published" is not a database column. It is a virtual attribute that reads and
     * writes published_at (see getIsPublishedAttribute / setIsPublishedAttribute), so it is
     * listed here to allow $reportCard->update(['is_published' => true]).
     */
    protected $fillable = [
        'student_id',
        'school_class_id',
        'academic_year_id',
        'term',
        'teacher_id',
        'published_at',
        'is_published',
        'days_present',
        'days_total',
        'conduct',
        'teacher_remark',
        'head_remark',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'conduct' => ReportCardConduct::class,
            'published_at' => 'date',
            'days_present' => 'integer',
            'days_total' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        $forgetIndexSummary = static function (ReportCard $reportCard): void {
            $academicYearIds = array_unique(array_filter([
                (int) $reportCard->getOriginal('academic_year_id'),
                (int) $reportCard->academic_year_id,
            ]));

            foreach ($academicYearIds as $academicYearId) {
                Cache::forget(self::indexSummaryCacheKey($academicYearId));
            }
        };

        static::saved($forgetIndexSummary);
        static::deleted($forgetIndexSummary);
    }

    public static function indexSummaryCacheKey(int $academicYearId): string
    {
        return 'report-cards:index:summary:'.$academicYearId;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** The class teacher / sponsor. Null if the teacher record was deleted. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subjectResults(): BelongsToMany
    {
        return $this->belongsToMany(SubjectResult::class, 'report_card_results')
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & mutators
    |--------------------------------------------------------------------------
    */

    /**
     * $reportCard->is_published
     *
     * True once the publication date has arrived. Views and forms can read this
     * instead of working with published_at directly.
     */
    public function getIsPublishedAttribute(): bool
    {
        return $this->isPublished();
    }

    /**
     * $reportCard->is_published = true|false
     *
     * Turning it on publishes the report card today (an existing publication date is
     * kept if the report card is already published). Turning it off clears published_at.
     * Accepts booleans and form values such as "1", "0", "true", "on".
     */
    public function setIsPublishedAttribute(mixed $value): void
    {
        $publish = filter_var($value, FILTER_VALIDATE_BOOLEAN);

        if ($publish) {
            if (! $this->isPublished()) {
                $this->published_at = today();
            }

            return;
        }

        $this->published_at = null;
    }

    /** Attendance as a percentage, e.g. 92.5, or null when it can't be worked out. */
    protected function attendancePercentage(): Attribute
    {
        return Attribute::get(function (): ?float {
            if ($this->days_present === null || ! $this->days_total) {
                return null;
            }

            return round(($this->days_present / $this->days_total) * 100, 1);
        });
    }

    /**
     * The student's profile as printed on the report card: name, admission
     * number, photo URL (null if none) and initials for a placeholder.
     *
     * Reads the loaded student, so call $reportCard->load('student') first
     * to avoid an extra query.
     *
     * @return array{name: string, admission_no: string, photo_url: ?string, initials: string, gender: ?string, date_of_birth: mixed}|null
     */
    protected function studentProfile(): Attribute
    {
        return Attribute::get(function (): ?array {
            $student = $this->student;

            if ($student === null) {
                return null;
            }

            $name = trim(($student->first_name ?? '').' '.($student->last_name ?? ''))
                ?: 'Student #'.$student->id;

            $photoPath = $student->photo
                ?? $student->profile_photo
                ?? $student->avatar
                ?? null;

            $initials = collect(preg_split('/\s+/', $name, -1, PREG_SPLIT_NO_EMPTY))
                ->take(2)
                ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
                ->implode('');

            return [
                'name' => $name,
                'admission_no' => (string) ($student->admission_no ?? 'ID '.$student->id),
                'photo_url' => $photoPath ? Storage::url($photoPath) : null,
                'initials' => $initials,
                // Student::gender is a backed enum (App\Enums\Gender), so use its value
                'gender' => $student->gender instanceof \BackedEnum
                    ? $student->gender->value
                    : ($student->gender ?? null),
                'date_of_birth' => $student->date_of_birth ?? null,
            ];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Report cards whose publication date has arrived. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', today());
    }

    /** Report cards with no publication date, or one that is still in the future. */
    public function scopeUnpublished(Builder $query): Builder
    {
        return $query->where(function (Builder $q): void {
            $q->whereNull('published_at')
                ->orWhere('published_at', '>', today());
        });
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->whereNull('published_at');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '>', today());
    }

    public function publicationStatus(): string
    {
        if ($this->published_at === null) {
            return 'draft';
        }

        return $this->isPublished() ? 'published' : 'scheduled';
    }

    public function scopeForTerm(Builder $query, int $academicYearId, Term $term): Builder
    {
        return $query->where('academic_year_id', $academicYearId)
            ->where('term', $term);
    }

    public function scopeForAcademicYear(Builder $query, int $academicYearId): Builder
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeForStudent(Builder $query, int $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeForClass(Builder $query, int $schoolClassId): Builder
    {
        return $query->where('school_class_id', $schoolClassId);
    }

    /**
     * Used by ReportCardController@index: ReportCard::with(...)->paginateForIndex(15).
     */
    public function scopePaginateForIndex(Builder $query, int $perPage = 15): LengthAwarePaginator
    {
        return $query->paginate($perPage);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /** Visible to parents only once its publication date has arrived. */
    public function isPublished(): bool
    {
        return $this->published_at !== null
            && ! $this->published_at->isAfter(today());
    }

    /** True if this student already has a report card for the same academic year and term. */
    public static function existsFor(
        int $studentId,
        int $academicYearId,
        Term $term,
        ?int $ignoreId = null
    ): bool {
        return static::query()
            ->forStudent($studentId)
            ->forTerm($academicYearId, $term)
            ->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))
            ->exists();
    }
}
