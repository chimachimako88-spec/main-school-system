@extends('layouts/admin')
@section('title', 'edit payment')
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
    justify-content: center;
    align-items: center;
    font-weight: bold;
}

.content {
    padding: 30px;
    max-width: 1000px;
}

.page-title {
    margin-bottom: 25px;
}

.page-title h1 {
    font-size: 25px;
    margin-bottom: 5px;
}

.page-title p {
    color: #6b7280;
    font-size: 14px;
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
    font-size: 17px;
}

.card-body {
    padding: 22px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.full {
    grid-column: 1 / -1;
}

label {
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

input,
select,
textarea {
    padding: 11px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    outline: none;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #4f46e5;
}

.readonly-box {
    background: #f9fafb;
    padding: 15px;
    border-radius: 7px;
    border: 1px solid #e5e7eb;
}

.readonly-box strong {
    display: block;
    margin-bottom: 4px;
}

.readonly-box span {
    color: #6b7280;
    font-size: 13px;
}

.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.btn {
    border: none;
    padding: 11px 18px;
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

.btn-danger {
    background: #dc2626;
    color: white;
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

    .form-grid {
        grid-template-columns: 1fr;
    }

}

</style>

@section('content')

<main class="main">

<header class="topbar">

<h2>
    Edit Payment
</h2>

<div class="profile">

<span>
    Administrator
</span>

<div class="avatar">
    A
</div>

</div>

</header>

<section class="content">

<div class="page-title">

<h1>
    Edit Payment
</h1>

<p>
    Update the payment information below.
</p>

</div>

<form id="editPaymentForm">

<!-- PAYMENT REFERENCE -->

<div class="card">

<div class="card-header">

<h3>
    Payment Reference
</h3>

</div>

<div class="card-body">

<div class="readonly-box">

<strong>
    PAY-2026-00124
</strong>

<span>
    Payment reference cannot be changed.
</span>

</div>

</div>

</div>


<!-- STUDENT -->

<div class="card">

<div class="card-header">

<h3>
    Student Information
</h3>

</div>

<div class="card-body">

<div class="form-grid">

<div class="form-group">

<label>
    Student
</label>

<select>

<option selected>
    John Doe
</option>

<option>
    Mary Johnson
</option>

<option>
    David Williams
</option>

<option>
    Sarah James
</option>

</select>

</div>

<div class="form-group">

<label>
    Invoice
</label>

<select>

<option selected>
    INV-2026-0031
</option>

<option>
    INV-2026-0030
</option>

<option>
    INV-2026-0029
</option>

</select>

</div>

</div>

</div>

</div>


<!-- PAYMENT DETAILS -->

<div class="card">

<div class="card-header">

<h3>
    Payment Details
</h3>

</div>

<div class="card-body">

<div class="form-grid">

<div class="form-group">

<label>
    Amount
</label>

<input
    type="number"
    id="amount"
    value="75000"
    min="1"
    required
>

</div>

<div class="form-group">

<label>
    Payment Date
</label>

<input
    type="date"
    value="2026-09-08"
    required
>

</div>

<div class="form-group">

<label>
    Payment Method
</label>

<select
    id="method"
    required
>

<option selected>
    Online
</option>

<option>
    Cash
</option>

<option>
    Bank Transfer
</option>

<option>
    Card
</option>

</select>

</div>

<div class="form-group">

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
    Failed
</option>

</select>

</div>

<div class="form-group full">

<label>
    Description / Note
</label>

<textarea>School fees payment for first term.</textarea>

</div>

</div>

</div>

</div>


<div class="form-footer">

<a href="payment-index.html">

<button
    type="button"
    class="btn btn-secondary"
>
    Cancel
</button>

</a>

<button
    type="button"
    class="btn btn-danger"
    onclick="deletePayment()"
>
    Delete
</button>

<button
    type="submit"
    class="btn btn-primary"
>
    Update Payment
</button>

</div>

</form>

</section>

</main>

<script>

document
.getElementById("editPaymentForm")
.addEventListener(
    "submit",
    function(e) {

        e.preventDefault();

        const amount =
            Number(
                document.getElementById(
                    "amount"
                ).value
            );

        if (amount <= 0) {

            alert(
                "Enter a valid payment amount."
            );

            return;

        }

        alert(
            "Payment updated successfully!"
        );

        window.location.href =
            "payment-index.html";

    }
);


function deletePayment() {

    const confirmation =
        confirm(
            "Are you sure you want to delete this payment?"
        );

    if (confirmation) {

        alert(
            "Payment deleted successfully."
        );

        window.location.href =
            "payment-index.html";

    }

}

</script>

@endsection