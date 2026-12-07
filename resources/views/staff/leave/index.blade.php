@extends('layouts/staff')
@section('title', 'leave index')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font-family: inherit;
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
            z-index: 1000;
        }

        .logo {
            height: 75px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            border-bottom: 1px solid #263041;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .logo h2 {
            font-size: 19px;
        }

        .sidebar-title {
            font-size: 11px;
            color: #9ca3af;
            padding: 22px 20px 8px;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 20px;
            color: #cbd5e1;
            font-size: 14px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #1e293b;
            color: white;
        }

        .nav-link.active {
            border-right: 3px solid #2563eb;
        }

        .nav-link .material-symbols-outlined {
            font-size: 20px;
        }

        /* HEADER */
        .main {
            width: 100%;
            padding: 1rem;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-menu {
            display: none;
            cursor: pointer;
        }

        .top-search {
            width: 280px;
            position: relative;
        }

        .top-search input {
            width: 100%;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            padding: 10px 15px 10px 42px;
            border-radius: 8px;
            outline: none;
        }

        .top-search span {
            position: absolute;
            left: 13px;
            top: 9px;
            color: #64748b;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .icon-button {
            width: 38px;
            height: 38px;
            border: 0;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #475569;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
        }

        .profile-info small {
            color: #64748b;
            font-size: 11px;
        }

        /* CONTENT */
        .content {
            padding: 28px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #64748b;
            font-size: 13px;
        }

        .btn {
            border: 0;
            border-radius: 7px;
            padding: 11px 16px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* STAT CARDS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
        }

        .stat-card p {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            font-size: 25px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* FILTER */
        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
        }

        .input-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #475569;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: #2563eb;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            font-size: 16px;
        }

        .table-header span {
            color: #64748b;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
        }

        th {
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            background: #f8fafc;
        }

        .staff {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .staff-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }

        .staff-name strong {
            display: block;
            font-size: 13px;
        }

        .staff-name small {
            color: #64748b;
            font-size: 11px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .cancelled {
            background: #e5e7eb;
            color: #374151;
        }

        .high {
            background: #fee2e2;
            color: #991b1b;
        }

        .medium {
            background: #fef3c7;
            color: #92400e;
        }

        .low {
            background: #dcfce7;
            color: #166534;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
        }

        .action-btn:hover {
            background: #f1f5f9;
        }

        .action-btn.delete:hover {
            color: #dc2626;
            background: #fef2f2;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #64748b;
        }

        /* MOBILE */
        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .top-search {
                display: none;
            }

            .profile-info {
                display: none;
            }

            .content {
                padding: 18px;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media(max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 21px;
            }
        }
    </style>

@section('content')

<div class="main">

    <main class="content">

        <div class="page-header">
            <div>
                <h1>Leave Requests</h1>
                <p>Manage and review staff leave applications.</p>
            </div>

            <a href="leave-request-create.html" class="btn btn-primary">
                <span class="material-symbols-outlined">add</span>
                New Leave Request
            </a>
        </div>

        <div class="stats">

            <div class="stat-card">
                <div>
                    <p>Total Requests</p>
                    <h2 id="totalRequests">0</h2>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">description</span>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Pending</p>
                    <h2 id="pendingRequests">0</h2>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Approved</p>
                    <h2 id="approvedRequests">0</h2>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Rejected</p>
                    <h2 id="rejectedRequests">0</h2>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">cancel</span>
                </div>
            </div>

        </div>

        <div class="filter-card">

            <div class="filters">

                <div class="input-group">
                    <label>Search</label>
                    <input type="text" id="searchInput"
                           placeholder="Search staff or leave type...">
                </div>

                <div class="input-group">
                    <label>Status</label>
                    <select id="statusFilter">
                        <option value="">All Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Leave Type</label>
                    <select id="typeFilter">
                        <option value="">All Types</option>
                        <option value="Annual Leave">Annual Leave</option>
                        <option value="Sick Leave">Sick Leave</option>
                        <option value="Maternity Leave">Maternity Leave</option>
                        <option value="Paternity Leave">Paternity Leave</option>
                        <option value="Emergency Leave">Emergency Leave</option>
                        <option value="Study Leave">Study Leave</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Department</label>
                    <select id="departmentFilter">
                        <option value="">All Departments</option>
                        <option value="Teaching">Teaching</option>
                        <option value="Administration">Administration</option>
                        <option value="Finance">Finance</option>
                        <option value="ICT">ICT</option>
                        <option value="Support">Support</option>
                    </select>
                </div>

            </div>

        </div>

        <div class="table-card">

            <div class="table-header">
                <h3>Leave Applications</h3>
                <span id="resultCount">0 requests</span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Leave Type</th>
                        <th>Period</th>
                        <th>Days</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <tbody id="leaveTable"></tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<script>

const STORAGE_KEY = "schoolLeaveRequests";

const defaultRequests = [
    {
        id: "LR-001",
        staffName: "John Doe",
        staffNo: "STF-001",
        department: "Teaching",
        leaveType: "Annual Leave",
        startDate: "2026-09-21",
        endDate: "2026-09-25",
        days: 5,
        priority: "Medium",
        status: "Pending",
        reason: "Annual personal vacation and family responsibilities.",
        notes: "Staff has submitted all pending academic records.",
        createdAt: "2026-09-10"
    },
    {
        id: "LR-002",
        staffName: "Mary Johnson",
        staffNo: "STF-002",
        department: "Administration",
        leaveType: "Sick Leave",
        startDate: "2026-09-14",
        endDate: "2026-09-16",
        days: 3,
        priority: "High",
        status: "Approved",
        reason: "Medical treatment and recovery.",
        notes: "Medical documentation submitted.",
        createdAt: "2026-09-11"
    },
    {
        id: "LR-003",
        staffName: "David Smith",
        staffNo: "STF-003",
        department: "ICT",
        leaveType: "Study Leave",
        startDate: "2026-10-05",
        endDate: "2026-10-09",
        days: 5,
        priority: "Low",
        status: "Rejected",
        reason: "Professional development training.",
        notes: "Leave period conflicts with examination support.",
        createdAt: "2026-09-08"
    }
];

function getRequests() {
    let requests = JSON.parse(localStorage.getItem(STORAGE_KEY));

    if (!requests) {
        requests = defaultRequests;
        localStorage.setItem(STORAGE_KEY, JSON.stringify(requests));
    }

    return requests;
}

function saveRequests(requests) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(requests));
}

