@extends('layouts/student')
@section('title', 'transaction index')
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
            border-bottom: 1px solid #263244;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }

        .logo h2 {
            font-size: 18px;
        }

        .menu-title {
            color: #9ca3af;
            font-size: 11px;
            padding: 25px 22px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 22px;
            color: #cbd5e1;
            font-size: 14px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #1d4ed8;
            color: white;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 21px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info span {
            font-size: 11px;
            color: #6b7280;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .page-heading p {
            color: #6b7280;
            font-size: 13px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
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

        .stat-label {
            color: #6b7280;
            font-size: 12px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card h3 {
            margin-top: 10px;
            font-size: 23px;
        }

        .positive {
            color: #16a34a;
            font-size: 11px;
            margin-top: 5px;
        }

        /* FILTER */
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .filter-area {
            padding: 18px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
        }

        .input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        .input:focus,
        select:focus {
            border-color: #2563eb;
        }

        /* TABLE */
        .table-header {
            padding: 18px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
        }

        .table-header h3 {
            font-size: 15px;
        }

        .table-header span {
            font-size: 12px;
            color: #6b7280;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th,
        td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .transaction-id {
            color: #2563eb;
            font-weight: bold;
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
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        .student-name {
            font-weight: 600;
        }

        .student-id {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 3px;
        }

        .amount {
            font-weight: bold;
        }

        .credit {
            color: #16a34a;
        }

        .debit {
            color: #dc2626;
        }

        .badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .completed {
            background: #dcfce7;
            color: #15803d;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn:hover {
            background: #f3f4f6;
        }

        .view {
            color: #2563eb;
        }

        .edit {
            color: #d97706;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px;
        }

        .pagination-text {
            font-size: 12px;
            color: #6b7280;
        }

        .pages {
            display: flex;
            gap: 5px;
        }

        .page {
            width: 32px;
            height: 32px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .page.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-area {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .logo h2,
            .menu-title,
            .nav-link span:not(.nav-icon),
            .user-info {
                display: none;
            }

            .logo {
                justify-content: center;
                padding: 0;
            }

            .nav-link {
                justify-content: center;
                padding: 15px 0;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-area {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }

</style>
@section('content')
<!-- MAIN -->
<main class="main">

    <header class="topbar">

        <h1>Transactions</h1>

        <div class="user-area">
            <div class="user-info">
                <strong>Admin User</strong>
                <span>Administrator</span>
            </div>

            <div class="avatar">AU</div>
        </div>

    </header>


    <section class="content">

        <!-- PAGE TITLE -->
        <div class="page-heading">

            <div>
                <h2>Transaction History</h2>
                <p>Monitor and manage all financial transactions.</p>
            </div>

            <a href="transaction-create.html" class="btn btn-primary">
                + New Transaction
            </a>

        </div>


        <!-- STATISTICS -->
        <div class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Transactions</span>
                    <div class="stat-icon">⇄</div>
                </div>

                <h3>1,248</h3>
                <div class="positive">↑ 12.5% this month</div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Credits</span>
                    <div class="stat-icon">↗</div>
                </div>

                <h3>₦18,450,000</h3>
                <div class="positive">↑ 8.4% this month</div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Debits</span>
                    <div class="stat-icon">↘</div>
                </div>

                <h3>₦6,820,000</h3>
                <div class="positive">↑ 4.2% this month</div>
            </div>


            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pending</span>
                    <div class="stat-icon">◷</div>
                </div>

                <h3>18</h3>
                <div class="positive">5 fewer than last month</div>
            </div>

        </div>


        <!-- FILTER -->
        <div class="card">

            <div class="filter-area">

                <input
                    type="text"
                    id="searchInput"
                    class="input"
                    placeholder="Search transaction ID, student name..."
                >

                <select id="typeFilter">
                    <option value="">All Types</option>
                    <option value="Credit">Credit</option>
                    <option value="Debit">Debit</option>
                </select>

                <select id="statusFilter">
                    <option value="">All Status</option>
                    <option value="Completed">Completed</option>
                    <option value="Pending">Pending</option>
                    <option value="Failed">Failed</option>
                </select>

                <select id="methodFilter">
                    <option value="">All Methods</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Card">Card</option>
                    <option value="Paystack">Paystack</option>
                </select>

                <button class="btn btn-primary" onclick="filterTransactions()">
                    Filter
                </button>

            </div>

        </div>


        <!-- TABLE -->
        <div class="card">

            <div class="table-header">
                <h3>Recent Transactions</h3>
                <span id="transactionCount">Showing 6 transactions</span>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Student</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="transactionTable">

                        <tr data-type="Credit"
                            data-status="Completed"
                            data-method="Paystack">

                            <td>
                                <span class="transaction-id">TXN-2026-00125</span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">JC</div>

                                    <div>
                                        <div class="student-name">
                                            John Chima
                                        </div>
                                        <div class="student-id">
                                            STU-10025
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>School Fees Payment</td>

                            <td>Credit</td>

                            <td class="amount credit">+₦250,000</td>

                            <td>Paystack</td>

                            <td>08 Sep 2026</td>

                            <td>
                                <span class="badge completed">
                                    Completed
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="transaction-show.html"
                                       class="action-btn view"
                                       title="View">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit"
                                       title="Edit">
                                        ✎
                                    </a>

                                </div>
                            </td>

                        </tr>


                        <tr data-type="Credit"
                            data-status="Completed"
                            data-method="Bank Transfer">

                            <td>
                                <span class="transaction-id">
                                    TXN-2026-00124
                                </span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">AM</div>

                                    <div>
                                        <div class="student-name">
                                            Amanda Michael
                                        </div>

                                        <div class="student-id">
                                            STU-10031
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Tuition Payment</td>

                            <td>Credit</td>

                            <td class="amount credit">+₦180,000</td>

                            <td>Bank Transfer</td>

                            <td>08 Sep 2026</td>

                            <td>
                                <span class="badge completed">
                                    Completed
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="transaction-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>
                                </div>
                            </td>
                        </tr>


                        <tr data-type="Debit"
                            data-status="Completed"
                            data-method="Bank Transfer">

                            <td>
                                <span class="transaction-id">
                                    TXN-2026-00123
                                </span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">DO</div>

                                    <div>
                                        <div class="student-name">
                                            David Okoro
                                        </div>

                                        <div class="student-id">
                                            STU-10018
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Refund</td>

                            <td>Debit</td>

                            <td class="amount debit">-₦50,000</td>

                            <td>Bank Transfer</td>

                            <td>07 Sep 2026</td>

                            <td>
                                <span class="badge completed">
                                    Completed
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="transaction-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>
                                </div>
                            </td>
                        </tr>


                        <tr data-type="Credit"
                            data-status="Pending"
                            data-method="Card">

                            <td>
                                <span class="transaction-id">
                                    TXN-2026-00122
                                </span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">SO</div>

                                    <div>
                                        <div class="student-name">
                                            Sarah Obi
                                        </div>

                                        <div class="student-id">
                                            STU-10045
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Registration Fee</td>

                            <td>Credit</td>

                            <td class="amount credit">+₦75,000</td>

                            <td>Card</td>

                            <td>07 Sep 2026</td>

                            <td>
                                <span class="badge pending">
                                    Pending
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="transaction-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>
                                </div>
                            </td>
                        </tr>


                        <tr data-type="Credit"
                            data-status="Completed"
                            data-method="Cash">

                            <td>
                                <span class="transaction-id">
                                    TXN-2026-00121
                                </span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">EO</div>

                                    <div>
                                        <div class="student-name">
                                            Emmanuel Obi
                                        </div>

                                        <div class="student-id">
                                            STU-10039
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>Exam Fee</td>

                            <td>Credit</td>

                            <td class="amount credit">+₦35,000</td>

                            <td>Cash</td>

                            <td>06 Sep 2026</td>

                            <td>
                                <span class="badge completed">
                                    Completed
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="transaction-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>
                                </div>
                            </td>
                        </tr>


                        <tr data-type="Credit"
                            data-status="Failed"
                            data-method="Paystack">

                            <td>
                                <span class="transaction-id">
                                    TXN-2026-00120
                                </span>
                            </td>

                            <td>
                                <div class="student">
                                    <div class="student-avatar">PA</div>

                                    <div>
                                        <div class="student-name">
                                            Peter Adams
                                        </div>

                                        <div class="student-id">
                                            STU-10052
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>School Fees Payment</td>

                            <td>Credit</td>

                            <td class="amount credit">+₦200,000</td>

                            <td>Paystack</td>

                            <td>06 Sep 2026</td>

                            <td>
                                <span class="badge failed">
                                    Failed
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="transaction-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="transaction-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="pagination">

                <div class="pagination-text">
                    Showing 1 to 6 of 1,248 transactions
                </div>

                <div class="pages">
                    <button class="page active">1</button>
                    <button class="page">2</button>
                    <button class="page">3</button>
                    <button class="page">4</button>
                    <button class="page">5</button>
                    <button class="page">›</button>
                </div>

            </div>

        </div>

    </section>

</main>


<script>

function filterTransactions() {

    const search =
        document.getElementById("searchInput").value.toLowerCase();

    const type =
        document.getElementById("typeFilter").value;

    const status =
        document.getElementById("statusFilter").value;

    const method =
        document.getElementById("methodFilter").value;

    const rows =
        document.querySelectorAll("#transactionTable tr");

    let visible = 0;

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();

        const rowType = row.dataset.type;
        const rowStatus = row.dataset.status;
        const rowMethod = row.dataset.method;

        const matchesSearch =
            text.includes(search);

        const matchesType =
            !type || rowType === type;

        const matchesStatus =
            !status || rowStatus === status;

        const matchesMethod =
            !method || rowMethod === method;

        if (
            matchesSearch &&
            matchesType &&
            matchesStatus &&
            matchesMethod
        ) {
            row.style.display = "";
            visible++;
        } else {
            row.style.display = "none";
        }

    });

    document.getElementById("transactionCount").innerText =
        `Showing ${visible} transaction${visible !== 1 ? "s" : ""}`;

}

document
    .getElementById("searchInput")
    .addEventListener("keyup", filterTransactions);

</script>
@endsection