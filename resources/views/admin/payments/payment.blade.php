<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Make Payment | EduManage</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #172033;
        }

        /* =========================================
           SIDEBAR
        ========================================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: #fff;
            padding: 20px 14px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 12px 24px;
            border-bottom: 1px solid #293241;
            margin-bottom: 20px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 18px;
        }

        .brand span {
            display: block;
            font-size: 11px;
            color: #9ca3af;
            margin-top: 3px;
        }

        .menu-title {
            color: #6b7280;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 0 12px;
            margin: 22px 0 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-link:hover {
            background: #1f2937;
            color: #fff;
        }

        .nav-link.active {
            background: #2563eb;
            color: #fff;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
        }


        /* =========================================
           MAIN
        ========================================= */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }


        /* =========================================
           TOP BAR
        ========================================= */

        .topbar {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 35px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .breadcrumb {
            font-size: 13px;
            color: #6b7280;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .notification {
            width: 38px;
            height: 38px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
            font-weight: bold;
        }

        .admin-info strong {
            display: block;
            font-size: 13px;
        }

        .admin-info span {
            font-size: 11px;
            color: #6b7280;
        }


        /* =========================================
           CONTENT
        ========================================= */

        .content {
            padding: 32px 35px 50px;
            max-width: 1400px;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 7px;
            color: #111827;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .back-btn {
            text-decoration: none;
            color: #374151;
            background: #fff;
            border: 1px solid #d1d5db;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 13px;
        }


        /* =========================================
           PAYMENT CONTAINER
        ========================================= */

        .payment-container {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 350px;
            gap: 25px;
            align-items: start;
        }


        /* =========================================
           CARD
        ========================================= */

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }

        .card-header {
            padding: 21px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .card-header p {
            color: #6b7280;
            font-size: 13px;
        }

        .card-body {
            padding: 24px;
        }


        /* =========================================
           STUDENT INFORMATION
        ========================================= */

        .student-card {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 17px;
            margin-bottom: 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .student-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .student-photo {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 16px;
            font-weight: bold;
        }

        .student-info h3 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .student-info p {
            font-size: 12px;
            color: #6b7280;
        }

        .student-status {
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }


        /* =========================================
           FORM
        ========================================= */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 2px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .required {
            color: #ef4444;
        }

        input,
        select {
            width: 100%;
            height: 45px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 13px;
            outline: none;
            font-size: 14px;
            color: #1f2937;
            background: #fff;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
        }

        .input-help {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 6px;
        }


        /* =========================================
           INVOICE
        ========================================= */

        .invoice-box {
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            overflow: hidden;
            margin-top: 10px;
        }

        .invoice-header {
            background: #f8fafc;
            padding: 13px 15px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
        }

        .invoice-header strong {
            font-size: 13px;
        }

        .invoice-header span {
            font-size: 12px;
            color: #2563eb;
        }

        .invoice-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .invoice-row span:first-child {
            color: #6b7280;
        }

        .invoice-row:last-child {
            border-bottom: none;
        }


        /* =========================================
           AMOUNT
        ========================================= */

        .amount-input {
            position: relative;
        }

        .currency {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: bold;
            color: #374151;
        }

        .amount-input input {
            padding-left: 40px;
            font-size: 17px;
            font-weight: 600;
        }


        /* =========================================
           PAYMENT METHOD
        ========================================= */

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .method {
            position: relative;
        }

        .method input {
            position: absolute;
            opacity: 0;
        }

        .method label {
            height: 85px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            cursor: pointer;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            margin: 0;
            transition: 0.2s;
        }

        .method-icon {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .method label span:last-child {
            font-size: 12px;
            font-weight: 500;
        }

        .method input:checked + label {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1d4ed8;
        }


        /* =========================================
           PAYSTACK SECTION
        ========================================= */

        .paystack-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 17px;
            margin-top: 5px;
        }

        .paystack-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .paystack-logo {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            background: #0ba4db;
            color: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
            font-size: 13px;
        }

        .paystack-brand strong {
            font-size: 14px;
        }

        .paystack-box p {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
        }

        .secure-payment {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #166534;
            font-size: 11px;
            margin-top: 10px;
        }


        /* =========================================
           BUTTONS
        ========================================= */

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 22px;
            margin-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            height: 45px;
            padding: 0 22px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;

            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel {
            background: #fff;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .btn-pay {
            background: #2563eb;
            color: #fff;
            min-width: 170px;
        }

        .btn-pay:hover {
            background: #1d4ed8;
        }


        /* =========================================
           SUMMARY
        ========================================= */

        .summary-card {
            position: sticky;
            top: 20px;
        }

        .summary-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .summary-header h3 {
            font-size: 16px;
        }

        .summary-body {
            padding: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .summary-item span:first-child {
            color: #6b7280;
        }

        .summary-item strong {
            text-align: right;
        }

        .summary-total {
            border-top: 1px solid #e5e7eb;
            padding-top: 18px;
            margin-top: 20px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-total span {
            color: #6b7280;
            font-size: 13px;
        }

        .summary-total strong {
            font-size: 23px;
            color: #2563eb;
        }

        .balance {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            padding: 13px;
            margin-top: 20px;

            display: flex;
            justify-content: space-between;
        }

        .balance span {
            color: #9a3412;
            font-size: 12px;
        }

        .balance strong {
            color: #c2410c;
            font-size: 13px;
        }


        /* =========================================
           SECURITY
        ========================================= */

        .security {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
        }

        .security-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .security-item {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 11px;
            color: #6b7280;
        }

        .security-icon {
            color: #16a34a;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 1050px) {

            .payment-container {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }
        }

        @media (max-width: 800px) {

            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .payment-methods {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 600px) {

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 22px 15px;
            }

            .admin-info {
                display: none;
            }

            .student-card {
                align-items: flex-start;
                gap: 10px;
            }

            .student-status {
                display: none;
            }

            .card-body {
                padding: 18px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

    </style>
</head>

<body>


<!-- =========================================
     SIDEBAR
========================================= -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-logo">
            E
        </div>

        <div>
            <h2>EduManage</h2>
            <span>School Management</span>
        </div>

    </div>


    <div class="menu-title">
        Main
    </div>

    <a href="#" class="nav-link">
        <span class="nav-icon">⌂</span>
        Dashboard
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">👨‍🎓</span>
        Students
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">👨‍🏫</span>
        Teachers
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">👪</span>
        Parents
    </a>


    <div class="menu-title">
        Finance
    </div>

    <a href="#" class="nav-link">
        <span class="nav-icon">▣</span>
        Fee Categories
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">▤</span>
        Fee Structures
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">🧾</span>
        Invoices
    </a>

    <a href="#" class="nav-link active">
        <span class="nav-icon">💳</span>
        Payments
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">↔</span>
        Transactions
    </a>


    <div class="menu-title">
        Academic
    </div>

    <a href="#" class="nav-link">
        <span class="nav-icon">▤</span>
        Classes
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">📚</span>
        Subjects
    </a>

    <a href="#" class="nav-link">
        <span class="nav-icon">✓</span>
        Attendance
    </a>

</aside>



<!-- =========================================
     MAIN
========================================= -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">

        <div class="breadcrumb">
            Finance / Payments / Make Payment
        </div>

        <div class="top-right">

            <div class="notification">
                🔔
            </div>

            <div class="admin">

                <div class="avatar">
                    AD
                </div>

                <div class="admin-info">
                    <strong>Admin User</strong>
                    <span>Administrator</span>
                </div>

            </div>

        </div>

    </header>



    <!-- CONTENT -->

    <section class="content">


        <!-- PAGE HEADER -->

        <div class="page-header">

            <div>

                <h1>
                    Make Payment
                </h1>

                <p>
                    Make a secure payment for the student's school fees.
                </p>

            </div>

            <a href="#" class="back-btn">
                ← Payment History
            </a>

        </div>



        <!-- PAYMENT CONTAINER -->

        <div class="payment-container">


            <!-- =====================================
                 PAYMENT FORM
            ====================================== -->

            <div class="card">

                <div class="card-header">

                    <h2>
                        Payment Details
                    </h2>

                    <p>
                        Review the invoice and enter the amount you want to pay.
                    </p>

                </div>


                <div class="card-body">


                    <!-- STUDENT -->

                    <div class="student-card">

                        <div class="student-left">

                            <div class="student-photo">
                                JD
                            </div>

                            <div class="student-info">

                                <h3>
                                    John Doe
                                </h3>

                                <p>
                                    Admission No: STU-2026-001
                                    &nbsp; • &nbsp;
                                    JSS 2A
                                </p>

                            </div>

                        </div>

                        <div class="student-status">
                            Active Student
                        </div>

                    </div>



                    <!-- FORM -->

                    <form id="paymentForm">


                        <div class="form-grid">


                            <!-- INVOICE -->

                            <div class="form-group full">

                                <label>
                                    Select Invoice
                                    <span class="required">*</span>
                                </label>

                                <select id="invoice" required>

                                    <option value="">
                                        Select outstanding invoice
                                    </option>

                                    <option
                                        value="INV-2026-001"
                                        data-total="150000"
                                        data-balance="150000"
                                    >
                                        INV-2026-001 — First Term School Fees
                                    </option>

                                    <option
                                        value="INV-2026-002"
                                        data-total="50000"
                                        data-balance="50000"
                                    >
                                        INV-2026-002 — Examination Fee
                                    </option>

                                </select>


                                <div class="invoice-box">

                                    <div class="invoice-header">

                                        <strong>
                                            INV-2026-001
                                        </strong>

                                        <span>
                                            Outstanding
                                        </span>

                                    </div>

                                    <div class="invoice-row">

                                        <span>
                                            Fee
                                        </span>

                                        <strong>
                                            First Term School Fees
                                        </strong>

                                    </div>

                                    <div class="invoice-row">

                                        <span>
                                            Invoice Amount
                                        </span>

                                        <strong>
                                            ₦150,000.00
                                        </strong>

                                    </div>

                                    <div class="invoice-row">

                                        <span>
                                            Already Paid
                                        </span>

                                        <strong>
                                            ₦0.00
                                        </strong>

                                    </div>

                                    <div class="invoice-row">

                                        <span>
                                            Outstanding Balance
                                        </span>

                                        <strong>
                                            ₦150,000.00
                                        </strong>

                                    </div>

                                </div>

                            </div>



                            <!-- AMOUNT -->

                            <div class="form-group">

                                <label>
                                    Amount to Pay
                                    <span class="required">*</span>
                                </label>

                                <div class="amount-input">

                                    <span class="currency">
                                        ₦
                                    </span>

                                    <input
                                        type="number"
                                        id="amount"
                                        placeholder="0.00"
                                        min="100"
                                        step="0.01"
                                        required
                                    >

                                </div>

                                <div class="input-help">
                                    You can make a full or partial payment.
                                </div>

                            </div>



                            <!-- PAYMENT DATE -->

                            <div class="form-group">

                                <label>
                                    Payment Date
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="date"
                                    value="2026-08-26"
                                    required
                                >

                            </div>



                            <!-- PAYMENT METHOD -->

                            <div class="form-group full">

                                <label>
                                    Payment Method
                                    <span class="required">*</span>
                                </label>

                                <div class="payment-methods">


                                    <div class="method">

                                        <input
                                            type="radio"
                                            name="method"
                                            id="paystack"
                                            checked
                                        >

                                        <label for="paystack">

                                            <span class="method-icon">
                                                💳
                                            </span>

                                            <span>
                                                Paystack
                                            </span>

                                        </label>

                                    </div>


                                    <div class="method">

                                        <input
                                            type="radio"
                                            name="method"
                                            id="bank"
                                        >

                                        <label for="bank">

                                            <span class="method-icon">
                                                🏦
                                            </span>

                                            <span>
                                                Bank Transfer
                                            </span>

                                        </label>

                                    </div>


                                    <div class="method">

                                        <input
                                            type="radio"
                                            name="method"
                                            id="cash"
                                        >

                                        <label for="cash">

                                            <span class="method-icon">
                                                💵
                                            </span>

                                            <span>
                                                Cash
                                            </span>

                                        </label>

                                    </div>

                                </div>

                            </div>



                            <!-- EMAIL -->

                            <div class="form-group full">

                                <label>
                                    Payer Email
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    placeholder="parent@example.com"
                                    required
                                >

                                <div class="input-help">
                                    Paystack will use this email for the payment transaction.
                                </div>

                            </div>



                            <!-- PAYSTACK -->

                            <div class="form-group full">

                                <div class="paystack-box">

                                    <div class="paystack-brand">

                                        <div class="paystack-logo">
                                            P
                                        </div>

                                        <strong>
                                            Secure Paystack Payment
                                        </strong>

                                    </div>

                                    <p>
                                        You will be securely redirected to Paystack
                                        to complete your payment using available
                                        payment channels.
                                    </p>

                                    <div class="secure-payment">
                                        🔒 Secure payment processing
                                    </div>

                                </div>

                            </div>


                        </div>



                        <!-- ACTIONS -->

                        <div class="actions">

                            <a href="#" class="btn btn-cancel">
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="btn btn-pay"
                            >
                                Pay ₦0.00
                            </button>

                        </div>


                    </form>

                </div>

            </div>



            <!-- =====================================
                 PAYMENT SUMMARY
            ====================================== -->

            <aside class="card summary-card">

                <div class="summary-header">

                    <h3>
                        Payment Summary
                    </h3>

                </div>


                <div class="summary-body">


                    <div class="summary-item">

                        <span>
                            Student
                        </span>

                        <strong>
                            John Doe
                        </strong>

                    </div>


                    <div class="summary-item">

                        <span>
                            Admission No.
                        </span>

                        <strong>
                            STU-2026-001
                        </strong>

                    </div>


                    <div class="summary-item">

                        <span>
                            Class
                        </span>

                        <strong>
                            JSS 2A
                        </strong>

                    </div>


                    <div class="summary-item">

                        <span>
                            Invoice
                        </span>

                        <strong>
                            INV-2026-001
                        </strong>

                    </div>


                    <div class="summary-item">

                        <span>
                            Invoice Amount
                        </span>

                        <strong>
                            ₦150,000.00
                        </strong>

                    </div>


                    <div class="summary-item">

                        <span>
                            Previous Payment
                        </span>

                        <strong>
                            ₦0.00
                        </strong>

                    </div>


                    <div class="balance">

                        <span>
                            Outstanding Balance
                        </span>

                        <strong>
                            ₦150,000.00
                        </strong>

                    </div>


                    <div class="summary-total">

                        <span>
                            Amount to Pay
                        </span>

                        <strong id="summaryAmount">
                            ₦0.00
                        </strong>

                    </div>



                    <!-- SECURITY -->

                    <div class="security">

                        <div class="security-title">
                            Payment Security
                        </div>

                        <div class="security-item">
                            <span class="security-icon">✓</span>
                            Secure payment processing
                        </div>

                        <div class="security-item">
                            <span class="security-icon">✓</span>
                            Transaction reference generated
                        </div>

                        <div class="security-item">
                            <span class="security-icon">✓</span>
                            Payment verification required
                        </div>

                        <div class="security-item">
                            <span class="security-icon">✓</span>
                            Receipt generated after payment
                        </div>

                    </div>

                </div>

            </aside>


        </div>

    </section>

</main>



<script>

    const amountInput = document.getElementById("amount");

    const payButton = document.querySelector(".btn-pay");

    const summaryAmount =
        document.getElementById("summaryAmount");


    amountInput.addEventListener("input", function () {

        let amount = Number(this.value) || 0;

        let formatted =
            amount.toLocaleString("en-NG", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

        payButton.textContent =
            "Pay ₦" + formatted;

        summaryAmount.textContent =
            "₦" + formatted;

    });


    document
        .getElementById("paymentForm")
        .addEventListener("submit", function (event) {

            event.preventDefault();

            const amount =
                Number(amountInput.value);

            const email =
                document.getElementById("email").value;

            if (!amount || amount <= 0) {

                alert("Please enter a valid payment amount.");

                return;

            }

            if (!email) {

                alert("Please enter the payer email.");

                return;

            }


            /*
             * IMPORTANT:
             *
             * This is where your Laravel backend
             * should initialize the Paystack transaction.
             *
             * DO NOT put your Paystack SECRET KEY here.
             *
             * Your backend should:
             *
             * 1. Create a unique transaction reference.
             * 2. Initialize the Paystack transaction.
             * 3. Return the authorization URL/access code.
             * 4. Open/redirect the user to Paystack.
             * 5. Verify the transaction on the server.
             * 6. Record the successful payment.
             * 7. Update the student's invoice.
             * 8. Create the transaction history.
             */


            alert(
                "Frontend ready. Connect this button to your Laravel Paystack payment endpoint."
            );

        });

</script>

</body>
</html>