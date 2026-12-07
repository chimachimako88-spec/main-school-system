@extends('layouts/staff')
@section('title', 'request leave')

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
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    background: #111827;
    color: white;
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
  width: 100%;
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
    position: relative;
    width: 280px;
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
    border: 0;
    width: 38px;
    height: 38px;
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

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2563eb;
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

.error {
    color: #dc2626;
    font-size: 11px;
    margin-top: 5px;
    display: none;
}

@media(max-width:768px) {

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main {
        margin-left: 0;
    }

    .mobile-menu {
        display: block;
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

@section('content')

<div class="main">


<main class="content">

    <div class="page-header">
        <h1>Create Leave Request</h1>
        <p>Submit a new staff leave application.</p>
    </div>

    <div class="form-card">

        <h3 class="section-title">Leave Information</h3>

        <form id="leaveForm">

            <div class="form-grid">

                <div class="form-group">
                    <label>Staff Member *</label>

                    <select id="staffName" required>
                        <option value="">Select staff</option>
                        <option value="John Doe">John Doe</option>
                        <option value="Mary Johnson">Mary Johnson</option>
                        <option value="David Smith">David Smith</option>
                        <option value="Sarah Williams">Sarah Williams</option>
                        <option value="Michael Brown">Michael Brown</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Staff Number *</label>

                    <input type="text"
                           id="staffNo"
                           placeholder="e.g. STF-004"
                           required>
                </div>

                <div class="form-group">
                    <label>Department *</label>

                    <select id="department" required>
                        <option value="">Select department</option>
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
                        <option value="">Select leave type</option>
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
                        <option selected>Medium</option>
                        <option>High</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Number of Days</label>

                    <input type="number"
                           id="days"
                           readonly
                           placeholder="Automatically calculated">
                </div>

                <div class="form-group full">
                    <label>Reason for Leave *</label>

                    <textarea id="reason"
                              placeholder="Enter the reason for requesting leave..."
                              required></textarea>
                </div>

                <div class="form-group full">
                    <label>Additional Notes</label>

                    <textarea id="notes"
                              placeholder="Enter any additional information..."></textarea>
                </div>

            </div>

            <div class="form-actions">

                <a href="leave-requests-index.html"
                   class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    Submit Request
                </button>

            </div>

        </form>

    </div>

</main>

</div>

<script>

const STORAGE_KEY = "schoolLeaveRequests";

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

function calculateDays() {

    const start = document.getElementById("startDate").value;
    const end = document.getElementById("endDate").value;

    if (!start || !end) {
        document.getElementById("days").value = "";
        return;
    }

    const startDate = new Date(start);
    const endDate = new Date(end);

    if (endDate < startDate) {
        document.getElementById("days").value = "";
        return;
    }

    const difference =
        endDate.getTime() - startDate.getTime();

    const days =
        Math.floor(difference / (1000 * 60 * 60 * 24)) + 1;

    document.getElementById("days").value = days;
}

document.getElementById("startDate")
    .addEventListener("change", calculateDays);

document.getElementById("endDate")
    .addEventListener("change", calculateDays);

document.getElementById("staffName")
    .addEventListener("change", function() {

        const staffNumbers = {
            "John Doe": "STF-001",
            "Mary Johnson": "STF-002",
            "David Smith": "STF-003",
            "Sarah Williams": "STF-004",
            "Michael Brown": "STF-005"
        };

        document.getElementById("staffNo").value =
            staffNumbers[this.value] || "";
    });

document.getElementById("leaveForm")
    .addEventListener("submit", function(e) {

        e.preventDefault();

        const start =
            document.getElementById("startDate").value;

        const end =
            document.getElementById("endDate").value;

        if (new Date(end) < new Date(start)) {
            alert("End date cannot be before start date.");
            return;
        }

        const requests = getRequests();

        const request = {

            id: "LR-" +
                String(Date.now()).slice(-6),

            staffName:
                document.getElementById("staffName").value,

            staffNo:
                document.getElementById("staffNo").value,

            department:
                document.getElementById("department").value,

            leaveType:
                document.getElementById("leaveType").value,

            startDate: start,

            endDate: end,

            days:
                Number(document.getElementById("days").value),

            priority:
                document.getElementById("priority").value,

            status: "Pending",

            reason:
                document.getElementById("reason").value,

            notes:
                document.getElementById("notes").value,

            createdAt:
                new Date().toISOString().split("T")[0]
        };

        requests.push(request);

        saveRequests(requests);

        alert("Leave request submitted successfully.");

        window.location.href =
            `leave-request-show.html?id=${request.id}`;
    });

document.getElementById("mobileMenu")
    .addEventListener("click", () => {

        document.getElementById("sidebar")
            .classList.toggle("open");

    });

</script>
@endsection