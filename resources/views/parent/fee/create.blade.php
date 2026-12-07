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
            align-items: center;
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
            border-radius: 50%;
            background: #4f46e5;
            color: white;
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
            color: #6b7280;
            font-size: 12px;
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

        .form-group.full {
            grid-column: 1 / -1;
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
            font-size: 13px;
            outline: none;
            background: white;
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

        .fee-items {
            width: 100%;
            border-collapse: collapse;
        }

        .fee-items th,
        .fee-items td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        .fee-items th {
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
            font-size: 13px;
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
            padding-top: 17px;
        }

        .summary-row.balance {
            color: #dc2626;
            font-weight: bold;
        }

        .status-box {
            margin-top: 15px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 7px;
            text-align: center;
        }

        .status-box span {
            font-weight: bold;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 11px 17px;
            border: none;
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
            color: #374151;
        }

        @media(max-width: 950px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 800px) {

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

        @media(max-width: 600px) {

            .content {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .profile-info {
                display: none;
            }

            .fee-items {
                min-width: 650px;
            }
        }

    </style>
@section('content')

<div class="main">

    

    <main class="content">

        <div class="page-header">

            <h1>Create Fee</h1>
            <p>Create a new student fee record.</p>

        </div>

        <form id="feeForm">

            <div class="form-layout">

                <div>

                    <!-- STUDENT INFORMATION -->
                    <div class="card">

                        <div class="card-header">
                            <h3>Student & Academic Information</h3>
                            <p>Select the student and academic period.</p>
                        </div>

                        <div class="card-body">

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Student</label>

                                    <select id="student" required>
                                        <option value="">Select student</option>
                                        <option value="David Johnson">
                                            David Johnson
                                        </option>
                                        <option value="Amanda Michael">
                                            Amanda Michael
                                        </option>
                                        <option value="John Okoro">
                                            John Okoro
                                        </option>
                                        <option value="Sarah Adams">
                                            Sarah Adams
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">

                                    <label>Class</label>

                                    <select id="className" required>
                                        <option value="">Select class</option>
                                        <option>JSS 1A</option>
                                        <option>JSS 2A</option>
                                        <option>JSS 3A</option>
                                        <option>SS 1A</option>
                                        <option>SS 1B</option>
                                        <option>SS 2A</option>
                                        <option>SS 3A</option>
                                    </select>

                                </div>

                                <div class="form-group">

                                    <label>Academic Year</label>

                                    <select required>
                                        <option>2026/2027</option>
                                        <option>2025/2026</option>
                                    </select>

                                </div>

                                <div class="form-group">

                                    <label>Term</label>

                                    <select required>
                                        <option>First Term</option>
                                        <option>Second Term</option>
                                        <option>Third Term</option>
                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- FEE DETAILS -->
                    <div class="card">

                        <div class="card-header">
                            <h3>Fee Details</h3>
                            <p>Add the fee items for this student.</p>
                        </div>

                        <div class="card-body">

                            <div style="overflow-x:auto;">

                                <table class="fee-items">

                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th width="90">Qty</th>
                                            <th width="150">Unit Amount</th>
                                            <th width="150">Total</th>
                                            <th width="50"></th>
                                        </tr>
                                    </thead>

                                    <tbody id="feeItems">

                                        <tr>

                                            <td>
                                                <input
                                                    type="text"
                                                    class="description"
                                                    value="Tuition Fee"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="number"
                                                    class="quantity"
                                                    value="1"
                                                    min="1"
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="number"
                                                    class="unit"
                                                    value="150000"
                                                    min="0"
                                                >
                                            </td>

                                            <td class="item-total">
                                                ₦150,000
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

                    <!-- NOTES -->
                    <div class="card">

                        <div class="card-header">
                            <h3>Additional Information</h3>
                        </div>

                        <div class="card-body">

                            <div class="form-group">

                                <label>Notes</label>

                                <textarea
                                    placeholder="Enter any additional notes..."
                                ></textarea>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Fee Summary</h3>
                        </div>

                        <div class="summary">

                            <div class="summary-row">
                                <span>Subtotal</span>
                                <strong id="subtotal">₦150,000</strong>
                            </div>

                            <div class="form-group" style="margin:15px 0;">

                                <label>Discount</label>

                                <input
                                    type="number"
                                    id="discount"
                                    value="0"
                                    min="0"
                                >

                            </div>

                            <div class="summary-row total">
                                <span>Total</span>
                                <strong id="total">₦150,000</strong>
                            </div>

                            <div class="form-group" style="margin:15px 0;">

                                <label>Amount Paid</label>

                                <input
                                    type="number"
                                    id="paid"
                                    value="0"
                                    min="0"
                                >

                            </div>

                            <div class="summary-row balance">
                                <span>Balance</span>
                                <strong id="balance">₦150,000</strong>
                            </div>

                            <div class="status-box">
                                Status:
                                <span id="status">Pending</span>
                            </div>

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">
                            <h3>Fee Dates</h3>
                        </div>

                        <div class="card-body">

                            <div class="form-group">
                                <label>Due Date</label>

                                <input
                                    type="date"
                                    value="2026-10-15"
                                    required
                                >
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="form-actions">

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
                    Save Fee
                </button>

            </div>

        </form>

    </main>

</div>

<script>

    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("show");
    }

    const feeItems = document.getElementById("feeItems");
    const discount = document.getElementById("discount");
    const paid = document.getElementById("paid");

    function formatMoney(amount) {

        return new Intl.NumberFormat("en-NG", {
            style: "currency",
            currency: "NGN",
            maximumFractionDigits: 0
        }).format(amount);

    }

    function addItem() {

        const row = document.createElement("tr");

        row.innerHTML = `

            <td>
                <input
                    type="text"
                    class="description"
                    placeholder="Fee description"
                    required
                >
            </td>

            <td>
                <input
                    type="number"
                    class="quantity"
                    value="1"
                    min="1"
                >
            </td>

            <td>
                <input
                    type="number"
                    class="unit"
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

        attachCalculation(row);
        calculateTotals();
    }

    function removeItem(button) {

        if (feeItems.children.length === 1) {
            alert("At least one fee item is required.");
            return;
        }

        button.closest("tr").remove();

        calculateTotals();
    }

    function attachCalculation(row) {

        const quantity = row.querySelector(".quantity");
        const unit = row.querySelector(".unit");

        quantity.addEventListener("input", calculateTotals);
        unit.addEventListener("input", calculateTotals);

    }

    function calculateTotals() {

        let subtotal = 0;

        document.querySelectorAll("#feeItems tr").forEach(row => {

            const quantity =
                Number(row.querySelector(".quantity").value) || 0;

            const unit =
                Number(row.querySelector(".unit").value) || 0;

            const itemTotal = quantity * unit;

            row.querySelector(".item-total").textContent =
                formatMoney(itemTotal);

            subtotal += itemTotal;

        });

        const discountAmount =
            Number(discount.value) || 0;

        const paidAmount =
            Number(paid.value) || 0;

        const total =
            Math.max(0, subtotal - discountAmount);

        const balance =
            Math.max(0, total - paidAmount);

        document.getElementById("subtotal").textContent =
            formatMoney(subtotal);

        document.getElementById("total").textContent =
            formatMoney(total);

        document.getElementById("balance").textContent =
            formatMoney(balance);

        let status = "Pending";

        if (paidAmount >= total && total > 0) {
            status = "Paid";
        } else if (paidAmount > 0) {
            status = "Partially Paid";
        }

        document.getElementById("status").textContent = status;
    }

    document.querySelectorAll("#feeItems tr").forEach(attachCalculation);

    discount.addEventListener("input", calculateTotals);
    paid.addEventListener("input", calculateTotals);

    document.getElementById("feeForm").addEventListener(
        "submit",
        function(event) {

            event.preventDefault();

            alert("Fee created successfully!");

            window.location.href = "fees-index.html";

        }
    );

</script>

@endsection