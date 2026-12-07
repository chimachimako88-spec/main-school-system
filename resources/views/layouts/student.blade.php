<!DOCTYPE html>
<html lang="en">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>
    @yield('title', 'Student Panel')
</title>

<!-- css link -->
<link rel="stylesheet" href="{{ asset('layouts/admin.css') }}">
<link rel="stylesheet" href="{{ asset('layouts/portal-theme.css') }}">
@vite('resources/js/app.js')
<!-- Font Awesome icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- Material Icons (kept so other admin pages that still use them keep working) -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- google font links -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Flex:opsz,wght,XOPQ,XTRA,YOPQ,YTDE,YTFI,YTLC,YTUC@8..144,100..1000,96,468,79,-203,738,514,712&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet">

<style>
    {{-- /* Notification bell and unread count */ --}} .header .profile .notify {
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

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @yield('title', 'Student Portal')
    </title>

    <!-- css link -->
    <link rel="stylesheet" href="{{ asset('layouts/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('layouts/portal-theme.css') }}">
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
    data-portal-theme="{{ $themePreference }}" data-realtime="enabled">

    <div class="container">
        <!-- nivagion bar -->
        <div class="navBar" id="navBar" style="padding-bottom: 20px; padding-top: 1px;">
            <div class="logo" style="width: 50px; height: 50px;">


            </div>
            <h5>Student</h5>

            <h5>Main</h5>
            @rolePermission('dashboard.view')
            <a href="{{ route('student.dashboard') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0
         240ZM360-280Z" />
                    </svg>Dashboard</li>
            </a>
            @endrolePermission
            @rolePermission('academic.view')
            <a href="{{ route('student.subjects.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path d="M170-217.5v-75h387v75H170Zm0-150v-75h620v75H170Zm0-151v
         -75h620v75H170Zm0-150v-75h620v75H170Z" />
                    </svg>Subjects</li>
            </a>
            <a href="{{ route('student.classes.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path d="M561-434q-31 0-53.5-22.18T485-509.5v-190q0-31.14
          22.5-53.32T561-775h73q31 0 53.5 22.18T710-699.5v190q0 31.14-22.5 53.32T634-434h-73Zm-1
          -75h75v-191h-75v191ZM382.97-250q-25.97 0-45.72-14.75T309.5-304L210-624v-151h75v145l97
           305h328v75H382.97ZM326-130v-75h384v75H326Zm234-570h75-75Z" />
                    </svg>Classes</li>
            </a>
            @endrolePermission

            @rolePermission('assignments.view')
            <a href="{{ route('student.assignments.index') }}">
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
            @rolePermission('results.view')
            <a href="{{ route('student.subject-results.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-480H200v480Zm133.5-124.5Q269-369 240-440q29-71 93.5-115.5T480-600q82 0 146.5 44.5T720-440q-29 71-93.5 115.5T480-280q-82 0-146.5-44.5Zm248.5-42q46-26.5 72-73.5-26-47-72-73.5T480-540q-56 0-102 26.5T306-440q26 47 72 73.5T480-340q56 0 102-26.5ZM480-440Zm42.5 42.5Q540-415 540-440t-17.5-42.5Q505-500 480-500t-42.5 17.5Q420-465 420-440t17.5 42.5Q455-380 480-380t42.5-17.5Z" />
                    </svg>Subject Result</li>
            </a>
            @endrolePermission
            @rolePermission('report-cards.view')
            <a href="{{ route('student.report-cards.index') }}">
                <li><i class="material-icons" aria-hidden="true">description</i>Report Cards</li>
            </a>
            @endrolePermission
            @rolePermission('attendance.view')
            <a href="{{ route('student.attendances.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M440-320h80v-166l64 63 57-57-161-160-160 160 57 56 63-63v167ZM160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v480q0 33-23.5 56.5T800-160H160Zm0-80h640v-480H160v480Zm0 0v-480 480Z" />
                    </svg>Student Attendance</li>
            </a>
            @endrolePermission
            @rolePermission('timetable.view')
            <a href="{{ route('student.timetable') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="m438-298 226-226-57-57-169 169-85-85-57 57 142 142Zm-98.5 189.5q-65.5-28.5-114-77t-77-114Q120-365 120-440t28.5-140.5q28.5-65.5 77-114t114-77Q405-800 480-800t140.5 28.5q65.5 28.5 114 77t77 114Q840-515 840-440t-28.5 140.5q-28.5 65.5-77 114t-114 77Q555-80 480-80t-140.5-28.5ZM480-440ZM224-866l56 56-170 170-56-56 170-170Zm512 0 170 170-56 56-170-170 56-56ZM480-160q117 0 198.5-81.5T760-440q0-117-81.5-198.5T480-720q-117 0-198.5 81.5T200-440q0 117 81.5 198.5T480-160Z" />
                    </svg>Timetable</li>
            </a>
            @endrolePermission
            @rolePermission('announcements.view')
            <a href="{{ route('student.announcements.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M589.5-372.5Q602-385 602-402t-12.5-29.5Q577-444 560-444t-29.5 12.5Q518-419 518-402t12.5 29.5Q543-360 560-360t29.5-12.5ZM530-488h60q0-29 6-42.5t28-35.5q30-30 40-48.5t10-43.5q0-45-31.5-73.5T560-760q-41 0-71.5 23T446-676l54 22q9-25 24.5-37.5T560-704q24 0 39 13.5t15 36.5q0 14-8 26.5T578-596q-33 29-40.5 45.5T530-488ZM320-240q-33 0-56.5-23.5T240-320v-480q0-33 23.5-56.5T320-880h480q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H320Zm0-80h480v-480H320v480ZM160-80q-33 0-56.5-23.5T80-160v-560h80v560h560v80H160Zm160-720v480-480Z" />
                    </svg>Anouncement</li>
            </a>
            @endrolePermission

            @rolePermission('academic.view')
            <a href="{{ route('student.classes.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M680-80v-120H560v-80h120v-120h80v120h120v80H760v120h-80Zm-480-80q-33 0-56.5-23.5T120-240v-480q0-33 23.5-56.5T200-800h40v-80h80v80h240v-80h80v80h40q33 0 56.5 23.5T760-720v244q-20-3-40-3t-40 3v-84H200v320h280q0 20 3 40t11 40H200Zm0-480h480v-80H200v80Zm0 0v-80 80Z" />
                    </svg>Academic Year</li>
            </a>
            @endrolePermission
            @rolePermission('exams.view')
            <a href="{{ route('student.exams.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M280-280h80v-200h-80v200Zm320 0h80v-400h-80v400Zm-160 0h80v-120h-80v120Zm0-200h80v-80h-80v80ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm0-560v560-560Z" />
                    </svg>Exams</li>
            </a>
            @endrolePermission
            <h5>Finance</h5>
            @rolePermission('invoices.view')
            <a href="{{ route('student.invoices.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M240-80q-50 0-85-35t-35-85v-120h120v-560l60 60 60-60 60 60 60-60 60 60 60-60 60 60 60-60 60 60 60-60v680q0 50-35 85t-85 35H240Zm480-80q17 0 28.5-11.5T760-200v-560H320v440h360v120q0 17 11.5 28.5T720-160ZM360-600v-80h240v80H360Zm0 120v-80h240v80H360Zm320-120q-17 0-28.5-11.5T640-640q0-17 11.5-28.5T680-680q17 0 28.5 11.5T720-640q0 17-11.5 28.5T680-600Zm0 120q-17 0-28.5-11.5T640-520q0-17 11.5-28.5T680-560q17 0 28.5 11.5T720-520q0 17-11.5 28.5T680-480ZM240-160h360v-80H200v40q0 17 11.5 28.5T240-160Zm-40 0v-80 80Z" />
                    </svg>
                    Invoice</li>
            </a>
            @endrolePermission
            @rolePermission('payments.view')
            <a href="{{ route('student.payments.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M480-120q-138 0-240.5-91.5T122-440h82q14 104 92.5 172T480-200q117 0 198.5-81.5T760-480q0-117-81.5-198.5T480-760q-69 0-129 32t-101 88h110v80H120v-240h80v94q51-64 124.5-99T480-840q75 0 140.5 28.5t114 77q48.5 48.5 77 114T840-480q0 75-28.5 140.5t-77 114q-48.5 48.5-114 77T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z" />
                    </svg>
                    Transaction-history</li>
            </a>
            @endrolePermission
            <h5>SYSTEM</h5>

            @rolePermission('notifications.view')
            <a href="{{ route('student.notify.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M522.5-237.5Q540-255 540-280H420q0 25 17.5 42.5T480-220q25 0 42.5-17.5ZM280-320h400v-80h-40v-104q0-61-31.5-111.5T520-680v-20q0-17-11.5-28.5T480-740q-17 0-28.5 11.5T440-700v20q-57 14-88.5 64.5T320-504v104h-40v80Zm120-80v-120q0-33 23.5-56.5T480-600q33 0 56.5 23.5T560-520v120H400Zm80 320q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z" />
                    </svg>Notifications
                </li>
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
                    @include('partials.notify-bell', ['route' => 'student.notify.index'])
                </div>
                @endrolePermission
                <div class="image">
                    @include('components.profile-avatar')
                </div>
            </div>
        </div>
        <main class="main" id="main">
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
