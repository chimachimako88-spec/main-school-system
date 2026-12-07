<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Leave Request | BANG HS</title>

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

.sidebar {
    position: fixed;
    width: 250px;
    height: 100vh;
    background: #111827;
    color: white;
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
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px 20px;
    color: #cbd5e1;
    font-size: 14px;
}

.nav-link:hover,
.nav-link.active {
    background: #1e293b;
    color: white;
}

.nav-link.active {
    border-right: 3px solid #2563eb;
}

.main {
    margin-left: 250px;
}

.topbar {
    height: 75px;
    background: white;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
}

.mobile-menu {
    display: none;
}

.top-search {
    width: 280px;
    position: relative;
}

.top-search input {
    width: 100%;
    padding: 10px 15px 10px 40px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}

.top-search span {
    position: absolute;
    left: 12px;
    top: 8px;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.icon-button {
    width: 38px;
    height: 38px;
    border: 0;
    background: #f1f5f9;
    border-radius: 8px;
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
}

.profile-info strong {
    display: block;
    font-size: 13px;
}

.profile-info small {
    color: #64748b;
    font-size: 11px;
}

.content {
    padding: 28px;
    max-width: 1100px;
}

.page-header {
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

.form-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 25px;
}

.section-title {
    font-size: 16px;
    padding-bottom: 15px;
    margin-bottom: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 7px;
    color: #475569;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #dbe1e8;
    border-radius: 7px;
    outline: none;
    font-size: 13px;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.btn {
    padding: 11px 18px;
    border-radius: 7px;
    border: 0;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-secondary {
    background: #f1f5f9;
    color: #334155;
}

.not-found {
    background: white;
    padding: 50px;
    text-align: center;
    border-radius: 10px;
}

@media(max-width:768px) {

    .sidebar {
        transform: translateX(-100%);
        z-index: 1000;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main {
        margin-left: 0;
    }

    .mobile-menu {
        display: inline-block;
        margin-right: 12px;
        cursor: pointer;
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

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }
}
</style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="logo">
        <div class="logo-icon">B</div>
        <h2>BANG HS</h2>
    </div>

    <div class="sidebar-title">Main</div>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">dashboard</span>
        Dashboard
    </a>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">groups</span>
        Staff
    </a>

    <a href="leave-requests-index.html" class="nav-link active">
        <span class="material-symbols-outlined">event_available</span>
        Leave Requests
    </a>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">task</span>
        Tasks
    </a>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">schedule</span>
        Schedule
    </a>

    <div class="sidebar-title">System</div>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">notifications</span>
        Notifications
    </a>

    <a href="#" class="nav-link">
        <span class="material-symbols-outlined">settings</span>
        Settings
    </a>

</aside>

<div class="main">

<header class="topbar">

    <div>
        <span class="material-symbols-outlined mobile-menu" id="mobileMenu">
            menu
        </span>

        <div class="top-search">
            <span class="material-symbols-outlined">search</span>
            <input type="text" placeholder="Search...">
        </div>
    </div>

    <div class="topbar-right">

        <button class="icon-button">
            <span class="material-symbols-outlined">chat</span>
        </button>

        <button class="icon-button">
            <span class="material-symbols-outlined">notifications</span>
        </button>

        <div class="profile">
            <img src="image/traknobang.jpg"
                 onerror="this.style.display='none'">

            <div class="profile-info">
                <strong>Admin User</strong>
                <small>Administrator</small>
            </div>
        </div>

    </div>

</header>

<main class="content" id="content"></main>

</div>

<script>

const STORAGE_KEY = "schoolLeaveRequests";

const params = new URLSearchParams(window.location.search);

const id = params.get("id");

function getRequests() {

    return JSON.parse(
        localStorage.getItem(STORAGE_KEY)
    ) || [];
}

function saveRequests(requests) {

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(requests)
    );
}

const requests = getRequests();

const request = requests.find(item => item.id === id);

const content = document.getElementById("content");

if (!request) {

    content.innerHTML = `
        <div class="not-found">
            <h2>Leave Request Not Found</h2>
            <p style="color:#64748b;margin:10px 0 20px;">
                The requested leave application does not exist.
            </p>

            <a href="leave-requests-index.html"
               class="btn btn-primary">
                Back to Leave Requests
            </a>
        </div>
    `;

} else {

    content.innerHTML = `

        <div class="page-header">
            <h1>Edit Leave Request</h1>
            <p>Update leave request ${request.id}.</p>
        </div>

        <div class="form-card">

            <h3 class="section-title">
                Leave Information
            </h3>

            <form id="editForm">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Staff Member *</label>

                        <select id="staffName" required>
                            <option>John Doe</option>
                            <option>Mary Johnson</option>
                            <option>David Smith</option>
                            <option>Sarah Williams</option>
                            <option>Michael Brown</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Staff Number *</label>

                        <input type="text"
                               id="staffNo"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Department *</label>

                        <select id="department" required>
                            <option>Teaching</option>
                            <option>Administration</option>
                            <option>Finance</option>
                            <option>ICT</option>
                            <option>Support</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Leave Type *</label>

                        <select id="leaveType" required>
                            <option>Annual Leave</option>
                            <option>Sick Leave</option>
                            <option>Maternity Leave</option>
                            <option>Paternity Leave</option>
                            <option>Emergency Leave</option>
                            <option>Study Leave</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Start Date *</label>

                        <input type="date"
                               id="startDate"
                               required>
                    </div>

                    <div class="form-group">
                        <label>End Date *</label>

                        <input type="date"
                               id="endDate"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Priority</label>

                        <select id="priority">
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>

                        <select id="status">
                            <option>Pending</option>
                            <option>Approved</option>
                            <option>Rejected</option>
                            <option>Cancelled</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Reason *</label>

                        <textarea id="reason"
                                  required></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Additional Notes</label>

                        <textarea id="notes"></textarea>
                    </div>

                </div>

                <div class="form-actions">

                    <a href="leave-requests-index.html"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Update Request
                    </button>

                </div>

            </form>

        </div>
    `;

    document.getElementById("staffName").value =
        request.staffName;

    document.getElementById("staffNo").value =
        request.staffNo;

    document.getElementById("department").value =
        request.department;

    document.getElementById("leaveType").value =
        request.leaveType;

    document.getElementById("startDate").value =
        request.startDate;

    document.getElementById("endDate").value =
        request.endDate;

    document.getElementById("priority").value =
        request.priority;

    document.getElementById("status").value =
        request.status;

    document.getElementById("reason").value =
        request.reason;

    document.getElementById("notes").value =
        request.notes || "";

    document.getElementById("editForm")
        .addEventListener("submit", function(e) {

            e.preventDefault();

            request.staffName =
                document.getElementById("staffName").value;

            request.staffNo =
                document.getElementById("staffNo").value;

            request.department =
                document.getElementById("department").value;

            request.leaveType =
                document.getElementById("leaveType").value;

            request.startDate =
                document.getElementById("startDate").value;

            request.endDate =
                document.getElementById("endDate").value;

            request.priority =
                document.getElementById("priority").value;

            request.status =
                document.getElementById("status").value;

            request.reason =
                document.getElementById("reason").value;

            request.notes =
                document.getElementById("notes").value;

            const start =
                new Date(request.startDate);

            const end =
                new Date(request.endDate);

            if (end < start) {

                alert(
                    "End date cannot be before start date."
                );

                return;
            }

            request.days =
                Math.floor(
                    (end - start) /
                    (1000 * 60 * 60 * 24)
                ) + 1;

            saveRequests(requests);

            alert(
                "Leave request updated successfully."
            );

            window.location.href =
                `leave-request-show.html?id=${request.id}`;
        });
}

document.getElementById("mobileMenu")
    .addEventListener("click", () => {

        document.getElementById("sidebar")
            .classList.toggle("open");

    });

</script>

</body>
</html>