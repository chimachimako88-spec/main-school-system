<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transactions - School Management System</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           LAYOUT
        ========================== */

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================== */

        .sidebar {
            width: 250px;
            background: #111827;
            color: #fff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
        }

        .logo {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            border-bottom: 1px solid #273142;
            font-size: 20px;
            font-weight: 700;
        }

        .logo span {
            color: #4f8cff;
            margin-right: 8px;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .menu-title {
            color: #7f8da3;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #1d4ed8;
            color: #fff;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
        }

        /* =========================
           MAIN
        ========================== */

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        /* =========================
           TOPBAR
        ========================== */

        .topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification {
            width: 38px;
            height: 38px;
            background: #f3f4f6;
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

        .profile-avatar {
            width: 38px;
            height: 38px;
            background: #2563eb;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
        }

        .profile-info small {
            color: #6b7280;
            font-size: 11px;
        }

        /* =========================
           CONTENT
        ========================== */

        .content {
            padding: 30px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 22px;
        }

        .breadcrumb span {
            color: #111827;
            font-weight: 600;
        }

        /* =========================
           HEADER
        ========================== */

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .content-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .content-header p {
            font-size: 13px;
            color: #6b7280;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 16px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-light {
            background: #fff;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        /* =========================
           STATISTICS
        ========================== */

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
            padding: 20px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }

        .stat-change {
            margin-top: 6px;
            font-size: 11px;
            color: #16a34a;
        }

        /* =========================
           FILTER CARD
        ========================== */

        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 6px;
        }

        .filter-control {
            width: 100%;
            height: 40px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 12px;
            background: #fff;
            outline: none;
        }

        .filter-control:focus {
            border-color: #2563eb;
        }

        /* =========================
           TABLE
        ========================== */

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
            font-size: 16px;
        }

        .table-count {
            font-size: 12px;
            color: #6b7280;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        thead {
            background: #f9fafb;
        }

        th {
            padding: 13px 18px;
            text-align: left;
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 700;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 15px 18px;
            font-size: 12px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .transaction-id {
            color: #2563eb;
            font-weight: 600;
        }

        .student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 11px;
        }

        .student-info strong {
            display: block;
            font-size: 12px;
        }

        .student-info small {
            display: block;
            color: #6b7280;
            margin-top: 3px;
            font-size: 10px;
        }

        .amount {
            font-weight: 700;
        }

        .amount.credit {
            color: #16a34a;
        }

        .amount.debit {
            color: #dc2626;
        }

        /* =========================
           BADGES
        ========================== */

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-success {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-warning {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-info {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* =========================
           PAYMENT METHOD
        ========================== */

        .payment-method {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .method-symbol {
            width: 25px;
            height: 25px;
            border-radius: 6px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        /* =========================
           ACTION BUTTON
        ========================== */

        .action-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 16px;
            color: #6b7280;
            padding: 5px;
        }

        .action-btn:hover {
            color: #2563eb;
        }

        /* =========================
           PAGINATION
        ========================== */

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 20px;
        }

        .pagination-info {
            font-size: 11px;
            color: #6b7280;
        }

        .pagination-buttons {
            display: flex;
            gap: 5px;
        }

        .page-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #d1d5db;
            background: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
        }

        .page-btn:hover,
        .page-btn.active {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 1200px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: repeat(3, 1fr);
            }

        }

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
            }

            .logo {
                justify-content: center;
                padding: 0;
                font-size: 0;
            }

            .logo span {
                margin: 0;
                font-size: 20px;
            }

            .menu-title,
            .menu-item span:not(.menu-icon) {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 13px;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 18px;
            }

            .profile-info {
                display: none;
            }

            .content-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .pagination {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

        }

    </style>
</head>

<body>

