@extends('layouts/staff')
@section('title', 'leave history')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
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
        select {
            font: inherit;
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
            padding: 22px 14px;
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            padding: 5px 14px 25px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            margin-bottom: 20px;
        }

        .logo h2 {
            font-size: 23px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .logo span {
            display: block;
            margin-top: 5px;
            color: #9ca3af;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .menu-title {
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            padding: 0 14px;
            margin: 23px 0 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 8px;
            color: #cbd5e1;
            font-size: 13px;
            margin-bottom: 4px;
            transition: .2s;
        }

        .nav-link:hover {
            background: #1f2937;
            color: #fff;
        }

        .nav-link.active {
            background: #2563eb;
            color: #fff;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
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
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .top-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .mobile-menu {
            display: none;
            border: none;
            background: #f3f4f6;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
        }

        .search-box {
            width: 280px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            height: 40px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            border-radius: 8px;
            padding: 0 14px 0 38px;
            outline: none;
            font-size: 13px;
        }

        .search-box input:focus {
            border-color: #2563eb;
            background: #fff;
        }

        .search-icon {
            position: absolute;
            left: 13px;
            top: 11px;
            color: #9ca3af;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .top-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
        }

        .notification-dot {
            position: absolute;
            width: 7px;
            height: 7px;
            background: #ef4444;
            border-radius: 50%;
            top: 8px;
            right: 8px;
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

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            color: #9ca3af;
            font-size: 10px;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            gap: 20px;
        }

        .page-header h1 {
            font-size: 25px;
            color: #111827;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 13px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff;
            border: 1px solid #e5e7eb;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 12px;
            cursor: pointer;
        }

        .back-btn:hover {
            background: #f9fafb;
        }

        /* ================= STAFF CARD ================= */

        .staff-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            gap: 20px;
        }

        .staff-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .staff-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }

        .staff-details h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .staff-details p {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .staff-meta {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .meta-item small {
            display: block;
            color: #9ca3af;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .meta-item strong {
            font-size: 12px;
            color: #374151;
        }

        /* ================= STATISTICS ================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-title {
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .stat-card h3 {
            font-size: 25px;
            color: #111827;
        }

        .stat-card p {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 5px;
        }

        /* ================= FILTERS ================= */

        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            height: 40px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 11px;
            outline: none;
            font-size: 12px;
            color: #374151;
            background: #fff;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        .clear-btn {
            height: 40px;
            padding: 0 15px;
            border: 1px solid #d1d5db;
            background: #fff;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
        }

        .clear-btn:hover {
            background: #f9fafb;
        }

        /* ================= TABLE ================= */

        .table-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 15px;
        }

        .record-count {
            color: #6b7280;
            font-size: 11px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 13px 18px;
            white-space: nowrap;
        }

        td {
            padding: 15px 18px;
            border-top: 1px solid #f0f1f3;
            font-size: 12px;
            white-space: nowrap;
        }

        tr:hover td {
            background: #fafafa;
        }

        .leave-name {
            font-weight: 600;
            color: #111827;
        }

        .date-text {
            color: #4b5563;
        }

        .days {
            font-weight: 600;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .status.approved {
            background: #dcfce7;
            color: #15803d;
        }

        .status.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status.rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .action-btn {
            border: none;
            background: #eff6ff;
            color: #2563eb;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #dbeafe;
        }

        /* ================= EMPTY STATE ================= */

        .empty-state {
            display: none;
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: #9ca3af;
            font-size: 20px;
        }

        .empty-state h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .empty-state p {
            color: #9ca3af;
            font-size: 12px;
        }

        /* ================= MOBILE ================= */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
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

            .mobile-menu {
                display: block;
            }

            .search-box {
                display: none;
            }

            .content {
                padding: 20px;
            }

            .staff-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .staff-meta {
                width: 100%;
            }
        }

        @media (max-width: 550px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 0 15px;
            }

            .profile-info {
                display: none;
            }

            .page-header {
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .content {
                padding: 15px;
            }

            .staff-meta {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
        }
    </style>
@section('content')
    <!-- ================= MAIN ================= -->

    <main class="main">
        <!-- CONTENT -->

        <section class="content">

            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>
                    <h1>Leave History</h1>
                    <p>
                        View and manage the complete leave history of this staff member.
                    </p>
                </div>

                <button class="back-btn" onclick="history.back()">
                    ← Back
                </button>

            </div>

            <!-- STAFF INFORMATION -->

            <div class="staff-card">

                <div class="staff-info">

                    <div class="staff-avatar">
                        JD
                    </div>

                    <div class="staff-details">
                        <h2>John Doe</h2>
                        <p>Staff ID: STF-001</p>
                        <p>Mathematics Teacher · Teaching Department</p>
                    </div>

                </div>

                <div class="staff-meta">

                    <div class="meta-item">
                        <small>Employment Status</small>
                        <strong>Active</strong>
                    </div>

                    <div class="meta-item">
                        <small>Join Date</small>
                        <strong>January 15, 2022</strong>
                    </div>

                    <div class="meta-item">
                        <small>Current Year</small>
                        <strong>2026</strong>
                    </div>

                </div>

            </div>

            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-top">
                        <span class="stat-title">Total Leave Requests</span>
                        <div class="stat-icon">📋</div>
                    </div>

                    <h3 id="totalRequests">6</h3>
                    <p>All submitted requests</p>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <span class="stat-title">Approved Leave</span>
                        <div class="stat-icon">✓</div>
                    </div>

                    <h3 id="approvedRequests">4</h3>
                    <p>Successfully approved</p>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <span class="stat-title">Days Taken</span>
                        <div class="stat-icon">📅</div>
                    </div>

                    <h3 id="daysTaken">16</h3>
                    <p>Total approved leave days</p>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <span class="stat-title">Remaining Days</span>
                        <div class="stat-icon">⏳</div>
                    </div>

                    <h3 id="remainingDays">14</h3>
                    <p>Available annual leave</p>

                </div>

            </div>

            <!-- FILTERS -->

            <div class="filter-card">

                <div class="filter-grid">

                    <div class="form-group">

                        <label>Search</label>

                        <input
                            type="text"
                            class="form-control"
                            id="searchInput"
                            placeholder="Search by leave type, reason..."
                        >

                    </div>

                    <div class="form-group">

                        <label>Leave Type</label>

                        <select class="form-control" id="leaveType">
                            <option value="">All Types</option>
                            <option value="Annual Leave">Annual Leave</option>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Study Leave">Study Leave</option>
                            <option value="Maternity Leave">Maternity Leave</option>
                            <option value="Emergency Leave">Emergency Leave</option>
                        </select>

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select class="form-control" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="Approved">Approved</option>
                            <option value="Pending">Pending</option>
                            <option value="Rejected">Rejected</option>
                        </select>

                    </div>

                    <div class="form-group">

                        <label>Year</label>

                        <select class="form-control" id="yearFilter">
                            <option value="">All Years</option>
                            <option value="2026">2026</option>
                            <option value="2025">2025</option>
                            <option value="2024">2024</option>
                        </select>

                    </div>

                    <button class="clear-btn" id="clearFilters">
                        Clear
                    </button>

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-card">

                <div class="table-header">

                    <h2>Leave Records</h2>

                    <span class="record-count" id="recordCount">
                        Showing 6 records
                    </span>

                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody id="leaveTable">

                            <tr data-type="Annual Leave"
                                data-status="Approved"
                                data-year="2026">

                                <td class="leave-name">
                                    Annual Leave
                                </td>

                                <td class="date-text">
                                    Sep 21, 2026
                                </td>

                                <td class="date-text">
                                    Sep 25, 2026
                                </td>

                                <td class="days">
                                    5
                                </td>

                                <td>
                                    Family vacation
                                </td>

                                <td>
                                    <span class="status approved">
                                        Approved
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-001')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                            <tr data-type="Sick Leave"
                                data-status="Approved"
                                data-year="2026">

                                <td class="leave-name">
                                    Sick Leave
                                </td>

                                <td class="date-text">
                                    Aug 10, 2026
                                </td>

                                <td class="date-text">
                                    Aug 12, 2026
                                </td>

                                <td class="days">
                                    3
                                </td>

                                <td>
                                    Medical treatment
                                </td>

                                <td>
                                    <span class="status approved">
                                        Approved
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-002')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                            <tr data-type="Study Leave"
                                data-status="Approved"
                                data-year="2026">

                                <td class="leave-name">
                                    Study Leave
                                </td>

                                <td class="date-text">
                                    Jun 15, 2026
                                </td>

                                <td class="date-text">
                                    Jun 19, 2026
                                </td>

                                <td class="days">
                                    5
                                </td>

                                <td>
                                    Professional training
                                </td>

                                <td>
                                    <span class="status approved">
                                        Approved
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-003')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                            <tr data-type="Emergency Leave"
                                data-status="Approved"
                                data-year="2026">

                                <td class="leave-name">
                                    Emergency Leave
                                </td>

                                <td class="date-text">
                                    Apr 6, 2026
                                </td>

                                <td class="date-text">
                                    Apr 8, 2026
                                </td>

                                <td class="days">
                                    3
                                </td>

                                <td>
                                    Family emergency
                                </td>

                                <td>
                                    <span class="status approved">
                                        Approved
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-004')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                            <tr data-type="Annual Leave"
                                data-status="Pending"
                                data-year="2026">

                                <td class="leave-name">
                                    Annual Leave
                                </td>

                                <td class="date-text">
                                    Dec 21, 2026
                                </td>

                                <td class="date-text">
                                    Dec 23, 2026
                                </td>

                                <td class="days">
                                    3
                                </td>

                                <td>
                                    End of year vacation
                                </td>

                                <td>
                                    <span class="status pending">
                                        Pending
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-005')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                            <tr data-type="Sick Leave"
                                data-status="Rejected"
                                data-year="2025">

                                <td class="leave-name">
                                    Sick Leave
                                </td>

                                <td class="date-text">
                                    Nov 10, 2025
                                </td>

                                <td class="date-text">
                                    Nov 11, 2025
                                </td>

                                <td class="days">
                                    2
                                </td>

                                <td>
                                    Personal medical issue
                                </td>

                                <td>
                                    <span class="status rejected">
                                        Rejected
                                    </span>
                                </td>

                                <td>
                                    <button
                                        class="action-btn"
                                        onclick="viewLeave('LR-006')"
                                    >
                                        👁
                                    </button>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                <!-- EMPTY STATE -->

                <div class="empty-state" id="emptyState">

                    <div class="empty-icon">
                        🔍
                    </div>

                    <h3>No Leave Records Found</h3>

                    <p>
                        Try changing your search or filter options.
                    </p>

                </div>

            </div>

        </section>

    </main>

    <script>

        // ============================================
        // MOBILE SIDEBAR
        // ============================================

        const mobileMenu = document.getElementById("mobileMenu");
        const sidebar = document.getElementById("sidebar");

        mobileMenu.addEventListener("click", () => {
            sidebar.classList.toggle("show");
        });


        // ============================================
        // FILTER ELEMENTS
        // ============================================

        const searchInput = document.getElementById("searchInput");
        const globalSearch = document.getElementById("globalSearch");
        const leaveType = document.getElementById("leaveType");
        const statusFilter = document.getElementById("statusFilter");
        const yearFilter = document.getElementById("yearFilter");
        const clearFilters = document.getElementById("clearFilters");

        const rows = document.querySelectorAll("#leaveTable tr");
        const emptyState = document.getElementById("emptyState");
        const recordCount = document.getElementById("recordCount");


        // ============================================
        // FILTER FUNCTION
        // ============================================

        function filterLeaves() {

            const searchValue =
                searchInput.value.toLowerCase().trim();

            const typeValue =
                leaveType.value;

            const statusValue =
                statusFilter.value;

            const yearValue =
                yearFilter.value;

            let visibleCount = 0;

            rows.forEach(row => {

                const text =
                    row.textContent.toLowerCase();

                const type =
                    row.dataset.type;

                const status =
                    row.dataset.status;

                const year =
                    row.dataset.year;

                const matchesSearch =
                    text.includes(searchValue);

                const matchesType =
                    !typeValue || type === typeValue;

                const matchesStatus =
                    !statusValue || status === statusValue;

                const matchesYear =
                    !yearValue || year === yearValue;

                if (
                    matchesSearch &&
                    matchesType &&
                    matchesStatus &&
                    matchesYear
                ) {

                    row.style.display = "";
                    visibleCount++;

                } else {

                    row.style.display = "none";

                }

            });

            recordCount.textContent =
                `Showing ${visibleCount} record${visibleCount !== 1 ? "s" : ""}`;

            if (visibleCount === 0) {
                emptyState.style.display = "block";
            } else {
                emptyState.style.display = "none";
            }

        }


        // ============================================
        // SEARCH
        // ============================================

        searchInput.addEventListener(
            "input",
            filterLeaves
        );

        globalSearch.addEventListener(
            "input",
            () => {

                searchInput.value =
                    globalSearch.value;

                filterLeaves();

            }
        );


        // ============================================
        // SELECT FILTERS
        // ============================================

        leaveType.addEventListener(
            "change",
            filterLeaves
        );

        statusFilter.addEventListener(
            "change",
            filterLeaves
        );

        yearFilter.addEventListener(
            "change",
            filterLeaves
        );


        // ============================================
        // CLEAR FILTERS
        // ============================================

        clearFilters.addEventListener(
            "click",
            () => {

                searchInput.value = "";
                globalSearch.value = "";
                leaveType.value = "";
                statusFilter.value = "";
                yearFilter.value = "";

                filterLeaves();

            }
        );


        // ============================================
        // VIEW LEAVE
        // ============================================

        function viewLeave(id) {

            // In Laravel, this can later become:
            // window.location.href = `/leave-requests/${id}`;

            alert(
                "Viewing Leave Request: " + id
            );

        }


        // ============================================
        // INITIAL FILTER
        // ============================================

        filterLeaves();

    </script>

@endsection