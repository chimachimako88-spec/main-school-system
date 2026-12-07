@extends('layouts/student')
@section('title', 'show fee')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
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
            top: 0;
            left: 0;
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
            font-weight: bold;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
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

        /* TOPBAR */
        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .menu-btn {
            display: none;
            border: none;
            background: transparent;
            font-size: 25px;
            cursor: pointer;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification {
            font-size: 20px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #4f46e5;
            color: white;
            border-radius: 50%;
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

        /* CONTENT */
        .content {
            padding: 28px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h3 {
            margin-top: 10px;
            font-size: 24px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .table-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-header h3 {
            font-size: 16px;
        }

        .filters {
            display: flex;
            gap: 10px;
        }

        .search input,
        .filters select {
            height: 40px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 12px;
            background: white;
            outline: none;
        }

        .search input {
            width: 240px;
        }

        .search input:focus,
        .filters select:focus {
            border-color: #4f46e5;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f4;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .exam-name {
            font-weight: bold;
        }

        .exam-code {
            font-size: 11px;
            color: #6b7280;
            margin-top: 4px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .scheduled {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .ongoing {
            background: #fef3c7;
            color: #92400e;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #f3f4f6;
        }

        .delete:hover {
            background: #fee2e2;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #6b7280;
            display: none;
        }

        /* RESPONSIVE */
        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {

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

            .content {
                padding: 18px;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .filters {
                flex-wrap: wrap;
            }

            .search input {
                width: 100%;
            }
        }

        @media(max-width: 550px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .profile-info {
                display: none;
            }
        }
    </style>
@section('content')


<div class="main">

         

    <main class="content">

        <div class="page-header">

            <div>

                <h1>Examinations</h1>

                <p>
                    Create and manage school examination sessions.
                </p>

            </div>

            <a href="exams-create.html">
                <button class="btn btn-primary">
                    + Create Exam
                </button>
            </a>

        </div>

        <!-- STATISTICS -->

        <section class="stats">

            <div class="stat-card">

                <div class="stat-top">

                    <div>
                        <p>Total Exams</p>
                        <h3>24</h3>
                    </div>

                    <div class="stat-icon">📝</div>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div>
                        <p>Scheduled</p>
                        <h3>10</h3>
                    </div>

                    <div class="stat-icon">📅</div>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div>
                        <p>Ongoing</p>
                        <h3>4</h3>
                    </div>

                    <div class="stat-icon">⏳</div>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-top">

                    <div>
                        <p>Completed</p>
                        <h3>10</h3>
                    </div>

                    <div class="stat-icon">✓</div>

                </div>

            </div>

        </section>

        <!-- TABLE -->

        <section class="table-card">

            <div class="table-header">

                <h3>Exam Sessions</h3>

                <div class="filters">

                    <div class="search">

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search exam..."
                        >

                    </div>

                    <select id="statusFilter">

                        <option value="all">
                            All Status
                        </option>

                        <option value="scheduled">
                            Scheduled
                        </option>

                        <option value="ongoing">
                            Ongoing
                        </option>

                        <option value="completed">
                            Completed
                        </option>

                        <option value="cancelled">
                            Cancelled
                        </option>

                    </select>

                    <select id="termFilter">

                        <option value="all">
                            All Terms
                        </option>

                        <option value="first">
                            First Term
                        </option>

                        <option value="second">
                            Second Term
                        </option>

                        <option value="third">
                            Third Term
                        </option>

                    </select>

                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>Exam</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Classes</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Subjects</th>
                            <th>Status</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody id="examTable">

                        <tr
                            data-status="scheduled"
                            data-term="first"
                        >

                            <td>

                                <div class="exam-name">
                                    First Term Examination
                                </div>

                                <div class="exam-code">
                                    EXM-2026-001
                                </div>

                            </td>

                            <td>2026/2027</td>

                            <td>First Term</td>

                            <td>JSS 1 - SS 3</td>

                            <td>Oct 12, 2026</td>

                            <td>Oct 23, 2026</td>

                            <td>12</td>

                            <td>
                                <span class="badge scheduled">
                                    Scheduled
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a href="exams-show.html">
                                        <button class="action-btn">
                                            👁
                                        </button>
                                    </a>

                                    <a href="exams-edit.html">
                                        <button class="action-btn">
                                            ✎
                                        </button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteExam(this)"
                                    >
                                        🗑
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-status="ongoing"
                            data-term="second"
                        >

                            <td>

                                <div class="exam-name">
                                    Mid-Term Examination
                                </div>

                                <div class="exam-code">
                                    EXM-2026-002
                                </div>

                            </td>

                            <td>2026/2027</td>

                            <td>Second Term</td>

                            <td>JSS 1 - SS 3</td>

                            <td>Feb 09, 2027</td>

                            <td>Feb 13, 2027</td>

                            <td>10</td>

                            <td>
                                <span class="badge ongoing">
                                    Ongoing
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a href="exams-show.html">
                                        <button class="action-btn">
                                            👁
                                        </button>
                                    </a>

                                    <a href="exams-edit.html">
                                        <button class="action-btn">
                                            ✎
                                        </button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteExam(this)"
                                    >
                                        🗑
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-status="completed"
                            data-term="third"
                        >

                            <td>

                                <div class="exam-name">
                                    Third Term Examination
                                </div>

                                <div class="exam-code">
                                    EXM-2025-018
                                </div>

                            </td>

                            <td>2025/2026</td>

                            <td>Third Term</td>

                            <td>JSS 1 - SS 3</td>

                            <td>Jun 15, 2026</td>

                            <td>Jun 26, 2026</td>

                            <td>14</td>

                            <td>
                                <span class="badge completed">
                                    Completed
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a href="exams-show.html">
                                        <button class="action-btn">
                                            👁
                                        </button>
                                    </a>

                                    <a href="exams-edit.html">
                                        <button class="action-btn">
                                            ✎
                                        </button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteExam(this)"
                                    >
                                        🗑
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-status="scheduled"
                            data-term="third"
                        >

                            <td>

                                <div class="exam-name">
                                    Mock Examination
                                </div>

                                <div class="exam-code">
                                    EXM-2026-004
                                </div>

                            </td>

                            <td>2026/2027</td>

                            <td>Third Term</td>

                            <td>SS 1 - SS 3</td>

                            <td>May 04, 2027</td>

                            <td>May 14, 2027</td>

                            <td>15</td>

                            <td>
                                <span class="badge scheduled">
                                    Scheduled
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <a href="exams-show.html">
                                        <button class="action-btn">
                                            👁
                                        </button>
                                    </a>

                                    <a href="exams-edit.html">
                                        <button class="action-btn">
                                            ✎
                                        </button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteExam(this)"
                                    >
                                        🗑
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <div
                    class="empty"
                    id="emptyMessage"
                >
                    No examinations found.
                </div>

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

    const searchInput =
        document.getElementById("searchInput");

    const statusFilter =
        document.getElementById("statusFilter");

    const termFilter =
        document.getElementById("termFilter");

    function filterExams() {

        const search =
            searchInput.value.toLowerCase();

        const status =
            statusFilter.value;

        const term =
            termFilter.value;

        const rows =
            document.querySelectorAll("#examTable tr");

        let visible = 0;

        rows.forEach(row => {

            const text =
                row.textContent.toLowerCase();

            const rowStatus =
                row.dataset.status;

            const rowTerm =
                row.dataset.term;

            const matchesSearch =
                text.includes(search);

            const matchesStatus =
                status === "all" ||
                rowStatus === status;

            const matchesTerm =
                term === "all" ||
                rowTerm === term;

            if (
                matchesSearch &&
                matchesStatus &&
                matchesTerm
            ) {

                row.style.display = "";
                visible++;

            } else {

                row.style.display = "none";

            }

        });

        document.getElementById("emptyMessage")
            .style.display =
            visible === 0 ? "block" : "none";
    }

    searchInput.addEventListener(
        "input",
        filterExams
    );

    statusFilter.addEventListener(
        "change",
        filterExams
    );

    termFilter.addEventListener(
        "change",
        filterExams
    );

    function deleteExam(button) {

        if (
            confirm(
                "Are you sure you want to delete this examination?"
            )
        ) {

            button.closest("tr").remove();

            alert(
                "Examination deleted successfully."
            );

        }

    }

</script>

@endsection