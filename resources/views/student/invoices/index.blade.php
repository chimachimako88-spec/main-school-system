@extends('layouts/student')
@section('title', 'index invoice')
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
            justify-content: center;
            align-items: center;
            margin-right: 10px;
            font-weight: bold;
        }

        .logo h2 {
            font-size: 18px;
        }

        .menu-title {
            color: #9ca3af;
            font-size: 11px;
            padding: 24px 22px 10px;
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
            align-items: center;
            justify-content: space-between;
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

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info span {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-top: 3px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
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

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 12px;
            color: #6b7280;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .stat-card h3 {
            margin-top: 10px;
            font-size: 23px;
        }

        .stat-note {
            margin-top: 5px;
            font-size: 11px;
            color: #16a34a;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* FILTER */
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
            color: #6b7280;
            font-size: 12px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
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

        .invoice-number {
            color: #2563eb;
            font-weight: bold;
        }

        .student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 35px;
            height: 35px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: bold;
        }

        .student-name {
            font-weight: 600;
        }

        .student-id {
            color: #9ca3af;
            font-size: 10px;
            margin-top: 3px;
        }

        .amount {
            font-weight: bold;
        }

        .due {
            color: #dc2626;
            font-weight: bold;
        }

        .paid {
            color: #16a34a;
            font-weight: bold;
        }

        .balance {
            color: #d97706;
            font-weight: bold;
        }

        .badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .paid-badge {
            background: #dcfce7;
            color: #15803d;
        }

        .pending-badge {
            background: #fef3c7;
            color: #b45309;
        }

        .overdue-badge {
            background: #fee2e2;
            color: #b91c1c;
        }

        .partial-badge {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* ACTIONS */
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
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .view {
            color: #2563eb;
        }

        .edit {
            color: #d97706;
        }

        .print {
            color: #16a34a;
        }

        /* PAGINATION */
        .pagination {
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-text {
            color: #6b7280;
            font-size: 12px;
        }

        .pages {
            display: flex;
            gap: 5px;
        }

        .page {
            width: 32px;
            height: 32px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            cursor: pointer;
        }

        .page.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-area {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 700px) {

            .sidebar {
                width: 70px;
            }

            .logo h2,
            .menu-title,
            .nav-link span:not(.nav-icon) {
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
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>

@section('content')
<!-- MAIN -->
<main class="main">

    <header class="topbar">

        <h1>Invoices</h1>

        <div class="user-area">

            <div class="user-info">
                <strong>Admin User</strong>
                <span>Administrator</span>
            </div>

            <div class="avatar">AU</div>

        </div>

    </header>


    <section class="content">

        <!-- PAGE HEADER -->
        <div class="page-heading">

            <div>
                <h2>Invoice Management</h2>
                <p>
                    Create, manage and monitor student invoices.
                </p>
            </div>

            <a
                href="invoice-create.html"
                class="btn btn-primary">
                + Create Invoice
            </a>

        </div>


        <!-- STATS -->
        <div class="stats">

            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Total Invoices
                    </span>

                    <div class="stat-icon">▧</div>

                </div>

                <h3>1,426</h3>

                <div class="stat-note">
                    ↑ 14.2% this month
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Total Invoiced
                    </span>

                    <div class="stat-icon">₦</div>

                </div>

                <h3>₦42.8M</h3>

                <div class="stat-note">
                    ↑ 8.7% this month
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Amount Paid
                    </span>

                    <div class="stat-icon">✓</div>

                </div>

                <h3>₦31.5M</h3>

                <div class="stat-note">
                    73.6% collected
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Outstanding
                    </span>

                    <div class="stat-icon">◷</div>

                </div>

                <h3>₦11.3M</h3>

                <div class="stat-note">
                    26.4% outstanding
                </div>

            </div>

        </div>


        <!-- FILTER -->
        <div class="card">

            <div class="filter-area">

                <input
                    type="text"
                    id="searchInput"
                    class="input"
                    placeholder="Search invoice number or student..."
                >

                <select id="statusFilter">

                    <option value="">
                        All Status
                    </option>

                    <option value="Paid">
                        Paid
                    </option>

                    <option value="Pending">
                        Pending
                    </option>

                    <option value="Partial">
                        Partially Paid
                    </option>

                    <option value="Overdue">
                        Overdue
                    </option>

                </select>


                <select id="classFilter">

                    <option value="">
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


                <select id="termFilter">

                    <option value="">
                        All Terms
                    </option>

                    <option value="First Term">
                        First Term
                    </option>

                    <option value="Second Term">
                        Second Term
                    </option>

                    <option value="Third Term">
                        Third Term
                    </option>

                </select>


                <button
                    class="btn btn-primary"
                    onclick="filterInvoices()">

                    Filter

                </button>

            </div>

        </div>


        <!-- TABLE -->
        <div class="card">

            <div class="table-header">

                <h3>Invoice List</h3>

                <span id="invoiceCount">
                    Showing 6 invoices
                </span>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Invoice</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Term</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                    </thead>


                    <tbody id="invoiceTable">

                        <!-- ROW 1 -->
                        <tr
                            data-status="Paid"
                            data-class="SS 2A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00451
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        JC
                                    </div>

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

                            <td>SS 2A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦250,000
                            </td>

                            <td class="paid">
                                ₦250,000
                            </td>

                            <td class="balance">
                                ₦0
                            </td>

                            <td>
                                30 Sep 2026
                            </td>

                            <td>
                                <span class="badge paid-badge">
                                    Paid
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="invoice-show.html"
                                        class="action-btn view"
                                        title="View">
                                        👁
                                    </a>

                                    <a
                                        href="invoice-edit.html"
                                        class="action-btn edit"
                                        title="Edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()"
                                        title="Print">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ROW 2 -->
                        <tr
                            data-status="Partial"
                            data-class="SS 1A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00450
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        AM
                                    </div>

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

                            <td>SS 1A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦220,000
                            </td>

                            <td class="paid">
                                ₦150,000
                            </td>

                            <td class="balance">
                                ₦70,000
                            </td>

                            <td>
                                30 Sep 2026
                            </td>

                            <td>
                                <span class="badge partial-badge">
                                    Partial
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="invoice-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="invoice-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ROW 3 -->
                        <tr
                            data-status="Pending"
                            data-class="JSS 2A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00449
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        DO
                                    </div>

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

                            <td>JSS 2A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦180,000
                            </td>

                            <td class="paid">
                                ₦0
                            </td>

                            <td class="balance">
                                ₦180,000
                            </td>

                            <td>
                                30 Sep 2026
                            </td>

                            <td>
                                <span class="badge pending-badge">
                                    Pending
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="invoice-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="invoice-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ROW 4 -->
                        <tr
                            data-status="Overdue"
                            data-class="JSS 1A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00448
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        SO
                                    </div>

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

                            <td>JSS 1A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦160,000
                            </td>

                            <td class="paid">
                                ₦0
                            </td>

                            <td class="balance">
                                ₦160,000
                            </td>

                            <td class="due">
                                01 Sep 2026
                            </td>

                            <td>
                                <span class="badge overdue-badge">
                                    Overdue
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="invoice-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="invoice-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ROW 5 -->
                        <tr
                            data-status="Paid"
                            data-class="SS 2A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00447
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        EO
                                    </div>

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

                            <td>SS 2A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦200,000
                            </td>

                            <td class="paid">
                                ₦200,000
                            </td>

                            <td class="balance">
                                ₦0
                            </td>

                            <td>
                                30 Sep 2026
                            </td>

                            <td>
                                <span class="badge paid-badge">
                                    Paid
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="invoice-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="invoice-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ROW 6 -->
                        <tr
                            data-status="Pending"
                            data-class="SS 1A"
                            data-term="First Term">

                            <td>
                                <span class="invoice-number">
                                    INV-2026-00446
                                </span>
                            </td>

                            <td>

                                <div class="student">

                                    <div class="student-avatar">
                                        PA
                                    </div>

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

                            <td>SS 1A</td>

                            <td>First Term</td>

                            <td class="amount">
                                ₦210,000
                            </td>

                            <td class="paid">
                                ₦0
                            </td>

                            <td class="balance">
                                ₦210,000
                            </td>

                            <td>
                                30 Sep 2026
                            </td>

                            <td>
                                <span class="badge pending-badge">
                                    Pending
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="invoice-show.html"
                                       class="action-btn view">
                                        👁
                                    </a>

                                    <a href="invoice-edit.html"
                                       class="action-btn edit">
                                        ✎
                                    </a>

                                    <button
                                        class="action-btn print"
                                        onclick="printInvoice()">
                                        🖨
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="pagination">

                <div class="pagination-text">
                    Showing 1 to 6 of 1,426 invoices
                </div>

                <div class="pages">

                    <button class="page active">
                        1
                    </button>

                    <button class="page">
                        2
                    </button>

                    <button class="page">
                        3
                    </button>

                    <button class="page">
                        4
                    </button>

                    <button class="page">
                        5
                    </button>

                    <button class="page">
                        ›
                    </button>

                </div>

            </div>

        </div>

    </section>

</main>


<script>

function filterInvoices() {

    const search =
        document
            .getElementById("searchInput")
            .value
            .toLowerCase();

    const status =
        document
            .getElementById("statusFilter")
            .value;

    const className =
        document
            .getElementById("classFilter")
            .value;

    const term =
        document
            .getElementById("termFilter")
            .value;

    const rows =
        document.querySelectorAll(
            "#invoiceTable tr"
        );

    let visible = 0;

    rows.forEach(row => {

        const text =
            row.innerText.toLowerCase();

        const rowStatus =
            row.dataset.status;

        const rowClass =
            row.dataset.class;

        const rowTerm =
            row.dataset.term;

        const matchesSearch =
            text.includes(search);

        const matchesStatus =
            !status ||
            rowStatus === status;

        const matchesClass =
            !className ||
            rowClass === className;

        const matchesTerm =
            !term ||
            rowTerm === term;

        if (
            matchesSearch &&
            matchesStatus &&
            matchesClass &&
            matchesTerm
        ) {

            row.style.display = "";
            visible++;

        } else {

            row.style.display = "none";

        }

    });

    document
        .getElementById("invoiceCount")
        .innerText =
        `Showing ${visible} invoice${visible !== 1 ? "s" : ""}`;

}


document
    .getElementById("searchInput")
    .addEventListener(
        "keyup",
        filterInvoices
    );


function printInvoice() {

    window.location.href =
        "invoice-show.html";

}

</script>
@endsection