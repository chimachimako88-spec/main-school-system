@extends('layouts/parent')
@section('title', 'make a payment')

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

/* MAIN */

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
    max-width: 1100px;
}

/* TITLE */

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

/* CARD */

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

/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.required {
    color: #dc2626;
}

input,
select,
textarea {
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    outline: none;
    width: 100%;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #4f46e5;
}

/* STUDENT PREVIEW */

.student-preview {
    display: none;
    margin-top: 15px;
    padding: 15px;
    border-radius: 8px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
}

.student-preview strong {
    display: block;
    margin-bottom: 5px;
}

.student-preview span {
    color: #6b7280;
    font-size: 13px;
}

/* PAYMENT SUMMARY */

.summary {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 18px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
}

.summary-row.total {
    border-top: 1px solid #d1d5db;
    margin-top: 8px;
    padding-top: 15px;
    font-size: 19px;
    font-weight: bold;
}

/* FOOTER */

.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.btn {
    border: none;
    border-radius: 7px;
    padding: 11px 18px;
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


<section class="content">

<div class="page-title">

<h1>
    Make Payment
</h1>

<p>
    Record a new payment made by a student.
</p>

</div>

<form id="paymentForm">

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
    Student <span class="required">*</span>
</label>

<select
    id="student"
    required
>

<option value="">
    Select Student
</option>

<option
    value="john"
    data-id="STU-2026-001"
    data-class="JSS 2A"
>
    John Doe
</option>

<option
    value="mary"
    data-id="STU-2026-002"
    data-class="JSS 2A"
>
    Mary Johnson
</option>

<option
    value="david"
    data-id="STU-2026-003"
    data-class="SS 1A"
>
    David Williams
</option>

<option
    value="sarah"
    data-id="STU-2026-004"
    data-class="SS 2A"
>
    Sarah James
</option>

</select>

<div
    class="student-preview"
    id="studentPreview"
>

<strong id="studentName">
    John Doe
</strong>

<span id="studentDetails">
    STU-2026-001 | JSS 2A
</span>

</div>

</div>

<div class="form-group">

<label>
    Invoice
</label>

<select id="invoice">

<option value="">
    Select Invoice
</option>

<option value="INV-2026-0031">
    INV-2026-0031 — ₦100,000
</option>

<option value="INV-2026-0030">
    INV-2026-0030 — ₦80,000
</option>

<option value="INV-2026-0029">
    INV-2026-0029 — ₦120,000
</option>

</select>

</div>

</div>

</div>

</div>

<!-- PAYMENT -->

<div class="card">

<div class="card-header">

<h3>
    Payment Information
</h3>

</div>

<div class="card-body">

<div class="form-grid">

<div class="form-group">

<label>
    Amount <span class="required">*</span>
</label>

<input
    type="number"
    id="amount"
    placeholder="Enter amount"
    min="1"
    required
>

</div>

<div class="form-group">

<label>
    Payment Date <span class="required">*</span>
</label>

<input
    type="date"
    id="paymentDate"
    value="2026-09-08"
    required
>

</div>

<div class="form-group">

<label>
    Payment Method <span class="required">*</span>
</label>

<select id="paymentMethod" required>

<option value="">
    Select Method
</option>

<option value="Cash">
    Cash
</option>

<option value="Bank Transfer">
    Bank Transfer
</option>

<option value="Card">
    Card
</option>

<option value="Online">
    Online
</option>

</select>

</div>

<div class="form-group">

<label>
    Transaction Reference
</label>

<input
    type="text"
    id="reference"
    readonly
>

</div>

<div class="form-group full">

<label>
    Description / Note
</label>

<textarea
    id="description"
    placeholder="Enter payment description..."
></textarea>

</div>

</div>

</div>

</div>

<!-- SUMMARY -->

<div class="card">

<div class="card-header">

<h3>
    Payment Summary
</h3>

</div>

<div class="card-body">

<div class="summary">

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
    Invoice
</span>

<strong id="summaryInvoice">
    —
</strong>

</div>

<div class="summary-row">

<span>
    Payment Method
</span>

<strong id="summaryMethod">
    —
</strong>

</div>

<div class="summary-row total">

<span>
    Total Payment
</span>

<strong id="summaryAmount">
    ₦0
</strong>

</div>

</div>

</div>

</div>

<!-- BUTTONS -->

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
    type="submit"
    class="btn btn-primary"
>
    Save Payment
</button>

</div>

</form>

</section>

</main>

<script>

/* GENERATE REFERENCE */

function generateReference() {

    const random =
        Math.floor(
            10000 + Math.random() * 90000
        );

    document.getElementById(
        "reference"
    ).value =
        "PAY-2026-" + random;

}

generateReference();


/* STUDENT */

const student =
    document.getElementById("student");

student.addEventListener(
    "change",
    function() {

        const option =
            this.options[this.selectedIndex];

        if (!this.value) {

            document.getElementById(
                "studentPreview"
            ).style.display = "none";

            document.getElementById(
                "summaryStudent"
            ).textContent = "—";

            return;
        }

        const name =
            option.textContent.trim();

        const id =
            option.dataset.id;

        const className =
            option.dataset.class;

        document.getElementById(
            "studentPreview"
        ).style.display = "block";

        document.getElementById(
            "studentName"
        ).textContent = name;

        document.getElementById(
            "studentDetails"
        ).textContent =
            id + " | " + className;

        document.getElementById(
            "summaryStudent"
        ).textContent = name;

    }
);


/* INVOICE */

document.getElementById("invoice")
.addEventListener(
    "change",
    function() {

        document.getElementById(
            "summaryInvoice"
        ).textContent =
            this.value || "—";

    }
);


/* METHOD */

document.getElementById("paymentMethod")
.addEventListener(
    "change",
    function() {

        document.getElementById(
            "summaryMethod"
        ).textContent =
            this.value || "—";

    }
);


/* AMOUNT */

document.getElementById("amount")
.addEventListener(
    "input",
    function() {

        const amount =
            Number(this.value) || 0;

        document.getElementById(
            "summaryAmount"
        ).textContent =
            "₦" +
            amount.toLocaleString(
                "en-NG"
            );

    }
);


/* SUBMIT */

document.getElementById("paymentForm")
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
                "Please enter a valid payment amount."
            );

            return;

        }

        alert(
            "Payment recorded successfully!"
        );

        window.location.href =
            "payment-index.html";

    }
);

</script>

@endsection