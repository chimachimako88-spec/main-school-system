<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EventCategory;
use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'category',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'description',
        'organizer',
        'audience',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'category' => EventCategory::class,
            'status' => EventStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // event_id is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real reference (EVT-001) from the auto-increment id.
        // This avoids the read-last-then-increment race condition.
        static::creating(function (Event $event) {
            $event->event_id = (string) Str::uuid();
        });

        static::created(function (Event $event) {
            $event->updateQuietly([
                'event_id' => sprintf('EVT-%03d', $event->id),
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeUpcoming(Builder $query): Builder
    {
        // Plain comparison (not whereDate) so the event_date index can be used.
        return $query->where('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderBy('start_time');
    }

    public function scopeWithStatus(Builder $query, EventStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeInCategory(Builder $query, EventCategory $category): Builder
    {
        return $query->where('category', $category);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** "09:00 AM" style, for display. Raw start_time stays "09:00:00". */
    protected function formattedStartTime(): Attribute
    {
        return Attribute::get(
            fn () => Carbon::parse($this->start_time)->format('h:i A')
        );
    }

    protected function formattedEndTime(): Attribute
    {
        return Attribute::get(
            fn () => $this->end_time
                ? Carbon::parse($this->end_time)->format('h:i A')
                : null
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isPast(): bool
    {
        return $this->event_date->isBefore(today());
    }
}
