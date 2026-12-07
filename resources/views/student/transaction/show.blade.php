@extends('layouts/student')
@section('title', 'show transaction')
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
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h1 {
            font-size: 21px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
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

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 24px;
        }

        .page-heading p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .receipt {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .receipt-header {
            padding: 30px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .school-name {
            display: flex;
            gap: 13px;
            align-items: center;
        }

        .school-logo {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }

        .school-name h3 {
            font-size: 18px;
        }

        .school-name p {
            color: #6b7280;
            font-size: 11px;
            margin-top: 4px;
        }

        .receipt-status {
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: bold;
        }

        .receipt-status p {
            color: #6b7280;
            font-size: 11px;
            margin-top: 8px;
        }

        .amount-section {
            text-align: center;
            padding: 35px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        .amount-section span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .amount-section h1 {
            font-size: 34px;
            color: #15803d;
        }

        .transaction-reference {
            margin-top: 8px;
            color: #2563eb;
            font-weight: bold;
            font-size: 12px;
        }

        .details {
            padding: 30px;
        }

        .details h3 {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .detail {
            padding: 17px;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail:nth-child(odd) {
            border-right: 1px solid #e5e7eb;
        }

        .detail-label {
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 13px;
            font-weight: 600;
        }

        .student-section {
            margin-top: 25px;
        }

        .student-card {
            background: #f8fafc;
            padding: 18px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .student-avatar {
            width: 48px;
            height: 48px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .student-card h4 {
            font-size: 14px;
        }

        .student-card p {
            color: #6b7280;
            font-size: 11px;
            margin-top: 4px;
        }

        .note {
            margin-top: 25px;
            padding: 18px;
            border-left: 4px solid #2563eb;
            background: #eff6ff;
        }

        .note strong {
            display: block;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .note p {
            font-size: 12px;
            color: #4b5563;
        }

        .receipt-footer {
            padding: 20px 30px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            text-align: center;
            font-size: 10px;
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

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .receipt-header {
                flex-direction: column;
                gap: 20px;
            }

            .receipt-status {
                text-align: left;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .detail:nth-child(odd) {
                border-right: none;
            }

        }

        @media print {

            .sidebar,
            .topbar,
            .page-heading,
            .breadcrumb {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
                max-width: none;
            }

            .receipt {
                border: none;
            }

        }

    </style>

@section('content')


<main class="main">

    <header class="topbar">

        <h1>Transaction Details</h1>

        <div class="avatar">AU</div>

    </header>


    <section class="content">

        <div class="breadcrumb">
            <a href="transaction-index.html">
                Transactions
            </a>

            &nbsp; / &nbsp;

            Transaction Details
        </div>


        <div class="page-heading">

            <div>

                <h2>Transaction Details</h2>

                <p>
                    Complete information for transaction
                    TXN-2026-00125
                </p>

            </div>


            <div class="buttons">

                <a
                    href="transaction-edit.html"
                    class="btn btn-secondary">
                    Edit
                </a>

                <button
                    class="btn btn-primary"
                    onclick="window.print()">
                    Print Receipt
                </button>

            </div>

        </div>


        <div class="receipt">

            <!-- RECEIPT HEADER -->

            <div class="receipt-header">

                <div class="school-name">

                    <div class="school-logo">
                        S
                    </div>

                    <div>
                        <h3>Bright Future Academy</h3>

                        <p>
                            Abuja, Nigeria
                        </p>

                    </div>

                </div>


                <div class="receipt-status">

                    <span class="status">
                        COMPLETED
                    </span>

                    <p>
                        08 September 2026
                    </p>

                </div>

            </div>


            <!-- AMOUNT -->

            <div class="amount-section">

                <span>
                    Transaction Amount
                </span>

                <h1>
                    ₦250,000.00
                </h1>

                <div class="transaction-reference">
                    TXN-2026-00125
                </div>

            </div>


            <!-- DETAILS -->

            <div class="details">

                <h3>
                    Transaction Information
                </h3>


                <div class="details-grid">

                    <div class="detail">

                        <div class="detail-label">
                            Transaction Type
                        </div>

                        <div class="detail-value">
                            Credit
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Payment Method
                        </div>

                        <div class="detail-value">
                            Paystack
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Transaction Date
                        </div>

                        <div class="detail-value">
                            08 September 2026
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Description
                        </div>

                        <div class="detail-value">
                            School Fees Payment
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Invoice Number
                        </div>

                        <div class="detail-value">
                            INV-2026-00451
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Recorded By
                        </div>

                        <div class="detail-value">
                            Admin User
                        </div>

                    </div>

                </div>


                <!-- STUDENT -->

                <div class="student-section">

                    <h3>
                        Student Information
                    </h3>

                    <div class="student-card">

                        <div class="student-avatar">
                            JC
                        </div>

                        <div>

                            <h4>
                                John Chima
                            </h4>

                            <p>
                                Student ID: STU-10025
                                &nbsp; • &nbsp;
                                Class: SS 2A
                            </p>

                        </div>

                    </div>

                </div>


                <!-- NOTE -->

                <div class="note">

                    <strong>
                        Transaction Note
                    </strong>

                    <p>
                        Payment received for first term
                        school fees. Payment was processed
                        successfully through Paystack.
                    </p>

                </div>

            </div>


            <div class="receipt-footer">

                This is an electronically generated
                transaction receipt from Bright Future Academy.

                <br>

                Transaction Reference:
                TXN-2026-00125

            </div>

        </div>

    </section>

</main>

@endsection