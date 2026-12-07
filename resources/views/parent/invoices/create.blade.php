<@extends('layouts/admin')
@section('title', 'create invoice')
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

        /* SIDEBAR */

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
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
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

        .avatar {
            width: 40px;
            height: 40px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        /* CONTENT */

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

        /* LAYOUT */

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
            color: #6b7280;
            font-size: 11px;
            margin-top: 4px;
        }

        .card-body {
            padding: 22px;
        }

        /* FORM */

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
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .readonly {
            background: #f3f4f6;
        }

        /* ITEMS */

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th,
        .items-table td {
            padding: 10px;
            border: 1px solid #e5e7eb;
            font-size: 12px;
        }

        .items-table th {
            background: #f9fafb;
            text-align: left;
        }

        .items-table input {
            padding: 9px;
        }

        .remove-btn {
            border: none;
            background: #fee2e2;
            color: #dc2626;
            width: 30px;
            height: 30px;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-item {
            margin-top: 12px;
            border: none;
            background: #eff6ff;
            color: #2563eb;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        /* SUMMARY */

        .summary {
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .summary h4 {
            font-size: 14px;
            margin-bottom: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 13px;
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
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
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

            .items-table {
                min-width: 650px;
            }

            .table-scroll {
                overflow-x: auto;
            }
        }

    </style>
@section('content')

    @section('content')


<main class="main">

    <header class="topbar">

        <h1>Create Invoice</h1>

        <div class="avatar">
            AU
        </div>

    </header>


    <section class="content">

        <div class="breadcrumb">

            <a href="invoice-index.html">
                Invoices
            </a>

            &nbsp; / &nbsp;

            Create Invoice

        </div>


        <div class="page-title">

            <h2>Create New Invoice</h2>

            <p>
                Generate an invoice for a student's school fees.
            </p>

        </div>


        <form id="invoiceForm">

            <div class="layout">

                <!-- LEFT -->

                <div>

                    <!-- BASIC INFORMATION -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Invoice Information
                            </h3>

                            <p>
                                Enter the basic invoice details.
                            </p>

                        </div>


                        <div class="card-body">

                            <div class="form-grid">

                                <div class="form-group">

                                    <label>
                                        Invoice Number
                                    </label>

                                    <input
                                        type="text"
                                        id="invoiceNumber"
                                        class="readonly"
                                        readonly>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Invoice Date
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="invoiceDate"
                                        required>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Student
                                        <span class="required">*</span>
                                    </label>

                                    <select
                                        id="student"
                                        required>

                                        <option value="">
                                            Select student
                                        </option>

                                        <option
                                            value="John Chima">
                                            John Chima — STU-10025
                                        </option>

                                        <option
                                            value="Amanda Michael">
                                            Amanda Michael — STU-10031
                                        </option>

                                        <option
                                            value="David Okoro">
                                            David Okoro — STU-10018
                                        </option>

                                        <option
                                            value="Sarah Obi">
                                            Sarah Obi — STU-10045
                                        </option>

                                        <option
                                            value="Emmanuel Obi">
                                            Emmanuel Obi — STU-10039
                                        </option>

                                    </select>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Academic Year
                                        <span class="required">*</span>
                                    </label>

                                    <select required>

                                        <option>
                                            2026/2027
                                        </option>

                                        <option>
                                            2025/2026
                                        </option>

                                    </select>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Term
                                        <span class="required">*</span>
                                    </label>

                                    <select
                                        id="term"
                                        required>

                                        <option value="">
                                            Select term
                                        </option>

                                        <option>
                                            First Term
                                        </option>

                                        <option>
                                            Second Term
                                        </option>

                                        <option>
                                            Third Term
                                        </option>

                                    </select>

                                </div>


                                <div class="form-group">

                                    <label>
                                        Due Date
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="dueDate"
                                        required>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- INVOICE ITEMS -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Invoice Items
                            </h3>

                            <p>
                                Add the fees that should appear on the invoice.
                            </p>

                        </div>


                        <div class="card-body">

                            <div class="table-scroll">

                                <table
                                    class="items-table">

                                    <thead>

                                        <tr>

                                            <th>
                                                Fee Description
                                            </th>

                                            <th>
                                                Quantity
                                            </th>

                                            <th>
                                                Unit Price
                                            </th>

                                            <th>
                                                Total
                                            </th>

                                            <th>
                                                Action
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody id="itemsBody">

                                        <tr>

                                            <td>

                                                <input
                                                    type="text"
                                                    class="description"
                                                    value="School Fees">

                                            </td>

                                            <td>

                                                <input
                                                    type="number"
                                                    class="quantity"
                                                    value="1"
                                                    min="1"
                                                    oninput="calculateTotal()">

                                            </td>

                                            <td>

                                                <input
                                                    type="number"
                                                    class="price"
                                                    value="250000"
                                                    min="0"
                                                    oninput="calculateTotal()">

                                            </td>

                                            <td>
                                                <strong class="item-total">
                                                    ₦250,000
                                                </strong>
                                            </td>

                                            <td>

                                                <button
                                                    type="button"
                                                    class="remove-btn"
                                                    onclick="removeItem(this)">
                                                    ×
                                                </button>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>


                            <button
                                type="button"
                                class="add-item"
                                onclick="addItem()">

                                + Add Fee Item

                            </button>

                        </div>

                    </div>


                    <!-- NOTES -->

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Additional Information
                            </h3>

                        </div>

                        <div class="card-body">

                            <label>
                                Notes
                            </label>

                            <textarea
                                placeholder="Add any notes or payment instructions..."></textarea>

                        </div>

                    </div>

                </div>


                <!-- RIGHT -->

                <div>

                    <div class="card">

                        <div class="card-header">

                            <h3>
                                Invoice Summary
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="summary">

                                <h4>
                                    Payment Summary
                                </h4>

                                <div class="summary-row">

                                    <span>
                                        Student
                                    </span>

                                    <strong id="summaryStudent">
                                        —
                                    </strong>

                                </div>


                                <div class="summary-row">

                                    <span>
                                        Term
                                    </span>

                                    <strong id="summaryTerm">
                                        —
                                    </strong>

                                </div>


                                <div class="summary-row">

                                    <span>
                                        Subtotal
                                    </span>

                                    <strong id="summarySubtotal">
                                        ₦0.00
                                    </strong>

                                </div>


                                <div class="summary-row">

                                    <span>
                                        Discount
                                    </span>

                                    <strong>
                                        ₦0.00
                                    </strong>

                                </div>


                                <div class="summary-row summary-total">

                                    <span>
                                        Total
                                    </span>

                                    <strong id="summaryTotal">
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
                        href="invoice-index.html"
                        class="btn btn-secondary">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Create Invoice

                    </button>

                </div>

            </div>

        </form>

    </section>

</main>


<script>

function generateInvoiceNumber() {

    const number =
        Math.floor(
            10000 + Math.random() * 90000
        );

    document
        .getElementById("invoiceNumber")
        .value =
        "INV-2026-" + number;
}

generateInvoiceNumber();


function calculateTotal() {

    let total = 0;

    const rows =
        document.querySelectorAll(
            "#itemsBody tr"
        );

    rows.forEach(row => {

        const quantity =
            Number(
                row.querySelector(".quantity").value
            ) || 0;

        const price =
            Number(
                row.querySelector(".price").value
            ) || 0;

        const itemTotal =
            quantity * price;

        row.querySelector(".item-total")
            .innerText =
            "₦" +
            itemTotal.toLocaleString();

        total += itemTotal;

    });


    document
        .getElementById("summarySubtotal")
        .innerText =
        "₦" + total.toLocaleString();


    document
        .getElementById("summaryTotal")
        .innerText =
        "₦" + total.toLocaleString();

}


function addItem() {

    const tbody =
        document.getElementById(
            "itemsBody"
        );

    const row =
        document.createElement("tr");

    row.innerHTML = `

        <td>
            <input
                type="text"
                class="description"
                placeholder="Fee description">
        </td>

        <td>
            <input
                type="number"
                class="quantity"
                value="1"
                min="1"
                oninput="calculateTotal()">
        </td>

        <td>
            <input
                type="number"
                class="price"
                value="0"
                min="0"
                oninput="calculateTotal()">
        </td>

        <td>
            <strong class="item-total">
                ₦0
            </strong>
        </td>

        <td>
            <button
                type="button"
                class="remove-btn"
                onclick="removeItem(this)">
                ×
            </button>
        </td>
    `;

    tbody.appendChild(row);

}


function removeItem(button) {

    const rows =
        document.querySelectorAll(
            "#itemsBody tr"
        );

    if (rows.length === 1) {

        alert(
            "An invoice must have at least one item."
        );

        return;

    }

    button
        .closest("tr")
        .remove();

    calculateTotal();

}


document
    .getElementById("student")
    .addEventListener(
        "change",
        function() {

            document
                .getElementById(
                    "summaryStudent"
                )
                .innerText =
                this.value || "—";

        }
    );


document
    .getElementById("term")
    .addEventListener(
        "change",
        function() {

            document
                .getElementById(
                    "summaryTerm"
                )
                .innerText =
                this.value || "—";

        }
    );


document
    .getElementById("invoiceForm")
    .addEventListener(
        "submit",
        function(event) {

            event.preventDefault();

            alert(
                "Invoice created successfully!\n\n" +
                "Invoice: " +
                document
                    .getElementById(
                        "invoiceNumber"
                    )
                    .value
            );

            window.location.href =
                "invoice-index.html";

        }
    );

</script>

@endsection