@extends('layouts/admin')
@section('title', 'create transaction')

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

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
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
        }

        .nav-link {
            display: flex;
            gap: 13px;
            align-items: center;
            padding: 12px 22px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #1d4ed8;
            color: white;
        }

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

        .content {
            padding: 30px;
            max-width: 1200px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #2563eb;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #6b7280;
            font-size: 13px;
        }

        .layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h3 {
            font-size: 15px;
        }

        .card-header p {
            font-size: 11px;
            color: #6b7280;
            margin-top: 4px;
        }

        .card-body {
            padding: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 2px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .required {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 12px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .help {
            color: #9ca3af;
            font-size: 10px;
            margin-top: 5px;
        }

        .type-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .type-option {
            border: 1px solid #d1d5db;
            padding: 13px;
            border-radius: 7px;
            cursor: pointer;
            text-align: center;
            font-size: 13px;
        }

        .type-option.active {
            border-color: #2563eb;
            background: #eff6ff;
            color: #2563eb;
            font-weight: bold;
        }

        .summary {
            background: #f8fafc;
            border-radius: 8px;
            padding: 18px;
        }

        .summary h4 {
            margin-bottom: 15px;
            font-size: 14px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .summary-row span:first-child {
            color: #6b7280;
        }

        .summary-total {
            border-top: 1px solid #d1d5db;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .transaction-reference {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-weight: bold;
        }

        @media(max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>

 @section('content')


<main class="main">

    <header class="topbar">

        <h1>New Transaction</h1>

        <div class="user-area">
            <div>
                <strong style="font-size:13px;">Admin User</strong>
            </div>

            <div class="avatar">AU</div>
        </div>

    </header>


    <section class="content">

        <div class="breadcrumb">
            <a href="transaction-index.html">Transactions</a>
            &nbsp; / &nbsp; Create
        </div>


        <div class="page-title">
            <h2>Create Transaction</h2>
            <p>Record a new financial transaction in the school system.</p>
        </div>


        <form id="transactionForm">

            <div class="layout">

                <!-- FORM -->
                <div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Transaction Information</h3>
                            <p>Enter the basic transaction details.</p>
                        </div>

                        <div class="card-body">

                            <div class="form-grid">

                                <div class="form-group full">

                                    <label>
                                        Transaction Reference
                                    </label>

                                    <input
                                        type="text"
                                        id="reference"
                                        class="transaction-reference"
                                        readonly
                                    >

                                    <div class="help">
                                        Automatically generated transaction reference.
                                    </div>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Student <span class="required">*</span>
                                    </label>

                                    <select id="student" required>

                                        <option value="">
                                            Select student
                                        </option>

                                        <option value="John Chima">
                                            John Chima — STU-10025
                                        </option>

                                        <option value="Amanda Michael">
                                            Amanda Michael — STU-10031
                                        </option>

                                        <option value="David Okoro">
                                            David Okoro — STU-10018
                                        </option>

                                        <option value="Sarah Obi">
                                            Sarah Obi — STU-10045
                                        </option>

                                        <option value="Emmanuel Obi">
                                            Emmanuel Obi — STU-10039
                                        </option>

                                    </select>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Transaction Type
                                        <span class="required">*</span>
                                    </label>

                                    <div class="type-options">

                                        <div
                                            class="type-option active"
                                            data-type="Credit"
                                            onclick="selectType(this)">
                                            Credit
                                        </div>

                                        <div
                                            class="type-option"
                                            data-type="Debit"
                                            onclick="selectType(this)">
                                            Debit
                                        </div>

                                    </div>

                                    <input
                                        type="hidden"
                                        id="transactionType"
                                        value="Credit"
                                    >

                                </div>


                                <div class="form-group">

                                    <label>
                                        Amount <span class="required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="amount"
                                        min="1"
                                        placeholder="0.00"
                                        required
                                        oninput="updateSummary()"
                                    >

                                </div>


                                <div class="form-group">

                                    <label>
                                        Transaction Date
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="date"
                                        required
                                    >

                                </div>


                                <div class="form-group">

                                    <label>
                                        Payment Method
                                        <span class="required">*</span>
                                    </label>

                                    <select id="method" required>

                                        <option value="">
                                            Select payment method
                                        </option>

                                        <option>Cash</option>
                                        <option>Bank Transfer</option>
                                        <option>Card</option>
                                        <option>Paystack</option>
                                        <option>POS</option>

                                    </select>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Status
                                        <span class="required">*</span>
                                    </label>

                                    <select id="status">

                                        <option>Completed</option>
                                        <option>Pending</option>
                                        <option>Failed</option>

                                    </select>

                                </div>


                                <div class="form-group full">

                                    <label>Description</label>

                                    <input
                                        type="text"
                                        id="description"
                                        placeholder="e.g. School fees payment"
                                    >

                                </div>


                                <div class="form-group full">

                                    <label>Notes</label>

                                    <textarea
                                        id="notes"
                                        placeholder="Enter additional information about this transaction..."
                                    ></textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- SUMMARY -->
                <div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Transaction Summary</h3>
                        </div>

                        <div class="card-body">

                            <div class="summary">

                                <h4>Summary</h4>

                                <div class="summary-row">
                                    <span>Student</span>
                                    <strong id="summaryStudent">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Type</span>
                                    <strong id="summaryType">
                                        Credit
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Payment Method</span>
                                    <strong id="summaryMethod">—</strong>
                                </div>

                                <div class="summary-row summary-total">
                                    <span>Total</span>
                                    <strong id="summaryAmount">
                                        ₦0.00
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card">

                <div class="actions">

                    <a
                        href="transaction-index.html"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        Save Transaction
                    </button>

                </div>

            </div>

        </form>

    </section>

</main>


<script>

function generateReference() {

    const number =
        Math.floor(10000 + Math.random() * 90000);

    document.getElementById("reference").value =
        "TXN-2026-" + number;
}

generateReference();


function selectType(element) {

    document
        .querySelectorAll(".type-option")
        .forEach(option => {
            option.classList.remove("active");
        });

    element.classList.add("active");

    const type = element.dataset.type;

    document.getElementById("transactionType").value = type;

    document.getElementById("summaryType").innerText = type;
}


function updateSummary() {

    const student =
        document.getElementById("student").value;

    const amount =
        document.getElementById("amount").value;

    const method =
        document.getElementById("method").value;

    document.getElementById("summaryStudent").innerText =
        student || "—";

    document.getElementById("summaryMethod").innerText =
        method || "—";

    const formatted =
        Number(amount || 0).toLocaleString(
            "en-NG",
            {
                style: "currency",
                currency: "NGN"
            }
        );

    document.getElementById("summaryAmount").innerText =
        formatted;
}


document
    .getElementById("student")
    .addEventListener("change", updateSummary);

document
    .getElementById("method")
    .addEventListener("change", updateSummary);


document
    .getElementById("transactionForm")
    .addEventListener("submit", function(event) {

        event.preventDefault();

        const student =
            document.getElementById("student").value;

        const amount =
            document.getElementById("amount").value;

        if (!student || !amount) {
            alert("Please complete all required fields.");
            return;
        }

        alert(
            "Transaction created successfully!\n\nReference: " +
            document.getElementById("reference").value
        );

        window.location.href =
            "transaction-index.html";

    });

</script>

@endsection