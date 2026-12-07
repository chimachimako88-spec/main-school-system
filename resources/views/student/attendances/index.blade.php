@extends('layouts/student')
@section('title', 'index attendance')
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
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            overflow-y: auto;
        }

        .logo {
            padding: 22px;
            font-size: 21px;
            font-weight: bold;
            border-bottom: 1px solid #374151;
        }

        .logo span {
            color: #6366f1;
        }

        .nav {
            margin-top: 15px;
        }

        .nav-section {
            padding: 18px 22px 8px;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 22px;
            color: #d1d5db;
            font-size: 14px;
            transition: .2s;
        }

        .nav a:hover,
        .nav a.active {
            background: #312e81;
            color: white;
        }

        /* MAIN */
        .main {
            width: 100%;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar h2 {
            font-size: 20px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #4f46e5;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .content {
            padding: 30px;
        }

        /* PAGE HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        /* BUTTONS */
        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-success {
            background: #059669;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        /* STATISTICS */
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

        .stat-icon {
            float: right;
            width: 42px;
            height: 42px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h3 {
            font-size: 27px;
            margin-top: 8px;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 17px;
        }

        /* FILTERS */
        .filters {
            display: flex;
            gap: 10px;
        }

        input,
        select {
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 10px 12px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #4f46e5;
        }

        /* TABLE */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        tr:hover td {
            background: #fafafa;
        }

        .student {
            font-weight: 600;
        }

        .class-name {
            color: #4f46e5;
            font-weight: 600;
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .present {
            background: #dcfce7;
            color: #166534;
        }

        .absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .late {
            background: #fef3c7;
            color: #92400e;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            background: #f3f4f6;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #e5e7eb;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .filters {
                width: 100%;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@section('content')
<!-- MAIN -->
<main class="main">

    <header class="topbar">

        <h2>Attendance Management</h2>

        <div class="profile">
            <span>Administrator</span>
            <div class="avatar">A</div>
        </div>

    </header>

    <section class="content">

        <div class="page-header">

            <div>
                <h1>Attendance</h1>
                <p>
                    Track and manage daily student attendance.
                </p>
            </div>

            <a href="attendance-create.html">
                <button class="btn btn-primary">
                    + Mark Attendance
                </button>
            </a>

        </div>

        <!-- STATISTICS -->
        <div class="stats">

            <div class="stat-card">

                <div class="stat-icon">
                    ✓
                </div>

                <span class="stat-label">
                    Present Today
                </span>

                <h3 id="presentCount">
                    148
                </h3>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    ✕
                </div>

                <span class="stat-label">
                    Absent Today
                </span>

                <h3 id="absentCount">
                    17
                </h3>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    ⏰
                </div>

                <span class="stat-label">
                    Late Today
                </span>

                <h3 id="lateCount">
                    9
                </h3>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    %
                </div>

                <span class="stat-label">
                    Attendance Rate
                </span>

                <h3>
                    85%
                </h3>

            </div>

        </div>

        <!-- TABLE -->
        <div class="card">

            <div class="card-header">

                <h3>
                    Today's Attendance
                </h3>

                <div class="filters">

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search student..."
                    >

                    <select id="classFilter">

                        <option value="all">
                            All Classes
                        </option>

                        <option value="JSS 1A">
                            JSS 1A
                        </option>

                        <option value="JSS 2A">
                            JSS 2A
                        </option>

                        <option value="SS 1A">
                            SS 1A
                        </option>

                        <option value="SS 2A">
                            SS 2A
                        </option>

                    </select>

                    <select id="statusFilter">

                        <option value="all">
                            All Status
                        </option>

                        <option value="present">
                            Present
                        </option>

                        <option value="absent">
                            Absent
                        </option>

                        <option value="late">
                            Late
                        </option>

                    </select>

                </div>

            </div>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Student</th>
                            <th>Student ID</th>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody id="attendanceTable">

                        <tr
                            data-class="JSS 2A"
                            data-status="present"
                        >

                            <td class="student">
                                John Doe
                            </td>

                            <td>
                                STU-2026-001
                            </td>

                            <td class="class-name">
                                JSS 2A
                            </td>

                            <td>
                                08 Sep 2026
                            </td>

                            <td>
                                7:42 AM
                            </td>

                            <td>
                                <span class="badge present">
                                    Present
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <button
                                        class="action-btn"
                                        onclick="viewAttendance()"
                                    >
                                        👁
                                    </button>

                                    <button
                                        class="action-btn"
                                        onclick="editAttendance()"
                                    >
                                        ✏
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-class="JSS 2A"
                            data-status="late"
                        >

                            <td class="student">
                                Mary Johnson
                            </td>

                            <td>
                                STU-2026-002
                            </td>

                            <td class="class-name">
                                JSS 2A
                            </td>

                            <td>
                                08 Sep 2026
                            </td>

                            <td>
                                8:16 AM
                            </td>

                            <td>
                                <span class="badge late">
                                    Late
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <button
                                        class="action-btn"
                                        onclick="viewAttendance()"
                                    >
                                        👁
                                    </button>

                                    <button
                                        class="action-btn"
                                        onclick="editAttendance()"
                                    >
                                        ✏
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-class="SS 1A"
                            data-status="absent"
                        >

                            <td class="student">
                                David Williams
                            </td>

                            <td>
                                STU-2026-003
                            </td>

                            <td class="class-name">
                                SS 1A
                            </td>

                            <td>
                                08 Sep 2026
                            </td>

                            <td>
                                -
                            </td>

                            <td>
                                <span class="badge absent">
                                    Absent
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <button
                                        class="action-btn"
                                        onclick="viewAttendance()"
                                    >
                                        👁
                                    </button>

                                    <button
                                        class="action-btn"
                                        onclick="editAttendance()"
                                    >
                                        ✏
                                    </button>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-class="SS 2A"
                            data-status="present"
                        >

                            <td class="student">
                                Sarah James
                            </td>

                            <td>
                                STU-2026-004
                            </td>

                            <td class="class-name">
                                SS 2A
                            </td>

                            <td>
                                08 Sep 2026
                            </td>

                            <td>
                                7:38 AM
                            </td>

                            <td>
                                <span class="badge present">
                                    Present
                                </span>
                            </td>

                            <td>

                                <div class="actions">

                                    <button
                                        class="action-btn"
                                        onclick="viewAttendance()"
                                    >
                                        👁
                                    </button>

                                    <button
                                        class="action-btn"
                                        onclick="editAttendance()"
                                    >
                                        ✏
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>

<script>

const searchInput =
    document.getElementById("searchInput");

const classFilter =
    document.getElementById("classFilter");

const statusFilter =
    document.getElementById("statusFilter");

const rows =
    document.querySelectorAll("#attendanceTable tr");


function filterAttendance() {

    const search =
        searchInput.value.toLowerCase();

    const selectedClass =
        classFilter.value;

    const selectedStatus =
        statusFilter.value;

    rows.forEach(row => {

        const student =
            row.innerText.toLowerCase();

        const className =
            row.dataset.class;

        const status =
            row.dataset.status;

        const matchesSearch =
            student.includes(search);

        const matchesClass =
            selectedClass === "all" ||
            className === selectedClass;

        const matchesStatus =
            selectedStatus === "all" ||
            status === selectedStatus;

        row.style.display =
            matchesSearch &&
            matchesClass &&
            matchesStatus
                ? ""
                : "none";

    });

}


searchInput.addEventListener(
    "input",
    filterAttendance
);

classFilter.addEventListener(
    "change",
    filterAttendance
);

statusFilter.addEventListener(
    "change",
    filterAttendance
);


function viewAttendance() {

    window.location.href =
        "attendance-show.html";

}


function editAttendance() {

    window.location.href =
        "attendance-edit.html";

}

</script>

@endsection