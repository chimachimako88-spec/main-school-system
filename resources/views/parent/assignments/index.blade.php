@extends('layouts/parent')
@section('title', 'assignment index')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 250px;
        height: 100vh;
        background: #111827;
        color: white;
        padding: 20px 0;
        overflow-y: auto;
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
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 22px;
        color: #d1d5db;
        font-size: 14px;
        transition: .2s;
    }

    .nav a:hover,
    .nav a.active {
        background: #312e81;
        color: white;
    }

    .nav-section {
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        padding: 18px 22px 7px;
    }

    /* Main */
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

    .topbar h2 {
        font-size: 20px;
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

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 25px;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #6b7280;
        font-size: 14px;
    }

    .btn {
        border: none;
        border-radius: 7px;
        padding: 11px 17px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-primary {
        background: #4f46e5;
        color: white;
    }

    .btn-primary:hover {
        background: #4338ca;
    }

    .btn-success {
        background: #059669;
        color: white;
    }

    .btn-warning {
        background: #f59e0b;
        color: white;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    /* Cards */
    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e5e7eb;
    }

    .stat-card .label {
        color: #6b7280;
        font-size: 13px;
    }

    .stat-card h3 {
        font-size: 27px;
        margin-top: 8px;
    }

    .stat-icon {
        float: right;
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #eef2ff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    /* Table */
    .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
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

    .filters {
        display: flex;
        gap: 10px;
    }

    .search-box,
    select {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 9px 12px;
        outline: none;
        background: white;
    }

    .search-box:focus,
    select:focus {
        border-color: #4f46e5;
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
        padding: 15px 18px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
    }

    th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
    }

    tr:hover td {
        background: #fafafa;
    }

    .assignment-title {
        font-weight: 600;
        color: #111827;
    }

    .subject {
        color: #4f46e5;
        font-weight: 600;
    }

    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-closed {
        background: #fee2e2;
        color: #991b1b;
    }

    .actions {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        background: #f3f4f6;
    }

    .action-btn:hover {
        background: #e5e7eb;
    }

    /* Responsive */
    @media(max-width: 1000px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .sidebar {
            width: 220px;
        }

        .main {
            margin-left: 220px;
        }
    }

    @media(max-width: 700px) {
        .sidebar {
            width: 0;
            padding: 0;
            overflow: hidden;
        }

        .main {
            margin-left: 0;
        }

        .content {
            padding: 15px;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .page-heading,
        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .filters {
            width: 100%;
            flex-direction: column;
        }
    }
</style>
@section('content')


    <main class="main">


        <section class="content">

            <div class="page-heading">
                <div>
                    <h1>Assignments</h1>
                    <p>Create, manage and monitor student assignments.</p>
                </div>

                <a href="assignments-create.html">
                    <button class="btn btn-primary">
                        + Create Assignment
                    </button>
                </a>
            </div>

            <div class="stats">

                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <span class="label">Total Assignments</span>
                    <h3>48</h3>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <span class="label">Active</span>
                    <h3>18</h3>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <span class="label">Pending Submissions</span>
                    <h3>76</h3>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <span class="label">Completed</span>
                    <h3>30</h3>
                </div>

            </div>

            <div class="card">

                <div class="card-header">

                    <h3>All Assignments</h3>

                    <div class="filters">
                        <input type="text" id="search" class="search-box" placeholder="Search assignment...">

                        <select id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>

                </div>

                <div class="table-container">

                    <table>

                        <thead>
                            <tr>
                                <th>Assignment</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Due Date</th>
                                <th>Submissions</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="assignmentTable">

                            <tr data-status="active">
                                <td class="assignment-title">
                                    Mathematics Algebra Exercise
                                </td>

                                <td class="subject">Mathematics</td>

                                <td>JSS 2A</td>

                                <td>15 Sep 2026</td>

                                <td>24 / 32</td>

                                <td>
                                    <span class="badge badge-active">
                                        Active
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <button class="action-btn" onclick="viewAssignment(1)" title="View">👁</button>

                                        <button class="action-btn" onclick="editAssignment(1)" title="Edit">✏</button>

                                        <button class="action-btn" onclick="deleteAssignment(this)"
                                            title="Delete">🗑</button>
                                    </div>
                                </td>
                            </tr>

                            <tr data-status="pending">
                                <td class="assignment-title">
                                    English Essay Writing
                                </td>

                                <td class="subject">English</td>

                                <td>SS 1B</td>

                                <td>18 Sep 2026</td>

                                <td>12 / 28</td>

                                <td>
                                    <span class="badge badge-pending">
                                        Pending
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <button class="action-btn" onclick="viewAssignment(2)">👁</button>

                                        <button class="action-btn" onclick="editAssignment(2)">✏</button>

                                        <button class="action-btn" onclick="deleteAssignment(this)">🗑</button>
                                    </div>
                                </td>
                            </tr>

                            <tr data-status="active">
                                <td class="assignment-title">
                                    Biology Human Digestive System
                                </td>

                                <td class="subject">Biology</td>

                                <td>SS 2A</td>

                                <td>20 Sep 2026</td>

                                <td>18 / 30</td>

                                <td>
                                    <span class="badge badge-active">
                                        Active
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <button class="action-btn" onclick="viewAssignment(3)">👁</button>

                                        <button class="action-btn" onclick="editAssignment(3)">✏</button>

                                        <button class="action-btn" onclick="deleteAssignment(this)">🗑</button>
                                    </div>
                                </td>
                            </tr>

                            <tr data-status="closed">
                                <td class="assignment-title">
                                    Computer Programming Project
                                </td>

                                <td class="subject">Computer Science</td>

                                <td>SS 3A</td>

                                <td>05 Sep 2026</td>

                                <td>27 / 27</td>

                                <td>
                                    <span class="badge badge-closed">
                                        Closed
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <button class="action-btn" onclick="viewAssignment(4)">👁</button>

                                        <button class="action-btn" onclick="editAssignment(4)">✏</button>

                                        <button class="action-btn" onclick="deleteAssignment(this)">🗑</button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

    <script>
        const search = document.getElementById("search");
        const statusFilter = document.getElementById("statusFilter");
        const rows = document.querySelectorAll("#assignmentTable tr");

        function filterAssignments() {

            const searchValue = search.value.toLowerCase();
            const statusValue = statusFilter.value;

            rows.forEach(row => {

                const text = row.innerText.toLowerCase();
                const status = row.dataset.status;

                const matchesSearch = text.includes(searchValue);
                const matchesStatus =
                    statusValue === "all" ||
                    status === statusValue;

                row.style.display =
                    matchesSearch && matchesStatus ?
                    "" :
                    "none";

            });
        }

        search.addEventListener("input", filterAssignments);
        statusFilter.addEventListener("change", filterAssignments);

        function viewAssignment(id) {
            window.location.href = "assignments-show.html?id=" + id;
        }

        function editAssignment(id) {
            window.location.href = "assignments-edit.html?id=" + id;
        }

        function deleteAssignment(button) {

            const confirmed =
                confirm("Are you sure you want to delete this assignment?");

            if (confirmed) {

                button.closest("tr").remove();

                alert("Assignment deleted successfully.");

            }
        }
    </script>

@endsection
