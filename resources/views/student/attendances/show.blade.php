@extends('layouts/student')
@sectiion('title', 'show attendance')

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
    align-items: center;
    justify-content: space-between;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #4f46e5;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.content {
    padding: 30px;
}

/* HEADER */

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

/* STUDENT */

.student-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.student-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #eef2ff;
    color: #4f46e5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: bold;
}

.student-info h2 {
    font-size: 21px;
    margin-bottom: 5px;
}

.student-info p {
    color: #6b7280;
    font-size: 13px;
    margin-top: 3px;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 20px;
}

.stat-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
}

.stat-label {
    color: #6b7280;
    font-size: 13px;
}

.stat-card h2 {
    font-size: 27px;
    margin-top: 8px;
}

/* CARD */

.card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
}

.card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 17px;
}

.card-body {
    padding: 22px;
}

/* PROGRESS */

.progress-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 13px;
}

.progress {
    height: 10px;
    background: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    width: 92%;
    background: #059669;
}

/* TABLE */

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 14px 18px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

th {
    background: #f9fafb;
    color: #6b7280;
    font-size: 11px;
    text-transform: uppercase;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.present {
    background: #dcfce7;
    color: #166534;
}

.absent {
    background: #fee2e2;
    color: #991b1b;
}

.late {
    background: #fef3c7;
    color: #92400e;
}

.present-text {
    color: #059669;
    font-weight: bold;
}

.absent-text {
    color: #dc2626;
    font-weight: bold;
}

.late-text {
    color: #d97706;
    font-weight: bold;
}

/* RESPONSIVE */

@media(max-width: 1000px) {

    .stats {
        grid-template-columns: repeat(2, 1fr);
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

    .student-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .stats {
        grid-template-columns: 1fr;
    }

}

</style>

@section('content')
<main class="main">

<header class="topbar">

<h2>
    Attendance Details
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

<div class="page-header">

<div>

<h1>
    Attendance Details
</h1>

<p>
    View complete attendance history and statistics.
</p>

</div>

<div class="buttons">

<a href="attendance-edit.html">

<button class="btn btn-primary">
    ✏ Edit Record
</button>

</a>

<a href="attendance-index.html">

<button class="btn btn-secondary">
    Back
</button>

</a>

</div>

</div>

<!-- STUDENT -->

<div class="student-card">

<div class="student-avatar">
    JD
</div>

<div class="student-info">

<h2>
    John Doe
</h2>

<p>
    Student ID: STU-2026-001
</p>

<p>
    Class: JSS 2A
</p>

</div>

</div>

<!-- STATISTICS -->

<div class="stats">

<div class="stat-card">

<span class="stat-label">
    Present
</span>

<h2 class="present-text">
    92
</h2>

</div>

<div class="stat-card">

<span class="stat-label">
    Absent
</span>

<h2 class="absent-text">
    5
</h2>

</div>

<div class="stat-card">

<span class="stat-label">
    Late
</span>

<h2 class="late-text">
    3
</h2>

</div>

<div class="stat-card">

<span class="stat-label">
    Attendance Rate
</span>

<h2>
    92%
</h2>

</div>

</div>

<!-- PROGRESS -->

<div class="card">

<div class="card-header">

<h3>
    Attendance Progress
</h3>

</div>

<div class="card-body">

<div class="progress-info">

<span>
    Overall Attendance
</span>

<strong>
    92%
</strong>

</div>

<div class="progress">

<div class="progress-bar"></div>

</div>

</div>

</div>

<!-- HISTORY -->

<div class="card">

<div class="card-header">

<h3>
    Attendance History
</h3>

<select
    id="monthFilter"
    onchange="filterMonth()"
>

<option value="all">
    All Months
</option>

<option value="September">
    September 2026
</option>

<option value="August">
    August 2026
</option>

</select>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>
    Date
</th>

<th>
    Class
</th>

<th>
    Check-in
</th>

<th>
    Status
</th>

<th>
    Note
</th>

</tr>

</thead>

<tbody id="historyTable">

<tr data-month="September">

<td>
    08 Sep 2026
</td>

<td>
    JSS 2A
</td>

<td>
    7:42 AM
</td>

<td>

<span class="badge present">
    Present
</span>

</td>

<td>
    On time
</td>

</tr>

<tr data-month="September">

<td>
    07 Sep 2026
</td>

<td>
    JSS 2A
</td>

<td>
    7:55 AM
</td>

<td>

<span class="badge present">
    Present
</span>

</td>

<td>
    On time
</td>

</tr>

<tr data-month="September">

<td>
    04 Sep 2026
</td>

<td>
    JSS 2A
</td>

<td>
    -
</td>

<td>

<span class="badge absent">
    Absent
</span>

</td>

<td>
    Sick leave
</td>

</tr>

<tr data-month="September">

<td>
    03 Sep 2026
</td>

<td>
    JSS 2A
</td>

<td>
    8:15 AM
</td>

<td>

<span class="badge late">
    Late
</span>

</td>

<td>
    Arrived late
</td>

</tr>

<tr data-month="August">

<td>
    31 Aug 2026
</td>

<td>
    JSS 2A
</td>

<td>
    7:40 AM
</td>

<td>

<span class="badge present">
    Present
</span>

</td>

<td>
    On time
</td>

</tr>

<tr data-month="August">

<td>
    28 Aug 2026
</td>

<td>
    JSS 2A
</td>

<td>
    -
</td>

<td>

<span class="badge absent">
    Absent
</span>

</td>

<td>
    No explanation
</td>

</tr>

</tbody>

</table>

</div>

</div>

</section>

</main>

<script>

function filterMonth() {

    const selected =
        document.getElementById(
            "monthFilter"
        ).value;

    const rows =
        document.querySelectorAll(
            "#historyTable tr"
        );

    rows.forEach(row => {

        const month =
            row.dataset.month;

        if (
            selected === "all" ||
            month === selected
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}

</script>

@endsection