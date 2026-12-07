@extends('layouts.admin')

@section('title', 'Student Admissions')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .admissions {
        --adm-bg: #f5f7fb;
        --adm-surface: #ffffff;
        --adm-border: #e5e7eb;
        --adm-border-soft: #eef0f3;
        --adm-border-strong: #d1d5db;
        --adm-text: #111827;
        --adm-text-muted: #6b7280;
        --adm-text-faint: #9ca3af;
        --adm-primary: #2563eb;
        --adm-primary-hover: #1d4ed8;
        --adm-primary-ring: rgba(37, 99, 235, 0.15);
        --adm-radius: 10px;

        padding: 32px;
        min-height: 100vh;
        background: var(--adm-bg);
        color: var(--adm-text);
    }

    .admissions *,
    .admissions *::before,
    .admissions *::after {
        box-sizing: border-box;
    }

    .adm-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ---------- Header ---------- */
    .adm-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .adm-header h1 {
        margin: 0 0 6px;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .adm-header p {
        margin: 0;
        font-size: 14px;
        color: var(--adm-text-muted);
    }

    /* ---------- Buttons ---------- */
    .adm-btn {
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

    .adm-btn-primary {
        background: var(--adm-primary);
        color: #fff;
    }

    .adm-btn-primary:hover {
        background: var(--adm-primary-hover);
    }

    .adm-btn-secondary {
        background: var(--adm-surface);
        border-color: var(--adm-border-strong);
        color: #374151;
    }

    .adm-btn-secondary:hover {
        background: #f9fafb;
    }

    /* ---------- Alerts ---------- */
    .adm-alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
    }

    .adm-alert-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .adm-alert-error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .adm-alert ul {
        margin: 6px 0 0;
        padding-left: 20px;
    }

    /* ---------- Cards ---------- */
    .adm-card {
        background: var(--adm-surface);
        border: 1px solid var(--adm-border);
        border-radius: var(--adm-radius);
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    /* ---------- Stats ---------- */
    .adm-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .adm-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px;
    }

    .adm-stat-label {
        margin: 0;
        font-size: 13px;
        font-weight: 500;
        color: var(--adm-text-muted);
    }

    .adm-stat-value {
        margin: 6px 0 0;
        font-size: 26px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .adm-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 10px;
        font-size: 19px;
    }

    .adm-stat-icon--total {
        background: #eff6ff;
        color: #2563eb;
    }

    .adm-stat-icon--approved {
        background: #f0fdf4;
        color: #16a34a;
    }

    .adm-stat-icon--pending {
        background: #fffbeb;
        color: #d97706;
    }

    .adm-stat-icon--rejected {
        background: #fef2f2;
        color: #dc2626;
    }

    /* ---------- Filters ---------- */
    .adm-filters {
        margin-bottom: 20px;
        padding: 18px 20px;
    }

    .adm-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 2fr) repeat(3, minmax(0, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .adm-filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .adm-filter-field label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .adm-control {
        width: 100%;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid var(--adm-border-strong);
        border-radius: 7px;
        background: var(--adm-surface);
        color: var(--adm-text);
        font: inherit;
        font-size: 14px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .adm-control:focus {
        outline: none;
        border-color: var(--adm-primary);
        box-shadow: 0 0 0 3px var(--adm-primary-ring);
    }

    .adm-control:disabled {
        background: #f9fafb;
        color: var(--adm-text-faint);
        cursor: not-allowed;
    }

    .adm-filter-actions {
        display: flex;
        gap: 8px;
    }

    /* ---------- Table ---------- */
    .adm-table-card {
        overflow: hidden;
    }

    .adm-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--adm-border);
    }

    .adm-table-header h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    .adm-count {
        font-size: 13px;
        color: var(--adm-text-muted);
    }

    .adm-table-wrap {
        overflow-x: auto;
    }

    .adm-table {
        width: 100%;
        min-width: 960px;
        border-collapse: collapse;
    }

    .adm-table th,
    .adm-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--adm-border-soft);
        text-align: left;
        font-size: 13px;
        vertical-align: middle;
    }

    .adm-table th {
        background: #f9fafb;
        color: var(--adm-text-muted);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .adm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .adm-table tbody tr:hover td {
        background: #fafbfc;
    }

    .adm-number {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .adm-muted {
        color: var(--adm-text-faint);
    }

    .adm-student {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .adm-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 700;
    }

    .adm-student-name {
        font-weight: 600;
        white-space: nowrap;
    }

    .adm-student-email {
        margin-top: 2px;
        font-size: 12px;
        color: var(--adm-text-faint);
    }

    /* ---------- Badges ---------- */
    .adm-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .adm-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .adm-badge--approved {
        background: #dcfce7;
        color: #15803d;
    }

    .adm-badge--pending {
        background: #fef3c7;
        color: #b45309;
    }

    .adm-badge--rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .adm-badge--other {
        background: #f3f4f6;
        color: #374151;
    }

    .adm-status-note {
        display: block;
        margin-top: 5px;
        font-size: 11px;
        color: #64748b;
    }

    /* ---------- Row actions ---------- */
    .adm-actions {
        display: flex;
        gap: 6px;
    }

    .adm-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid var(--adm-border);
        border-radius: 6px;
        background: var(--adm-surface);
        color: #374151;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .adm-action:hover {
        background: #f3f4f6;
    }

    .adm-action--primary:hover {
        color: var(--adm-primary);
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .adm-action--danger:hover {
        color: #dc2626;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .admissions .sr-only {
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

    .adm-inline-form {
        display: inline-flex;
        margin: 0;
    }

    /* ---------- Empty state ---------- */
    .adm-empty {
        padding: 56px 20px;
        text-align: center;
    }

    .adm-empty i {
        font-size: 28px;
        color: var(--adm-border-strong);
    }

    .adm-empty h3 {
        margin: 12px 0 4px;
        font-size: 15px;
        color: var(--adm-text);
    }

    .adm-empty p {
        margin: 0;
        font-size: 13px;
        color: var(--adm-text-muted);
    }

    .adm-pagination {
        padding: 16px 20px;
        border-top: 1px solid var(--adm-border);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1100px) {
        .adm-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .adm-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .adm-filter-field--search {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .admissions {
            padding: 16px;
        }

        .adm-stats,
        .adm-filter-form {
            grid-template-columns: 1fr;
        }

        .adm-filter-actions .adm-btn {
            flex: 1;
        }

        .adm-header .adm-btn {
            width: 100%;
        }
    }
</style>

@section('content')
    @php
        use App\Enums\AdmissionStatus;
        use App\Models\Admission;

        // Prefer passing $stats from the controller; this is a fallback (one grouped query).
        $stats ??= (function () {
            $counts = Admission::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'total' => $counts->sum(),
                'approved' => $counts[AdmissionStatus::Approved->value] ?? 0,
                'pending' => $counts[AdmissionStatus::Pending->value] ?? 0,
                'rejected' => $counts[AdmissionStatus::Rejected->value] ?? 0,
            ];
        })();

        $statCards = [
            ['key' => 'total', 'label' => 'Total Admissions', 'icon' => 'fa-users'],
            ['key' => 'approved', 'label' => 'Approved', 'icon' => 'fa-circle-check'],
            ['key' => 'pending', 'label' => 'Pending', 'icon' => 'fa-clock'],
            ['key' => 'rejected', 'label' => 'Rejected', 'icon' => 'fa-circle-xmark'],
        ];

        $hasFilters = collect($filters ?? [])
            ->filter(fn($value) => filled($value))
            ->isNotEmpty();
    @endphp

    <main class="admissions">
        <div class="adm-container">

            {{-- Page header --}}
            <header class="adm-header">
                <div>
                    <h1>Student Admissions</h1>
                    <p>Manage admission applications and track admitted students.</p>
                </div>

                <a href="{{ route('admin.admissions.create') }}" class="adm-btn adm-btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    New Admission
                </a>
            </header>

            {{-- Flash & validation messages --}}
            @if (session('status'))
                <div class="adm-alert adm-alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="adm-alert adm-alert-error" role="alert">
                    <strong>Something went wrong:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistics --}}
            <section class="adm-stats" aria-label="Admission statistics">
                @foreach ($statCards as $card)
                    <div class="adm-card adm-stat">
                        <div>
                            <p class="adm-stat-label">{{ $card['label'] }}</p>
                            <p class="adm-stat-value">{{ number_format($stats[$card['key']] ?? 0) }}</p>
                        </div>

                        <span class="adm-stat-icon adm-stat-icon--{{ $card['key'] }}" aria-hidden="true">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </span>
                    </div>
                @endforeach
            </section>

            {{-- Filters --}}
            <section class="adm-card adm-filters" aria-label="Filter admissions">
                <form action="{{ route('admin.admissions.index') }}" method="GET" class="adm-filter-form">

                    <div class="adm-filter-field adm-filter-field--search">
                        <label for="filter_search">Search</label>
                        <input id="filter_search" type="search" name="search" class="adm-control"
                            value="{{ $filters['search'] ?? '' }}" placeholder="Admission no., name or email">
                    </div>

                    <div class="adm-filter-field">
                        <label for="filter_academic_year">Academic Year</label>
                        <select id="filter_academic_year" name="academic_year_id" class="adm-control">
                            <option value="">All academic years</option>
                            @foreach ($academicYears as $year)
                                <option value="{{ $year->id }}" @selected((string) ($filters['academic_year_id'] ?? '') === (string) $year->id)>
                                    {{ $year->name ?? $year->start_date?->format('Y') . '/' . $year->end_date?->format('Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-filter-field">
                        <label for="filter_class">Class</label>
                        <select id="filter_class" name="school_class_id" class="adm-control">
                            <option value="">All classes</option>
                            @foreach ($schoolClasses as $schoolClass)
                                <option value="{{ $schoolClass->id }}"
                                    data-academic-year="{{ $schoolClass->academic_year_id }}" @selected((string) ($filters['school_class_id'] ?? '') === (string) $schoolClass->id)>
                                    {{ $schoolClass->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-filter-field">
                        <label for="filter_status">Status</label>
                        <select id="filter_status" name="status" class="adm-control">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-filter-actions">
                        <button type="submit" class="adm-btn adm-btn-primary">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Apply
                        </button>

                        @if ($hasFilters)
                            <a href="{{ route('admin.admissions.index') }}" class="adm-btn adm-btn-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Admissions table --}}
            <section class="adm-card adm-table-card">
                <div class="adm-table-header">
                    <h2>Admission Records</h2>
                    <span class="adm-count">
                        {{ number_format($admissions->total()) }} {{ Str::plural('record', $admissions->total()) }}
                        @if ($hasFilters)
                            found
                        @endif
                    </span>
                </div>

                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th scope="col">Admission No.</th>
                                <th scope="col">Student</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Class</th>
                                <th scope="col">Admission Date</th>
                                <th scope="col">Guardian</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($admissions as $admission)
                                @php
                                    $fullName = trim("{$admission->first_name} {$admission->last_name}");

                                    $initials =
                                        strtoupper(
                                            mb_substr($admission->first_name ?? '', 0, 1) .
                                                mb_substr($admission->last_name ?? '', 0, 1),
                                        ) ?:
                                        '?';

                                    $status = $admission->status;
                                    $isPending = $status === AdmissionStatus::Pending;
                                    $isApproved = $status === AdmissionStatus::Approved;
                                    $hasEnrollment = (bool) $admission->latestEnrollment;

                                    $badgeModifier = match ($status) {
                                        AdmissionStatus::Approved => 'approved',
                                        AdmissionStatus::Pending => 'pending',
                                        AdmissionStatus::Rejected => 'rejected',
                                        default => 'other',
                                    };
                                @endphp

                                <tr>
                                    <td class="adm-number">{{ $admission->admission_number }}</td>

                                    <td>
                                        <div class="adm-student">
                                            <span class="adm-avatar" aria-hidden="true">{{ $initials }}</span>
                                            <div>
                                                <div class="adm-student-name">{{ $fullName }}</div>
                                                <div class="adm-student-email">
                                                    {{ $admission->email ?: 'No email provided' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $admission->gender ?: '—' }}</td>

                                    <td>
                                        @if ($admission->schoolClass)
                                            {{ $admission->schoolClass->class_name }}{{ $admission->section ? ' – ' . $admission->section : '' }}
                                        @else
                                            <span class="adm-muted">Not assigned</span>
                                        @endif
                                    </td>

                                    <td>{{ $admission->admission_date?->format('d M Y') ?? '—' }}</td>

                                    <td>{{ $admission->parent_name ?: '—' }}</td>

                                    <td>
                                        <span class="adm-badge adm-badge--{{ $badgeModifier }}">
                                            {{ $status->label() }}
                                        </span>
                                        @if ($isPending && $hasEnrollment)
                                            <small class="adm-status-note">Enrollment awaiting approval</small>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="adm-actions">
                                            @if ($isPending)
                                                @if ($hasEnrollment)
                                                    <a href="{{ route('admin.studentEnrollment.index', ['admission_id' => $admission->id]) }}"
                                                        class="adm-action adm-action--primary" title="Review enrollment"
                                                        aria-label="Review enrollment for {{ $fullName }}">
                                                        <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.studentEnrollment.create', ['admission_id' => $admission->id]) }}"
                                                        class="adm-action adm-action--primary" title="Start enrollment"
                                                        aria-label="Start enrollment for {{ $fullName }}">
                                                        <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                                    </a>
                                                @endif
                                            @endif

                                            <a href="{{ route('admin.admissions.show', $admission) }}" class="adm-action"
                                                title="View admission"
                                                aria-label="View admission for {{ $fullName }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            </a>

                                            <a href="{{ route('admin.admissions.edit', $admission) }}" class="adm-action"
                                                title="Edit admission"
                                                aria-label="Edit admission for {{ $fullName }}">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>

                                            @if (!$isApproved && !$hasEnrollment)
                                                <form action="{{ route('admin.admissions.destroy', $admission) }}"
                                                    method="POST" class="adm-inline-form"
                                                    onsubmit="return confirm('Delete the admission for {{ e(addslashes($fullName)) }}? This cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="adm-action adm-action--danger"
                                                        title="Delete admission"
                                                        aria-label="Delete admission for {{ $fullName }}">
                                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="adm-empty">
                                            <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                                            @if ($hasFilters)
                                                <h3>No admissions match your filters</h3>
                                                <p>Try adjusting or resetting the filters above.</p>
                                            @else
                                                <h3>No admissions yet</h3>
                                                <p>Create the first admission to get started.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($admissions->hasPages())
                    <div class="adm-pagination">
                        {{ $admissions->withQueryString()->links() }}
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