function updateStats() {

    const requests = getRequests();

    document.getElementById("totalRequests").textContent = requests.length;

    document.getElementById("pendingRequests").textContent =
        requests.filter(r => r.status === "Pending").length;

    document.getElementById("approvedRequests").textContent =
        requests.filter(r => r.status === "Approved").length;

    document.getElementById("rejectedRequests").textContent =
        requests.filter(r => r.status === "Rejected").length;
}

function getInitials(name) {

    return name
        .split(" ")
        .map(word => word[0])
        .join("")
        .substring(0, 2)
        .toUpperCase();
}

function formatDate(date) {

    return new Date(date + "T00:00:00").toLocaleDateString(
        "en-US",
        {
            day: "2-digit",
            month: "short",
            year: "numeric"
        }
    );
}

function renderTable() {

    const requests = getRequests();

    const search = document.getElementById("searchInput")
        .value.toLowerCase();

    const status = document.getElementById("statusFilter").value;
    const type = document.getElementById("typeFilter").value;
    const department = document.getElementById("departmentFilter").value;

    const filtered = requests.filter(request => {

        const matchesSearch =
            request.staffName.toLowerCase().includes(search) ||
            request.leaveType.toLowerCase().includes(search) ||
            request.staffNo.toLowerCase().includes(search);

        const matchesStatus =
            !status || request.status === status;

        const matchesType =
            !type || request.leaveType === type;

        const matchesDepartment =
            !department || request.department === department;

        return matchesSearch &&
               matchesStatus &&
               matchesType &&
               matchesDepartment;
    });

    const table = document.getElementById("leaveTable");

    document.getElementById("resultCount").textContent =
        `${filtered.length} request${filtered.length !== 1 ? "s" : ""}`;

    if (filtered.length === 0) {

        table.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty">
                        <span class="material-symbols-outlined"
                              style="font-size:40px;">
                            event_busy
                        </span>
                        <p>No leave requests found.</p>
                    </div>
                </td>
            </tr>
        `;

        return;
    }

    table.innerHTML = filtered.map(request => {

        const statusClass = request.status.toLowerCase();
        const priorityClass = request.priority.toLowerCase();

        return `
            <tr>

                <td>
                    <div class="staff">
                        <div class="staff-avatar">
                            ${getInitials(request.staffName)}
                        </div>

                        <div class="staff-name">
                            <strong>${request.staffName}</strong>
                            <small>${request.staffNo}</small>
                        </div>
                    </div>
                </td>

                <td>
                    <strong>${request.leaveType}</strong><br>
                    <small style="color:#64748b;">
                        ${request.department}
                    </small>
                </td>

                <td>
                    ${formatDate(request.startDate)}
                    <br>
                    <small style="color:#64748b;">
                        to ${formatDate(request.endDate)}
                    </small>
                </td>

                <td>${request.days} day${request.days > 1 ? "s" : ""}</td>

                <td>
                    <span class="badge ${priorityClass}">
                        ${request.priority}
                    </span>
                </td>

                <td>
                    <span class="badge ${statusClass}">
                        ${request.status}
                    </span>
                </td>

                <td>

                    <div class="actions">

                        <button class="action-btn"
                            onclick="viewRequest('${request.id}')"
                            title="View">
                            <span class="material-symbols-outlined">
                                visibility
                            </span>
                        </button>

                        <button class="action-btn"
                            onclick="editRequest('${request.id}')"
                            title="Edit">
                            <span class="material-symbols-outlined">
                                edit
                            </span>
                        </button>

                        ${
                            request.status === "Pending"
                            ?
                            `
                            <button class="action-btn"
                                onclick="approveRequest('${request.id}')"
                                title="Approve">
                                <span class="material-symbols-outlined">
                                    check
                                </span>
                            </button>

                            <button class="action-btn"
                                onclick="rejectRequest('${request.id}')"
                                title="Reject">
                                <span class="material-symbols-outlined">
                                    close
                                </span>
                            </button>
                            `
                            : ""
                        }

                        <button class="action-btn delete"
                            onclick="deleteRequest('${request.id}')"
                            title="Delete">
                            <span class="material-symbols-outlined">
                                delete
                            </span>
                        </button>

                    </div>

                </td>

            </tr>
        `;

    }).join("");
}

function viewRequest(id) {
    window.location.href =
        `leave-request-show.html?id=${encodeURIComponent(id)}`;
}

function editRequest(id) {
    window.location.href =
        `leave-request-edit.html?id=${encodeURIComponent(id)}`;
}

function approveRequest(id) {

    if (!confirm("Approve this leave request?")) return;

    const requests = getRequests();

    const request = requests.find(r => r.id === id);

    if (request) {
        request.status = "Approved";
        saveRequests(requests);
        updateStats();
        renderTable();
    }
}

function rejectRequest(id) {

    if (!confirm("Reject this leave request?")) return;

    const requests = getRequests();

    const request = requests.find(r => r.id === id);

    if (request) {
        request.status = "Rejected";
        saveRequests(requests);
        updateStats();
        renderTable();
    }
}

function deleteRequest(id) {

    if (!confirm("Are you sure you want to delete this request?")) {
        return;
    }

    let requests = getRequests();

    requests = requests.filter(request => request.id !== id);

    saveRequests(requests);

    updateStats();
    renderTable();
}

document.getElementById("searchInput")
    .addEventListener("input", renderTable);

document.getElementById("statusFilter")
    .addEventListener("change", renderTable);

document.getElementById("typeFilter")
    .addEventListener("change", renderTable);

document.getElementById("departmentFilter")
    .addEventListener("change", renderTable);

document.getElementById("mobileMenu")
    .addEventListener("click", () => {
        document.getElementById("sidebar")
            .classList.toggle("open");
    });

updateStats();
renderTable();

</script>
@endsection