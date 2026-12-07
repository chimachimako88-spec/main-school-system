@extends('layouts/admin')
@section('title', 'payment index')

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
            justify-content: space-between;
            align-items: center;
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
            background: #4f46e5;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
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

        /* BUTTON */
        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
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

        .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-top: 9px;
        }

        .stat-icon {
            float: right;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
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

        /* FILTER */
        .filters {
            display: flex;
            gap: 10px;
        }

        input,
        select {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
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
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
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

        .student-name {
            font-weight: 600;
        }

        .amount {
            font-weight: bold;
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 5px 10px;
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

        .failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .cash {
            background: #e0f2fe;
            color: #075985;
        }

        .online {
            background: #ede9fe;
            color: #5b21b6;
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
            background: #f3f4f6;
            border-radius: 6px;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #e5e7eb;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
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

<main class="main">

<header class="topbar">

    <h2>Payment Management</h2>

    <div class="profile">
        <span>Administrator</span>

        <div class="avatar">
            A
        </div>
    </div>

</header>

<section class="content">

<div class="page-header">

    <div>
        <h1>Payments</h1>
        <p>
            Manage student payments and financial transactions.
        </p>
    </div>

    <a href="payment-create.html">
        <button class="btn btn-primary">
            + Make Payment
        </button>
    </a>

</div>

<!-- STATISTICS -->

<div class="stats">

    <div class="stat-card">

        <div class="stat-icon">
            ₦
        </div>

        <span class="stat-label">
            Total Collected
        </span>

        <h3>
            ₦8,450,000
        </h3>

    </div>

    <div class="stat-card">

        <div class="stat-icon">
            ✓
        </div>

        <span class="stat-label">
            Successful Payments
        </span>

        <h3>
            342
        </h3>

    </div>

    <div class="stat-card">

        <div class="stat-icon">
            ⏳
        </div>

        <span class="stat-label">
            Pending Payments
        </span>

        <h3>
            18
        </h3>

    </div>

    <div class="stat-card">

        <div class="stat-icon">
            ₦
        </div>

        <span class="stat-label">
            Outstanding
        </span>

        <h3>
            ₦1,250,000
        </h3>

    </div>

</div>

<!-- PAYMENT TABLE -->

<div class="card">

<div class="card-header">

    <h3>
        Payment Transactions
    </h3>

    <div class="filters">

        <input
            type="text"
            id="searchInput"
            placeholder="Search student or reference..."
        >

        <select id="statusFilter">

            <option value="all">
                All Status
            </option>

            <option value="paid">
                Paid
            </option>

            <option value="pending">
                Pending
            </option>

            <option value="failed">
                Failed
            </option>

        </select>

        <select id="methodFilter">

            <option value="all">
                All Methods
            </option>

            <option value="cash">
                Cash
            </option>

            <option value="online">
                Online
            </option>

        </select>

    </div>

</div>

<div class="table-container">

<table>

<thead>

<tr>
    <th>Student</th>
    <th>Reference</th>
    <th>Invoice</th>
    <th>Amount</th>
    <th>Method</th>
    <th>Date</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

</thead>

<tbody id="paymentTable">

<tr
    data-status="paid"
    data-method="online"
>

<td class="student-name">
    John Doe
</td>

<td>
    PAY-2026-00124
</td>

<td>
    INV-2026-0031
</td>

<td class="amount">
    ₦75,000
</td>

<td>
    <span class="badge online">
        Online
    </span>
</td>

<td>
    08 Sep 2026
</td>

<td>
    <span class="badge paid">
        Paid
    </span>
</td>

<td>

<div class="actions">

<button
    class="action-btn"
    onclick="viewPayment()"
>
    👁
</button>

<button
    class="action-btn"
    onclick="editPayment()"
>
    ✏
</button>

</div>

</td>

</tr>


<tr
    data-status="paid"
    data-method="cash"
>

<td class="student-name">
    Mary Johnson
</td>

<td>
    PAY-2026-00123
</td>

<td>
    INV-2026-0030
</td>

<td class="amount">
    ₦60,000
</td>

<td>
    <span class="badge cash">
        Cash
    </span>
</td>

<td>
    08 Sep 2026
</td>

<td>
    <span class="badge paid">
        Paid
    </span>
</td>

<td>

<div class="actions">

<button
    class="action-btn"
    onclick="viewPayment()"
>
    👁
</button>

<button
    class="action-btn"
    onclick="editPayment()"
>
    ✏
</button>

</div>

</td>

</tr>


<tr
    data-status="pending"
    data-method="online"
>

<td class="student-name">
    David Williams
</td>

<td>
    PAY-2026-00122
</td>

<td>
    INV-2026-0029
</td>

<td class="amount">
    ₦85,000
</td>

<td>
    <span class="badge online">
        Online
    </span>
</td>

<td>
    07 Sep 2026
</td>

<td>
    <span class="badge pending">
        Pending
    </span>
</td>

<td>

<div class="actions">

<button
    class="action-btn"
    onclick="viewPayment()"
>
    👁
</button>

<button
    class="action-btn"
    onclick="editPayment()"
>
    ✏
</button>

</div>

</td>

</tr>


<tr
    data-status="failed"
    data-method="online"
>

<td class="student-name">
    Sarah James
</td>

<td>
    PAY-2026-00121
</td>

<td>
    INV-2026-0028
</td>

<td class="amount">
    ₦50,000
</td>

<td>
    <span class="badge online">
        Online
    </span>
</td>

<td>
    06 Sep 2026
</td>

<td>
    <span class="badge failed">
        Failed
    </span>
</td>

<td>

<div class="actions">

<button
    class="action-btn"
    onclick="viewPayment()"
>
    👁
</button>

<button
    class="action-btn"
    onclick="editPayment()"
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

const statusFilter =
    document.getElementById("statusFilter");

const methodFilter =
    document.getElementById("methodFilter");

const rows =
    document.querySelectorAll(
        "#paymentTable tr"
    );


function filterPayments() {

    const search =
        searchInput.value.toLowerCase();

    const status =
        statusFilter.value;

    const method =
        methodFilter.value;

    rows.forEach(row => {

        const text =
            row.innerText.toLowerCase();

        const rowStatus =
            row.dataset.status;

        const rowMethod =
            row.dataset.method;

        const matchesSearch =
            text.includes(search);

        const matchesStatus =
            status === "all" ||
            rowStatus === status;

        const matchesMethod =
            method === "all" ||
            rowMethod === method;

        row.style.display =
            matchesSearch &&
            matchesStatus &&
            matchesMethod
                ? ""
                : "none";

    });

}


searchInput.addEventListener(
    "input",
    filterPayments
);

statusFilter.addEventListener(
    "change",
    filterPayments
);

methodFilter.addEventListener(
    "change",
    filterPayments
);


function viewPayment() {

    window.location.href =
        "payment-show.html";

}


function editPayment() {

    window.location.href =
        "payment-edit.html";

}

</script>

@endsection