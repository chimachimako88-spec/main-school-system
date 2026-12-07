<?php

namespace App\Providers;

use App\Events\AppDataChanged;
use App\Models\AcademicYear;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserLogin;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::if('rolePermission', fn (string $permission): bool => auth()->user()?->hasPermission($permission) ?? false);

        $broadcastModelChange = function (string $eventName, array $payload): void {
            $model = $payload[0] ?? null;

            if (
                ! $model instanceof Model
                || $model instanceof UserActivity
                || $model instanceof UserLogin
            ) {
                return;
            }

            $changes = array_keys($model->getChanges());
            if (
                str_starts_with($eventName, 'eloquent.saved:')
                && $changes === []
            ) {
                return;
            }

            if (
                $model instanceof User
                && $changes !== []
                && array_diff($changes, ['last_login_at', 'updated_at']) === []
            ) {
                return;
            }

            event(new AppDataChanged);
        };

        Event::listen('eloquent.saved: *', $broadcastModelChange);
        Event::listen('eloquent.deleted: *', $broadcastModelChange);

        View::composer([
            '*.create',
            '*.finance-report.form',
            'admin.timetable.form',
            'teacher.portal.assignment-create',
            'teacher.portal.attendance-create',
            'teacher.portal.subject-result-create',
        ], function (ViewInstance $view): void {
            if (! request()->routeIs('*.create')) {
                return;
            }

            $data = $view->getData();
            if (
                ! array_key_exists('academicYears', $data)
                && ! array_key_exists('classes', $data)
                && ! array_key_exists('schoolClasses', $data)
                && ! array_key_exists('students', $data)
                && ! array_key_exists('exams', $data)
                && ! array_key_exists('feeStructures', $data)
            ) {
                return;
            }

            $activeYears = AcademicYear::active()
                ->orderByDesc('start_date')
                ->limit(2)
                ->get();
            $activeYear = $activeYears->count() === 1
                ? $activeYears->first()
                : null;

            $view->with('activeAcademicYear', $activeYear);
            $view->with(
                'activeAcademicYearMessage',
                $activeYear !== null
                    ? null
                    : ($activeYears->isEmpty()
                        ? 'No academic year is active today. Ask an administrator to set valid start and end dates before creating records.'
                        : 'Multiple academic years are active today. Ask an administrator to correct the overlapping dates before creating records.')
            );

            if (array_key_exists('academicYears', $data)) {
                $view->with(
                    'academicYears',
                    $activeYear !== null ? collect([$activeYear]) : collect()
                );
            }

            foreach ([
                'classes',
                'schoolClasses',
                'assignedClasses',
                'students',
                'attendances',
                'enrollments',
                'admissions',
                'exams',
                'feeStructures',
                'assignments',
            ] as $key) {
                $records = $data[$key] ?? null;
                if (! $records instanceof Collection) {
                    continue;
                }

                $view->with(
                    $key,
                    $activeYear === null
                        ? collect()
                        : $records
                            ->filter(fn ($record): bool => (int) data_get($record, 'academic_year_id') === (int) $activeYear->id)
                            ->values()
                );
            }

            if (array_key_exists('studentsByClass', $data)) {
                $classes = $view->getData()['classes'] ?? collect();
                $classIds = collect($classes)->pluck('id')->all();
                $studentsByClass = collect();

                if ($activeYear !== null) {
                    $studentsByClass = collect($data['studentsByClass'])
                        ->only($classIds)
                        ->map(fn ($students) => collect($students)
                            ->filter(fn ($student): bool => (int) data_get($student, 'academic_year_id') === (int) $activeYear->id)
                            ->values());
                }

                $view->with('studentsByClass', $studentsByClass);
            }

            if (array_key_exists('hasAssignedClasses', $data) && array_key_exists('assignedClasses', $data)) {
                $assignedClasses = $view->getData()['assignedClasses'] ?? collect();
                $view->with(
                    'hasAssignedClasses',
                    collect($assignedClasses)->isNotEmpty()
                );
            }
        });

        Paginator::defaultView('vendor.pagination.numeric');
        Paginator::defaultSimpleView('vendor.pagination.simple-numeric');

        Builder::macro('paginateForIndex', function (int $defaultPerPage = 15): LengthAwarePaginator {
            /** @var Builder $this */
            $perPage = request()->query('per_page') === 'all'
                ? max(1, $this->count())
                : $defaultPerPage;

            return $this->paginate($perPage)->withQueryString();
        });
    }
}
