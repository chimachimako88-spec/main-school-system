@extends('layouts/student')
@section('title', 'invoice')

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
            max-width: 1100px;
        }

        .breadcrumb {
            color: #6b7280;
            font-size: 12px;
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

        /* INVOICE */

        .invoice {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .invoice-header {
            padding: 35px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
        }

        .school {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .school-logo {
            width: 55px;
            height: 55px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 22px;
        }

        .school h3 {
            font-size: 19px;
        }

        .school p {
            color: #6b7280;
            font-size: 11px;
            margin-top: 4px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 8px;
        }

        .invoice-title p {
            font-size: 12px;
            color: #6b7280;
        }

        /* META */

        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            padding: 30px 35px;
        }

        .meta-section h4 {
            color: #6b7280;
            text-transform: uppercase;
            font-size: 10px;
            margin-bottom: 9px;
        }

        .meta-section strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .meta-section p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
        }

        /* STATUS */

        .status {
            display: inline-block;
            margin-top: 7px;
            padding: 6px 11px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: bold;
        }

        /* TABLE */

        .invoice-items {
            padding: 0 35px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
            text-align: left;
        }

        .invoice-table th {
            background: #f8fafc;
            color: #6b7280;
            text-transform: uppercase;
            font-size: 10px;
        }

        .right {
            text-align: right !important;
        }

        /* TOTAL */

        .invoice-bottom {
            display: flex;
            justify-content: flex-end;
            padding: 30px 35px;
        }

        .totals {
            width: 330px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            font-size: 12px;
        }

        .total-row span:first-child {
            color: #6b7280;
        }

        .grand-total {
            border-top: 2px solid #1f2937;
            margin-top: 8px;
            padding-top: 13px;
            font-size: 18px;
            font-weight: bold;
        }

        .balance-row {
            color: #dc2626;
            font-weight: bold;
        }

        /* NOTES */

        .invoice-notes {
            margin: 0 35px 30px;
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .invoice-notes h4 {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .invoice-notes p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
        }

        /* FOOTER */

        .invoice-footer {
            padding: 20px 35px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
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

            .invoice-header {
                flex-direction: column;
                gap: 25px;
            }

            .invoice-title {
                text-align: left;
            }

            .invoice-meta {
                grid-template-columns: 1fr;
            }

            .invoice-items {
                overflow-x: auto;
            }

            .invoice-table {
                min-width: 650px;
            }

            .invoice-bottom {
                padding: 25px;
            }

        }

        @media print {

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .breadcrumb,
            .page-heading {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                max-width: none;
                padding: 0;
            }

            .invoice {
                border: none;
            }

        }

    </style>


        

@section('content')

<main class="main">

    <header class="topbar">

        <h1>
            Invoice Details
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

            Invoice Details

        </div>


        <div class="page-heading">

            <div>

                <h2>
                    Invoice Details
                </h2>

                <p>
                    Complete information for invoice
                    INV-2026-00451.
                </p>

            </div>


            <div class="buttons">

                <a
                    href="invoice-edit.html"
                    class="btn btn-secondary">

                    Edit

                </a>


                <button
                    class="btn btn-primary"
                    onclick="window.print()">

                    Print Invoice

                </button>

            </div>

        </div>


        <!-- INVOICE -->

        <div class="invoice">


            <!-- HEADER -->

            <div class="invoice-header">

                <div class="school">

                    <div class="school-logo">
                        S
                    </div>

                    <div>

                        <h3>
                            Bright Future Academy
                        </h3>

                        <p>
                            Abuja, Nigeria
                        </p>

                        <p>
                            Email: info@brightfutureacademy.com
                        </p>

                    </div>

                </div>


                <div class="invoice-title">

                    <h1>
                        INVOICE
                    </h1>

                    <p>
                        INV-2026-00451
                    </p>

                    <p>
                        Date: 08 September 2026
                    </p>

                </div>

            </div>


            <!-- META -->

            <div class="invoice-meta">


                <div class="meta-section">

                    <h4>
                        Bill To
                    </h4>

                    <strong>
                        John Chima
                    </strong>

                    <p>
                        Student ID: STU-10025
                    </p>

                    <p>
                        Class: SS 2A
                    </p>

                    <p>
                        Parent: Mr. Chima
                    </p>

                </div>


                <div class="meta-section">

                    <h4>
                        Invoice Information
                    </h4>

                    <strong>
                        Academic Year: 2026/2027
                    </strong>

                    <p>
                        Term: First Term
                    </p>

                    <p>
                        Due Date: 30 September 2026
                    </p>

                    <span class="status">
                        PAID
                    </span>

                </div>

            </div>


            <!-- ITEMS -->

            <div class="invoice-items">

                <table class="invoice-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Description
                            </th>

                            <th class="right">
                                Quantity
                            </th>

                            <th class="right">
                                Unit Price
                            </th>

                            <th class="right">
                                Amount
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td>
                                1
                            </td>

                            <td>
                                School Fees
                            </td>

                            <td class="right">
                                1
                            </td>

                            <td class="right">
                                ₦200,000
                            </td>

                            <td class="right">
                                ₦200,000
                            </td>

                        </tr>


                        <tr>

                            <td>
                                2
                            </td>

                            <td>
                                Examination Fee
                            </td>

                            <td class="right">
                                1
                            </td>

                            <td class="right">
                                ₦25,000
                            </td>

                            <td class="right">
                                ₦25,000
                            </td>

                        </tr>


                        <tr>

                            <td>
                                3
                            </td>

                            <td>
                                ICT Fee
                            </td>

                            <td class="right">
                                1
                            </td>

                            <td class="right">
                                ₦25,000
                            </td>

                            <td class="right">
                                ₦25,000
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- TOTALS -->

            <div class="invoice-bottom">

                <div class="totals">

                    <div class="total-row">

                        <span>
                            Subtotal
                        </span>

                        <strong>
                            ₦250,000.00
                        </strong>

                    </div>


                    <div class="total-row">

                        <span>
                            Discount
                        </span>

                        <strong>
                            ₦0.00
                        </strong>

                    </div>


                    <div class="total-row grand-total">

                        <span>
                            Total
                        </span>

                        <strong>
                            ₦250,000.00
                        </strong>

                    </div>


                    <div class="total-row">

                        <span>
                            Amount Paid
                        </span>

                        <strong>
                            ₦250,000.00
                        </strong>

                    </div>


                    <div class="total-row balance-row">

                        <span>
                            Balance Due
                        </span>

                        <strong>
                            ₦0.00
                        </strong>

                    </div>

                </div>

            </div>


            <!-- NOTES -->

            <div class="invoice-notes">

                <h4>
                    Notes & Payment Instructions
                </h4>

                <p>
                    Thank you for choosing Bright Future Academy.
                    Please retain this invoice for your records.
                    All payments should reference the invoice number.
                </p>

            </div>


            <!-- FOOTER -->

            <div class="invoice-footer">

                This is a computer-generated invoice and does not
                require a physical signature.

                <br>

                Invoice Reference:
                INV-2026-00451

            </div>

        </div>

    </section>

</main>

@endsection