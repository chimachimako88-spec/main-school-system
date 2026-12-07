@extends('layouts.admin')

@section('title', 'Students')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .students {
        --stu-bg: #f5f7fb;
        --stu-surface: #ffffff;
        --stu-border: #e5e7eb;
        --stu-border-soft: #eef0f3;
        --stu-border-strong: #d1d5db;
        --stu-text: #111827;
        --stu-text-muted: #6b7280;
        --stu-text-faint: #9ca3af;
        --stu-primary: #2563eb;
        --stu-primary-hover: #1d4ed8;
        --stu-primary-ring: rgba(37, 99, 235, 0.15);
        --stu-radius: 10px;

        padding: 32px;
        min-height: 100vh;
        background: var(--stu-bg);
        color: var(--stu-text);
    }

    .students *,
    .students *::before,
    .students *::after {
        box-sizing: border-box;
    }

    .stu-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ---------- Header ---------- */
    .stu-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .stu-header h1 {
        margin: 0 0 6px;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .stu-header p {
        margin: 0;
        font-size: 14px;
        color: var(--stu-text-muted);
    }

    /* ---------- Buttons ---------- */
    .stu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .stu-btn-primary {
        background: var(--stu-primary);
        color: #fff;
    }

    .stu-btn-primary:hover {
        background: var(--stu-primary-hover);
    }

    .stu-btn-secondary {
        background: var(--stu-surface);
        border-color: var(--stu-border-strong);
        color: #374151;
    }

    .stu-btn-secondary:hover {
        background: #f9fafb;
    }

    /* ---------- Alerts ---------- */
    .stu-alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
    }

    .stu-alert-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .stu-alert-error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    /* ---------- Cards ---------- */
    .stu-card {
        background: var(--stu-surface);
        border: 1px solid var(--stu-border);
        border-radius: var(--stu-radius);
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    /* ---------- Stats ---------- */
    .stu-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stu-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px;
    }

    .stu-stat-label {
        margin: 0;
        font-size: 13px;
        font-weight: 500;
        color: var(--stu-text-muted);
    }

    .stu-stat-value {
        margin: 6px 0 0;
        font-size: 26px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .stu-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 10px;
        font-size: 19px;
    }

    .stu-stat-icon--total {
        background: #eff6ff;
        color: #2563eb;
    }

    .stu-stat-icon--active {
        background: #f0fdf4;
        color: #16a34a;
    }

    .stu-stat-icon--male {
        background: #eef2ff;
        color: #4f46e5;
    }

    .stu-stat-icon--female {
        background: #fdf2f8;
        color: #db2777;
    }

    /* ---------- Filters ---------- */
    .stu-filters {
        padding: 18px 20px;
        border-bottom: 1px solid var(--stu-border);
    }

    .stu-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 2fr) repeat(3, minmax(0, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .stu-filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .stu-filter-field label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .stu-control {
        width: 100%;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid var(--stu-border-strong);
        border-radius: 7px;
        background: var(--stu-surface);
        color: var(--stu-text);
        font: inherit;
        font-size: 14px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .stu-control:focus {
        outline: none;
        border-color: var(--stu-primary);
        box-shadow: 0 0 0 3px var(--stu-primary-ring);
    }

    .stu-control:disabled {
        background: #f9fafb;
        color: var(--stu-text-faint);
        cursor: not-allowed;
    }

    .stu-filter-actions {
        display: flex;
        gap: 8px;
    }

    /* ---------- Table ---------- */
    .stu-table-card {
        overflow: hidden;
    }

    .stu-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--stu-border);
    }

    .stu-table-header h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    .stu-count {
        font-size: 13px;
        color: var(--stu-text-muted);
    }

    .stu-table-wrap {
        overflow-x: auto;
    }

    .stu-table {
        width: 100%;
        min-width: 1040px;
        border-collapse: collapse;
    }

    .stu-table th,
    .stu-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--stu-border-soft);
        text-align: left;
        font-size: 13px;
        vertical-align: middle;
    }

    .stu-table th {
        background: #f9fafb;
        color: var(--stu-text-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .stu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .stu-table tbody tr:hover td {
        background: #fafbfc;
    }

    .stu-mono {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .stu-muted {
        color: var(--stu-text-faint);
    }

    .stu-student {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stu-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 38px;
        height: 38px;
        overflow: hidden;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 700;
    }

    .stu-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .stu-student-name {
        font-weight: 600;
        white-space: nowrap;
    }

    .stu-student-email {
        margin-top: 2px;
        font-size: 12px;
        color: var(--stu-text-faint);
    }

    /* ---------- Badges ---------- */
    .stu-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stu-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .stu-badge--active {
        background: #dcfce7;
        color: #15803d;
    }

    .stu-badge--inactive {
        background: #f3f4f6;
        color: #6b7280;
    }

    .stu-badge--suspended {
        background: #fee2e2;
        color: #b91c1c;
    }

    .stu-badge--other {
        background: #dbeafe;
        color: #1d4ed8;
    }

    /* ---------- Row actions ---------- */
    .stu-actions {
        display: flex;
        gap: 6px;
    }

    .stu-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid var(--stu-border);
        border-radius: 6px;
        background: var(--stu-surface);
        color: #374151;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .stu-action:hover {
        background: #f3f4f6;
    }

    .stu-action--danger:hover {
        color: #dc2626;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .stu-inline-form {
        display: inline-flex;
        margin: 0;
    }

    .students .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    /* ---------- Empty state ---------- */
    .stu-empty {
        padding: 56px 20px;
        text-align: center;
    }

    .stu-empty i {
        font-size: 28px;
        color: var(--stu-border-strong);
    }

    .stu-empty h3 {
        margin: 12px 0 4px;
        font-size: 15px;
        color: var(--stu-text);
    }

    .stu-empty p {
        margin: 0;
        font-size: 13px;
        color: var(--stu-text-muted);
    }

    /* ---------- Pagination ---------- */
    .stu-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 16px 20px;
        border-top: 1px solid var(--stu-border);
    }

    .stu-pagination-summary {
        font-size: 13px;
        color: var(--stu-text-muted);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1100px) {
        .stu-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .stu-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .stu-filter-field--search {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .students {
            padding: 16px;
        }

        .stu-stats,
        .stu-filter-form {
            grid-template-columns: 1fr;
        }

        .stu-filter-actions .stu-btn,
        .stu-header .stu-btn {
            flex: 1;
            width: 100%;
        }
    }
</style>


@section('content')
    @php
        use Illuminate\Support\Facades\Storage;

        // Works whether a value is a backed enum, a pure enum or a plain string.
        $enumValue = fn($value) => match (true) {
            $value instanceof \BackedEnum => (string) $value->value,
            $value instanceof \UnitEnum => $value->name,
            default => (string) $value,
        };

        $enumLabel = fn($value) => is_object($value) && method_exists($value, 'label')
            ? $value->label()
            : ucfirst(str_replace('_', ' ', $enumValue($value)));

        $yearLabel = fn($year) => $year ? $year->year_name ?? ($year->name ?? 'Academic Year #' . $year->id) : null;

        // One query for all four cards. LOWER() makes it work whether values are stored
        // as "male"/"Male" or "active"/"Active". Pass $stats from the controller to override.
        $stats ??= (function () {
            $row = \App\Models\Student::query()
                ->selectRaw(
                    "
                    COUNT(*) AS total,
                    SUM(CASE WHEN LOWER(status) = 'active' THEN 1 ELSE 0 END) AS active,
                    SUM(CASE WHEN LOWER(gender) = 'male'   THEN 1 ELSE 0 END) AS male,
                    SUM(CASE WHEN LOWER(gender) = 'female' THEN 1 ELSE 0 END) AS female
                ",
                )
                ->toBase()
                ->first();

            return [
                'total' => (int) ($row->total ?? 0),
                'active' => (int) ($row->active ?? 0),
                'male' => (int) ($row->male ?? 0),
                'female' => (int) ($row->female ?? 0),
            ];
        })();

        $statCards = [
            ['key' => 'total', 'label' => 'Total Students', 'icon' => 'fa-users', 'value' => $stats['total']],
            ['key' => 'active', 'label' => 'Active Students', 'icon' => 'fa-user-check', 'value' => $stats['active']],
            ['key' => 'male', 'label' => 'Male Students', 'icon' => 'fa-mars', 'value' => $stats['male']],
            ['key' => 'female', 'label' => 'Female Students', 'icon' => 'fa-venus', 'value' => $stats['female']],
        ];

        $hasFilters = collect(request()->only(['search', 'academic_year_id', 'school_class_id', 'status']))
            ->filter(fn($value) => filled($value))
            ->isNotEmpty();
    @endphp

    <main class="students">
        <div class="stu-container">

            {{-- Page header --}}
            <header class="stu-header">
                <div>
                    <h1>Students</h1>
                    <p>Manage student records, academic placement and status.</p>
                </div>

                <a href="{{ route('admin.students.create') }}" class="stu-btn stu-btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add Student
                </a>
            </header>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="stu-alert stu-alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="stu-alert stu-alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistics --}}
            <section class="stu-stats" aria-label="Student statistics">
                @foreach ($statCards as $card)
                    <div class="stu-card stu-stat">
                        <div>
                            <p class="stu-stat-label">{{ $card['label'] }}</p>
                            <p class="stu-stat-value">{{ number_format($card['value']) }}</p>
                        </div>

                        <span class="stu-stat-icon stu-stat-icon--{{ $card['key'] }}" aria-hidden="true">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </span>
                    </div>
                @endforeach
            </section>

            {{-- Students table --}}
            <section class="stu-card stu-table-card">

                {{-- Filters --}}
                <div class="stu-filters">
                    <form action="{{ route('admin.students.index') }}" method="GET" class="stu-filter-form"
                        aria-label="Filter students">

                        <div class="stu-filter-field stu-filter-field--search">
                            <label for="filter_search">Search</label>
                            <input id="filter_search" type="search" name="search" class="stu-control"
                                value="{{ request('search') }}" placeholder="Name, email, student or admission no.">
                        </div>

                        <div class="stu-filter-field">
                            <label for="filter_academic_year">Academic Year</label>
                            <select id="filter_academic_year" name="academic_year_id" class="stu-control">
                                <option value="">All academic years</option>
                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                        {{ $yearLabel($academicYear) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="stu-filter-field">
                            <label for="filter_class">Class</label>
                            <select id="filter_class" name="school_class_id" class="stu-control">
                                <option value="">All classes</option>
                                @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}"
                                        data-academic-year="{{ $schoolClass->academic_year_id }}"
                                        @selected((string) request('school_class_id') === (string) $schoolClass->id)>
                                        {{ $schoolClass->class_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="stu-filter-field">
                            <label for="filter_status">Status</label>
                            <select id="filter_status" name="status" class="stu-control">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $enumValue($status) }}" @selected((string) request('status') === $enumValue($status))>
                                        {{ $enumLabel($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="stu-filter-actions">
                            <button type="submit" class="stu-btn stu-btn-primary">
                                <i class="fa-solid fa-filter" aria-hidden="true"></i>
                                Apply
                            </button>

                            @if ($hasFilters)
                                <a href="{{ route('admin.students.index') }}" class="stu-btn stu-btn-secondary">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="stu-table-header">
                    <h2>Student Records</h2>
                    <span class="stu-count">
                        {{ number_format($students->total()) }} {{ Str::plural('student', $students->total()) }}
                        @if ($hasFilters)
                            found
                        @endif
                    </span>
                </div>

                <div class="stu-table-wrap">
                    <table class="stu-table">
                        <thead>
                            <tr>
                                <th scope="col">Student</th>
                                <th scope="col">Student No.</th>
                                <th scope="col">Admission No.</th>
                                <th scope="col">Class</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Academic Year</th>
                                <th scope="col">Status</th>
                                <th scope="col"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($students as $student)
                                @php
                                    $fullName =
                                        trim("{$student->first_name} {$student->last_name}") ?: 'Unnamed student';

                                    $initials =
                                        strtoupper(
                                            mb_substr($student->first_name ?? '', 0, 1) .
                                                mb_substr($student->last_name ?? '', 0, 1),
                                        ) ?:
                                        '?';

                                    $photoUrl = $student->photo ? Storage::disk('public')->url($student->photo) : null;

                                    $statusKey = strtolower($enumValue($student->status));

                                    $badgeModifier = match ($statusKey) {
                                        'active' => 'active',
                                        'inactive' => 'inactive',
                                        'suspended' => 'suspended',
                                        default => 'other',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <div class="stu-student">
                                            <span class="stu-avatar">
                                                @if ($photoUrl)
                                                    <img src="{{ $photoUrl }}" alt="" loading="lazy">
                                                @else
                                                    <span aria-hidden="true">{{ $initials }}</span>
                                                @endif
                                            </span>

                                            <div>
                                                <div class="stu-student-name">{{ $fullName }}</div>
                                                <div class="stu-student-email">{{ $student->email ?: 'No email provided' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="stu-mono">{{ $student->student_no ?: '—' }}</td>

                                    <td>
                                        @if ($student->admission)
                                            <span class="stu-mono">{{ $student->admission->admission_number }}</span>
                                        @else
                                            <span class="stu-muted">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($student->schoolClass)
                                            {{ $student->schoolClass->class_name }}
                                        @else
                                            <span class="stu-muted">Not assigned</span>
                                        @endif
                                    </td>

                                    <td>{{ filled($student->gender) ? $enumLabel($student->gender) : '—' }}</td>

                                    <td>{{ $yearLabel($student->academicYear) ?? '—' }}</td>

                                    <td>
                                        <span class="stu-badge stu-badge--{{ $badgeModifier }}">
                                            {{ $enumLabel($student->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="stu-actions">
                                            <a href="{{ route('admin.students.show', $student) }}" class="stu-action"
                                                title="View student" aria-label="View {{ $fullName }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            </a>

                                            <a href="{{ route('admin.students.edit', $student) }}" class="stu-action"
                                                title="Edit student" aria-label="Edit {{ $fullName }}">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>

                                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST"
                                                class="stu-inline-form"
                                                onsubmit="return confirm('Delete {{ e(addslashes($fullName)) }}? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="stu-action stu-action--danger"
                                                    title="Delete student" aria-label="Delete {{ $fullName }}">
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="stu-empty">
                                            <i class="fa-solid fa-user-graduate" aria-hidden="true"></i>
                                            @if ($hasFilters)
                                                <h3>No students match your filters</h3>
                                                <p>Try adjusting or resetting the filters above.</p>
                                            @else
                                                <h3>No students yet</h3>
                                                <p>Add the first student to get started.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($students->total() > 0)
                    <div class="stu-pagination">
                        <span class="stu-pagination-summary">
                            Showing {{ number_format($students->firstItem()) }}–{{ number_format($students->lastItem()) }}
                            of {{ number_format($students->total()) }}
                        </span>

                        @if ($students->hasPages())
                            {{ $students->withQueryString()->links() }}
                        @endif
                    </div>
                @endif
            </section>

        </div>
    </main>

    <script>
        (function() {
            const yearSelect = document.getElementById('filter_academic_year');
            const classSelect = document.getElementById('filter_class');

            if (!yearSelect || !classSelect) return;

            const placeholder = classSelect.querySelector('option[value=""]');

            // Keep a copy of every class option so the list can be rebuilt when the year changes.
            // (Hiding <option> elements is unreliable in Safari, so we rebuild instead.)
            const allClassOptions = Array.from(classSelect.querySelectorAll('option[data-academic-year]'))
                .map(option => option.cloneNode(true));

            function filterClasses() {
                const yearId = yearSelect.value;
                const selectedId = classSelect.value;

                // No year chosen: show every class.
                const matches = yearId ?
                    allClassOptions.filter(option => option.dataset.academicYear === yearId) :
                    allClassOptions;

                classSelect.innerHTML = '';
                placeholder.textContent = yearId && matches.length === 0 ?
                    'No classes in this academic year' :
                    'All classes';
                classSelect.appendChild(placeholder);

                matches.forEach(option => classSelect.appendChild(option.cloneNode(true)));

                classSelect.disabled = matches.length === 0;

                // Keep the chosen class only if it belongs to the selected year.
                classSelect.value = matches.some(option => option.value === selectedId) ? selectedId : '';
            }

            yearSelect.addEventListener('change', filterClasses);
            filterClasses();
        })();
    </script>
@endsection
