@extends('layouts/student')
@section('title', 'show subject result')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Arial, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    /* =========================
   SIDEBAR
========================= */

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
        font-size: 19px;
        font-weight: 700;
    }

    .logo span {
        color: #60a5fa;
        margin-right: 9px;
    }

    .menu-title {
        color: #9ca3af;
        font-size: 11px;
        text-transform: uppercase;
        padding: 22px 22px 8px;
        letter-spacing: .7px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        margin: 3px 10px;
        border-radius: 8px;
        color: #d1d5db;
        font-size: 14px;
        transition: .2s;
    }

    .nav-link:hover,
    .nav-link.active {
        background: #2563eb;
        color: white;
    }

    .nav-icon {
        width: 22px;
        text-align: center;
    }

    /* =========================
   MAIN
========================= */

    .main {
        width: 100%;
    }

    /* =========================
   TOPBAR
========================= */

    .topbar {
        height: 70px;
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title {
        font-size: 20px;
        font-weight: 700;
    }

    .menu-toggle {
        display: none;
        border: none;
        background: #f3f4f6;
        border-radius: 7px;
        width: 40px;
        height: 40px;
        cursor: pointer;
        font-size: 20px;
    }

    .top-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .notification {
        position: relative;
        font-size: 20px;
        cursor: pointer;
    }

    .notification-badge {
        position: absolute;
        top: -7px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: 9px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .avatar {
        width: 38px;
        height: 38px;
        background: #2563eb;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .profile-text strong {
        display: block;
        font-size: 13px;
    }

    .profile-text small {
        color: #6b7280;
        font-size: 11px;
    }

    /* =========================
   CONTENT
========================= */

    .content {
        padding: 28px;
        max-width: 1400px;
        margin: auto;
    }

    /* =========================
   HEADER
========================= */

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .page-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .back-button {
        width: 40px;
        height: 40px;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
    }

    .page-header h1 {
        font-size: 25px;
    }

    .page-header p {
        color: #6b7280;
        margin-top: 5px;
        font-size: 13px;
    }

    .header-actions {
        display: flex;
        gap: 9px;
    }

    /* =========================
   BUTTONS
========================= */

    .btn {
        border: none;
        border-radius: 7px;
        padding: 11px 16px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-secondary {
        background: white;
        border: 1px solid #d1d5db;
        color: #374151;
    }

    .btn-secondary:hover {
        background: #f9fafb;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    /* =========================
   RESULT HERO
========================= */

    .result-hero {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .student-profile {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .student-avatar {
        width: 65px;
        height: 65px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
    }

    .student-name {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
    }

    .student-admission {
        color: #6b7280;
        font-size: 12px;
        margin-top: 4px;
    }

    .result-status {
        text-align: right;
    }

    .status-badge {
        display: inline-flex;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #ecfdf5;
        color: #059669;
    }

    .status-date {
        display: block;
        color: #9ca3af;
        font-size: 11px;
        margin-top: 7px;
    }

    /* =========================
   GRID
========================= */

    .result-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    /* =========================
   CARD
========================= */

    .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 11px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-header h3 {
        font-size: 15px;
    }

    .card-body {
        padding: 20px;
    }

    /* =========================
   SUBJECT
========================= */

    .subject-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .subject-name {
        font-size: 22px;
        font-weight: 700;
    }

    .subject-code {
        color: #6b7280;
        font-size: 12px;
        margin-top: 4px;
    }

    .grade-box {
        width: 75px;
        height: 75px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .grade-box strong {
        font-size: 27px;
    }

    .grade-box span {
        font-size: 10px;
        color: #6b7280;
    }

    /* =========================
   SCORE CARDS
========================= */

    .score-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 13px;
    }

    .score-card {
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 9px;
        padding: 18px;
    }

    .score-card span {
        color: #6b7280;
        font-size: 11px;
        display: block;
        margin-bottom: 7px;
    }

    .score-card strong {
        font-size: 22px;
        color: #111827;
    }

    .score-card small {
        color: #9ca3af;
        font-size: 10px;
    }

    /* =========================
   PERFORMANCE
========================= */

    .performance-row {
        margin-bottom: 18px;
    }

    .performance-row:last-child {
        margin-bottom: 0;
    }

    .performance-top {
        display: flex;
        justify-content: space-between;
        margin-bottom: 7px;
        font-size: 12px;
    }

    .performance-top span:last-child {
        font-weight: 700;
    }

    .progress {
        width: 100%;
        height: 8px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        border-radius: 20px;
        width: 0;
        background: #2563eb;
        transition: width 1s ease;
    }

    /* =========================
   INFORMATION
========================= */

    .info-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 13px;
    }

    .info-item {
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 8px;
        padding: 14px;
    }

    .info-item span {
        display: block;
        color: #6b7280;
        font-size: 10px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .info-item strong {
        font-size: 13px;
        color: #111827;
    }

    /* =========================
   REMARK
========================= */

    .remark {
        background: #eff6ff;
        border: 1px solid #dbeafe;
        padding: 16px;
        border-radius: 9px;
    }

    .remark-title {
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .remark p {
        color: #4b5563;
        font-size: 13px;
        line-height: 1.6;
    }

    /* =========================
   RESULT SUMMARY
========================= */

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-item span {
        color: #6b7280;
        font-size: 12px;
    }

    .summary-item strong {
        font-size: 13px;
    }

    /* =========================
   TIMELINE
========================= */

    .timeline {
        position: relative;
    }

    .timeline-item {
        position: relative;
        padding-left: 25px;
        padding-bottom: 20px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-item::before {
        content: "";
        position: absolute;
        left: 5px;
        top: 5px;
        width: 9px;
        height: 9px;
        background: #2563eb;
        border-radius: 50%;
    }

    .timeline-item:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 9px;
        top: 14px;
        width: 1px;
        height: calc(100% - 8px);
        background: #dbeafe;
    }

    .timeline-item strong {
        font-size: 12px;
        display: block;
    }

    .timeline-item span {
        color: #9ca3af;
        font-size: 10px;
        display: block;
        margin-top: 3px;
    }

    /* =========================
   TOAST
========================= */

    .toast {
        position: fixed;
        right: 25px;
        bottom: 25px;
        background: #111827;
        color: white;
        padding: 13px 17px;
        border-radius: 8px;
        font-size: 12px;
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
        transition: .3s;
        z-index: 5000;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* =========================
   MODAL
========================= */

    .modal {
        position: fixed;
        inset: 0;
        background: rgba(17, 24, 39, .55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 4000;
        padding: 20px;
    }

    .modal.show {
        display: flex;
    }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 410px;
        border-radius: 12px;
        padding: 25px;
    }

    .modal-box h3 {
        margin-bottom: 8px;
    }

    .modal-box p {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 20px;
    }

    /* =========================
   RESPONSIVE
========================= */

    @media(max-width: 1000px) {

        .result-grid {
            grid-template-columns: 1fr;
        }

    }

    @media(max-width: 768px) {

        .sidebar {
            transform: translateX(-100%);
            transition: .3s;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main {
            margin-left: 0;
        }

        .menu-toggle {
            display: block;
        }

        .content {
            padding: 18px;
        }

        .page-header {
            align-items: flex-start;
            gap: 15px;
        }

        .result-hero {
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
        }

        .result-status {
            text-align: left;
        }

        .score-grid {
            grid-template-columns: 1fr;
        }

        .info-list {
            grid-template-columns: 1fr;
        }

        .header-actions {
            flex-wrap: wrap;
        }

        .profile-text {
            display: none;
        }
    }
</style>

@section('content')
    <!-- =========================
         MAIN
    ========================= -->

    <main class="main">
        <!-- CONTENT -->

        <section class="content">


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div class="page-header-left">

                    <button class="back-button" id="backButton">
                        ←
                    </button>

                    <div>

                        <h1>
                            Result Details
                        </h1>

                        <p>
                            View your complete subject examination result.
                        </p>

                    </div>

                </div>


                <div class="header-actions">

                    <button class="btn btn-secondary" id="printButton">
                        🖨 Print
                    </button>

                    <button class="btn btn-primary" id="downloadButton">
                        ↓ Download Result
                    </button>

                </div>

            </div>


            <!-- STUDENT HERO -->

            <div class="result-hero">

                <div class="student-profile">

                    <div class="student-avatar">
                        CC
                    </div>

                    <div>

                        <div class="student-name">
                            Chimako Chima
                        </div>

                        <div class="student-admission">
                            Admission No: ADM-2026-001
                        </div>

                    </div>

                </div>


                <div class="result-status">

                    <span class="status-badge">
                        ✓ Published
                    </span>

                    <span class="status-date">
                        Published on 14 September 2026
                    </span>

                </div>

            </div>


            <div class="result-grid">


                <!-- LEFT COLUMN -->

                <div>


                    <!-- SUBJECT RESULT -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Subject Performance
                            </h3>

                            <span class="status-badge">
                                Excellent
                            </span>

                        </div>


                        <div class="card-body">

                            <div class="subject-section">

                                <div>

                                    <div class="subject-name">
                                        Mathematics
                                    </div>

                                    <div class="subject-code">
                                        Subject Code: MAT-JSS2
                                    </div>

                                </div>


                                <div class="grade-box">

                                    <strong>
                                        A
                                    </strong>

                                    <span>
                                        Grade
                                    </span>

                                </div>

                            </div>


                            <!-- SCORES -->

                            <div class="score-grid">

                                <div class="score-card">

                                    <span>
                                        Continuous Assessment
                                    </span>

                                    <strong>
                                        35
                                    </strong>

                                    <small>
                                        / 40
                                    </small>

                                </div>


                                <div class="score-card">

                                    <span>
                                        Examination
                                    </span>

                                    <strong>
                                        50
                                    </strong>

                                    <small>
                                        / 60
                                    </small>

                                </div>


                                <div class="score-card">

                                    <span>
                                        Total Score
                                    </span>

                                    <strong>
                                        85
                                    </strong>

                                    <small>
                                        / 100
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- PERFORMANCE BREAKDOWN -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Performance Breakdown
                            </h3>

                        </div>


                        <div class="card-body">


                            <div class="performance-row">

                                <div class="performance-top">

                                    <span>
                                        Continuous Assessment
                                    </span>

                                    <span>
                                        35 / 40
                                    </span>

                                </div>

                                <div class="progress">

                                    <div class="progress-bar" data-width="87.5"></div>

                                </div>

                            </div>


                            <div class="performance-row">

                                <div class="performance-top">

                                    <span>
                                        Examination
                                    </span>

                                    <span>
                                        50 / 60
                                    </span>

                                </div>

                                <div class="progress">

                                    <div class="progress-bar" data-width="83.3"></div>

                                </div>

                            </div>


                            <div class="performance-row">

                                <div class="performance-top">

                                    <span>
                                        Overall Score
                                    </span>

                                    <span>
                                        85 / 100
                                    </span>

                                </div>

                                <div class="progress">

                                    <div class="progress-bar" data-width="85"></div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- RESULT INFORMATION -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Examination Information
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="info-list">

                                <div class="info-item">

                                    <span>
                                        Academic Year
                                    </span>

                                    <strong>
                                        2026 / 2027
                                    </strong>

                                </div>


                                <div class="info-item">

                                    <span>
                                        Term
                                    </span>

                                    <strong>
                                        First Term
                                    </strong>

                                </div>


                                <div class="info-item">

                                    <span>
                                        Class
                                    </span>

                                    <strong>
                                        JSS 2A
                                    </strong>

                                </div>


                                <div class="info-item">

                                    <span>
                                        Exam Session
                                    </span>

                                    <strong>
                                        First Term Examination
                                    </strong>

                                </div>


                                <div class="info-item">

                                    <span>
                                        Teacher
                                    </span>

                                    <strong>
                                        Mr. John Smith
                                    </strong>

                                </div>


                                <div class="info-item">

                                    <span>
                                        Total Marks
                                    </span>

                                    <strong>
                                        100
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- TEACHER REMARK -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Teacher's Remark
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="remark">

                                <div class="remark-title">
                                    Performance Comment
                                </div>

                                <p>
                                    Excellent performance. You have demonstrated
                                    a very good understanding of the topics covered
                                    during the term. Keep up the good work and
                                    continue practicing advanced algebra problems.
                                </p>

                            </div>

                        </div>

                    </div>


                </div>


                <!-- RIGHT COLUMN -->

                <div>


                    <!-- RESULT SUMMARY -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Result Summary
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="summary-item">

                                <span>
                                    Total Score
                                </span>

                                <strong>
                                    85 / 100
                                </strong>

                            </div>


                            <div class="summary-item">

                                <span>
                                    Grade
                                </span>

                                <strong>
                                    A
                                </strong>

                            </div>


                            <div class="summary-item">

                                <span>
                                    Grade Point
                                </span>

                                <strong>
                                    5.0
                                </strong>

                            </div>


                            <div class="summary-item">

                                <span>
                                    Position
                                </span>

                                <strong>
                                    3rd
                                </strong>

                            </div>


                            <div class="summary-item">

                                <span>
                                    Class Average
                                </span>

                                <strong>
                                    71%
                                </strong>

                            </div>


                            <div class="summary-item">

                                <span>
                                    Result Status
                                </span>

                                <strong style="color:#059669;">
                                    Passed
                                </strong>

                            </div>

                        </div>

                    </div>


                    <!-- GRADE INFORMATION -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Grade Information
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="summary-item">

                                <span>
                                    70 - 100
                                </span>

                                <strong>
                                    A
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>
                                    60 - 69
                                </span>

                                <strong>
                                    B
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>
                                    50 - 59
                                </span>

                                <strong>
                                    C
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>
                                    45 - 49
                                </span>

                                <strong>
                                    D
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>
                                    Below 45
                                </span>

                                <strong>
                                    F
                                </strong>

                            </div>

                        </div>

                    </div>


                    <!-- RESULT TIMELINE -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Result Timeline
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="timeline">

                                <div class="timeline-item">

                                    <strong>
                                        Examination Completed
                                    </strong>

                                    <span>
                                        10 September 2026
                                    </span>

                                </div>


                                <div class="timeline-item">

                                    <strong>
                                        Result Entered
                                    </strong>

                                    <span>
                                        12 September 2026
                                    </span>

                                </div>


                                <div class="timeline-item">

                                    <strong>
                                        Result Reviewed
                                    </strong>

                                    <span>
                                        13 September 2026
                                    </span>

                                </div>


                                <div class="timeline-item">

                                    <strong>
                                        Result Published
                                    </strong>

                                    <span>
                                        14 September 2026
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </section>

    </main>


    <!-- TOAST -->

    <div class="toast" id="toast"></div>


    <!-- DELETE/INFO MODAL -->

    <div class="modal" id="infoModal">

        <div class="modal-box">

            <h3 id="modalTitle">
                Result Information
            </h3>

            <p id="modalMessage">
                Your result information.
            </p>

            <div class="modal-actions">

                <button class="btn btn-primary" id="closeModal">
                    Close
                </button>

            </div>

        </div>

    </div>


    <script>
        /* =========================
       ELEMENTS
    ========================= */

        const sidebar =
            document.getElementById("sidebar");

        const menuToggle =
            document.getElementById("menuToggle");

        const backButton =
            document.getElementById("backButton");

        const printButton =
            document.getElementById("printButton");

        const downloadButton =
            document.getElementById("downloadButton");

        const notification =
            document.getElementById("notification");

        const toast =
            document.getElementById("toast");

        const infoModal =
            document.getElementById("infoModal");

        const closeModal =
            document.getElementById("closeModal");


        /* =========================
           MOBILE SIDEBAR
        ========================= */

        menuToggle.addEventListener("click", function() {

            sidebar.classList.toggle("open");

        });


        /* =========================
           BACK BUTTON
        ========================= */

        backButton.addEventListener("click", function() {

            window.history.back();

        });


        /* =========================
           PROGRESS BARS
        ========================= */

        document.querySelectorAll(".progress-bar").forEach(function(bar) {

            const width =
                bar.getAttribute("data-width");

            setTimeout(function() {

                bar.style.width = width + "%";

            }, 200);

        });


        /* =========================
           PRINT
        ========================= */

        printButton.addEventListener("click", function() {

            window.print();

        });


        /* =========================
           DOWNLOAD
        ========================= */

        downloadButton.addEventListener("click", function() {

            showToast(
                "Result download started."
            );

        });


        /* =========================
           NOTIFICATION
        ========================= */

        notification.addEventListener("click", function() {

            showModal(
                "Notifications",
                "You have 3 new notifications."
            );

        });


        /* =========================
           MODAL
        ========================= */

        closeModal.addEventListener("click", function() {

            infoModal.classList.remove("show");

        });


        infoModal.addEventListener("click", function(event) {

            if (event.target === infoModal) {

                infoModal.classList.remove("show");

            }

        });


        /* =========================
           MODAL FUNCTION
        ========================= */

        function showModal(title, message) {

            document.getElementById("modalTitle").textContent =
                title;

            document.getElementById("modalMessage").textContent =
                message;

            infoModal.classList.add("show");

        }


        /* =========================
           TOAST
        ========================= */

        function showToast(message) {

            toast.textContent =
                message;

            toast.classList.add("show");

            setTimeout(function() {

                toast.classList.remove("show");

            }, 2500);

        }


        /* =========================
           ESCAPE KEY
        ========================= */

        document.addEventListener("keydown", function(event) {

            if (event.key === "Escape") {

                infoModal.classList.remove("show");

            }

        });
    </script>

@endsection
