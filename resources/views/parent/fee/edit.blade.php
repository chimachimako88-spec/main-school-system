@extends('layouts/admin')
@section('title', 'show fee')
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
            overflow-y: auto;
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
        }

        .nav a {
            display: flex;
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

        .main {
           width: 100%;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .menu-btn {
            display: none;
            border: 0;
            background: none;
            font-size: 25px;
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
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .content {
            padding: 28px;
        }

        .page-header {
            margin-bottom: 22px;
        }

        .page-header h1 {
            font-size: 26px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-layout {
            display: grid;
            grid-template-columns: 1fr 330px;
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h3 {
            font-size: 16px;
        }

        .card-header p {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .card-body {
            padding: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            font-size: 13px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #4f46e5;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .fee-table {
            width: 100%;
            border-collapse: collapse;
        }

        .fee-table th,
        .fee-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        .fee-table th {
            background: #f9fafb;
            color: #6b7280;
            text-align: left;
        }

        .remove-btn {
            border: none;
            background: #fee2e2;
            color: #991b1b;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            cursor: pointer;
        }

        .add-item {
            margin-top: 15px;
            border: 1px dashed #4f46e5;
            background: #eef2ff;
            color: #4338ca;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .summary {
            padding: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 11px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .summary-row.total {
            font-size: 17px;
            font-weight: bold;
            border-bottom: none;
        }

        .balance {
            color: #dc2626;
            font-weight: bold;
        }

        .status-box {
            margin-top: 15px;
            padding: 12px;
            border-radius: 7px;
            background: #f9fafb;
            text-align: center;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .left-actions,
        .right-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
        }

        .btn-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        @media(max-width:950px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:800px) {

            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
                z-index: 1000;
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
        }

        @media(max-width:600px) {

            .content {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
                gap: 10px;
            }

            .left-actions,
            .right-actions {
                width: 100%;
            }

            .btn {
                width: 100%;
            }

            .profile-info {
                display: none;
            }

            .fee-table {
                min-width: 650px;
            }
        }

    </style>
@section('content')

<div class="main">

   

    <main class="content">

        <div class="page-header">

            <h1>Edit Fee</h1>

            <p>
                Update fee record FEE-2026-002.
            </p>

        </div>

        <form id="editFeeForm">

            <div class="form-layout">

                <div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Student Information</h3>
                        </div>

                        <div class="card-body">

                            <div class="form-grid">

                                <div class="form-group">

                                    <label>Fee ID</label>

                                    <input
                                        type="text"
                                        value="FEE-2026-002"
                                        readonly
                                    >

                                </div>

                                <div class="form-group">

                                    <label>Student</label>

                                    <select required>

                                        <option>
                                            Amanda Michael
                                        </option>

                                        <option>
                                            David Johnson
                                        </option>

                                        <option>
                                            John Okoro
                                        </option>

                                    </select>

                                </div>

                                <div class="form-group">

                                    <label>Class</label>

                                    <select>

                                        <option>SS 1B</option>
                                        <option>SS 1A</option>
                                        <option>SS 2A</option>

                                    </select>

                                </div>

                                <div class="form-group">

                                    <label>Term</label>

                                    <select>

                                        <option>First Term</option>
                                        <option>Second Term</option>
                                        <option>Third Term</option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">

                            <h3>Fee Items</h3>

                        </div>

                        <div class="card-body">

                            <div style="overflow-x:auto;">

                                <table class="fee-table">

                                    <thead>

                                        <tr>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th>Unit Amount</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>

                                    </thead>

                                    <tbody id="feeItems">

                                        <tr>

                                            <td>
                                                <input
                                                    class="description"
                                                    value="Tuition Fee"
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    class="quantity"
                                                    type="number"
                                                    value="1"
                                                    min="1"
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    class="unit"
                                                    type="number"
                                                    value="180000"
                                                    min="0"
                                                >
                                            </td>

                                            <td class="item-total">
                                                ₦180,000
                                            </td>

                                            <td>

                                                <button
                                                    type="button"
                                                    class="remove-btn"
                                                    onclick="removeItem(this)"
                                                >
                                                    ×
                                                </button>

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>
                                                <input
                                                    class="description"
                                                    value="Computer Fee"
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    class="quantity"
                                                    type="number"
                                                    value="1"
                                                    min="1"
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    class="unit"
                                                    type="number"
                                                    value="20000"
                                                    min="0"
                                                >
                                            </td>

                                            <td class="item-total">
                                                ₦20,000
                                            </td>

                                            <td>

                                                <button
                                                    type="button"
                                                    class="remove-btn"
                                                    onclick="removeItem(this)"
                                                >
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
                                onclick="addItem()"
                            >
                                + Add Fee Item
                            </button>

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Notes</h3>
                        </div>

                        <div class="card-body">

                            <div class="form-group">

                                <label>Additional Notes</label>

                                <textarea>Payment can be made in installments.</textarea>

                            </div>

                        </div>

                    </div>

                </div>

                <div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Fee Summary</h3>
                        </div>

                        <div class="summary">

                            <div class="summary-row">
                                <span>Subtotal</span>
                                <strong id="subtotal"></strong>
                            </div>

                            <div class="form-group" style="margin:15px 0;">

                                <label>Discount</label>

                                <input
                                    type="number"
                                    id="discount"
                                    value="20000"
                                    min="0"
                                >

                            </div>

                            <div class="summary-row total">

                                <span>Total</span>

                                <strong id="total"></strong>

                            </div>

                            <div class="form-group" style="margin:15px 0;">

                                <label>Amount Paid</label>

                                <input
                                    type="number"
                                    id="paid"
                                    value="100000"
                                    min="0"
                                >

                            </div>

                            <div class="summary-row balance">

                                <span>Balance</span>

                                <strong id="balance"></strong>

                            </div>

                            <div class="status-box">

                                Status:
                                <strong id="status"></strong>

                            </div>

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Due Date</h3>
                        </div>

                        <div class="card-body">

                            <input
                                type="date"
                                value="2026-10-15"
                            >

                        </div>

                    </div>

                </div>

            </div>

            <div class="form-actions">

                <div class="left-actions">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="deleteFee()"
                    >
                        Delete Fee
                    </button>

                </div>

                <div class="right-actions">

                    <a href="fees-index.html">
                        <button
                            type="button"
                            class="btn btn-secondary"
                        >
                            Cancel
                        </button>
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Update Fee
                    </button>

                </div>

            </div>

        </form>

    </main>

</div>

<script>

    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("show");
    }

    function money(value) {

        return new Intl.NumberFormat("en-NG", {
            style: "currency",
            currency: "NGN",
            maximumFractionDigits: 0
        }).format(value);

    }

    const feeItems = document.getElementById("feeItems");
    const discount = document.getElementById("discount");
    const paid = document.getElementById("paid");

    function calculate() {

        let subtotal = 0;

        document.querySelectorAll("#feeItems tr").forEach(row => {

            const quantity =
                Number(row.querySelector(".quantity").value) || 0;

            const unit =
                Number(row.querySelector(".unit").value) || 0;

            const total = quantity * unit;

            row.querySelector(".item-total").textContent =
                money(total);

            subtotal += total;

        });

        const discountValue =
            Number(discount.value) || 0;

        const paidValue =
            Number(paid.value) || 0;

        const total =
            Math.max(0, subtotal - discountValue);

        const balance =
            Math.max(0, total - paidValue);

        document.getElementById("subtotal").textContent =
            money(subtotal);

        document.getElementById("total").textContent =
            money(total);

        document.getElementById("balance").textContent =
            money(balance);

        let status = "Pending";

        if (paidValue >= total && total > 0) {
            status = "Paid";
        } else if (paidValue > 0) {
            status = "Partially Paid";
        }

        document.getElementById("status").textContent = status;
    }

    function addItem() {

        const row = document.createElement("tr");

        row.innerHTML = `

            <td>
                <input
                    class="description"
                    placeholder="Fee description"
                >
            </td>

            <td>
                <input
                    class="quantity"
                    type="number"
                    value="1"
                    min="1"
                >
            </td>

            <td>
                <input
                    class="unit"
                    type="number"
                    value="0"
                    min="0"
                >
            </td>

            <td class="item-total">
                ₦0
            </td>

            <td>
                <button
                    type="button"
                    class="remove-btn"
                    onclick="removeItem(this)"
                >
                    ×
                </button>
            </td>

        `;

        feeItems.appendChild(row);

        row.querySelector(".quantity")
            .addEventListener("input", calculate);

        row.querySelector(".unit")
            .addEventListener("input", calculate);

        calculate();
    }

    function removeItem(button) {

        if (feeItems.children.length <= 1) {
            alert("At least one fee item is required.");
            return;
        }

        button.closest("tr").remove();

        calculate();
    }

    document.querySelectorAll(".quantity, .unit")
        .forEach(input => {
            input.addEventListener("input", calculate);
        });

    discount.addEventListener("input", calculate);
    paid.addEventListener("input", calculate);

    calculate();

    document.getElementById("editFeeForm")
        .addEventListener("submit", function(event) {

            event.preventDefault();

            alert("Fee updated successfully!");

            window.location.href = "fees-index.html";

        });

    function deleteFee() {

        if (
            confirm(
                "Are you sure you want to permanently delete this fee?"
            )
        ) {

            alert("Fee deleted successfully.");

            window.location.href = "fees-index.html";

        }

    }

</script>

@endsection