<div class="dashboard">

    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="sidebar">

        <div class="logo">
            <span>◆</span>
            <strong>EduManage</strong>
        </div>

        <nav class="sidebar-menu">

            <div class="menu-title">Main Menu</div>

            <a href="#" class="menu-item">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">♙</span>
                <span>Students</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">♧</span>
                <span>Teachers</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">▣</span>
                <span>Classes</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">◷</span>
                <span>Attendance</span>
            </a>

            <div class="menu-title">Finance</div>

            <a href="#" class="menu-item">
                <span class="menu-icon">₦</span>
                <span>Payments</span>
            </a>

            <a href="#" class="menu-item active">
                <span class="menu-icon">↔</span>
                <span>Transactions</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Invoices</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">▥</span>
                <span>Fee Structures</span>
            </a>

            <div class="menu-title">Academic</div>

            <a href="#" class="menu-item">
                <span class="menu-icon">▤</span>
                <span>Examinations</span>
            </a>

            <a href="#" class="menu-item">
                <span class="menu-icon">◫</span>
                <span>Report Cards</span>
            </a>

            <div class="menu-title">System</div>

            <a href="#" class="menu-item">
                <span class="menu-icon">⚙</span>
                <span>Settings</span>
            </a>

        </nav>

    </aside>


    <!-- =========================
         MAIN
    ========================== -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="page-title">
                Transactions
            </div>

            <div class="topbar-right">

                <div class="notification">
                    🔔
                </div>

                <div class="profile">

                    <div class="profile-avatar">
                        AD
                    </div>

                    <div class="profile-info">
                        <strong>Admin User</strong>
                        <small>Administrator</small>
                    </div>

                </div>

            </div>

        </header>


        <!-- CONTENT -->

        <section class="content">

            <div class="breadcrumb">
                Finance / <span>Transactions</span>
            </div>


            <!-- HEADER -->

            <div class="content-header">

                <div>

                    <h1>Transaction History</h1>

                    <p>
                        View and manage all financial transactions in the school.
                    </p>

                </div>

                <div class="header-actions">

                    <button class="btn btn-light">
                        ↓ Export
                    </button>

                    <button class="btn btn-primary">
                        + New Transaction
                    </button>

                </div>

            </div>


            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Transactions
                        </span>

                        <span class="stat-icon">
                            ↔
                        </span>

                    </div>

                    <div class="stat-value">
                        1,284
                    </div>

                    <div class="stat-change">
                        ↑ 12.5% from last month
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Income
                        </span>

                        <span class="stat-icon">
                            ↑
                        </span>

                    </div>

                    <div class="stat-value">
                        ₦12,850,000
                    </div>

                    <div class="stat-change">
                        ↑ 8.2% from last month
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Successful
                        </span>

                        <span class="stat-icon">
                            ✓
                        </span>

                    </div>

                    <div class="stat-value">
                        1,241
                    </div>

                    <div class="stat-change">
                        96.7% success rate
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Pending
                        </span>

                        <span class="stat-icon">
                            ◷
                        </span>

                    </div>

                    <div class="stat-value">
                        43
                    </div>

                    <div class="stat-change">
                        Awaiting confirmation
                    </div>

                </div>

            </div>


            <!-- FILTERS -->

            <div class="filter-card">

                <div class="filter-grid">

                    <div class="filter-group">

                        <label>Search</label>

                        <input
                            type="text"
                            class="filter-control"
                            placeholder="Transaction ID, student..."
                        >

                    </div>


                    <div class="filter-group">

                        <label>Transaction Type</label>

                        <select class="filter-control">

                            <option>All Types</option>
                            <option>Payment</option>
                            <option>Refund</option>
                            <option>Invoice</option>
                            <option>Discount</option>

                        </select>

                    </div>


                    <div class="filter-group">

                        <label>Payment Method</label>

                        <select class="filter-control">

                            <option>All Methods</option>
                            <option>Bank Transfer</option>
                            <option>Cash</option>
                            <option>POS</option>
                            <option>Online Payment</option>

                        </select>

                    </div>


                    <div class="filter-group">

                        <label>Status</label>

                        <select class="filter-control">

                            <option>All Status</option>
                            <option>Completed</option>
                            <option>Pending</option>
                            <option>Failed</option>

                        </select>

                    </div>


                    <div class="filter-group">

                        <label>Date</label>

                        <input
                            type="date"
                            class="filter-control"
                        >

                    </div>


                    <button class="btn btn-primary">
                        Filter
                    </button>

                </div>

            </div>


            <!-- TRANSACTION TABLE -->

            <div class="table-card">

                <div class="table-header">

                    <h2>All Transactions</h2>

                    <span class="table-count">
                        Showing 1–10 of 1,284 transactions
                    </span>

                </div>


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>Transaction ID</th>

                                <th>Student</th>

                                <th>Type</th>

                                <th>Description</th>

                                <th>Payment Method</th>

                                <th>Amount</th>

                                <th>Date</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>


                            <!-- ROW 1 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00452
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            JD
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                John Doe
                                            </strong>

                                            <small>
                                                ADM/2026/0012
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    School Fees
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ▣
                                        </span>

                                        Bank Transfer

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦250,000
                                    </span>
                                </td>

                                <td>
                                    Aug 25, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 2 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00451
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            MA
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Mary Adams
                                            </strong>

                                            <small>
                                                ADM/2026/0025
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    Examination Fee
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ●
                                        </span>

                                        POS

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦45,000
                                    </span>
                                </td>

                                <td>
                                    Aug 24, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 3 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00450
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            PA
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Peter Adams
                                            </strong>

                                            <small>
                                                ADM/2026/0031
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    Transport Fee
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ▤
                                        </span>

                                        Cash

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦80,000
                                    </span>
                                </td>

                                <td>
                                    Aug 23, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 4 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00449
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            SA
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Sarah Adams
                                            </strong>

                                            <small>
                                                ADM/2026/0042
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    School Fees
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ◎
                                        </span>

                                        Online Payment

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦300,000
                                    </span>
                                </td>

                                <td>
                                    Aug 22, 2026
                                </td>

                                <td>
                                    <span class="badge badge-warning">
                                        Pending
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 5 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00448
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            DA
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                David Anderson
                                            </strong>

                                            <small>
                                                ADM/2026/0049
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Refund
                                </td>

                                <td>
                                    Fee Refund
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ▣
                                        </span>

                                        Bank Transfer

                                    </div>

                                </td>

                                <td>
                                    <span class="amount debit">
                                        -₦50,000
                                    </span>
                                </td>

                                <td>
                                    Aug 21, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 6 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00447
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            EO
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Emma Okafor
                                            </strong>

                                            <small>
                                                ADM/2026/0056
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    Tuition Fee
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ●
                                        </span>

                                        POS

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦180,000
                                    </span>
                                </td>

                                <td>
                                    Aug 20, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 7 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00446
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            CO
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Chris Okoro
                                            </strong>

                                            <small>
                                                ADM/2026/0063
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    Uniform Fee
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ▤
                                        </span>

                                        Cash

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦35,000
                                    </span>
                                </td>

                                <td>
                                    Aug 19, 2026
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                            <!-- ROW 8 -->

                            <tr>

                                <td>
                                    <span class="transaction-id">
                                        TRX-2026-00445
                                    </span>
                                </td>

                                <td>

                                    <div class="student">

                                        <div class="student-avatar">
                                            AO
                                        </div>

                                        <div class="student-info">

                                            <strong>
                                                Alex Obi
                                            </strong>

                                            <small>
                                                ADM/2026/0070
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    Payment
                                </td>

                                <td>
                                    School Fees
                                </td>

                                <td>

                                    <div class="payment-method">

                                        <span class="method-symbol">
                                            ◎
                                        </span>

                                        Online Payment

                                    </div>

                                </td>

                                <td>
                                    <span class="amount credit">
                                        +₦275,000
                                    </span>
                                </td>

                                <td>
                                    Aug 18, 2026
                                </td>

                                <td>
                                    <span class="badge badge-danger">
                                        Failed
                                    </span>
                                </td>

                                <td>
                                    <button class="action-btn">
                                        ⋮
                                    </button>
                                </td>

                            </tr>


                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                <div class="pagination">

                    <div class="pagination-info">
                        Showing 1 to 8 of 1,284 transactions
                    </div>

                    <div class="pagination-buttons">

                        <button class="page-btn">
                            ‹
                        </button>

                        <button class="page-btn active">
                            1
                        </button>

                        <button class="page-btn">
                            2
                        </button>

                        <button class="page-btn">
                            3
                        </button>

                        <button class="page-btn">
                            4
                        </button>

                        <button class="page-btn">
                            5
                        </button>

                        <button class="page-btn">
                            ›
                        </button>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>