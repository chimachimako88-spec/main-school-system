<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Currency;
use App\Enums\MailDriver;
use App\Enums\MailEncryption;
use App\Enums\Theme;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_code',
        'school_email',
        'school_phone',
        'school_address',
        'academic_year_id',
        'currency',
        'mail_driver',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'default_theme',
        'compact_sidebar',
    ];

    /** The mail password never appears in toArray() or JSON. */
    protected $hidden = [
        'mail_password',
    ];

    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
            'mail_driver' => MailDriver::class,
            'mail_encryption' => MailEncryption::class,
            'default_theme' => Theme::class,
            'mail_port' => 'integer',
            'compact_sidebar' => 'boolean',
            // Encrypted with APP_KEY. If the key changes, stored values can't be read.
            'mail_password' => 'encrypted',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Single-row access
    |--------------------------------------------------------------------------
    */

    /**
     * The one settings row, created with defaults the first time it's needed.
     * Use Setting::current() everywhere instead of querying the table directly.
     */
    public static function current(): static
    {
        return static::query()->firstOrCreate([], [
            'school_name' => config('app.name', 'My School'),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function currencySymbol(): string
    {
        return $this->currency->symbol();
    }

    public function prefersDarkTheme(): bool
    {
        return $this->default_theme === Theme::Dark;
    }

    /** True when enough is filled in to attempt sending mail. */
    public function hasMailConfigured(): bool
    {
        if ($this->mail_driver === MailDriver::Mail) {
            return true;
        }

        return filled($this->mail_host)
            && filled($this->mail_port)
            && filled($this->mail_username)
            && filled($this->mail_password);
    }
}
