<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    private ?array $cachedRolePermissions = null;
    private ?string $cachedPermissionRoleKey = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'photo',
        'first_name',
        'last_name',
        'phone_number',
        'date_of_birth',
        'gender',
        'email',
        'username',
        'password',
        'role',
        'custom_role_id',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'date_of_birth' => 'date',
            'gender' => Gender::class,
            'role' => UserRole::class,
            'status' => UserStatus::class,
        ];
    }

    // -----------------------------------------------------------------
    // Accessors
    // -----------------------------------------------------------------

    /**
     * Get the user's full name.
     */
    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->first_name} {$this->last_name}"));
    }

    /**
     * Get the user's readable role label (e.g. "Administrator").
     */
    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn () => $this->customRole?->name ?? $this->role?->label());
    }

    /**
     * Get the user's readable status label (e.g. "Active Account").
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => $this->status?->label());
    }

    // -----------------------------------------------------------------
    // Role management
    // -----------------------------------------------------------------

    /**
     * Determine if the user has the given role.
     */
    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Determine if the user has any of the given roles.
     */
    public function hasAnyRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->role instanceof UserRole) {
            return false;
        }

        $customRole = $this->customRole;
        if ($customRole !== null && $customRole->base_role !== $this->role) {
            return false;
        }

        $roleKey = $customRole?->slug ?? $this->role->value;
        if ($this->cachedPermissionRoleKey !== $roleKey) {
            $this->cachedRolePermissions = RolePermission::query()
                ->where('role', $roleKey)
                ->pluck('permission')
                ->all();
            $this->cachedPermissionRoleKey = $roleKey;
        }

        return in_array($permission, $this->cachedRolePermissions, true);
    }

    /**
     * Determine if the user holds a management role.
     */
    public function isManagement(): bool
    {
        return $this->role?->isManagement() ?? false;
    }

    /**
     * Determine if the user is an employee.
     */
    public function isEmployee(): bool
    {
        return $this->role?->isEmployee() ?? false;
    }

    // Admin is a role only: there is no Admin model or relationship.
    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin);
    }

    public function isAccountant(): bool
    {
        return $this->hasRole(UserRole::Accountant);
    }

    public function isStaff(): bool
    {
        return $this->hasRole(UserRole::Staff);
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(UserRole::Teacher);
    }

    public function isParent(): bool
    {
        return $this->hasRole(UserRole::Parent);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(UserRole::Student);
    }

    /**
     * Assign a new role to the user.
     */
    public function assignRole(UserRole $role): bool
    {
        return $this->update([
            'role' => $role,
            'custom_role_id' => null,
        ]);
    }

    /**
     * Scope: filter users by one or more roles.
     * Usage: User::role(UserRole::Teacher)->get();
     */
    public function scopeRole(Builder $query, UserRole ...$roles): Builder
    {
        return $query->whereIn('role', array_map(fn (UserRole $role) => $role->value, $roles));
    }

    /**
     * Scope: only management users, based on UserRole::isManagement().
     * Usage: User::management()->get();
     */
    public function scopeManagement(Builder $query): Builder
    {
        return $query->role(...array_filter(
            UserRole::cases(),
            fn (UserRole $role) => $role->isManagement(),
        ));
    }

    /**
     * Scope: only employees, based on UserRole::isEmployee().
     * Usage: User::employees()->get();
     */
    public function scopeEmployees(Builder $query): Builder
    {
        return $query->role(...array_filter(
            UserRole::cases(),
            fn (UserRole $role) => $role->isEmployee(),
        ));
    }

    // -----------------------------------------------------------------
    // Status
    // -----------------------------------------------------------------

    /**
     * Determine if the user account is active.
     */
    public function isActive(): bool
    {
        return $this->status?->isActive() ?? false;
    }

    /**
     * Determine if the user account is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status?->isInactive() ?? false;
    }

    /**
     * Determine if the user account is suspended.
     */
    public function isSuspended(): bool
    {
        return $this->status?->isSuspended() ?? false;
    }

    /**
     * Scope: filter users by status.
     * Usage: User::withStatus(UserStatus::Suspended)->get();
     */
    public function scopeWithStatus(Builder $query, UserStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: only active users.
     * Usage: User::active()->get();
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->withStatus(UserStatus::Active);
    }

    // -----------------------------------------------------------------
    // Relationships (profile models, one per role except Admin)
    // -----------------------------------------------------------------

    public function accountant(): HasOne
    {
        return $this->hasOne(Accountant::class);
    }

    public function staff(): HasOne
    {
        return $this->hasOne(Staff::class);
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function parentGuardian(): HasOne
    {
        return $this->hasOne(ParentGuardian::class);
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function customRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'custom_role_id');
    }

    /**
     * Get the announcements created by this user.
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function logins(): HasMany
    {
        return $this->hasMany(UserLogin::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(UserStatusHistory::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(UserActivity::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'recorded_by');
    }

    /**
     * Send the password reset notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPassword($token));
    }
}
