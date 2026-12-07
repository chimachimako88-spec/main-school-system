@extends('layouts/admin')
@section('title', 'show payment')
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
    display: block;
    padding: 13px 22px;
    color: #d1d5db;
    font-size: 14px;
}

.nav a:hover,
.nav a.active {
    background: #312e81;
    color: white;
}

.main {
    width: 100%;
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
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.content {
    padding: 30px;
    max-width: 1000px;
}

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

.buttons {
    display: flex;
    gap: 8px;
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
    color: #374151;
}

/* RECEIPT */

.receipt {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}

.receipt-header {
    padding: 30px;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
}

.school-name {
    font-size: 25px;
    font-weight: bold;
    color: #111827;
}

.school-address {
    color: #6b7280;
    margin-top: 5px;
    font-size: 13px;
}

.receipt-title {
    margin-top: 20px;
    font-size: 20px;
    font-weight: bold;
}

.receipt-reference {
    color: #6b7280;
    margin-top: 5px;
    font-size: 13px;
}

/* PAYMENT STATUS */

.status-section {
    text-align: center;
    padding: 25px;
}

.success-icon {
    width: 55px;
    height: 55px;
    margin: auto;
    border-radius: 50%;
    background: #dcfce7;
    color: #166534;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.status-section h2 {
    margin-top: 10px;
    color: #166534;
}

.status-section p {
    color: #6b7280;
    font-size: 13px;
    margin-top: 5px;
}

/* DETAILS */

.details {
    padding: 25px;
    border-top: 1px solid #e5e7eb;
}

.details h3 {
    font-size: 17px;
    margin-bottom: 18px;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.detail {
    padding-bottom: 12px;
}

.detail-label {
    color: #6b7280;
    font-size: 12px;
    margin-bottom: 5px;
}

.detail-value {
    font-weight: 600;
}

/* AMOUNT */

.amount-section {
    margin: 10px 25px 25px;
    padding: 20px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}

.amount-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.amount-row span {
    color: #6b7280;
}

.amount-row strong {
    font-size: 26px;
}

/* FOOTER */

.receipt-footer {
    padding: 20px 25px;
    border-top: 1px solid #e5e7eb;
    text-align: center;
    color: #6b7280;
    font-size: 12px;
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

    .detail-grid {
        grid-template-columns: 1fr;
    }

}

@media print {

    body {
        background: white;
    }

    .sidebar,
    .topbar,
    .page-header {
        display: none;
    }

    .main {
        margin: 0;
    }

    .content {
        padding: 0;
        max-width: 100%;
    }

    .receipt {
        border: none;
    }

}

</style>

@section('content')

<main class="main">



<section class="content">

<div class="page-header">

<div>

<h1>
    Payment Details
</h1>

<p>
    View payment information and print receipt.
</p>

</div>

<div class="buttons">

<a class="btn btn-primary" href="{{ route('payments.receipt.download', $payment) }}">
    Download PDF Receipt
</a>

<button
    class="btn btn-primary"
    onclick="printReceipt()"
>
    🖨 Print Receipt
</button>

<a href="payment-edit.html">

<button class="btn btn-secondary">
    ✏ Edit
</button>

</a>

<a href="payment-index.html">

<button class="btn btn-secondary">
    Back
</button>

</a>

</div>

</div>

<!-- RECEIPT -->

<div class="receipt">

<div class="receipt-header">

<div class="school-name">
    GREENFIELD INTERNATIONAL SCHOOL
</div>

<div class="school-address">
    15 School Road, Abuja, Nigeria
</div>

<div class="receipt-title">
    PAYMENT RECEIPT
</div>

<div class="receipt-reference">
    Receipt No: PAY-2026-00124
</div>

</div>


<!-- STATUS -->

<div class="status-section">

<div class="success-icon">
    ✓
</div>

<h2>
    Payment Successful
</h2>

<p>
    Payment was successfully recorded.
</p>

</div>


<!-- STUDENT DETAILS -->

<div class="details">

<h3>
    Student Information
</h3>

<div class="detail-grid">

<div class="detail">

<div class="detail-label">
    Student Name
</div>

<div class="detail-value">
    John Doe
</div>

</div>

<div class="detail">

<div class="detail-label">
    Student ID
</div>

<div class="detail-value">
    STU-2026-001
</div>

</div>

<div class="detail">

<div class="detail-label">
    Class
</div>

<div class="detail-value">
    JSS 2A
</div>

</div>

<div class="detail">

<div class="detail-label">
    Academic Year
</div>

<div class="detail-value">
    2026/2027
</div>

</div>

</div>

</div>


<!-- PAYMENT DETAILS -->

<div class="details">

<h3>
    Payment Information
</h3>

<div class="detail-grid">

<div class="detail">

<div class="detail-label">
    Invoice Number
</div>

<div class="detail-value">
    INV-2026-0031
</div>

</div>

<div class="detail">

<div class="detail-label">
    Payment Reference
</div>

<div class="detail-value">
    PAY-2026-00124
</div>

</div>

<div class="detail">

<div class="detail-label">
    Payment Method
</div>

<div class="detail-value">
    Online
</div>

</div>

<div class="detail">

<div class="detail-label">
    Payment Date
</div>

<div class="detail-value">
    08 September 2026
</div>

</div>

<div class="detail">

<div class="detail-label">
    Recorded By
</div>

<div class="detail-value">
    Administrator
</div>

</div>

<div class="detail">

<div class="detail-label">
    Description
</div>

<div class="detail-value">
    First Term School Fees
</div>

</div>

</div>

</div>


<!-- AMOUNT -->

<div class="amount-section">

<div class="amount-row">

<span>
    Amount Paid
</span>

<strong>
    ₦75,000.00
</strong>

</div>

</div>


<div class="receipt-footer">

Thank you for your payment.

<br><br>

This receipt was generated by the School Management System.

</div>

</div>

</section>

</main>

<script>

function printReceipt() {

    window.print();

}

</script>

@endsection