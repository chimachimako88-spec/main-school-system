@extends('layouts/accountant')
@section('title', 'setting')

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:wght@100..900&family=Noto+Sans:wght@100..900&family=Roboto:wght@100..900&family=Rubik:wght@300..900&display=swap"
          rel="stylesheet">

    <style>

        /* =====================================
           RESET
        ===================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }


        /* =====================================
           MAIN CONTAINER
        ===================================== */

        .container {
            min-height: 100vh;
        }


        /* =====================================
           SIDEBAR
        ===================================== */

        .navBar {
            position: fixed;
            left: 0;
            top: 0;

            width: 250px;
            height: 100vh;

            background: #111827;

            padding: 22px 14px;

            overflow-y: auto;

            z-index: 1000;

            transition: 0.3s;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-align: center;

            margin-bottom: 5px;
        }

        .navBar > h5 {
            color: #9ca3af;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;

            padding: 18px 12px 8px;
        }

        .navBar a {
            display: block;
        }

        .navBar li {
            list-style: none;

            display: flex;
            align-items: center;

            gap: 12px;

            color: #d1d5db;

            padding: 11px 12px;

            border-radius: 7px;

            margin-bottom: 3px;

            font-size: 14px;

            transition: 0.2s;
        }

        .navBar li svg {
            width: 21px;
            height: 21px;

            fill: #cbd5e1;

            flex-shrink: 0;
        }

        .navBar li:hover {
            background: #1f2937;
            color: white;
        }

        .navBar li:hover svg {
            fill: white;
        }

        .navBar .active li {
            background: #2563eb;
            color: white;
        }

        .navBar .active li svg {
            fill: white;
        }


        /* =====================================
           HEADER
        ===================================== */

        .header {
            position: fixed;

            left: 250px;
            right: 0;
            top: 0;

            height: 70px;

            background: white;

            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 28px;

            z-index: 900;
        }

        .search {
            width: 420px;
        }

        .searchAdmin {
            display: flex;
            align-items: center;

            background: #f3f4f6;

            border-radius: 8px;

            padding: 0 12px;

            height: 42px;
        }

        .searchAdmin svg {
            width: 20px;
            fill: #6b7280;
        }

        .searchAdmin input {
            width: 100%;

            border: none;
            outline: none;

            background: transparent;

            padding: 0 10px;

            font-size: 14px;
        }

        .profile {
            display: flex;
            align-items: center;

            gap: 20px;
        }

        .message svg,
        .notify svg {
            width: 23px;
            fill: #4b5563;
        }

        .image img {
            width: 39px;
            height: 39px;

            object-fit: cover;

            border-radius: 50%;

            border: 2px solid #e5e7eb;
        }


        /* =====================================
           MAIN
        ===================================== */

        .main {
            width: 100%;
        }


        /* =====================================
           PAGE HEADER
        ===================================== */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 26px;
            color: #111827;
            margin-bottom: 6px;
        }

        .page-title p {
            color: #6b7280;
            font-size: 14px;
        }


        /* =====================================
           SETTINGS LAYOUT
        ===================================== */

        .settings-layout {
            display: grid;

            grid-template-columns: 230px 1fr;

            gap: 22px;

            align-items: start;
        }


        /* =====================================
           SETTINGS MENU
        ===================================== */

        .settings-menu {
            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            padding: 10px;

            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .menu-item {
            width: 100%;

            border: none;

            background: transparent;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 12px;

            border-radius: 8px;

            cursor: pointer;

            color: #4b5563;

            font-size: 14px;

            text-align: left;

            margin-bottom: 3px;
        }

        .menu-item .material-icons {
            font-size: 20px;
        }

        .menu-item:hover {
            background: #f3f4f6;
        }

        .menu-item.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }


        /* =====================================
           SETTINGS CONTENT
        ===================================== */

        .settings-content {
            min-width: 0;
        }

        .settings-section {
            display: none;

            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            box-shadow: 0 2px 8px rgba(0,0,0,0.03);

            overflow: hidden;
        }

        .settings-section.active {
            display: block;
        }

        .section-header {
            padding: 22px 25px;

            border-bottom: 1px solid #e5e7eb;
        }

        .section-header h2 {
            font-size: 18px;
            color: #111827;

            margin-bottom: 5px;
        }

        .section-header p {
            color: #6b7280;
            font-size: 13px;
        }

        .section-body {
            padding: 25px;
        }


        /* =====================================
           PROFILE
        ===================================== */

        .profile-top {
            display: flex;
            align-items: center;

            gap: 18px;

            margin-bottom: 28px;

            padding-bottom: 22px;

            border-bottom: 1px solid #e5e7eb;
        }

        .profile-avatar {
            position: relative;
        }

        .profile-avatar img {
            width: 82px;
            height: 82px;

            object-fit: cover;

            border-radius: 50%;

            border: 3px solid #e5e7eb;
        }

        .change-photo {
            position: absolute;

            right: -4px;
            bottom: -2px;

            width: 29px;
            height: 29px;

            border: 2px solid white;

            border-radius: 50%;

            background: #2563eb;

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;
        }

        .change-photo .material-icons {
            font-size: 16px;
        }

        .profile-name h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .profile-name p {
            color: #6b7280;
            font-size: 13px;
        }


        /* =====================================
           FORM
        ===================================== */

        .form-grid {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;
        }

        .form-group {
            margin-bottom: 3px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;

            font-size: 13px;

            font-weight: 600;

            color: #374151;

            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;

            border: 1px solid #d1d5db;

            border-radius: 7px;

            padding: 11px 12px;

            outline: none;

            font-size: 14px;

            color: #374151;

            background: white;

            transition: 0.2s;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2563eb;

            box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
        }

        .form-group input:disabled {
            background: #f3f4f6;
            color: #6b7280;
        }


        /* =====================================
           PASSWORD
        ===================================== */

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 70px;
        }

        .password-toggle {
            position: absolute;

            right: 10px;
            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #2563eb;

            cursor: pointer;

            font-size: 12px;

            font-weight: 600;
        }

        .password-help {
            font-size: 12px;
            color: #6b7280;

            margin-top: 7px;
        }


        /* =====================================
           BUTTONS
        ===================================== */

        .section-footer {
            margin-top: 25px;

            padding-top: 20px;

            border-top: 1px solid #e5e7eb;

            display: flex;

            justify-content: flex-end;

            gap: 10px;
        }

        .btn {
            border: none;

            border-radius: 7px;

            padding: 10px 17px;

            font-size: 13px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-danger:hover {
            background: #fecaca;
        }


        /* =====================================
           NOTIFICATION SETTINGS
        ===================================== */

        .setting-row {
            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding: 17px 0;

            border-bottom: 1px solid #e5e7eb;
        }

        .setting-row:last-child {
            border-bottom: none;
        }

        .setting-info h4 {
            font-size: 14px;

            color: #111827;

            margin-bottom: 5px;
        }

        .setting-info p {
            font-size: 12px;

            color: #6b7280;

            line-height: 1.5;
        }


        /* =====================================
           SWITCH
        ===================================== */

        .switch {
            position: relative;

            display: inline-block;

            width: 46px;

            height: 25px;

            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;

            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;

            inset: 0;

            background: #d1d5db;

            border-radius: 20px;

            cursor: pointer;

            transition: 0.3s;
        }

        .slider:before {
            content: "";

            position: absolute;

            width: 19px;
            height: 19px;

            left: 3px;
            top: 3px;

            background: white;

            border-radius: 50%;

            transition: 0.3s;

            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        .switch input:checked + .slider {
            background: #2563eb;
        }

        .switch input:checked + .slider:before {
            transform: translateX(21px);
        }


        /* =====================================
           THEME CARDS
        ===================================== */

        .theme-options {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 18px;

            margin-top: 10px;
        }

        .theme-card {
            border: 2px solid #e5e7eb;

            border-radius: 10px;

            padding: 14px;

            cursor: pointer;

            transition: 0.2s;
        }

        .theme-card:hover {
            border-color: #93c5fd;
        }

        .theme-card.selected {
            border-color: #2563eb;

            background: #eff6ff;
        }

        .theme-preview {
            height: 100px;

            border-radius: 7px;

            margin-bottom: 12px;

            overflow: hidden;

            border: 1px solid #e5e7eb;

            display: flex;
        }

        .light-preview {
            background: #f5f7fb;
        }

        .dark-preview {
            background: #111827;
        }

        .preview-sidebar {
            width: 25%;
            background: #1f2937;
        }

        .preview-content {
            flex: 1;

            padding: 10px;
        }

        .light-preview .preview-content {
            background: white;
        }

        .dark-preview .preview-content {
            background: #1f2937;
        }

        .preview-line {
            height: 8px;

            width: 65%;

            border-radius: 5px;

            background: #d1d5db;

            margin-bottom: 8px;
        }

        .theme-card h4 {
            font-size: 13px;
        }

        .theme-card p {
            font-size: 11px;
            color: #6b7280;
            margin-top: 3px;
        }


        /* =====================================
           PRIVACY
        ===================================== */

        .privacy-box {
            background: #f9fafb;

            border: 1px solid #e5e7eb;

            border-radius: 9px;

            padding: 17px;

            margin-bottom: 18px;
        }

        .privacy-box h4 {
            font-size: 14px;

            margin-bottom: 5px;
        }

        .privacy-box p {
            color: #6b7280;

            font-size: 12px;

            line-height: 1.5;
        }


        /* =====================================
           DANGER ZONE
        ===================================== */

        .danger-zone {
            border: 1px solid #fecaca;

            background: #fff7f7;

            border-radius: 9px;

            padding: 18px;

            margin-top: 25px;
        }

        .danger-zone h4 {
            color: #dc2626;

            font-size: 14px;

            margin-bottom: 5px;
        }

        .danger-zone p {
            color: #6b7280;

            font-size: 12px;

            margin-bottom: 14px;
        }


        /* =====================================
           SUCCESS MESSAGE
        ===================================== */

        .success-message {
            position: fixed;

            top: 85px;

            right: 30px;

            background: #16a34a;

            color: white;

            padding: 13px 18px;

            border-radius: 8px;

            font-size: 13px;

            box-shadow: 0 5px 20px rgba(0,0,0,0.15);

            display: none;

            z-index: 2000;

            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {

            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }

        }


        /* =====================================
           MOBILE MENU
        ===================================== */

        .mobile-menu {
            display: none;

            border: none;

            background: transparent;

            cursor: pointer;
        }

        .mobile-menu .material-icons {
            font-size: 27px;
        }


        /* =====================================
           DARK MODE
        ===================================== */

        body.dark {
            background: #0f172a;
            color: #e5e7eb;
        }

        body.dark .header,
        body.dark .settings-menu,
        body.dark .settings-section {
            background: #1e293b;

            border-color: #334155;
        }

        body.dark .page-title h1,
        body.dark .section-header h2,
        body.dark .setting-info h4,
        body.dark .theme-card h4,
        body.dark .privacy-box h4 {
            color: #f8fafc;
        }

        body.dark .page-title p,
        body.dark .section-header p,
        body.dark .setting-info p,
        body.dark .theme-card p,
        body.dark .privacy-box p {
            color: #94a3b8;
        }

        body.dark .section-header,
        body.dark .section-footer,
        body.dark .profile-top,
        body.dark .setting-row {
            border-color: #334155;
        }

        body.dark .menu-item {
            color: #cbd5e1;
        }

        body.dark .menu-item:hover {
            background: #334155;
        }

        body.dark .form-group label {
            color: #cbd5e1;
        }

        body.dark .form-group input,
        body.dark .form-group select,
        body.dark .form-group textarea {
            background: #0f172a;

            color: #e5e7eb;

            border-color: #475569;
        }

        body.dark .privacy-box {
            background: #0f172a;
            border-color: #334155;
        }

        body.dark .btn-secondary {
            background: #334155;
            color: #e5e7eb;
        }


        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1000px) {

            .settings-layout {
                grid-template-columns: 1fr;
            }

            .settings-menu {
                display: flex;

                overflow-x: auto;

                gap: 5px;
            }

            .menu-item {
                white-space: nowrap;

                width: auto;

                flex-shrink: 0;
            }

        }


        @media (max-width: 768px) {

            .navBar {
                transform: translateX(-100%);
            }

            .navBar.open {
                transform: translateX(0);
            }

            .header {
                left: 0;
            }

            .main {
                margin-left: 0;

                padding: 90px 18px 30px;
            }

            .mobile-menu {
                display: block;
            }

            .header {
                padding: 0 18px;
            }

            .search {
                display: none;
            }

            .page-header {
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .theme-options {
                grid-template-columns: 1fr;
            }

            .profile-top {
                align-items: flex-start;
            }

        }


        @media (max-width: 500px) {

            .section-body {
                padding: 18px;
            }

            .section-header {
                padding: 18px;
            }

            .section-footer {
                flex-direction: column;
            }

            .section-footer .btn {
                width: 100%;
            }

            .success-message {
                left: 15px;
                right: 15px;
                top: 80px;
            }

        }

    </style>

@section('content')


<

<div class="container">

   




    <!-- =====================================
         MAIN CONTENT
    ====================================== -->

    <main class="main">


        <!-- =====================================
             SETTINGS LAYOUT
        ====================================== -->

        <div class="settings-layout">


            <!-- SETTINGS MENU -->

            <div class="settings-menu">

                <button
                    class="menu-item active"
                    data-section="accountSettings"
                >
                    <span class="material-icons">
                        person
                    </span>

                    Account
                </button>


                <button
                    class="menu-item"
                    data-section="passwordSettings"
                >
                    <span class="material-icons">
                        lock
                    </span>

                    Password
                </button>


                <button
                    class="menu-item"
                    data-section="notificationSettings"
                >
                    <span class="material-icons">
                        notifications
                    </span>

                    Notifications
                </button>


                <button
                    class="menu-item"
                    data-section="appearanceSettings"
                >
                    <span class="material-icons">
                        palette
                    </span>

                    Appearance
                </button>


                <button
                    class="menu-item"
                    data-section="privacySettings"
                >
                    <span class="material-icons">
                        security
                    </span>

                    Privacy
                </button>

            </div>


            <!-- =====================================
                 SETTINGS CONTENT
            ====================================== -->

            <div class="settings-content">


                <!-- =================================
                     ACCOUNT SETTINGS
                ================================== -->

                <section
                    class="settings-section active"
                    id="accountSettings"
                >

                    <div class="section-header">

                        <h2>Account Settings</h2>

                        <p>
                            Update your basic student account information.
                        </p>

                    </div>


                    <div class="section-body">

                        <div class="profile-top">

                            <div class="profile-avatar">

                                <img
                                    src="image/traknobang.jpg"
                                    alt="Student"
                                >

                                <label
                                    class="change-photo"
                                    for="photoInput"
                                >
                                    <span class="material-icons">
                                        photo_camera
                                    </span>
                                </label>

                                <input
                                    type="file"
                                    id="photoInput"
                                    accept="image/*"
                                    hidden
                                >

                            </div>


                            <div class="profile-name">

                                <h3 id="profileDisplayName">
                                    Chimako Chima
                                </h3>

                                <p>
                                    Student ID: STU-2026-001
                                </p>

                            </div>

                        </div>


                        <div class="form-grid">

                            <div class="form-group">

                                <label>
                                    First Name
                                </label>

                                <input
                                    type="text"
                                    id="firstName"
                                    value="Chimako"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Last Name
                                </label>

                                <input
                                    type="text"
                                    id="lastName"
                                    value="Chima"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    id="studentEmail"
                                    value="student@example.com"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Phone Number
                                </label>

                                <input
                                    type="tel"
                                    id="studentPhone"
                                    value="+234 800 000 0000"
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Student ID
                                </label>

                                <input
                                    type="text"
                                    value="STU-2026-001"
                                    disabled
                                >

                            </div>


                            <div class="form-group">

                                <label>
                                    Class
                                </label>

                                <input
                                    type="text"
                                    value="12th Grade"
                                    disabled
                                >

                            </div>


                            <div class="form-group full">

                                <label>
                                    Address
                                </label>

                                <textarea id="studentAddress">Student residential address</textarea>

                            </div>

                        </div>


                        <div class="section-footer">

                            <button
                                class="btn btn-secondary"
                                onclick="resetAccount()"
                            >
                                Cancel
                            </button>

                            <button
                                class="btn btn-primary"
                                onclick="saveAccount()"
                            >
                                Save Changes
                            </button>

                        </div>

                    </div>

                </section>


                <!-- =================================
                     PASSWORD SETTINGS
                ================================== -->

                <section
                    class="settings-section"
                    id="passwordSettings"
                >

                    <div class="section-header">

                        <h2>Change Password</h2>

                        <p>
                            Keep your account secure by using a strong password.
                        </p>

                    </div>


                    <div class="section-body">

                        <div class="form-grid">

                            <div class="form-group full">

                                <label>
                                    Current Password
                                </label>

                                <div class="password-field">

                                    <input
                                        type="password"
                                        id="currentPassword"
                                        placeholder="Enter current password"
                                    >

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('currentPassword', this)"
                                    >
                                        Show
                                    </button>

                                </div>

                            </div>


                            <div class="form-group">

                                <label>
                                    New Password
                                </label>

                                <div class="password-field">

                                    <input
                                        type="password"
                                        id="newPassword"
                                        placeholder="Enter new password"
                                    >

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('newPassword', this)"
                                    >
                                        Show
                                    </button>

                                </div>

                            </div>


                            <div class="form-group">

                                <label>
                                    Confirm New Password
                                </label>

                                <div class="password-field">

                                    <input
                                        type="password"
                                        id="confirmPassword"
                                        placeholder="Confirm new password"
                                    >

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        onclick="togglePassword('confirmPassword', this)"
                                    >
                                        Show
                                    </button>

                                </div>

                            </div>

                        </div>


                        <p class="password-help">
                            Password should contain at least 8 characters.
                        </p>


                        <div class="section-footer">

                            <button
                                class="btn btn-primary"
                                onclick="changePassword()"
                            >
                                Update Password
                            </button>

                        </div>

                    </div>

                </section>


                <!-- =================================
                     NOTIFICATION SETTINGS
                ================================== -->

                <section
                    class="settings-section"
                    id="notificationSettings"
                >

                    <div class="section-header">

                        <h2>Notification Settings</h2>

                        <p>
                            Choose which notifications you want to receive.
                        </p>

                    </div>


                    <div class="section-body">


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Assignment Notifications</h4>

                                <p>
                                    Receive notifications when a new assignment
                                    is posted.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="assignmentNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Exam Notifications</h4>

                                <p>
                                    Receive reminders about upcoming examinations.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="examNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Result Notifications</h4>

                                <p>
                                    Receive notifications when new results are
                                    published.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="resultNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Attendance Notifications</h4>

                                <p>
                                    Receive alerts about your attendance records.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="attendanceNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Payment Notifications</h4>

                                <p>
                                    Receive notifications about invoices and payments.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="paymentNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>Announcements</h4>

                                <p>
                                    Receive important school announcements.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="announcementNotification"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="section-footer">

                            <button
                                class="btn btn-primary"
                                onclick="saveNotifications()"
                            >
                                Save Notifications
                            </button>

                        </div>

                    </div>

                </section>


                <!-- =================================
                     APPEARANCE SETTINGS
                ================================== -->

                <section
                    class="settings-section"
                    id="appearanceSettings"
                >

                    <div class="section-header">

                        <h2>Appearance</h2>

                        <p>
                            Customize how your student dashboard looks.
                        </p>

                    </div>


                    <div class="section-body">

                        <h4 style="margin-bottom: 12px;">
                            Theme
                        </h4>


                        <div class="theme-options">

                            <div
                                class="theme-card selected"
                                id="lightTheme"
                                onclick="selectTheme('light')"
                            >

                                <div class="theme-preview light-preview">

                                    <div class="preview-sidebar"></div>

                                    <div class="preview-content">

                                        <div class="preview-line"></div>

                                        <div class="preview-line"></div>

                                        <div class="preview-line"></div>

                                    </div>

                                </div>

                                <h4>Light Mode</h4>

                                <p>
                                    Use the standard light appearance.
                                </p>

                            </div>


                            <div
                                class="theme-card"
                                id="darkTheme"
                                onclick="selectTheme('dark')"
                            >

                                <div class="theme-preview dark-preview">

                                    <div class="preview-sidebar"></div>

                                    <div class="preview-content">

                                        <div class="preview-line"></div>

                                        <div class="preview-line"></div>

                                        <div class="preview-line"></div>

                                    </div>

                                </div>

                                <h4>Dark Mode</h4>

                                <p>
                                    Use a darker appearance.
                                </p>

                            </div>

                        </div>


                        <div class="setting-row" style="margin-top:25px;">

                            <div class="setting-info">

                                <h4>
                                    Dark Mode
                                </h4>

                                <p>
                                    Automatically use the dark theme across
                                    your student portal.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="darkMode"
                                    onchange="toggleDarkMode()"
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="form-grid" style="margin-top:25px;">

                            <div class="form-group">

                                <label>
                                    Language
                                </label>

                                <select id="language">

                                    <option value="en">
                                        English
                                    </option>

                                    <option value="fr">
                                        French
                                    </option>

                                    <option value="es">
                                        Spanish
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label>
                                    Timezone
                                </label>

                                <select id="timezone">

                                    <option value="Africa/Lagos">
                                        West Africa Time (WAT)
                                    </option>

                                    <option value="UTC">
                                        UTC
                                    </option>

                                    <option value="Europe/London">
                                        London
                                    </option>

                                </select>

                            </div>

                        </div>


                        <div class="section-footer">

                            <button
                                class="btn btn-primary"
                                onclick="saveAppearance()"
                            >
                                Save Appearance
                            </button>

                        </div>

                    </div>

                </section>


                <!-- =================================
                     PRIVACY SETTINGS
                ================================== -->

                <section
                    class="settings-section"
                    id="privacySettings"
                >

                    <div class="section-header">

                        <h2>Privacy & Security</h2>

                        <p>
                            Manage your privacy and account security preferences.
                        </p>

                    </div>


                    <div class="section-body">


                        <div class="privacy-box">

                            <h4>
                                Profile Visibility
                            </h4>

                            <p>
                                Control whether other students can see your
                                basic profile information.
                            </p>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>
                                    Show Profile to Students
                                </h4>

                                <p>
                                    Allow classmates to see your name and profile
                                    photo.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="profileVisibility"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="setting-row">

                            <div class="setting-info">

                                <h4>
                                    Login Alerts
                                </h4>

                                <p>
                                    Receive an alert whenever your account is
                                    accessed from a new device.
                                </p>

                            </div>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    id="loginAlerts"
                                    checked
                                >

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="privacy-box" style="margin-top:25px;">

                            <h4>
                                Account Security
                            </h4>

                            <p>
                                Your account security information is protected.
                                Never share your password with another person.
                            </p>

                        </div>


                        <div class="danger-zone">

                            <h4>
                                Sign Out From All Devices
                            </h4>

                            <p>
                                This will sign you out from all browsers and
                                devices where your student account is currently
                                logged in.
                            </p>

                            <button
                                class="btn btn-danger"
                                onclick="logoutAllDevices()"
                            >
                                Sign Out All Devices
                            </button>

                        </div>


                        <div class="section-footer">

                            <button
                                class="btn btn-primary"
                                onclick="savePrivacy()"
                            >
                                Save Privacy Settings
                            </button>

                        </div>

                    </div>

                </section>

            </div>

        </div>

    </main>

</div>


<!-- SUCCESS MESSAGE -->

<div
    class="success-message"
    id="successMessage"
>
</div>


<script>

    /* =====================================
       SETTINGS MENU
    ===================================== */

    const menuItems =
        document.querySelectorAll(".menu-item");

    const sections =
        document.querySelectorAll(".settings-section");


    menuItems.forEach(item => {

        item.addEventListener("click", function () {

            menuItems.forEach(button => {
                button.classList.remove("active");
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


    /* =====================================
       SUCCESS MESSAGE
    ===================================== */

    function showSuccess(message) {

        const success =
            document.getElementById("successMessage");

        success.textContent = message;

        success.style.display = "block";

        setTimeout(() => {

            success.style.display = "none";

        }, 3000);

    }


    /* =====================================
       ACCOUNT SETTINGS
    ===================================== */

    function saveAccount() {

        const account = {

            firstName:
                document.getElementById("firstName").value,

            lastName:
                document.getElementById("lastName").value,

            email:
                document.getElementById("studentEmail").value,

            phone:
                document.getElementById("studentPhone").value,

            address:
                document.getElementById("studentAddress").value

        };


        if (
            !account.firstName ||
            !account.lastName ||
            !account.email
        ) {

            alert(
                "Please complete all required fields."
            );

            return;

        }


        localStorage.setItem(
            "studentAccount",
            JSON.stringify(account)
        );


        document.getElementById("profileDisplayName").textContent =
            account.firstName + " " + account.lastName;


        showSuccess(
            "Account information saved successfully."
        );

    }


    /* =====================================
       RESET ACCOUNT
    ===================================== */

    function resetAccount() {

        const saved =
            localStorage.getItem("studentAccount");

        if (saved) {

            const account =
                JSON.parse(saved);

            document.getElementById("firstName").value =
                account.firstName || "";

            document.getElementById("lastName").value =
                account.lastName || "";

            document.getElementById("studentEmail").value =
                account.email || "";

            document.getElementById("studentPhone").value =
                account.phone || "";

            document.getElementById("studentAddress").value =
                account.address || "";

        }

    }


    /* =====================================
       PASSWORD VISIBILITY
    ===================================== */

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


    /* =====================================
       CHANGE PASSWORD
    ===================================== */

    function changePassword() {

        const current =
            document.getElementById("currentPassword").value;

        const newPassword =
            document.getElementById("newPassword").value;

        const confirm =
            document.getElementById("confirmPassword").value;


        if (!current || !newPassword || !confirm) {

            alert(
                "Please complete all password fields."
            );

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
         * In Laravel, this should be handled
         * securely by the backend.
         */

        showSuccess(
            "Password update request submitted successfully."
        );


        document.getElementById("currentPassword").value = "";

        document.getElementById("newPassword").value = "";

        document.getElementById("confirmPassword").value = "";

    }


    /* =====================================
       NOTIFICATIONS
    ===================================== */

    function saveNotifications() {

        const notifications = {

            assignment:
                document.getElementById("assignmentNotification").checked,

            exam:
                document.getElementById("examNotification").checked,

            result:
                document.getElementById("resultNotification").checked,

            attendance:
                document.getElementById("attendanceNotification").checked,

            payment:
                document.getElementById("paymentNotification").checked,

            announcement:
                document.getElementById("announcementNotification").checked

        };


        localStorage.setItem(
            "studentNotifications",
            JSON.stringify(notifications)
        );


        showSuccess(
            "Notification preferences saved successfully."
        );

    }


    /* =====================================
       DARK MODE
    ===================================== */

    function toggleDarkMode() {

        const darkMode =
            document.getElementById("darkMode");


        if (darkMode.checked) {

            document.body.classList.add("dark");

            document
                .getElementById("darkTheme")
                .classList.add("selected");

            document
                .getElementById("lightTheme")
                .classList.remove("selected");

            localStorage.setItem(
                "studentDarkMode",
                "true"
            );

        } else {

            document.body.classList.remove("dark");

            document
                .getElementById("lightTheme")
                .classList.add("selected");

            document
                .getElementById("darkTheme")
                .classList.remove("selected");

            localStorage.setItem(
                "studentDarkMode",
                "false"
            );

        }

    }


    /* =====================================
       SELECT THEME
    ===================================== */

    function selectTheme(theme) {

        const darkMode =
            document.getElementById("darkMode");


        if (theme === "dark") {

            darkMode.checked = true;

            document.body.classList.add("dark");

            document
                .getElementById("darkTheme")
                .classList.add("selected");

            document
                .getElementById("lightTheme")
                .classList.remove("selected");

            localStorage.setItem(
                "studentDarkMode",
                "true"
            );

        } else {

            darkMode.checked = false;

            document.body.classList.remove("dark");

            document
                .getElementById("lightTheme")
                .classList.add("selected");

            document
                .getElementById("darkTheme")
                .classList.remove("selected");

            localStorage.setItem(
                "studentDarkMode",
                "false"
            );

        }

    }


    /* =====================================
       SAVE APPEARANCE
    ===================================== */

    function saveAppearance() {

        const appearance = {

            darkMode:
                document.getElementById("darkMode").checked,

            language:
                document.getElementById("language").value,

            timezone:
                document.getElementById("timezone").value

        };


        localStorage.setItem(
            "studentAppearance",
            JSON.stringify(appearance)
        );


        showSuccess(
            "Appearance settings saved successfully."
        );

    }


    /* =====================================
       SAVE PRIVACY
    ===================================== */

    function savePrivacy() {

        const privacy = {

            profileVisibility:
                document.getElementById("profileVisibility").checked,

            loginAlerts:
                document.getElementById("loginAlerts").checked

        };


        localStorage.setItem(
            "studentPrivacy",
            JSON.stringify(privacy)
        );


        showSuccess(
            "Privacy settings saved successfully."
        );

    }


    /* =====================================
       LOGOUT ALL DEVICES
    ===================================== */

    function logoutAllDevices() {

        const confirmLogout =
            confirm(
                "Are you sure you want to sign out from all devices?"
            );


        if (!confirmLogout) {
            return;
        }


        alert(
            "All other sessions will be signed out when connected to the server."
        );

    }


    /* =====================================
       LOGOUT
    ===================================== */

    function logoutStudent(event) {

        event.preventDefault();

        const confirmLogout =
            confirm(
                "Are you sure you want to log out?"
            );


        if (confirmLogout) {

            window.location.href =
                "login.html";

        }

    }


    /* =====================================
       MOBILE SIDEBAR
    ===================================== */

    function toggleSidebar() {

        document
            .getElementById("navBar")
            .classList.toggle("open");

    }


    /* =====================================
       LOAD ACCOUNT
    ===================================== */

    function loadAccount() {

        const saved =
            localStorage.getItem("studentAccount");


        if (!saved) {
            return;
        }


        const account =
            JSON.parse(saved);


        document.getElementById("firstName").value =
            account.firstName || "Chimako";

        document.getElementById("lastName").value =
            account.lastName || "Chima";

        document.getElementById("studentEmail").value =
            account.email || "";

        document.getElementById("studentPhone").value =
            account.phone || "";

        document.getElementById("studentAddress").value =
            account.address || "";


        document.getElementById("profileDisplayName").textContent =
            (account.firstName || "Chimako") +
            " " +
            (account.lastName || "Chima");

    }


    /* =====================================
       LOAD NOTIFICATIONS
    ===================================== */

    function loadNotifications() {

        const saved =
            localStorage.getItem("studentNotifications");


        if (!saved) {
            return;
        }


        const notifications =
            JSON.parse(saved);


        document.getElementById("assignmentNotification").checked =
            notifications.assignment;

        document.getElementById("examNotification").checked =
            notifications.exam;

        document.getElementById("resultNotification").checked =
            notifications.result;

        document.getElementById("attendanceNotification").checked =
            notifications.attendance;

        document.getElementById("paymentNotification").checked =
            notifications.payment;

        document.getElementById("announcementNotification").checked =
            notifications.announcement;

    }


    /* =====================================
       LOAD APPEARANCE
    ===================================== */

    function loadAppearance() {

        const saved =
            localStorage.getItem("studentAppearance");


        if (saved) {

            const appearance =
                JSON.parse(saved);


            document.getElementById("language").value =
                appearance.language || "en";

            document.getElementById("timezone").value =
                appearance.timezone || "Africa/Lagos";

        }


        const darkMode =
            localStorage.getItem("studentDarkMode");


        if (darkMode === "true") {

            document
                .getElementById("darkMode")
                .checked = true;

            document.body.classList.add("dark");

            document
                .getElementById("darkTheme")
                .classList.add("selected");

            document
                .getElementById("lightTheme")
                .classList.remove("selected");

        }

    }


    /* =====================================
       LOAD PRIVACY
    ===================================== */

    function loadPrivacy() {

        const saved =
            localStorage.getItem("studentPrivacy");


        if (!saved) {
            return;
        }


        const privacy =
            JSON.parse(saved);


        document.getElementById("profileVisibility").checked =
            privacy.profileVisibility;

        document.getElementById("loginAlerts").checked =
            privacy.loginAlerts;

    }


    /* =====================================
       PAGE LOAD
    ===================================== */

    function loadSettings() {

        loadAccount();

        loadNotifications();

        loadAppearance();

        loadPrivacy();

    }


    loadSettings();

</script>
@endsection