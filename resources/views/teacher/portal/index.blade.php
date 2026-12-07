@extends('layouts.teacher')

@section('title', $title ?? 'Teacher Portal')

@section('content')

    @php
        $pageTitle = $title ?? 'Teacher Portal';
        $pageActions = $actions ?? [];
        $classList = collect($classes ?? []);
        $tableColumns = $columns ?? [];
        $tableRecords = $records ?? collect();

        $isStudentPage = request()->routeIs('teacher.students.index');
        $search = trim((string) request('search'));

        // Only a class that belongs to this teacher can be active.
        $activeClass = $classList->firstWhere('id', (int) request('class_id'));
        $selectedClass = $activeClass?->id;

        $hasPagination = $tableRecords instanceof \Illuminate\Contracts\Pagination\Paginator;

        $classLabel = function ($schoolClass) {
            return $schoolClass->class_name . ($schoolClass->section ? ' - ' . $schoolClass->section : '');
        };

        $pageDescription = $isStudentPage
            ? 'Students enrolled in the classes assigned to you.'
            : 'Manage and view your assigned academic records from your teacher portal.';

        $toolbarDescription = $isStudentPage
            ? ($activeClass
                ? 'Showing students in ' . $classLabel($activeClass) . '.'
                : 'Showing students from all of your assigned classes.')
            : 'View and manage the records assigned to your teacher account.';
    @endphp

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .teacher-portal-page {
            width: 100%;
            padding: 28px 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .teacher-portal-page *,
        .teacher-portal-page *::before,
        .teacher-portal-page *::after {
            box-sizing: border-box;
        }

        .portal-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .portal-heading h1 {
            margin: 0;
            color: #111827;
            font-size: 25px;
            font-weight: 700;
        }

        .portal-heading p {
            margin: 7px 0 0;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        .heading-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .portal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s ease;
        }

        .portal-btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .portal-btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .portal-btn-light {
            background: #fff;
            border-color: #d1d5db;
            color: #374151;
        }

        .portal-btn-light:hover {
            background: #f9fafb;
            color: #111827;
        }

        .portal-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        .portal-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .portal-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .portal-alert-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .portal-card {
            width: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
        }

        .portal-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .toolbar-description h3 {
            margin: 0;
            color: #111827;
            font-size: 15px;
            font-weight: 700;
        }

        .toolbar-description p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .portal-filters {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .search-wrapper {
            position: relative;
            min-width: 260px;
            flex: 1;
        }

        .search-wrapper i {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 13px;
        }

        .search-wrapper input {
            width: 100%;
            height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #374151;
            font-size: 13px;
        }

        .search-wrapper input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        /* Class tabs: one pill per class assigned to the teacher */
        .class-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 20px;
            border-bottom: 1px solid #e5e7eb;
            background: #fcfcfd;
        }

        .class-tabs-label {
            margin-right: 4px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .class-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            background: #fff;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .class-tab:hover {
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .class-tab.active {
            border-color: #2563eb;
            background: #2563eb;
            color: #fff;
        }

        .class-tab-count {
            min-width: 20px;
            padding: 1px 6px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #4b5563;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
        }

        .class-tab.active .class-tab-count {
            background: rgba(255, 255, 255, .22);
            color: #fff;
        }

        .portal-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .portal-table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        .portal-table thead th {
            padding: 15px 18px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .35px;
            white-space: nowrap;
        }

        .portal-table tbody td {
            padding: 16px 18px;
            border-bottom: 1px solid #f0f1f3;
            color: #4b5563;
            font-size: 13px;
            vertical-align: middle;
        }

        .portal-table tbody tr:last-child td {
            border-bottom: none;
        }

        .portal-table tbody tr:hover td {
            background: #fafcff;
        }

        .portal-table tbody td:first-child {
            color: #111827;
            font-weight: 600;
        }

        .record-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 33px;
            padding: 7px 11px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s ease;
        }

        .record-action:hover {
            background: #dbeafe;
            color: #1e40af;
            border-color: #93c5fd;
        }

        .empty-state {
            padding: 65px 20px !important;
            text-align: center !important;
        }

        .empty-state-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            font-size: 23px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 15px;
        }

        .empty-state p {
            margin: 0;
            color: #9ca3af;
            font-size: 12px;
            font-weight: 400;
        }

        .portal-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 17px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 12px;
        }

        .portal-pagination nav {
            margin-left: auto;
        }

        .portal-pagination nav a,
        .portal-pagination nav span {
            text-decoration: none;
        }

        @media (max-width: 900px) {
            .teacher-portal-page {
                padding: 22px 18px;
            }
        }

        @media (max-width: 650px) {
            .teacher-portal-page {
                padding: 18px 12px;
            }

            .portal-heading {
                align-items: flex-start;
            }

            .portal-heading h1 {
                font-size: 21px;
            }

            .heading-actions {
                width: 100%;
            }

            .heading-actions .portal-btn {
                flex: 1;
            }

            .portal-toolbar {
                align-items: stretch;
            }

            .portal-filters {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .search-wrapper {
                width: 100%;
                min-width: 0;
            }

            .portal-filters .portal-btn {
                width: 100%;
            }

            .class-tabs {
                padding: 12px;
            }

            .portal-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .portal-pagination nav {
                margin-left: 0;
                max-width: 100%;
                overflow-x: auto;
            }
        }
    </style>

    <main class="teacher-portal-page">

        {{-- PAGE HEADER --}}
        <div class="portal-heading">
            <div>
                <h1>{{ $pageTitle }}</h1>
                <p>{{ $pageDescription }}</p>
            </div>

            <div class="heading-actions">
                @foreach ($pageActions as $action)
                    @if (!empty($action['url']))
                        <a href="{{ $action['url'] }}" class="portal-btn portal-btn-primary">
                            <i class="fa-solid {{ $action['icon'] ?? 'fa-plus' }}"></i>
                            {{ $action['label'] ?? 'Create New' }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="portal-alert portal-alert-success" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="portal-alert portal-alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="portal-alert portal-alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- TEACHER HAS NO CLASSES YET --}}
        @if ($isStudentPage && $classList->isEmpty())
            <div class="portal-alert portal-alert-info" role="status">
                <i class="fa-solid fa-circle-info"></i>
                <span>You have not been assigned to any class yet, so there are no students to display.</span>
            </div>
        @endif

        {{-- RECORDS CARD --}}
        <section class="portal-card">

            <div class="portal-toolbar">
                <div class="toolbar-description">
                    <h3>{{ $pageTitle }}</h3>
                    <p>{{ $toolbarDescription }}</p>
                </div>

                {{-- SEARCH (keeps the selected class) --}}
                @if ($isStudentPage)
                    <form action="{{ url()->current() }}" method="GET" class="portal-filters">

                        @if ($selectedClass)
                            <input type="hidden" name="class_id" value="{{ $selectedClass }}">
                        @endif

                        <div class="search-wrapper">
                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="search" name="search" value="{{ $search }}"
                                placeholder="Search student name, number or email..." aria-label="Search students">
                        </div>

                        <button type="submit" class="portal-btn portal-btn-primary">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Search
                        </button>

                        <a href="{{ url()->current() }}" class="portal-btn portal-btn-light">
                            <i class="fa-solid fa-rotate-left"></i>
                            Reset
                        </a>

                    </form>
                @endif
            </div>

            {{-- CLASS TABS: only the classes assigned to this teacher --}}
            @if ($isStudentPage && $classList->isNotEmpty())
                <nav class="class-tabs" aria-label="Filter students by class">
                    <span class="class-tabs-label">Your classes</span>

                    <a href="{{ url()->current() . ($search !== '' ? '?' . http_build_query(['search' => $search]) : '') }}"
                        class="class-tab {{ $selectedClass ? '' : 'active' }}">
                        All Classes
                    </a>

                    @foreach ($classList as $schoolClass)
                        <a href="{{ url()->current() . '?' . http_build_query(array_filter(['class_id' => $schoolClass->id, 'search' => $search])) }}"
                            class="class-tab {{ (int) $selectedClass === (int) $schoolClass->id ? 'active' : '' }}">
                            {{ $classLabel($schoolClass) }}

                            @if (isset($schoolClass->students_count))
                                <span class="class-tab-count">{{ $schoolClass->students_count }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            @endif

            {{-- DYNAMIC TABLE --}}
            <div class="portal-table-wrapper">
                <table class="portal-table">

                    <thead>
                        <tr>
                            @foreach ($tableColumns as $column)
                                <th>{{ $column }}</th>
                            @endforeach

                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tableRecords as $row)
                            <tr>
                                @foreach ($row['cells'] ?? [] as $cell)
                                    <td>{{ filled($cell) ? $cell : '—' }}</td>
                                @endforeach

                                <td>
                                    @if (!empty($row['url']))
                                        <a href="{{ $row['url'] }}" class="record-action">
                                            <i class="fa-solid fa-eye"></i>
                                            View Details
                                        </a>
                                    @else
                                        <span style="color:#9ca3af;">No action available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($tableColumns) + 1 }}" class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fa-solid fa-folder-open"></i>
                                    </div>

                                    <h3>No Records Found</h3>

                                    <p>
                                        @if ($isStudentPage && $classList->isEmpty())
                                            You have no assigned classes, so there are no students to show.
                                        @elseif ($isStudentPage && $search !== '')
                                            No students match your search
                                            @if ($activeClass)
                                                in {{ $classLabel($activeClass) }}
                                            @endif
                                            . Try another search term.
                                        @elseif ($isStudentPage && $activeClass)
                                            There are no students in {{ $classLabel($activeClass) }} yet.
                                        @elseif ($isStudentPage)
                                            There are no students in your assigned classes yet.
                                        @else
                                            There are currently no records available for this section.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($hasPagination && ($tableRecords->count() > 0 || $tableRecords->hasPages()))
                <div class="portal-pagination">

                    <div class="pagination-info">
                        @if ($tableRecords instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                            Showing
                            <strong>{{ $tableRecords->firstItem() ?? 0 }}</strong>
                            to
                            <strong>{{ $tableRecords->lastItem() ?? 0 }}</strong>
                            of
                            <strong>{{ $tableRecords->total() }}</strong>
                            records
                        @else
                            Showing
                            <strong>{{ $tableRecords->firstItem() ?? 0 }}</strong>
                            to
                            <strong>{{ $tableRecords->lastItem() ?? 0 }}</strong>
                        @endif
                    </div>

                    {{ $tableRecords->withQueryString()->links() }}

                </div>
            @endif

        </section>

    </main>

@endsection
