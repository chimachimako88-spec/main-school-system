<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', 'Accountant Panel')
    </title>

    <!-- css link -->
    <link rel="stylesheet" href="{{ asset('layouts/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('layouts/portal-theme.css') }}">
    <!-- material guide link -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    @vite('resources/js/app.js')
    <!-- google font links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Flex:opsz,wght,XOPQ,XTRA,YOPQ,YTDE,YTFI,YTLC,YTUC@8..144,100..1000,96,468,79,-203,738,514,712&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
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
        <!-- navigation bar -->
        <div class="navBar" id="navBar">
            <div class="logo">
                BANG HS
            </div>
            <h5>Accountant</h5>


            <h5>MAIN</h5>

            @rolePermission('dashboard.view')
            <a href="{{ route('accountant.dashboard') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240Zm-240 160Z" />
                    </svg>Dashboard</li>
            </a>
            @endrolePermission

            </a>
            @rolePermission('finance.view')
            <a href="{{ route('accountant.expenses.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M373-253q-93-93-93-227t93-227q93-93 227-93t227 93q93 93 93 227t-93 227q-93 93-227 93t-227-93Zm-93 83q-106-28-173-114T40-480q0-110 67-196t173-114v84q-72 25-116 87t-44 139q0 77 44 139t116 87v84Zm320-310Zm170 170q70-70 70-170t-70-170q-70-70-170-70t-170 70q-70 70-70 170t70 170q70 70 170 70t170-70Z" />
                    </svg>Expenses </li>
            </a>
            <a href="{{ route('accountant.expense-categories.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M480-240 63-467l84-46 333 182 333-182 84 46-417 227Zm0 160L63-307l84-46 333 182 333-182 84 46L480-80Zm0-320L40-640l440-240 40 22v178h327l73 40-440 240Zm0-91 200-109H440v-167L207-640l273 149Zm-40-109Z" />
                    </svg>Expense-categories</li>
            </a>
            <a href="{{ route('accountant.expense-structures.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="m368-336 112-84 110 84-42-136 112-88H524l-44-136-44 136H300l110 88-42 136ZM480-80q-139-35-229.5-159.5T160-516v-244l320-120 320 120v244q0 152-90.5 276.5T480-80Zm0-84q104-33 172-132t68-220v-189l-240-90-240 90v189q0 121 68 220t172 132Zm0-316Z" />
                    </svg>Expense-Structures
                </li>
            </a>
            <a href="{{ route('accountant.fees.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M373-253q-93-93-93-227t93-227q93-93 227-93t227 93q93 93 93 227t-93 227q-93 93-227 93t-227-93Zm-93 83q-106-28-173-114T40-480q0-110 67-196t173-114v84q-72 25-116 87t-44 139q0 77 44 139t116 87v84Zm320-310Zm170 170q70-70 70-170t-70-170q-70-70-170-70t-170 70q-70 70-70 170t70 170q70 70 170 70t170-70Z" />
                    </svg>Fees
                </li>
            </a>
            <a href="{{ route('accountant.fee-categories.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M240-400q0 52 21 98.5t60 81.5q-1-5-1-9v-9q0-32 12-60t35-51l113-111 113 111q23 23 35 51t12 60v9q0 4-1 9 39-35 60-81.5t21-98.5q0-50-18.5-94.5T648-574q-20 13-42 19.5t-45 6.5q-62 0-107.5-41T401-690q-39 33-69 68.5t-50.5 72Q261-513 250.5-475T240-400Zm240 52-57 56q-11 11-17 25t-6 29q0 32 23.5 55t56.5 23q33 0 56.5-23t23.5-55q0-16-6-29.5T537-292l-57-56Zm0-492v132q0 34 23.5 57t57.5 23q18 0 33.5-7.5T622-658l18-22q74 42 117 117t43 163q0 134-93 227T480-80q-134 0-227-93t-93-227q0-129 86.5-245T480-840Z" />
                    </svg>Fee Categories
                </li>
            </a>

            <a href="{{ route('accountant.fee-structures.index') }}">
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M80-800v-80h800v80H80Zm0 720v-80h800v80H80Zm200-480v-120h400v120H280Zm0 280v-120h400v120H280Z" />
                    </svg>Fee Structures
                </li>
            </a>
            @endrolePermission
            <h5>Finance</h5>
            @rolePermission('invoices.view')
            <a href="{{ route('accountant.invoices.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M240-80q-50 0-85-35t-35-85v-120h120v-560l60 60 60-60 60 60 60-60 60 60 60-60 60 60 60-60 60 60 60-60v680q0 50-35 85t-85 35H240Zm480-80q17 0 28.5-11.5T760-200v-560H320v440h360v120q0 17 11.5 28.5T720-160ZM360-600v-80h240v80H360Zm0 120v-80h240v80H360Zm320-120q-17 0-28.5-11.5T640-640q0-17 11.5-28.5T680-680q17 0 28.5 11.5T720-640q0 17-11.5 28.5T680-600Zm0 120q-17 0-28.5-11.5T640-520q0-17 11.5-28.5T680-560q17 0 28.5 11.5T720-520q0 17-11.5 28.5T680-480ZM240-160h360v-80H200v40q0 17 11.5 28.5T240-160Zm-40 0v-80 80Z" />
                    </svg>
                    Invoice</li>
            </a>
            @endrolePermission
            @rolePermission('payments.manage')
            <a href="{{ route('accountant.payments.create') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M880-720v480q0 33-23.5 56.5T800-160H160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720Zm-720 80h640v-80H160v80Zm0 160v240h640v-240H160Zm0 240v-480 480Z" />
                    </svg>Payment

                </li>
            </a>
            @endrolePermission
            @rolePermission('transactions.view')
            <a href="{{ route('accountant.transactions.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M480-120q-138 0-240.5-91.5T122-440h82q14 104 92.5 172T480-200q117 0 198.5-81.5T760-480q0-117-81.5-198.5T480-760q-69 0-129 32t-101 88h110v80H120v-240h80v94q51-64 124.5-99T480-840q75 0 140.5 28.5t114 77q48.5 48.5 77 114T840-480q0 75-28.5 140.5t-77 114q-48.5 48.5-114 77T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z" />
                    </svg>
                    Transactions</li>
            </a>
            @endrolePermission
            @rolePermission('finance.view')
            <a href="{{ route('accountant.finance-report.index') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="M280-280h80v-200h-80v200Zm320 0h80v-400h-80v400Zm-160 0h80v-120h-80v120Zm0-200h80v-80h-80v80ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm0-560v560-560Z" />
                    </svg>Financial Report</li>
            </a>
            @endrolePermission
            @rolePermission('announcements.view')
            <a href="{{ route('announcements.feed') }}">
                <li><span class="material-icons" aria-hidden="true">campaign</span>Announcements</li>
            </a>
            @endrolePermission

            <h5>System</h5>
            @rolePermission('leaves.manage')
            <a href="{{ route('accountant.leaves.index') }}">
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
            <a href="{{ route('accountant.leave-history.index') }}">
                <li><span class="material-icons" aria-hidden="true">history</span>Leave history</li>
            </a>
            @endrolePermission

            <a href="{{ route('account.settings.edit') }}">
                <li><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#1f1f1f">
                        <path
                            d="m370-80-16-128q-13-5-24.5-12T307-235l-119 50L78-375l103-78q-1-7-1-13.5v-27q0-6.5 1-13.5L78-585l110-190 119 50q11-8 23-15t24-12l16-128h220l16 128q13 5 24.5 12t22.5 15l119-50 110 190-103 78q1 7 1 13.5v27q0 6.5-2 13.5l103 78-110 190-118-50q-11 8-23 15t-24 12L590-80H370Zm70-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z" />
                    </svg>
                    SettingS</li>
            </a>
            <a href="{{ route('account.settings.edit') }}">
                <li><span class="material-icons" aria-hidden="true">contrast</span>Portal appearance</li>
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

            <!-- LOGOUT: submits the hidden POST form (with CSRF) instead of a GET link -->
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
                            <path
                                d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z" />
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
                    @include('partials.notify-bell', ['route' => 'accountant.notify.index'])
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
        /* Helper: get an element by id (returns null if it is not on this page) */
        const $ = (id) => document.getElementById(id);

        /* ===============================
           SETTINGS MENU
        =============================== */
        const menuItems = document.querySelectorAll(".menu-item");
        const sections = document.querySelectorAll(".settings-section");

        menuItems.forEach(item => {
            item.addEventListener("click", function() {
                menuItems.forEach(btn => btn.classList.remove("active"));
                sections.forEach(section => section.classList.remove("active"));

                this.classList.add("active");

                const target = $(this.getAttribute("data-section"));
                if (target) target.classList.add("active");
            });
        });

        /* ===============================
           SUCCESS MESSAGE
        =============================== */
        function showSuccess(message) {
            const success = $("successMessage");
            if (!success) return;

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
                schoolName: $("schoolName").value,
                schoolCode: $("schoolCode").value,
                schoolEmail: $("schoolEmail").value,
                schoolPhone: $("schoolPhone").value,
                schoolAddress: $("schoolAddress").value,
                academicYear: $("academicYear").value,
                currency: $("currency").value
            };

            localStorage.setItem("schoolSettings", JSON.stringify(settings));
            showSuccess("School information saved successfully.");
        }

        /* ===============================
           EMAIL SETTINGS
        =============================== */
        function saveEmailSettings() {
            const settings = {
                driver: $("mailDriver").value,
                host: $("smtpHost").value,
                port: $("smtpPort").value,
                username: $("emailUsername").value,
                encryption: $("encryption").value
            };

            /* Password is intentionally NOT saved to localStorage. */
            localStorage.setItem("emailSettings", JSON.stringify(settings));
            showSuccess("Email settings saved successfully.");
        }

        /* ===============================
           TEST EMAIL
        =============================== */
        function testEmail() {
            alert("Email test initiated. In a real system, the server will send a test email.");
        }

        /* ===============================
           PASSWORD VISIBILITY
        =============================== */
        function togglePassword(inputId, button) {
            const input = $(inputId);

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
            const current = $("currentPassword").value;
            const newPassword = $("newPassword").value;
            const confirm = $("confirmPassword").value;

            if (!current || !newPassword || !confirm) {
                alert("Please complete all password fields.");
                return;
            }

            if (newPassword.length < 8) {
                alert("New password must contain at least 8 characters.");
                return;
            }

            if (newPassword !== confirm) {
                alert("New password and confirmation password do not match.");
                return;
            }

            /* In a real application, password change must be handled securely on the backend. */
            alert("Password update request submitted.");

            $("currentPassword").value = "";
            $("newPassword").value = "";
            $("confirmPassword").value = "";
        }

        /* ===============================
           DARK MODE
        =============================== */
        const darkMode = $("darkMode");

        if (darkMode) {
            darkMode.addEventListener("change", function() {
                document.body.classList.toggle("dark", this.checked);
                localStorage.setItem("darkMode", this.checked ? "true" : "false");
            });
        }

        /* ===============================
           THEME SELECTION
        =============================== */
        function selectTheme(theme) {
            const light = $("lightTheme");
            const dark = $("darkTheme");

            light.classList.remove("selected");
            dark.classList.remove("selected");

            if (theme === "dark") {
                dark.classList.add("selected");
                darkMode.checked = true;
                document.body.classList.add("dark");
                localStorage.setItem("darkMode", "true");
            } else {
                light.classList.add("selected");
                darkMode.checked = false;
                document.body.classList.remove("dark");
                localStorage.setItem("darkMode", "false");
            }
        }

        /* ===============================
           SAVE APPEARANCE
        =============================== */
        function saveAppearance() {
            localStorage.setItem("darkMode", darkMode.checked);
            localStorage.setItem("compactSidebar", $("compactSidebar").checked);
            showSuccess("Appearance settings saved successfully.");
        }

        /* ===============================
           LOAD SETTINGS
        =============================== */
        function loadSettings() {
            if (localStorage.getItem("darkMode") === "true") {
                document.body.classList.add("dark");

                if (darkMode) darkMode.checked = true;
                if ($("darkTheme")) $("darkTheme").classList.add("selected");
                if ($("lightTheme")) $("lightTheme").classList.remove("selected");
            }

            if (localStorage.getItem("compactSidebar") === "true" && $("compactSidebar")) {
                $("compactSidebar").checked = true;
            }

            const savedSchool = localStorage.getItem("schoolSettings");

            if (savedSchool && $("schoolName")) {
                const settings = JSON.parse(savedSchool);

                $("schoolName").value = settings.schoolName || "";
                $("schoolCode").value = settings.schoolCode || "";
                $("schoolEmail").value = settings.schoolEmail || "";
                $("schoolPhone").value = settings.schoolPhone || "";
                $("schoolAddress").value = settings.schoolAddress || "";
                $("academicYear").value = settings.academicYear || "";
                $("currency").value = settings.currency || "";
            }
        }

        /* LOAD SETTINGS WHEN PAGE OPENS */
        loadSettings();
    </script>
    <script src="{{ asset('js/school-ui.js') }}" defer></script>
    <script src="{{ asset('js/portal-theme.js') }}" defer></script>
</body>

</html>
