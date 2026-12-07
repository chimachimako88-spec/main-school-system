<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', 'Teacher Portal')
    </title>

    <!-- css link -->
    <link rel="stylesheet" href="{{ asset('layouts/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('layouts/portal-theme.css') }}">
    @vite('resources/js/app.js')
    <!-- material guide link -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- google font links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,
wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Flex:opsz,wght,XOPQ,XTRA,YOPQ,YTDE,YTFI,YTLC,YTUC@8..144,100..1000,96,468,
79,-203,738,514,712&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
</head>

@php
    $isReportCardPage = str_contains((string) (request()->route()?->getName() ?? ''), 'report-card');
    $themePreference = $isReportCardPage ? 'light' : (auth()->user()?->theme_preference ?? 'light');
@endphp
<body class="{{ $themePreference === 'dark' ? 'dark' : '' }}"
    data-portal-theme="{{ $themePreference }}" data-realtime="enabled"
    data-academic-year-create="{{ request()->routeIs('*.create') ? 'enabled' : 'disabled' }}">

    <div class="container">
        <!-- nivagion bar -->
        <div class="navBar" id="navBar">
            <div class="logo">

            </div>
            <h5>Teacher</h5>
            @rolePermission('dashboard.view')
            <a href="{{ route('teacher.dashboard') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 32₀h16₀v-24₀H6₀₀v24₀Zm₀-48₀h16₀v-8₀H6₀₀v8₀ZM₂₀₀-₂₀₀h16₀v-8₀H₂₀₀v8₀Zm16₀-32₀Zm24₀-16₀Zm０
         ２４０ZM36０-２８０Z" />
                    </svg>Dashboard</li>
            </a>
            @endrolePermission

            <h5>MAIN</h5>
            @rolePermission('students.view')
            <a href="{{ route('teacher.students.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M40-160v-160q0-34 23.5-57t56.5-23h131q20 0 38 10t29 27q29 39 71.5 61t90.5 22q49 0 91.5-22t70.5-61q13-17 30.5-27t36.5-10h131q34 0 57 23t23 57v160H640v-91q-35 25-75.5 38T480-200q-43 0-84-13.5T320-252v92H40Zm440-160q-38 0-72-17.5T351-386q-17-25-42.5-39.5T253-440q22-37 93-58.5T480-520q63 0 134 21.5t93 58.5q-29 0-55 14.5T609-386q-22 32-56 49t-73 17ZM160-440q-50 0-85-35t-35-85q0-51 35-85.5t85-34.5q51 0 85.5 34.5T280-560q0 50-34.5 85T160-440Zm640 0q-50 0-85-35t-35-85q0-51 35-85.5t85-34.5q51 0 85.5 34.5T920-560q0 50-34.5 85T800-440ZM480-560q-50 0-85-35t-35-85q0-51 35-85.5t85-34.5q51 0 85.5 34.5T600-680q0 50-34.5 85T480-560Z" />
                    </svg>Students</li>
            </a>
            @endrolePermission
            <h5>ACADEMIC</h5>
            @rolePermission('attendance.view')
            <a href="{{ route('teacher.attendances.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M440-320h80v-166l64 63 57-57-161-160-160 160 57 56 63-63v167ZM160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm0-80h640v-480H160v480Zm0 0v-480 480Z" />
                    </svg>Attendance</li>
            </a>
            @endrolePermission
            @rolePermission('attendance.manage')
            <a href="{{ route('teacher.attendances.create') }}">
                <li><span class="material-icons" aria-hidden="true">playlist_add_check</span>Record Attendance</li>
            </a>

            @endrolePermission
            @rolePermission('assignments.view')
            <a href="{{ route('teacher.assignments.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0
         -960 960 960"
                        width="24px" fill="#1f1f1f">
                        <path d="M204-129q-30.94
          0-52.97-22.03Q129-173.06 129-204v-552q0-30.94 22.03-52.97Q173.06-831
           204-831h170q10.5-35.5 39.75-57.25T480-910q37 0 66.25 21.75T586-831h170q30.94
            0 52.97 22.03Q831-786.94 831-756v552q0 30.94-22.03 52.97Q786.94-129 756-129H204Zm0
            -75h552v-552H204v552Zm81-82h272v-75H285v75Zm0-157h390v-75H285v75Zm0-157h390v-75H285v75Zm216
            .5-192.5Q510-801 510-814t-8.5-21.5Q493-844 480-844t-21.5 8.5Q450-827 450-814t8.5 21.5Q467-784
             480-784t21.5-8.5ZM204-204v-552 552Z" />
                    </svg>Assignment</li>
            </a>
            @endrolePermission
            @rolePermission('assignments.manage')
            <a href="{{ route('teacher.assignments.create') }}">
                <li><span class="material-icons" aria-hidden="true">add_task</span>Create Assignment</li>
            </a>

            @endrolePermission
            @rolePermission('academic.view')
            <a href="{{ route('teacher.classes.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M373-253q-93-93-93-227t93-227q93-93 227-93t227 93q93 93 93 227t-93 227q-93 93-227 93t-227-93Zm-93 83q-106-28-173-114T40-480q0-110 67-196t173-114v84q-72 25-116 87t-44 139q0 77 44 139t116 87v84Zm320-310Zm170 170q70-70 70-170t-70-170q-70-70-170-70t-170 70q-70 70-70 170t70 170q70 70 170 70t170-70Z" />
                    </svg>Classes
                </li>
            </a>
            <a href="{{ route('teacher.subjects.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M240-400q0 52 21 98.5t60 81.5q-1-5-1-9v-9q0-32 12-60t35-51l113-111 113 111q23 23 35 51t12 60v9q0 4-1 9 39-35 60-81.5t21-98.5q0-50-18.5-94.5T648-574q-20 13-42 19.5t-45 6.5q-62 0-107.5-41T401-690q-39 33-69 68.5t-50.5 72Q261-513 250.5-475T240-400Zm240 52-57 56q-11 11-17 25t-6 29q0 32 23.5 55t56.5 23q33 0 56.5-23t23.5-55q0-16-6-29.5T537-292l-57-56Zm0-492v132q0 34 23.5 57t57.5 23q18 0 33.5-7.5T622-658l18-22q74 42 117 117t43 163q0 134-93 227T480-80q-134 0-227-93t-93-227q0-129 86.5-245T480-840Z" />
                    </svg>Subjects
                </li>
            </a>
            @endrolePermission
            @rolePermission('exams.view')
            <a href="{{ route('teacher.exams.index') }}">
                <li><i class="fa-solid fa-file-pen" aria-hidden="true"></i>Examination Schedule</li>
            </a>
            @endrolePermission
            <h5>REQUESTS</h5>
            @rolePermission('leaves.manage')
            <a href="{{ route('teacher.leaves.index') }}">
                <li>
                    <span class="material-icons" aria-hidden="true">event_available</span>Leave requests
                    @php
                        $leaveDecisionCount = auth()->user()->unreadNotifications()
                            ->whereIn('type', [
                                \App\Notifications\LeaveApprovedNotification::class,
                                \App\Notifications\LeaveRejectedNotification::class,
                            ])
                            ->count();
                    @endphp
                    @if ($leaveDecisionCount > 0)
                        <span class="leave-notification-count"
                            aria-label="{{ $leaveDecisionCount }} new leave decision{{ $leaveDecisionCount === 1 ? '' : 's' }}">
                            {{ $leaveDecisionCount > 99 ? '99+' : $leaveDecisionCount }}
                        </span>
                    @endif
                </li>
            </a>
            <a href="{{ route('teacher.leaves.create') }}">
                <li><span class="material-icons" aria-hidden="true">add_circle</span>New Leave Request</li>
            </a>
            <a href="{{ route('teacher.leave-history.index') }}">
                <li><span class="material-icons" aria-hidden="true">history</span>Leave history</li>
            </a>
            @endrolePermission
            <a href="">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M80-800v-80h800v80H80Zm0 720v-80h800v80H80Zm200-480v-120h400v120H280Zm0 280v-120h400v120H280Z" />
                    </svg>Timetable
                </li>
            </a>
            @rolePermission('results.view')
            <a href="{{ route('teacher.subject-results.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-480H200v480Zm133.5-124.5Q269-369 240-440q29-71 93.5-115.5T480-600q82 0 146.5 44.5T720-440q-29 71-93.5 115.5T480-280q-82 0-146.5-44.5Zm248.5-42q46-26.5 72-73.5-26-47-72-73.5T480-540q-56 0-102 26.5T306-440q26 47 72 73.5T480-340q56 0 102-26.5ZM480-440Zm42.5 42.5Q540-415 540-440t-17.5-42.5Q505-500 480-500t-42.5 17.5Q420-465 420-440t17.5 42.5Q455-380 480-380t42.5-17.5Z" />
                    </svg>Subject Result</li>
            </a>
            @endrolePermission
            @rolePermission('report-cards.view')
            <a href="{{ route('teacher.report-cards.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M280-280h80v-200h-80v200Zm320 0h80v-400h-80v400Zm-160 0h80v-120h-80v120Zm0-200h80v-80h-80v80ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm0-560v560-560Z" />
                    </svg>Report Card</li>
            </a>
            <a href="">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M440-320h80v-166l64 63 57-57-161-160-160 160 57 56 63-63v167ZM160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm0-80h640v-480H160v480Zm0 0v-480 480Z" />
                    </svg>Events</li>
            </a>
            <h5>SYSTEM</h5>
            <a href="">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M522.5-237.5Q540-255 540-280H420q0 25 17.5 42.5T480-220q25 0 42.5-17.5ZM280-320h400v-80h-40v-104q0-61-31.5-111.5T520-680v-20q0-17-11.5-28.5T480-740q-17 0-28.5 11.5T440-700v20q-57 14-88.5 64.5T320-504v104h-40v80Zm120-80v-120q0-33 23.5-56.5T480-600q33 0 56.5 23.5T560-520v120H400Zm80 320q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z" />
                    </svg>Notifications
                </li>
            </a>
            @endrolePermission
            @rolePermission('announcements.view')
            <a href="{{ route('announcements.feed') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M589.5-372.5Q602-385 602-402t-12.5-29.5Q577-444 560-444t-29.5 12.5Q518-419 518-402t12.5 29.5Q543-360 560-360t29.5-12.5ZM530-488h60q0-29 6-42.5t28-35.5q30-30 40-48.5t10-43.5q0-45-31.5-73.5T560-760q-41 0-71.5 23T446-676l54 22q9-25 24.5-37.5T560-704q24 0 39 13.5t15 36.5q0 14-8 26.5T578-596q-33 29-40.5 45.5T530-488ZM320-240q-33 0-56.5-23.5T240-320v-480q0-33 23.5-56.5T320-880h480q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H320Zm0-80h480v-480H320v480ZM160-80q-33 0-56.5-23.5T80-160v-560h80v560h560v80H160Zm160-720v480-480Z" />
                    </svg>Anouncement</li>
            </a>
            @endrolePermission
            <a href="{{ route('account.settings.edit') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="m370-80-16-128q-13-5-24.5-12T307-235l-119 50L78-375l103-78q-1-7-1-13.5v-27q0-6.5 1-13.5L78-585l110-190 119 50q11-8 23-15t24-12l16-128h220l16 128q13 5 24.5 12t22.5 15l119-50 110 190-103 78q1 7 1 13.5v27q0 6.5-2 13.5l103 78-110 190-118-50q-11 8-23 15t-24 12L590-80H370Zm70-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z" />
                    </svg>
                    Portal Settings</li>
            </a>
            <h5>Account</h5>
            <a href="{{ route('profile.show') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M367-527q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm296.5-343.5Q560-607 560-640t-23.5-56.5Q513-720 480-720t-56.5 23.5Q400-673 400-640t23.5 56.5Q447-560 480-560t56.5-23.5ZM480-640Zm0 400Z" />
                    </svg>
                    My profile</li>
            </a>
            <a href="{{ route('account.password.edit') }}">
                <li><span class="material-icons" aria-hidden="true">lock</span>Change password</li>
            </a>
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h280v80H200Zm440-160-55-58 102-102H360v-80h327L585-622l55-58 200 200-200 200Z" />
                    </svg>
                    Log out</li>
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none">
                @csrf
            </form>
        </div>

        <!-- header section -->
        <div class="header" id="header">
            <div class="search">
                @rolePermission('search.use')
                <form action="{{ route('portal.search') }}" method="GET" role="search">
                    <div class="searchAdmin">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                            width="24px" fill="#1f1f1f">
                            <path d="M784-120 532-372q-30 24-69 38t-83 14q-109
              0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14
               83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75
                0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z" />
                        </svg>
                        <input type="search" id="topSearch" name="q" value="{{ request('q') }}"
                            placeholder="Search this portal..." aria-label="Search this portal" minlength="2"
                            maxlength="100" required>
                    </div>

                </form>
                @endrolePermission
            </div>
            <div class="profile">
                <div class="message">
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                            width="24px" fill="#1f1f1f">
                            <path
                                d="M240-400h320v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM80-80v-720q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H240L80-80Zm126-240h594v-480H160v525l46-45Zm-46 0v-480 480Z" />
                        </svg>
                    </a>
                </div>
                @rolePermission('notifications.view')
                <div class="notify">
                    @include('partials.notify-bell', ['route' => 'teacher.notify.index'])
                </div>
                @endrolePermission
                <div class="image">
                    @include('components.profile-avatar')
                </div>
            </div>
        </div>
        <main class="main" id="main">
            @if (!empty($activeAcademicYearMessage))
                <div role="alert" style="margin: 16px; padding: 12px 16px; border: 1px solid #ef4444; border-radius: 8px; color: #991b1b;">
                    {{ $activeAcademicYearMessage }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @include('components.index-view-toggle')

    <script>
        /* ===============================
                       SETTINGS MENU
                    =============================== */

        const menuItems =
            document.querySelectorAll(".menu-item");

        const sections =
            document.querySelectorAll(".settings-section");


        menuItems.forEach(item => {

            item.addEventListener("click", function() {

                menuItems.forEach(btn => {
                    btn.classList.remove("active");
                });

                sections.forEach(section => {
                    section.classList.remove("active");
                });

                this.classList.add("active");

                const sectionId =
                    this.getAttribute("data-section");

                document
                    .getElementById(sectionId)
                    .classList.add("active");

            });

        });


        /* ===============================
           SUCCESS MESSAGE
        =============================== */

        function showSuccess(message) {

            const success =
                document.getElementById("successMessage");

            success.textContent = message;

            success.style.display = "block";

            setTimeout(() => {

                success.style.display = "none";

            }, 3000);

        }


        /* ===============================
           SCHOOL SETTINGS
        =============================== */

        function saveSchoolSettings() {

            const settings = {

                schoolName: document.getElementById("schoolName").value,

                schoolCode: document.getElementById("schoolCode").value,

                schoolEmail: document.getElementById("schoolEmail").value,

                schoolPhone: document.getElementById("schoolPhone").value,

                schoolAddress: document.getElementById("schoolAddress").value,

                academicYear: document.getElementById("academicYear").value,

                currency: document.getElementById("currency").value

            };

            localStorage.setItem(
                "schoolSettings",
                JSON.stringify(settings)
            );

            showSuccess("School information saved successfully.");

        }


        /* ===============================
           EMAIL SETTINGS
        =============================== */

        function saveEmailSettings() {

            const settings = {

                driver: document.getElementById("mailDriver").value,

                host: document.getElementById("smtpHost").value,

                port: document.getElementById("smtpPort").value,

                username: document.getElementById("emailUsername").value,

                encryption: document.getElementById("encryption").value

            };

            /*
             * Password is intentionally NOT saved
             * to localStorage.
             */

            localStorage.setItem(
                "emailSettings",
                JSON.stringify(settings)
            );

            showSuccess("Email settings saved successfully.");

        }


        /* ===============================
           TEST EMAIL
        =============================== */

        function testEmail() {

            alert(
                "Email test initiated. In a real system, the server will send a test email."
            );

        }


        /* ===============================
           PASSWORD VISIBILITY
        =============================== */

        function togglePassword(inputId, button) {

            const input =
                document.getElementById(inputId);

            if (input.type === "password") {

                input.type = "text";

                button.textContent = "Hide";

            } else {

                input.type = "password";

                button.textContent = "Show";

            }

        }


        /* ===============================
           CHANGE PASSWORD
        =============================== */

        function changePassword() {

            const current =
                document.getElementById("currentPassword").value;

            const newPassword =
                document.getElementById("newPassword").value;

            const confirm =
                document.getElementById("confirmPassword").value;


            if (!current || !newPassword || !confirm) {

                alert("Please complete all password fields.");

                return;

            }


            if (newPassword.length < 8) {

                alert(
                    "New password must contain at least 8 characters."
                );

                return;

            }


            if (newPassword !== confirm) {

                alert(
                    "New password and confirmation password do not match."
                );

                return;

            }


            /*
             * In a real application,
             * password change must be handled
             * securely on the backend.
             */

            alert(
                "Password update request submitted."
            );


            document.getElementById("currentPassword").value = "";
            document.getElementById("newPassword").value = "";
            document.getElementById("confirmPassword").value = "";

        }


        /* ===============================
           DARK MODE
        =============================== */

        const darkMode =
            document.getElementById("darkMode");


        darkMode.addEventListener("change", function() {

            if (this.checked) {

                document.body.classList.add("dark");

                localStorage.setItem(
                    "darkMode",
                    "true"
                );

            } else {

                document.body.classList.remove("dark");

                localStorage.setItem(
                    "darkMode",
                    "false"
                );

            }

        });


        /* ===============================
           THEME SELECTION
        =============================== */

        function selectTheme(theme) {

            const light =
                document.getElementById("lightTheme");

            const dark =
                document.getElementById("darkTheme");


            light.classList.remove("selected");

            dark.classList.remove("selected");


            if (theme === "dark") {

                dark.classList.add("selected");

                darkMode.checked = true;

                document.body.classList.add("dark");

                localStorage.setItem(
                    "darkMode",
                    "true"
                );

            } else {

                light.classList.add("selected");

                darkMode.checked = false;

                document.body.classList.remove("dark");

                localStorage.setItem(
                    "darkMode",
                    "false"
                );

            }

        }


        /* ===============================
           SAVE APPEARANCE
        =============================== */

        function saveAppearance() {

            localStorage.setItem(
                "darkMode",
                darkMode.checked
            );

            localStorage.setItem(
                "compactSidebar",
                document.getElementById("compactSidebar").checked
            );

            showSuccess(
                "Appearance settings saved successfully."
            );

        }


        /* ===============================
           LOAD SETTINGS
        =============================== */

        function loadSettings() {

            const savedDarkMode =
                localStorage.getItem("darkMode");

            if (savedDarkMode === "true") {

                darkMode.checked = true;

                document.body.classList.add("dark");

                document
                    .getElementById("darkTheme")
                    .classList.add("selected");

                document
                    .getElementById("lightTheme")
                    .classList.remove("selected");

            }


            const compact =
                localStorage.getItem("compactSidebar");

            if (compact === "true") {

                document
                    .getElementById("compactSidebar")
                    .checked = true;

            }


            const savedSchool =
                localStorage.getItem("schoolSettings");


            if (savedSchool) {

                const settings =
                    JSON.parse(savedSchool);

                document.getElementById("schoolName").value =
                    settings.schoolName || "";

                document.getElementById("schoolCode").value =
                    settings.schoolCode || "";

                document.getElementById("schoolEmail").value =
                    settings.schoolEmail || "";

                document.getElementById("schoolPhone").value =
                    settings.schoolPhone || "";

                document.getElementById("schoolAddress").value =
                    settings.schoolAddress || "";

                document.getElementById("academicYear").value =
                    settings.academicYear || "";

                document.getElementById("currency").value =
                    settings.currency || "";

            }

        }


        /* LOAD SETTINGS WHEN PAGE OPENS */

        loadSettings();
    </script>
    <script src="{{ asset('js/school-ui.js') }}" defer></script>
    <script src="{{ asset('js/portal-theme.js') }}" defer></script>
</body>

</html>
