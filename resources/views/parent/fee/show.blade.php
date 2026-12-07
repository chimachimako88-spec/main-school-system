@extends('layouts/parent')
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
            border: none;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 9px;
        }

        .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
        }

        /* FEE DOCUMENT */
        .fee-document {
            background: white;
            max-width: 1000px;
            margin: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .fee-header {
            padding: 30px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
        }

        .school h2 {
            font-size: 23px;
            color: #111827;
            margin-bottom: 7px;
        }

        .school p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
        }

        .fee-title {
            text-align: right;
        }

        .fee-title h1 {
            font-size: 28px;
            color: #4f46e5;
            margin-bottom: 8px;
        }

        .fee-number {
            font-size: 13px;
            color: #6b7280;
        }

        .fee-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 25px 30px;
            background: #fafafa;
        }

        .info-box h4 {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 4px;
        }

        .info-box p {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 7px;
        }

        .status.paid {
            background: #dcfce7;
            color: #166534;
        }

        .items {
            padding: 25px 30px;
        }

        .items table {
            width: 100%;
            border-collapse: collapse;
        }

        .items th,
        .items td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .items th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .items td:last-child,
        .items th:last-child {
            text-align: right;
        }

        .totals {
            display: flex;
            justify-content: flex-end;
            padding: 0 30px 30px;
        }

        .total-box {
            width: 330px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
        }

        .total-row.final {
            font-size: 18px;
            font-weight: bold;
            border-bottom: none;
            padding-top: 16px;
        }

        .total-row.balance {
            color: #dc2626;
            font-weight: bold;
        }

        .notes {
            padding: 22px 30px;
            background: #fafafa;
            border-top: 1px solid #e5e7eb;
        }

        .notes h4 {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .notes p {
            color: #6b7280;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9ca3af;
            font-size: 11px;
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

            .fee-header {
                flex-direction: column;
                gap: 20px;
            }

            .fee-title {
                text-align: left;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media(max-width:600px) {

            .content {
                padding: 12px;
            }

            .fee-info {
                grid-template-columns: 1fr;
            }

            .fee-header,
            .fee-info,
            .items,
            .totals,
            .notes {
                padding-left: 18px;
                padding-right: 18px;
            }

            .items table {
                min-width: 600px;
            }

            .items {
                overflow-x: auto;
            }

            .total-box {
                width: 100%;
            }

            .profile-info {
                display: none;
            }
        }

        @media print {

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .page-header,
            .no-print {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .fee-document {
                border: none;
                max-width: none;
            }

            .fee-header {
                padding-top: 0;
            }

        }

    </style>

@section('content')
       

<div class="main">

   

    <main class="content">

        <div class="page-header">

            <div>

                <h1>Fee Details</h1>

                <p>
                    View complete information about this fee record.
                </p>

            </div>

            <div class="actions no-print">

                <a href="fees-index.html">

                    <button class="btn btn-secondary">
                        ← Back
                    </button>

                </a>

                <a href="fees-edit.html">

                    <button class="btn btn-secondary">
                        ✎ Edit
                    </button>

                </a>

                <button
                    class="btn btn-primary"
                    onclick="printFee()"
                >
                    🖨 Print
                </button>

            </div>

        </div>

        <section class="fee-document">

            <!-- HEADER -->

            <div class="fee-header">

                <div class="school">

                    <h2>EduManage International School</h2>

                    <p>
                        25 Education Avenue, Abuja, Nigeria<br>
                        Phone: +234 800 000 0000<br>
                        Email: info@edumanage.edu.ng
                    </p>

                </div>

                <div class="fee-title">

                    <h1>FEE RECORD</h1>

                    <div class="fee-number">
                        Fee ID: <strong>FEE-2026-002</strong>
                    </div>

                </div>

            </div>

            <!-- INFORMATION -->

            <div class="fee-info">

                <div class="info-box">

                    <h4>Student</h4>

                    <strong>Amanda Michael</strong>

                    <p>
                        Student ID: STU-2026-014<br>
                        Class: SS 1B<br>
                        Academic Year: 2026/2027
                    </p>

                </div>

                <div class="info-box">

                    <h4>Fee Information</h4>

                    <strong>First Term Fees</strong>

                    <p>
                        Fee Type: Tuition Fee<br>
                        Due Date: October 15, 2026
                    </p>

                    <span class="status">
                        Partially Paid
                    </span>

                </div>

            </div>

            <!-- ITEMS -->

            <div class="items">

                <table>

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Amount</th>
                            <th>Total</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>
                                <strong>Tuition Fee</strong>
                            </td>

                            <td>1</td>

                            <td>₦180,000</td>

                            <td>₦180,000</td>

                        </tr>

                        <tr>

                            <td>2</td>

                            <td>
                                <strong>Computer Fee</strong>
                            </td>

                            <td>1</td>

                            <td>₦20,000</td>

                            <td>₦20,000</td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- TOTALS -->

            <div class="totals">

                <div class="total-box">

                    <div class="total-row">

                        <span>Subtotal</span>

                        <strong>₦200,000</strong>

                    </div>

                    <div class="total-row">

                        <span>Discount</span>

                        <strong>₦20,000</strong>

                    </div>

                    <div class="total-row final">

                        <span>Total Fee</span>

                        <strong>₦180,000</strong>

                    </div>

                    <div class="total-row">

                        <span>Amount Paid</span>

                        <strong>₦100,000</strong>

                    </div>

                    <div class="total-row balance">

                        <span>Outstanding Balance</span>

                        <strong>₦80,000</strong>

                    </div>

                </div>

            </div>

            <!-- NOTES -->

            <div class="notes">

                <h4>Notes</h4>

                <p>
                    Payment can be made in installments.
                    Please ensure the outstanding balance is paid
                    before the due date.
                </p>

            </div>

            <div class="footer">

                This fee record was generated by EduManage
                School Management System.

            </div>

        </section>

    </main>

</div>

<script>

    function toggleSidebar() {

        document
            .getElementById("sidebar")
            .classList
            .toggle("show");

    }

    function printFee() {

        window.print();

    }

</script>
@endsection