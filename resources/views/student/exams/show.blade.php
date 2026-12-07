@extends('layouts/student')
@section('title', 'show fee')
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            border-bottom: 1px solid #273244;
            font-size: 20px;
            font-weight: bold;
        }

        .logo span {
            color: #4f46e5;
            margin-right: 8px;
        }

        .nav {
            padding: 20px 12px;
        }

        .nav-title {
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            margin: 18px 10px 8px;
        }

        .nav a {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .nav a:hover,
        .nav a.active {
            background: #4f46e5;
            color: white;
        }

        /* MAIN */

        .main {
           width: 100%;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 28px;
        }

        .menu-btn {
            display: none;
            border: none;
            background: none;
            font-size: 25px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #4f46e5;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .profile-info small {
            display: block;
            color: #6b7280;
            margin-top: 3px;
        }

        .content {
            padding: 28px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 9px;
        }

        .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
        }

        /* DOCUMENT */

        .exam-document {
            max-width: 1050px;
            margin: auto;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .exam-header {
            padding: 30px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
        }

        .school h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .school p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
        }

        .exam-title {
            text-align: right;
        }

        .exam-title h1 {
            color: #4f46e5;
            font-size: 28px;
            margin-bottom: 7px;
        }

        .exam-code {
            color: #6b7280;
            font-size: 13px;
        }

        /* INFO */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: #fafafa;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item {
            padding: 20px;
            border-right: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-right: none;
        }

        .info-item span {
            display: block;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-item strong {
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        /* CLASSES */

        .section {
            padding: 25px 30px;
        }

        .section h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .class-list {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .class-tag {
            padding: 8px 12px;
            background: #eef2ff;
            color: #4338ca;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        /* TABLE */

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
        }

        .schedule-table th,
        .schedule-table td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .schedule-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .subject-name {
            font-weight: bold;
        }

        .marks {
            font-weight: bold;
        }

        /* INSTRUCTIONS */

        .instructions {
            margin: 0 30px 25px;
            background: #f9fafb;
            border-radius: 8px;
            padding: 18px;
        }

        .instructions h4 {
            margin-bottom: 7px;
            font-size: 13px;
        }

        .instructions p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9ca3af;
            font-size: 11px;
            border-top: 1px solid #e5e7eb;
        }

        /* RESPONSIVE */

        @media(max-width:900px) {

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width:800px) {

            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-btn {
                display: block;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .exam-header {
                flex-direction: column;
                gap: 20px;
            }

            .exam-title {
                text-align: left;
            }

        }

        @media(max-width:600px) {

            .content {
                padding: 12px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-item {
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }

            .section {
                padding: 20px 18px;
                overflow-x: auto;
            }

            .schedule-table {
                min-width: 700px;
            }

            .instructions {
                margin-left: 18px;
                margin-right: 18px;
            }

            .profile-info {
                display: none;
            }

        }

        /* PRINT */

        @media print {

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .page-header,
            .no-print {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .exam-document {
                border: none;
                max-width: none;
            }

        }

    </style>


@section('content')

<div class="main">

    <main class="content">

        <div class="page-header">

            <div>

                <h1>Examination Details</h1>

                <p>
                    View examination session and subject schedule.
                </p>

            </div>

            <div class="actions no-print">

                <a href="exams-index.html">

                    <button class="btn btn-secondary">
                        ← Back
                    </button>

                </a>

                <a href="exams-edit.html">

                    <button class="btn btn-secondary">
                        ✎ Edit
                    </button>

                </a>

                <button
                    class="btn btn-primary"
                    onclick="printExam()"
                >
                    🖨 Print
                </button>

            </div>

        </div>

        <section class="exam-document">

            <!-- HEADER -->

            <div class="exam-header">

                <div class="school">

                    <h2>
                        EduManage International School
                    </h2>

                    <p>
                        25 Education Avenue, Abuja, Nigeria<br>
                        Phone: +234 800 000 0000<br>
                        Email: info@edumanage.edu.ng
                    </p>

                </div>

                <div class="exam-title">

                    <h1>
                        EXAMINATION
                    </h1>

                    <div class="exam-code">
                        EXM-2026-001
                    </div>

                </div>

            </div>

            <!-- INFORMATION -->

            <div class="info-grid">

                <div class="info-item">

                    <span>Examination</span>

                    <strong>
                        First Term Examination
                    </strong>

                </div>

                <div class="info-item">

                    <span>Academic Year</span>

                    <strong>
                        2026/2027
                    </strong>

                </div>

                <div class="info-item">

                    <span>Term</span>

                    <strong>
                        First Term
                    </strong>

                </div>

                <div class="info-item">

                    <span>Status</span>

                    <span class="status">
                        Scheduled
                    </span>

                </div>

            </div>

            <!-- CLASSES -->

            <div class="section">

                <h3>Classes</h3>

                <div class="class-list">

                    <span class="class-tag">JSS 1</span>
                    <span class="class-tag">JSS 2</span>
                    <span class="class-tag">JSS 3</span>
                    <span class="class-tag">SS 1</span>
                    <span class="class-tag">SS 2</span>
                    <span class="class-tag">SS 3</span>

                </div>

            </div>

            <!-- SCHEDULE -->

            <div class="section">

                <h3>Examination Schedule</h3>

                <div style="overflow-x:auto;">

                    <table class="schedule-table">

                        <thead>

                            <tr>

                                <th>#</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Duration</th>
                                <th>Max Marks</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>1</td>

                                <td class="subject-name">
                                    Mathematics
                                </td>

                                <td>
                                    October 12, 2026
                                </td>

                                <td>
                                    09:00 AM
                                </td>

                                <td>
                                    11:00 AM
                                </td>

                                <td>
                                    2 Hours
                                </td>

                                <td class="marks">
                                    100
                                </td>

                            </tr>

                            <tr>

                                <td>2</td>

                                <td class="subject-name">
                                    English Language
                                </td>

                                <td>
                                    October 13, 2026
                                </td>

                                <td>
                                    09:00 AM
                                </td>

                                <td>
                                    11:00 AM
                                </td>

                                <td>
                                    2 Hours
                                </td>

                                <td class="marks">
                                    100
                                </td>

                            </tr>

                            <tr>

                                <td>3</td>

                                <td class="subject-name">
                                    Biology
                                </td>

                                <td>
                                    October 14, 2026
                                </td>

                                <td>
                                    09:00 AM
                                </td>

                                <td>
                                    11:00 AM
                                </td>

                                <td>
                                    2 Hours
                                </td>

                                <td class="marks">
                                    100
                                </td>

                            </tr>

                            <tr>

                                <td>4</td>

                                <td class="subject-name">
                                    Physics
                                </td>

                                <td>
                                    October 15, 2026
                                </td>

                                <td>
                                    09:00 AM
                                </td>

                                <td>
                                    11:00 AM
                                </td>

                                <td>
                                    2 Hours
                                </td>

                                <td class="marks">
                                    100
                                </td>

                            </tr>

                            <tr>

                                <td>5</td>

                                <td class="subject-name">
                                    Chemistry
                                </td>

                                <td>
                                    October 16, 2026
                                </td>

                                <td>
                                    09:00 AM
                                </td>

                                <td>
                                    11:00 AM
                                </td>

                                <td>
                                    2 Hours
                                </td>

                                <td class="marks">
                                    100
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- INSTRUCTIONS -->

            <div class="instructions">

                <h4>
                    Examination Instructions
                </h4>

                <p>
                    Students must arrive at least 30 minutes
                    before the examination. Students are required
                    to bring their examination materials and
                    school identification cards.
                </p>

            </div>

            <div class="footer">

                EduManage International School —
                School Management System

            </div>

        </section>

    </main>

</div>

<script>

    function toggleSidebar() {

        document
            .getElementById("sidebar")
            .classList
            .toggle("show");

    }

    function printExam() {

        window.print();

    }

</script>

@endsection