@extends('layouts/parent')
@section('title', 'show assigment')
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

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    background: #111827;
    color: white;
    padding-top: 20px;
}

.logo {
    padding: 0 22px 25px;
    font-size: 21px;
    font-weight: bold;
    border-bottom: 1px solid #374151;
}

.logo span {
    color: #4f46e5;
}

.nav {
    margin-top: 20px;
}

.nav a {
    display: block;
    padding: 13px 22px;
    color: #d1d5db;
    text-decoration: none;
    font-size: 14px;
}

.nav a:hover,
.nav a.active {
    background: #312e81;
    color: white;
}

.nav-title {
    padding: 18px 22px 7px;
    color: #6b7280;
    font-size: 11px;
    text-transform: uppercase;
}

.main {
    width: 100%;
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

button {
    border: none;
    border-radius: 7px;
    padding: 11px 17px;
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

.layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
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
    font-weight: bold;
}

.card-body {
    padding: 22px;
}

.assignment-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 15px;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.active {
    background: #dcfce7;
    color: #166534;
}

.description {
    color: #4b5563;
    line-height: 1.7;
    font-size: 14px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.info-item {
    background: #f9fafb;
    padding: 15px;
    border-radius: 8px;
}

.info-label {
    color: #6b7280;
    font-size: 12px;
    margin-bottom: 5px;
}

.info-value {
    font-weight: 600;
    font-size: 14px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.stat {
    text-align: center;
    background: #f9fafb;
    padding: 18px 10px;
    border-radius: 8px;
}

.stat h2 {
    font-size: 25px;
    margin-bottom: 5px;
}

.stat p {
    color: #6b7280;
    font-size: 12px;
}

.progress {
    height: 8px;
    background: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 15px;
}

.progress-bar {
    width: 75%;
    height: 100%;
    background: #4f46e5;
}

.attachment {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px;
    background: #f9fafb;
    border-radius: 7px;
}

.download {
    color: #4f46e5;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
    font-size: 13px;
}

th {
    background: #f9fafb;
    color: #6b7280;
    font-size: 11px;
    text-transform: uppercase;
}

.submitted {
    color: #059669;
    font-weight: bold;
}

.not-submitted {
    color: #dc2626;
    font-weight: bold;
}

@media(max-width: 900px) {

    .layout {
        grid-template-columns: 1fr;
    }

}

@media(max-width: 700px) {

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

    .info-grid {
        grid-template-columns: 1fr;
    }

    .stats {
        grid-template-columns: 1fr;
    }

}

</style>
@section('content')

<main class="main">



<section class="content">

<div class="page-header">

<div>

<h1>Assignment Details</h1>

<p>
View assignment information and student submissions.
</p>

</div>

<div class="buttons">

<a href="assignments-edit.html">

<button class="btn-primary">
✏ Edit
</button>

</a>

<button
class="btn-danger"
onclick="deleteAssignment()"
>
🗑 Delete
</button>

</div>

</div>

<div class="layout">

<div>

<div class="card">

<div class="card-body">

<div class="assignment-title">
Mathematics Algebra Exercise
</div>

<span class="badge active">
Active
</span>

<br><br>

<p class="description">

Complete questions 1 to 20 from the algebra chapter.
Show all calculations and provide clear explanations
for every answer. Students should submit their work
before the assignment deadline.

</p>

</div>

</div>

<div class="card">

<div class="card-header">
Assignment Information
</div>

<div class="card-body">

<div class="info-grid">

<div class="info-item">

<div class="info-label">
Subject
</div>

<div class="info-value">
Mathematics
</div>

</div>

<div class="info-item">

<div class="info-label">
Class
</div>

<div class="info-value">
JSS 2A
</div>

</div>

<div class="info-item">

<div class="info-label">
Teacher
</div>

<div class="info-value">
Mr. John Smith
</div>

</div>

<div class="info-item">

<div class="info-label">
Total Marks
</div>

<div class="info-value">
100
</div>

</div>

<div class="info-item">

<div class="info-label">
Assignment Date
</div>

<div class="info-value">
08 Sep 2026
</div>

</div>

<div class="info-item">

<div class="info-label">
Due Date
</div>

<div class="info-value">
15 Sep 2026
</div>

</div>

</div>

</div>

</div>

<div class="card">





<div>

<div class="card">

<div class="card-header">
Quick Information
</div>

<div class="card-body">

<div class="info-item">

<div class="info-label">
Created By
</div>

<div class="info-value">
Administrator
</div>

</div>

<br>

<div class="info-item">

<div class="info-label">
Created Date
</div>

<div class="info-value">
08 Sep 2026
</div>

</div>

<br>

<div class="info-item">

<div class="info-label">
Last Updated
</div>

<div class="info-value">
08 Sep 2026
</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header">
Attachment
</div>

<div class="card-body">

<div class="attachment">

<span>
📄 Algebra-Exercise.pdf
</span>

<span
class="download"
onclick="downloadFile()"
>
Download
</span>

</div>

</div>

</div>



</div>

</section>

</main>

<script>

function deleteAssignment() {

const confirmDelete =
confirm(
"Are you sure you want to delete this assignment?"
);

if(confirmDelete) {

alert(
"Assignment deleted successfully."
);

window.location.href =
"assignments-index.html";

}

}

function downloadFile() {

alert(
"Assignment attachment download started."
);

}

</script>

@endsection