@extends('layouts.student')
@section('tittle', 'profile')
<link rel="stylesheet" href="{{asset('admin/profile/index.css') }}">
@section('content')
<div class="page">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <h1>My Profile</h1>

        <p>
            Manage your personal information and account details.
        </p>

    </div>


    <!-- PROFILE HEADER -->

    <div class="profile-header">

        <div class="profile-main">

            <img
                src="https://i.pravatar.cc/200?img=12"
                alt="Profile Photo"
                class="profile-photo"
            >

            <div class="profile-info">

                <h2>John Admin</h2>

                <p>
                    john.admin@school.edu
                </p>

                <span class="role-badge">
                    Administrator
                </span>

            </div>

        </div>


        <div class="profile-actions">

            <a
                href="#"
                class="btn btn-primary"
            >
                Edit Profile
            </a>

            <a
                href="#"
                class="btn btn-secondary"
            >
                Change Password
            </a>

        </div>

    </div>


    <!-- MAIN CONTENT -->

    <div class="profile-grid">


        <!-- LEFT COLUMN -->

        <div>


            <!-- PERSONAL INFORMATION -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Personal Information
                    </h3>

                    <p>
                        Your personal and contact information.
                    </p>

                </div>


                <div class="card-body">

                    <div class="info-grid">

                        <div class="info-item">

                            <span class="info-label">
                                First Name
                            </span>

                            <div class="info-value">
                                John
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Last Name
                            </span>

                            <div class="info-value">
                                Admin
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Email Address
                            </span>

                            <div class="info-value">
                                john.admin@school.edu
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Phone Number
                            </span>

                            <div class="info-value">
                                +234 801 234 5678
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Gender
                            </span>

                            <div class="info-value">
                                Male
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Date of Birth
                            </span>

                            <div class="info-value">
                                15 January 1990
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Address
                            </span>

                            <div class="info-value">
                                12 Independence Layout,
                                Enugu, Nigeria
                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Emergency Contact
                            </span>

                            <div class="info-value">
                                +234 802 345 6789
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ACCOUNT INFORMATION -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Account Information
                    </h3>

                    <p>
                        Information about your school system account.
                    </p>

                </div>


                <div class="card-body">

                    <div class="account-item">

                        <span class="account-label">
                            User ID
                        </span>

                        <span class="account-value">
                            ADM-0001
                        </span>

                    </div>


                    <div class="account-item">

                        <span class="account-label">
                            Role
                        </span>

                        <span class="account-value">
                            Administrator
                        </span>

                    </div>


                    <div class="account-item">

                        <span class="account-label">
                            Account Status
                        </span>

                        <span class="account-value">

                            <span class="status">
                                Active
                            </span>

                        </span>

                    </div>


                    <div class="account-item">

                        <span class="account-label">
                            Date Joined
                        </span>

                        <span class="account-value">
                            12 September 2025
                        </span>

                    </div>


                    <div class="account-item">

                        <span class="account-label">
                            Last Login
                        </span>

                        <span class="account-value">
                            26 August 2026, 10:42 PM
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- RIGHT COLUMN -->

        <div>


            <!-- PROFILE COMPLETION -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Profile Completion
                    </h3>

                    <p>
                        Complete your profile information.
                    </p>

                </div>


                <div class="card-body">

                    <div class="completion">

                        <div class="completion-header">

                            <span>
                                Profile completed
                            </span>

                            <strong>
                                85%
                            </strong>

                        </div>


                        <div class="progress">

                            <div class="progress-bar"></div>

                        </div>

                    </div>


                    <p
                        style="
                            font-size: 12px;
                            color: var(--muted);
                            line-height: 1.6;
                        "
                    >
                        Add your profile photo and emergency
                        contact information to complete your profile.
                    </p>

                </div>

            </div>


            <!-- SECURITY -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Security
                    </h3>

                    <p>
                        Manage your account security.
                    </p>

                </div>


                <div class="card-body">


                    <div class="security-item">

                        <div class="security-info">

                            <h4>
                                Password
                            </h4>

                            <p>
                                Last changed 30 days ago
                            </p>

                        </div>

                        <a
                            href="#"
                            class="security-link"
                        >
                            Change
                        </a>

                    </div>


                    <div class="security-item">

                        <div class="security-info">

                            <h4>
                                Two-Factor Authentication
                            </h4>

                            <p>
                                Add extra protection to your account.
                            </p>

                        </div>

                        <a
                            href="#"
                            class="security-link"
                        >
                            Enable
                        </a>

                    </div>


                    <div class="security-item">

                        <div class="security-info">

                            <h4>
                                Login Sessions
                            </h4>

                            <p>
                                Manage active devices and sessions.
                            </p>

                        </div>

                        <a
                            href="#"
                            class="security-link"
                        >
                            View
                        </a>

                    </div>

                </div>

            </div>


            <!-- RECENT ACTIVITY -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Recent Activity
                    </h3>

                    <p>
                        Your recent account activity.
                    </p>

                </div>


                <div class="card-body">


                    <div class="activity-item">

                        <div class="activity-icon">
                            ✓
                        </div>

                        <div class="activity-text">

                            Logged into the admin dashboard

                            <span class="activity-time">
                                Today, 10:42 PM
                            </span>

                        </div>

                    </div>


                    <div class="activity-item">

                        <div class="activity-icon">
                            ✓
                        </div>

                        <div class="activity-text">

                            Updated profile information

                            <span class="activity-time">
                                Yesterday, 4:18 PM
                            </span>

                        </div>

                    </div>


                    <div class="activity-item">

                        <div class="activity-icon">
                            ✓
                        </div>

                        <div class="activity-text">

                            Changed account password

                            <span class="activity-time">
                                30 days ago
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection