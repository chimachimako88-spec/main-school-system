<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', 'Admin Panel')
    </title>

    <!-- css link -->
    <link rel="stylesheet" href="{{ asset('layouts/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('layouts/portal-theme.css') }}">
    <!-- Font Awesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Material Icons (kept so other admin pages that still use them keep working) -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    @vite('resources/js/app.js')
    <!-- google font links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Flex:opsz,wght,XOPQ,XTRA,YOPQ,YTDE,YTFI,YTLC,YTUC@8..144,100..1000,96,468,79,-203,738,514,712&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <style>
        .flash {
            padding: 12px 16px;
            margin: 0 0 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .flash-success {
            background: #dcfce7;
            color: #166534;
        }

        .flash-error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Font Awesome icon sizing (replaces the old 24px SVG icons) */
        .navBar li>i,
        .header .searchAdmin>i,
        .header .profile a>i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            font-size: 17px;

        }

        /* Notification bell and unread count */
        .header .profile .notify {
            position: relative;
        }

        .header .profile .notify a {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .header .profile .notify .notification-count {
            position: absolute;
            top: 0;
            right: 0;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ef4444;
            color: #fff;
            border: 2px solid #fff;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            z-index: 10;
        }

        .header .profile .notify .notification-count:empty {
            display: none;
        }
    </style>
</head>

@php
    $isReportCardPage = str_contains((string) (request()->route()?->getName() ?? ''), 'report-card');
    $themePreference = $isReportCardPage ? 'light' : auth()->user()?->theme_preference ?? 'light';
@endphp

<body class="{{ $themePreference === 'dark' ? 'dark' : '' }}" data-portal-theme="{{ $themePreference }}"
    data-realtime="enabled" data-academic-year-create="{{ request()->routeIs('*.create') ? 'enabled' : 'disabled' }}">

    <div class="container">
        <!-- navigation bar -->
        <div class="navBar" id="navBar">
            <div class="logo">
                BANG HS
            </div>
            <h5>ADMIN</h5>
            <a href="{{ route('admin.dashboard') }}">
                <li><i class="fa-solid fa-gauge-high"></i>Dashboard</li>
            </a>
            <h5>Pradom</h5>
            <a href="{{ route('admin.academic-years.index') }}">
                <li><i class="fa-solid fa-calendar-plus"></i>Academic Year</li>
            </a>
            <a href="{{ route('admin.classes.index') }}">
                <li><i class="fa-solid fa-chalkboard"></i>Classes</li>
            </a>
            <a href="{{ route('admin.admissions.index') }}">
                <li><i class="fa-solid fa-file-pen"></i>Admission</li>
            </a>
            <a href="{{ route('admin.studentEnrollment.index') }}">
                <li><i class="fa-solid fa-user-plus"></i>Enrollment</li>
            </a>
            <h5>MAIN</h5>
            <a href="{{ route('admin.users.index') }}">
                <li><i class="fa-solid fa-users"></i>All users</li>
            </a>
            <a href="{{ route('admin.role-permissions.index') }}">
                <li><i class="fa-solid fa-user-shield"></i>Role permissions</li>
            </a>
            {{-- <a href="">
                <li><i class="fa-solid fa-user-shield"></i>Admins</li>
            </a> --}}
            <a href="{{ route('admin.accountants.index') }}">
                <li><i class="fa-solid fa-calculator"></i>Accountants</li>
            </a>
            <a href="{{ route('admin.staff.index') }}">
                <li><i class="fa-solid fa-user-tie"></i>Staff</li>
            </a>
            <a href="{{ route('admin.teachers.index') }}">
                <li><i class="fa-solid fa-chalkboard-user"></i>Teachers</li>
            </a>
            <a href="{{ route('admin.parents.index') }}">
                <li><i class="fa-solid fa-people-roof"></i>Parents</li>
            </a>
            <h5>ACADEMIC</h5>

            <a href="{{ route('admin.students.index') }}">
                <li><i class="fa-solid fa-user-graduate"></i>Students</li>
            </a>
            <a href="{{ route('admin.attendances.index') }}">
                <li><i class="fa-solid fa-clipboard-user"></i>Student Attendance</li>
            </a>

            {{-- Staff Attendance: add back when its route exists --}}
            <a href="{{ route('admin.attendanceReport.index') }}">
                <li><i class="fa-solid fa-chart-line"></i>Attendance Report</li>
            </a>
            <a href="{{ route('admin.assignments.index') }}">
                <li><i class="fa-solid fa-book-open"></i>Assignment</li>
            </a>
            <a href="{{ route('admin.announcements.index') }}">
                <li><i class="fa-solid fa-bullhorn"></i>Announcement</li>
            </a>

            <a href="{{ route('admin.subjects.index') }}">
                <li><i class="fa-solid fa-book"></i>Subjects</li>
            </a>

            <a href="{{ route('admin.timetables.index') }}">
                <li><i class="fa-solid fa-table"></i>Timetable</li>
            </a>
            <a href="{{ route('admin.exams.index') }}">
                <li><i class="fa-solid fa-file-pen"></i>Exams</li>
            </a>
            {{-- Exam Session: add back when its route exists --}}
            <a href="{{ route('admin.subject-results.index') }}">
                <li><i class="fa-solid fa-square-poll-vertical"></i>Subject Result</li>
            </a>
            <a href="{{ route('admin.report-cards.index') }}">
                <li><i class="fa-solid fa-file-lines"></i>Report Card</li>
            </a>
            <a href="{{ route('admin.events.index') }}">
                <li><i class="fa-solid fa-calendar-days"></i>Events</li>
            </a>
            <h5>Finance</h5>
            <a href="{{ route('admin.expenses.index') }}">
                <li><i class="fa-solid fa-wallet"></i>Expenses</li>
            </a>
            <a href="{{ route('admin.expense-categories.index') }}">
                <li><i class="fa-solid fa-layer-group"></i>Expense-categories</li>
            </a>
            <a href="{{ route('admin.expense-structures.index') }}">
                <li><i class="fa-solid fa-sitemap"></i>Expense-Structures</li>
            </a>

            <a href="{{ route('admin.fees.index') }}">
                <li><i class="fa-solid fa-coins"></i>Fees</li>
            </a>
            <a href="{{ route('admin.fee-categories.index') }}">
                <li><i class="fa-solid fa-tags"></i>Fee Categories</li>
            </a>
            <a href="{{ route('admin.fee-structures.index') }}">
                <li><i class="fa-solid fa-table-list"></i>Fee Structures</li>
            </a>

            <a href="{{ route('admin.invoices.index') }}">
                <li><i class="fa-solid fa-file-invoice-dollar"></i>Invoice</li>
            </a>
            <a href="{{ route('admin.payments.create') }}">
                <li><i class="fa-solid fa-credit-card"></i>Payment</li>
            </a>
            <a href="{{ route('admin.transactions.index') }}">
                <li><i class="fa-solid fa-clock-rotate-left"></i>Transaction-history</li>
            </a>
            <h5>SYSTEM</h5>
            @php
                $pendingLeaveCount = \App\Models\LeaveRequest::query()
                    ->where('status', \App\Enums\LeaveStatus::Pending->value)
                    ->whereHas(
                        'user',
                        fn($users) => $users->whereIn('role', [
                            \App\Enums\UserRole::Accountant->value,
                            \App\Enums\UserRole::Staff->value,
                            \App\Enums\UserRole::Teacher->value,
                        ]),
                    )
                    ->count();
            @endphp
            <a href="{{ route('admin.leaves.index') }}">
                <li>
                    <i class="fa-solid fa-umbrella-beach"></i>Leave
                    @if ($pendingLeaveCount > 0)
                        <span class="leave-notification-count"
                            aria-label="{{ $pendingLeaveCount }} pending leave requests">
                            {{ $pendingLeaveCount > 99 ? '99+' : $pendingLeaveCount }}
                        </span>
                    @endif
                </li>
            </a>
            <a href="{{ route('admin.leave-history.index') }}">
                <li><i class="fa-solid fa-calendar-check"></i>Leave History</li>
            </a>
            {{-- Role: add back when its route exists --}}
            <a href="{{ route('admin.notifications.index') }}">
                <li><i class="fa-solid fa-bell"></i>Notifications</li>
            </a>

            <a href="{{ route('admin.settings.edit') }}">
                <li><i class="fa-solid fa-gear"></i>Setting</li>
            </a>
            <a href="{{ route('account.settings.edit') }}">
                <li><i class="fa-solid fa-circle-half-stroke"></i>Portal appearance</li>
            </a>
            <h5>Account</h5>
            <a href="{{ route('profile.show') }}">
                <li><i class="fa-solid fa-user"></i>My profile</li>
            </a>
            <a href="{{ route('account.password.edit') }}">
                <li><i class="fa-solid fa-lock"></i>Change password</li>
            </a>
            {{-- Overview: add back when its route exists --}}

            <!-- LOGOUT: submits the hidden POST form (with CSRF) -->
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <li><i class="fa-solid fa-right-from-bracket"></i>Log out</li>
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">
                @csrf
            </form>
        </div>

        <!-- header section -->
        <div class="header" id="header">
            <div class="search">
                <form action="{{ route('portal.search') }}" method="GET" role="search">
                    <div class="searchAdmin">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" id="topSearch" name="q" value="{{ request('q') }}"
                            placeholder="Search this portal..." aria-label="Search this portal" minlength="2"
                            maxlength="100" required>
                    </div>
                </form>
            </div>
            <div class="profile">
                <div class="message">
                    <a href="">
                        <i class="fa-solid fa-message"></i>
                    </a>
                </div>

                <div class="notify">
                    @include('partials.notify-bell', ['route' => 'admin.notify.index'])
                </div>
                <div class="image">
                    @include('components.profile-avatar')
                </div>
            </div>
        </div>
        <main class="main" id="main">
            {{-- Messages flashed by the controllers: success / status / error --}}
            @if (session('success') || session('status'))
                <div class="flash flash-success" role="status">{{ session('success') ?? session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="flash flash-error" role="alert">{{ session('error') }}</div>
            @endif
            @foreach (['user', 'admission', 'announcement'] as $errorKey)
                @error($errorKey)
                    <div class="flash flash-error" role="alert">{{ $message }}</div>
                @enderror
            @endforeach

            @if (!empty($activeAcademicYearMessage))
                <div class="flash flash-error" role="alert">{{ $activeAcademicYearMessage }}</div>
            @endif

            @php
                $currentAdminRoute = request()->route()?->getName() ?? '';
                $bulkDeleteResource =
                    str_starts_with($currentAdminRoute, 'admin.') && str_ends_with($currentAdminRoute, '.index')
                        ? substr($currentAdminRoute, 6, -6)
                        : '';
            @endphp
            @if (\App\Http\Controllers\AdminBulkDeleteController::supports($bulkDeleteResource))
                @include('admin.partials.bulk-delete', ['resource' => $bulkDeleteResource])
            @endif

            @yield('content')
        </main>
    </div>
    @include('components.index-view-toggle')

    <script>
        // Restore the saved dark-mode choice (safe if storage is blocked)
        try {
            if (localStorage.getItem('darkMode') === 'true') document.body.classList.add('dark');
        } catch (e) {}
    </script>
    <script src="{{ asset('js/school-ui.js') }}" defer></script>
    <script src="{{ asset('js/portal-theme.js') }}" defer></script>
</body>

</html>
