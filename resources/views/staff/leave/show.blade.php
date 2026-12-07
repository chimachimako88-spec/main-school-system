@extends('layouts/staff')
@section('title'. 'show leave')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: #fff;
            overflow-y: auto;
        }

        .logo {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            border-bottom: 1px solid #273142;
        }

        .logo strong {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .logo small {
            display: block;
            color: #9ca3af;
            font-size: 10px;
            margin-top: 4px;
        }

        .nav {
            padding: 20px 12px;
        }

        .nav-title {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            margin: 22px 12px 8px;
            text-transform: uppercase;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            border-radius: 8px;
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 4px;
            transition: .2s;
        }

        .nav a:hover,
        .nav a.active {
            background: #2563eb;
            color: #fff;
        }

        .nav .material-symbols-outlined {
            font-size: 20px;
        }

        /* ================= MAIN ================= */

        .main {
           width: 100%;
           padding: 1rem;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .search {
            position: relative;
            width: 320px;
        }

        .search input {
            width: 100%;
            padding: 11px 15px 11px 42px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .search .material-symbols-outlined {
            position: absolute;
            left: 13px;
            top: 10px;
            color: #9ca3af;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn {
            position: relative;
            color: #4b5563;
            cursor: pointer;
        }

        .notification-count {
            position: absolute;
            top: -7px;
            right: -8px;
            width: 16px;
            height: 16px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile strong {
            font-size: 13px;
        }

        .profile small {
            color: #6b7280;
            font-size: 11px;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 28px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 700;
        }

        .page-header p {
            margin-top: 6px;
            color: #6b7280;
            font-size: 13px;
        }

        .header-actions {
            display: flex;
            gap: 8px;
        }

        /* ================= BUTTONS ================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-dark {
            background: #111827;
            color: #fff;
        }

        /* ================= CARDS ================= */

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 16px;
            font-weight: 600;
        }

        .card-body {
            padding: 24px;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-flex;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .approved {
            background: #dcfce7;
            color: #15803d;
        }

        /* ================= SUMMARY ================= */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .summary-box {
            padding: 18px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            border-radius: 10px;
        }

        .summary-box label {
            display: block;
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 7px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .summary-box strong {
            font-size: 15px;
        }

        /* ================= DETAILS ================= */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            column-gap: 40px;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid #eef0f3;
        }

        .detail-item label {
            display: block;
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 14px;
            color: #1f2937;
        }

        /* ================= REASON ================= */

        .reason-text {
            font-size: 14px;
            line-height: 1.8;
            color: #4b5563;
        }

        /* ================= TIMELINE ================= */

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 8px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: #e5e7eb;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 28px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -35px;
            top: 2px;
            width: 18px;
            height: 18px;
            background: #2563eb;
            border: 4px solid #dbeafe;
            border-radius: 50%;
        }

        .timeline-item h4 {
            font-size: 13px;
            margin-bottom: 6px;
        }

        .timeline-item p {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
        }

        /* ================= LEAVE PERIOD ================= */

        .leave-period {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
        }

        .date-box {
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-align: center;
        }

        .date-box span {
            display: block;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .date-box strong {
            font-size: 16px;
        }

        .arrow {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ================= FOOTER ================= */

        .page-footer {
            text-align: center;
            color: #9ca3af;
            font-size: 11px;
            padding: 20px 0;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 1000px) {

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width: 800px) {

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }

            .search {
                width: 220px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .leave-period {
                grid-template-columns: 1fr;
            }

            .arrow {
                margin: auto;
                transform: rotate(90deg);
            }

        }

        @media(max-width: 600px) {

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-actions {
                flex-wrap: wrap;
            }

            .top-actions {
                gap: 10px;
            }

            .profile div {
                display: none;
            }

        }

        /* ================= PRINT ================= */

        @media print {

            .sidebar,
            .topbar,
            .header-actions {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            body {
                background: #fff;
            }

            .card {
                border: 1px solid #ccc;
                break-inside: avoid;
            }

        }

    </style>

@section('content')

<main class="main">


    <!-- CONTENT -->

    <section class="content">

        <!-- PAGE HEADER -->

        <div class="page-header">

            <div>

                <h1>
                    Leave Request Details
                </h1>

                <p>
                    View complete information about this staff leave request.
                </p>

            </div>

            <div class="header-actions">

                <a href="#" class="btn btn-secondary">

                    <span class="material-symbols-outlined">
                        arrow_back
                    </span>

                    Back
                </a>

                <button class="btn btn-dark">

                    <span class="material-symbols-outlined">
                        print
                    </span>

                    Print
                </button>

                <a href="#" class="btn btn-primary">

                    <span class="material-symbols-outlined">
                        edit
                    </span>

                    Edit
                </a>

                <button class="btn btn-danger">

                    <span class="material-symbols-outlined">
                        delete
                    </span>

                    Delete
                </button>

            </div>

        </div>


        <!-- ================= SUMMARY ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Request Summary
                </h3>

                <span class="status pending">
                    Pending
                </span>

            </div>

            <div class="card-body">

                <div class="summary-grid">

                    <div class="summary-box">

                        <label>
                            Request ID
                        </label>

                        <strong>
                            LR-001
                        </strong>

                    </div>

                    <div class="summary-box">

                        <label>
                            Staff Member
                        </label>

                        <strong>
                            John Doe
                        </strong>

                    </div>

                    <div class="summary-box">

                        <label>
                            Leave Type
                        </label>

                        <strong>
                            Annual Leave
                        </strong>

                    </div>

                    <div class="summary-box">

                        <label>
                            Duration
                        </label>

                        <strong>
                            5 Days
                        </strong>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================= STAFF DETAILS ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Staff & Leave Information
                </h3>

            </div>

            <div class="card-body">

                <div class="details-grid">

                    <div class="detail-item">

                        <label>
                            Staff Name
                        </label>

                        <strong>
                            John Doe
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Staff Number
                        </label>

                        <strong>
                            STF-001
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Department
                        </label>

                        <strong>
                            Teaching
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Leave Type
                        </label>

                        <strong>
                            Annual Leave
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Priority
                        </label>

                        <strong>
                            Medium
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Status
                        </label>

                        <strong>
                            Pending
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Submitted On
                        </label>

                        <strong>
                            September 10, 2026
                        </strong>

                    </div>

                    <div class="detail-item">

                        <label>
                            Request ID
                        </label>

                        <strong>
                            LR-001
                        </strong>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================= LEAVE PERIOD ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Leave Period
                </h3>

            </div>

            <div class="card-body">

                <div class="leave-period">

                    <div class="date-box">

                        <span>
                            Start Date
                        </span>

                        <strong>
                            September 21, 2026
                        </strong>

                    </div>

                    <div class="arrow">

                        <span class="material-symbols-outlined">
                            arrow_forward
                        </span>

                    </div>

                    <div class="date-box">

                        <span>
                            End Date
                        </span>

                        <strong>
                            September 25, 2026
                        </strong>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================= REASON ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Reason for Leave
                </h3>

            </div>

            <div class="card-body">

                <p class="reason-text">

                    I am requesting annual leave to spend time with
                    my family during the specified period. I will
                    complete all important assignments and ensure
                    that my responsibilities are properly handed over
                    before the beginning of my leave.

                </p>

            </div>

        </div>


        <!-- ================= NOTES ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Additional Notes
                </h3>

            </div>

            <div class="card-body">

                <p class="reason-text">

                    All urgent teaching responsibilities have been
                    planned for before the leave period. The staff
                    member has also informed the department head
                    about the requested absence.

                </p>

            </div>

        </div>


        <!-- ================= TIMELINE ================= -->

        <div class="card">

            <div class="card-header">

                <h3>
                    Request Timeline
                </h3>

            </div>

            <div class="card-body">

                <div class="timeline">

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <h4>
                            Leave Request Submitted
                        </h4>

                        <p>
                            September 10, 2026 at 10:30 AM
                        </p>

                    </div>

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <h4>
                            Leave Period
                        </h4>

                        <p>
                            September 21, 2026 to
                            September 25, 2026
                        </p>

                    </div>

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <h4>
                            Current Status
                        </h4>

                        <p>
                            This leave request is currently
                            waiting for approval.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <div class="page-footer">

            BANG HS Staff Management System
            &copy; 2026

        </div>

    </section>

</main>
@endsection
