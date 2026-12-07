@extends('layouts/admin')
@section('title', 'edit invoice')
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
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .content {
            padding: 30px;
            max-width: 1100px;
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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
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

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .readonly {
            background: #f3f4f6;
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th,
        .items-table td {
            padding: 11px;
            border: 1px solid #e5e7eb;
            font-size: 12px;
        }

        .items-table th {
            background: #f9fafb;
            text-align: left;
        }

        .items-table input {
            padding: 8px;
        }

        .remove-btn {
            width: 30px;
            height: 30px;
            border: none;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-item {
            margin-top: 12px;
            padding: 9px 13px;
            background: #eff6ff;
            color: #2563eb;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .actions {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
        }

        .right-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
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

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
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

            .table-scroll {
                overflow-x: auto;
            }

            .items-table {
                min-width: 650px;
            }

            .actions {
                flex-direction: column;
                gap: 15px;
            }

            .right-actions {
                justify-content: flex-end;
            }
        }

    </style>



@section('content')


<main class="main">

    <header class="topbar">

        <h1>
            Edit Invoice
        </h1>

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

            Edit Invoice

        </div>


        <div class="page-title">

            <h2>
                Edit Invoice
            </h2>

            <p>
                Update invoice INV-2026-00451.
            </p>

        </div>


        <form id="editInvoiceForm">


            <!-- INFORMATION -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Invoice Information
                    </h3>

                    <p>
                        Modify the invoice details.
                    </p>

                </div>


                <div class="card-body">

                    <div class="form-grid">


                        <div>

                            <label>
                                Invoice Number
                            </label>

                            <input
                                class="readonly"
                                value="INV-2026-00451"
                                readonly>

                        </div>


                        <div>

                            <label>
                                Invoice Date
                            </label>

                            <input
                                type="date"
                                value="2026-09-08">

                        </div>


                        <div>

                            <label>
                                Student
                            </label>

                            <select>

                                <option selected>
                                    John Chima — STU-10025
                                </option>

                                <option>
                                    Amanda Michael — STU-10031
                                </option>

                                <option>
                                    David Okoro — STU-10018
                                </option>

                                <option>
                                    Sarah Obi — STU-10045
                                </option>

                            </select>

                        </div>


                        <div>

                            <label>
                                Academic Year
                            </label>

                            <select>

                                <option selected>
                                    2026/2027
                                </option>

                                <option>
                                    2025/2026
                                </option>

                            </select>

                        </div>


                        <div>

                            <label>
                                Term
                            </label>

                            <select>

                                <option selected>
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


                        <div>

                            <label>
                                Due Date
                            </label>

                            <input
                                type="date"
                                value="2026-09-30">

                        </div>


                        <div>

                            <label>
                                Status
                            </label>

                            <select>

                                <option selected>
                                    Paid
                                </option>

                                <option>
                                    Pending
                                </option>

                                <option>
                                    Partially Paid
                                </option>

                                <option>
                                    Overdue
                                </option>

                            </select>

                        </div>


                    </div>

                </div>

            </div>


            <!-- ITEMS -->

            <div class="card">

                <div class="card-header">

                    <h3>
                        Invoice Items
                    </h3>

                </div>


                <div class="card-body">

                    <div class="table-scroll">

                        <table
                            class="items-table">

                            <thead>

                                <tr>

                                    <th>
                                        Description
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

                                        <strong
                                            class="item-total">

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
                        Notes
                    </h3>

                </div>

                <div class="card-body">

                    <textarea>
Payment for first term school fees.
                    </textarea>

                </div>

            </div>


            <!-- ACTIONS -->

            <div class="card">

                <div class="actions">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="deleteInvoice()">

                        Delete Invoice

                    </button>


                    <div class="right-actions">

                        <a
                            href="invoice-index.html"
                            class="btn btn-secondary">

                            Cancel

                        </a>


                        <button
                            type="submit"
                            class="btn btn-primary">

                            Update Invoice

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </section>

</main>


<script>

function calculateTotal() {

    let total = 0;

    const rows =
        document.querySelectorAll(
            "#itemsBody tr"
        );

    rows.forEach(row => {

        const quantity =
            Number(
                row.querySelector(
                    ".quantity"
                ).value
            ) || 0;

        const price =
            Number(
                row.querySelector(
                    ".price"
                ).value
            ) || 0;

        const itemTotal =
            quantity * price;

        row.querySelector(
            ".item-total"
        ).innerText =
            "₦" +
            itemTotal.toLocaleString();

        total += itemTotal;

    });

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

    if (rows.length <= 1) {

        alert(
            "At least one invoice item is required."
        );

        return;

    }

    button
        .closest("tr")
        .remove();

    calculateTotal();

}


document
    .getElementById(
        "editInvoiceForm"
    )
    .addEventListener(
        "submit",
        function(event) {

            event.preventDefault();

            alert(
                "Invoice INV-2026-00451 updated successfully."
            );

            window.location.href =
                "invoice-index.html";

        }
    );


function deleteInvoice() {

    const confirmed =
        confirm(
            "Are you sure you want to delete invoice INV-2026-00451?"
        );

    if (confirmed) {

        alert(
            "Invoice deleted successfully."
        );

        window.location.href =
            "invoice-index.html";

    }

}

</script>

@endsection