@extends('layouts/parent')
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

        .icon {
            width: 22px;
            text-align: center;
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
            justify-content: space-between;
            align-items: center;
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
            cursor: pointer;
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
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .profile-info small {
            color: #6b7280;
            display: block;
            margin-top: 2px;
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
            font-size: 26px;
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
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-card h3 {
            font-size: 23px;
            margin-top: 14px;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin-top: 5px;
        }

        /* TABLE CARD */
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
            gap: 15px;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .filters {
            display: flex;
            gap: 10px;
        }

        .search {
            position: relative;
        }

        .search input,
        .filters select {
            height: 40px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 12px;
            outline: none;
            background: white;
        }

        .search input {
            width: 250px;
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
            border-collapse: collapse;
            min-width: 950px;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #4338ca;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .student-name {
            font-weight: 600;
        }

        .student-class {
            color: #6b7280;
            font-size: 11px;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            border: 1px solid #e5e7eb;
            background: white;
            width: 32px;
            height: 32px;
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

        /* MOBILE */
        @media (max-width: 1000px) {
            .stats {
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

            .menu-btn {
                display: block;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 18px;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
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

        @media (max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .profile-info {
                display: none;
            }

            .page-header {
                flex-direction: column;
            }
        }
    </style>

@section('content')
<!-- MAIN -->
<div class="main">


    <main class="content">

        <div class="page-header">

            <div>
                <h1>Fees</h1>
                <p>Manage school fees and fee structures.</p>
            </div>

            <a href="fees-create.html">
                <button class="btn btn-primary">+ Create Fee</button>
            </a>

        </div>

        <!-- STATISTICS -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Total Fee Records</p>
                        <h3>248</h3>
                    </div>

                    <div class="stat-icon">💰</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Total Expected</p>
                        <h3>₦24.8M</h3>
                    </div>

                    <div class="stat-icon">📈</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Total Collected</p>
                        <h3>₦18.6M</h3>
                    </div>

                    <div class="stat-icon">✓</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Outstanding</p>
                        <h3>₦6.2M</h3>
                    </div>

                    <div class="stat-icon">⚠</div>
                </div>
            </div>

        </section>

        <!-- TABLE -->
        <section class="table-card">

            <div class="table-header">

                <h3>Fee Records</h3>

                <div class="filters">

                    <div class="search">
                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search student or fee..."
                        >
                    </div>

                    <select id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="paid">Paid</option>
                        <option value="pending">Pending</option>
                        <option value="overdue">Overdue</option>
                    </select>

                    <select id="termFilter">
                        <option value="all">All Terms</option>
                        <option value="first">First Term</option>
                        <option value="second">Second Term</option>
                        <option value="third">Third Term</option>
                    </select>

                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Fee ID</th>
                            <th>Student</th>
                            <th>Fee Type</th>
                            <th>Term</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="feeTable">

                        <tr data-status="paid" data-term="first">

                            <td>FEE-2026-001</td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">DJ</div>

                                    <div>
                                        <div class="student-name">
                                            David Johnson
                                        </div>

                                        <div class="student-class">
                                            JSS 2A
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Tuition Fee</td>
                            <td>First Term</td>
                            <td>₦150,000</td>
                            <td>₦150,000</td>
                            <td>₦0</td>

                            <td>
                                <span class="badge paid">Paid</span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="fees-show.html">
                                        <button class="action-btn">👁</button>
                                    </a>

                                    <a href="fees-edit.html">
                                        <button class="action-btn">✎</button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteFee(this)"
                                    >
                                        🗑
                                    </button>

                                </div>
                            </td>

                        </tr>

                        <tr data-status="pending" data-term="first">

                            <td>FEE-2026-002</td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">AM</div>

                                    <div>
                                        <div class="student-name">
                                            Amanda Michael
                                        </div>

                                        <div class="student-class">
                                            SS 1B
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Tuition Fee</td>
                            <td>First Term</td>
                            <td>₦180,000</td>
                            <td>₦100,000</td>
                            <td>₦80,000</td>

                            <td>
                                <span class="badge pending">Pending</span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="fees-show.html">
                                        <button class="action-btn">👁</button>
                                    </a>

                                    <a href="fees-edit.html">
                                        <button class="action-btn">✎</button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteFee(this)"
                                    >
                                        🗑
                                    </button>
                                </div>
                            </td>

                        </tr>

                        <tr data-status="overdue" data-term="second">

                            <td>FEE-2026-003</td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">JO</div>

                                    <div>
                                        <div class="student-name">
                                            John Okoro
                                        </div>

                                        <div class="student-class">
                                            JSS 3A
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Tuition Fee</td>
                            <td>Second Term</td>
                            <td>₦160,000</td>
                            <td>₦50,000</td>
                            <td>₦110,000</td>

                            <td>
                                <span class="badge overdue">Overdue</span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="fees-show.html">
                                        <button class="action-btn">👁</button>
                                    </a>

                                    <a href="fees-edit.html">
                                        <button class="action-btn">✎</button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteFee(this)"
                                    >
                                        🗑
                                    </button>
                                </div>
                            </td>

                        </tr>

                        <tr data-status="paid" data-term="second">

                            <td>FEE-2026-004</td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">SA</div>

                                    <div>
                                        <div class="student-name">
                                            Sarah Adams
                                        </div>

                                        <div class="student-class">
                                            SS 2A
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Tuition Fee</td>
                            <td>Second Term</td>
                            <td>₦200,000</td>
                            <td>₦200,000</td>
                            <td>₦0</td>

                            <td>
                                <span class="badge paid">Paid</span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="fees-show.html">
                                        <button class="action-btn">👁</button>
                                    </a>

                                    <a href="fees-edit.html">
                                        <button class="action-btn">✎</button>
                                    </a>

                                    <button
                                        class="action-btn delete"
                                        onclick="deleteFee(this)"
                                    >
                                        🗑
                                    </button>
                                </div>
                            </td>

                        </tr>

                    </tbody>

                </table>

                <div class="empty" id="emptyMessage">
                    No fee records found.
                </div>

            </div>

        </section>

    </main>

</div>

<script>

    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("show");
    }

    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");
    const termFilter = document.getElementById("termFilter");

    function filterFees() {

        const search = searchInput.value.toLowerCase();
        const status = statusFilter.value;
        const term = termFilter.value;

        const rows = document.querySelectorAll("#feeTable tr");

        let visible = 0;

        rows.forEach(row => {

            const text = row.textContent.toLowerCase();
            const rowStatus = row.dataset.status;
            const rowTerm = row.dataset.term;

            const matchesSearch = text.includes(search);
            const matchesStatus =
                status === "all" || rowStatus === status;
            const matchesTerm =
                term === "all" || rowTerm === term;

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

        document.getElementById("emptyMessage").style.display =
            visible === 0 ? "block" : "none";
    }

    searchInput.addEventListener("input", filterFees);
    statusFilter.addEventListener("change", filterFees);
    termFilter.addEventListener("change", filterFees);

    function deleteFee(button) {

        if (confirm("Are you sure you want to delete this fee record?")) {
            button.closest("tr").remove();
            alert("Fee record deleted successfully.");
        }
    }

</script>

@endsection