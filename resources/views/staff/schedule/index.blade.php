@extends('layouts/staff')
@section('title', 'schedule index')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: #fff;
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            height: 70px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            border-bottom: 1px solid #273244;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: #2563eb;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
        }

        .menu-title {
            color: #8b95a7;
            font-size: 11px;
            font-weight: 700;
            padding: 22px 20px 8px;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 3px 12px;
            padding: 11px 12px;
            border-radius: 7px;
            color: #cbd5e1;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
            color: #fff;
        }

        .icon {
            width: 20px;
            text-align: center;
        }

        /* HEADER */
        .header {
            position: fixed;
            left: 250px;
            right: 0;
            top: 0;
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 900;
        }

        .search-box {
            width: 350px;
        }

        .search-box input {
            width: 100%;
            padding: 11px 15px;
            border: 1px solid #dfe3e8;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .header-icon {
            font-size: 20px;
            cursor: pointer;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
        }

        .profile-info span {
            color: #6b7280;
            font-size: 11px;
        }

        /* CONTENT */
        .main {
           width: 100%;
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
            padding: 11px 17px;
            border-radius: 7px;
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
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            font-size: 25px;
        }

        /* FILTER */
        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
            gap: 12px;
        }

        .filters input,
        .filters select {
            padding: 11px 12px;
            border: 1px solid #dfe3e8;
            border-radius: 7px;
            outline: none;
            background: #fff;
        }

        /* TABLE */
        .table-card {
            background: #fff;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }

        td {
            color: #374151;
        }

        .schedule-title {
            font-weight: 600;
            color: #111827;
        }

        .schedule-type {
            color: #6b7280;
            font-size: 12px;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-exam {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-event {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-meeting {
            background: #ede9fe;
            color: #6d28d9;
        }

        .badge-sports {
            background: #dcfce7;
            color: #166534;
        }

        .badge-assignment {
            background: #fce7f3;
            color: #be185d;
        }

        .status-active {
            color: #15803d;
            background: #dcfce7;
        }

        .status-pending {
            color: #92400e;
            background: #fef3c7;
        }

        .status-completed {
            color: #475569;
            background: #e2e8f0;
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
            font-size: 13px;
        }

        .view {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 50px;
            color: #6b7280;
        }

        /* MOBILE */
        .mobile-menu {
            display: none;
            cursor: pointer;
            font-size: 22px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .header {
                left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .search-box {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .page-heading {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }

        @media(max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 90px 15px 30px;
            }

            .profile-info {
                display: none;
            }
        }
    </style>
@section('content')


<!-- MAIN -->
<main class="main">

    <div class="page-heading">

        <div>
            <h1>School Schedules</h1>
            <p>Manage and view all planned school activities.</p>
        </div>

        <a href="schedule-create.html">
            <button class="btn btn-primary">+ Create Schedule</button>
        </a>

    </div>

    <!-- STATS -->
    <div class="stats">

        <div class="stat-card">
            <p>Total Schedules</p>
            <h2 id="totalSchedules">0</h2>
        </div>

        <div class="stat-card">
            <p>Upcoming</p>
            <h2 id="upcomingSchedules">0</h2>
        </div>

        <div class="stat-card">
            <p>Examinations</p>
            <h2 id="examSchedules">0</h2>
        </div>

        <div class="stat-card">
            <p>Events</p>
            <h2 id="eventSchedules">0</h2>
        </div>

    </div>

    <!-- FILTER -->
    <div class="filter-card">

        <div class="filters">

            <input
                type="text"
                id="searchInput"
                placeholder="Search title, location or description..."
            >

            <select id="typeFilter">
                <option value="">All Types</option>
                <option value="Examination">Examination</option>
                <option value="Event">Event</option>
                <option value="Meeting">Meeting</option>
                <option value="Sports">Sports</option>
                <option value="Assignment">Assignment</option>
            </select>

            <select id="statusFilter">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select>

            <input type="date" id="dateFilter">

            <button class="btn btn-primary" onclick="clearFilters()">
                Clear
            </button>

        </div>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="table-header">
            <h3>Schedule List</h3>
            <span id="resultCount">0 schedules</span>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Schedule</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="scheduleTable"></tbody>

            </table>

        </div>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolSchedules";

const defaultSchedules = [
    {
        id: "SCH-001",
        title: "Mathematics Examination",
        type: "Examination",
        date: "2026-09-15",
        startTime: "09:00",
        endTime: "11:00",
        location: "Examination Hall A",
        className: "JSS 3",
        organizer: "Academic Department",
        description: "First term Mathematics examination.",
        status: "Active"
    },
    {
        id: "SCH-002",
        title: "Parents Teachers Meeting",
        type: "Meeting",
        date: "2026-09-18",
        startTime: "10:00",
        endTime: "13:00",
        location: "School Auditorium",
        className: "All Classes",
        organizer: "School Administration",
        description: "Meeting between parents, teachers and school management.",
        status: "Pending"
    },
    {
        id: "SCH-003",
        title: "Inter-House Sports",
        type: "Sports",
        date: "2026-09-22",
        startTime: "08:00",
        endTime: "16:00",
        location: "School Sports Field",
        className: "All Classes",
        organizer: "Sports Department",
        description: "Annual inter-house sporting competition.",
        status: "Pending"
    },
    {
        id: "SCH-004",
        title: "School Cultural Day",
        type: "Event",
        date: "2026-09-28",
        startTime: "09:00",
        endTime: "15:00",
        location: "School Auditorium",
        className: "All Classes",
        organizer: "Events Committee",
        description: "Annual school cultural celebration.",
        status: "Pending"
    },
    {
        id: "SCH-005",
        title: "Science Assignment Deadline",
        type: "Assignment",
        date: "2026-09-30",
        startTime: "08:00",
        endTime: "16:00",
        location: "Online / Classroom",
        className: "JSS 2",
        organizer: "Science Department",
        description: "Final submission date for Science assignment.",
        status: "Active"
    }
];

function getSchedules() {

    let schedules = localStorage.getItem(STORAGE_KEY);

    if (!schedules) {
        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(defaultSchedules)
        );

        return defaultSchedules;
    }

    return JSON.parse(schedules);
}

function saveSchedules(schedules) {
    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(schedules)
    );
}

function formatDate(date) {

    if (!date) return "-";

    return new Date(date + "T00:00:00")
        .toLocaleDateString("en-US", {
            day: "2-digit",
            month: "short",
            year: "numeric"
        });
}

function formatTime(time) {

    if (!time) return "-";

    const [hour, minute] = time.split(":");

    const date = new Date();

    date.setHours(hour);
    date.setMinutes(minute);

    return date.toLocaleTimeString("en-US", {
        hour: "numeric",
        minute: "2-digit"
    });
}

function typeBadge(type) {

    const classes = {
        Examination: "badge-exam",
        Event: "badge-event",
        Meeting: "badge-meeting",
        Sports: "badge-sports",
        Assignment: "badge-assignment"
    };

    return `<span class="badge ${classes[type] || "badge-event"}">
                ${type}
            </span>`;
}

function statusBadge(status) {

    let className = "status-pending";

    if (status === "Active") {
        className = "status-active";
    }

    if (status === "Completed") {
        className = "status-completed";
    }

    return `<span class="badge ${className}">
                ${status}
            </span>`;
}

function renderSchedules() {

    const schedules = getSchedules();

    const search =
        document.getElementById("searchInput")
        .value
        .toLowerCase();

    const type =
        document.getElementById("typeFilter").value;

    const status =
        document.getElementById("statusFilter").value;

    const date =
        document.getElementById("dateFilter").value;

    const filtered = schedules.filter(schedule => {

        const matchesSearch =
            schedule.title.toLowerCase().includes(search) ||
            schedule.location.toLowerCase().includes(search) ||
            schedule.description.toLowerCase().includes(search);

        const matchesType =
            !type || schedule.type === type;

        const matchesStatus =
            !status || schedule.status === status;

        const matchesDate =
            !date || schedule.date === date;

        return (
            matchesSearch &&
            matchesType &&
            matchesStatus &&
            matchesDate
        );

    });

    const table = document.getElementById("scheduleTable");

    document.getElementById("resultCount").textContent =
        `${filtered.length} schedule${filtered.length !== 1 ? "s" : ""}`;

    if (filtered.length === 0) {

        table.innerHTML = `
            <tr>
                <td colspan="7" class="empty">
                    No schedules found.
                </td>
            </tr>
        `;

        return;
    }

    table.innerHTML = filtered.map(schedule => `

        <tr>

            <td>
                <div class="schedule-title">
                    ${schedule.title}
                </div>

                <div class="schedule-type">
                    ${schedule.id} • ${schedule.className}
                </div>
            </td>

            <td>
                ${typeBadge(schedule.type)}
            </td>

            <td>
                ${formatDate(schedule.date)}
            </td>

            <td>
                ${formatTime(schedule.startTime)}
                -
                ${formatTime(schedule.endTime)}
            </td>

            <td>
                ${schedule.location}
            </td>

            <td>
                ${statusBadge(schedule.status)}
            </td>

            <td>

                <div class="actions">

                    <button
                        class="action-btn view"
                        onclick="viewSchedule('${schedule.id}')">
                        👁
                    </button>

                    <button
                        class="action-btn edit"
                        onclick="editSchedule('${schedule.id}')">
                        ✎
                    </button>

                    <button
                        class="action-btn delete"
                        onclick="deleteSchedule('${schedule.id}')">
                        🗑
                    </button>

                </div>

            </td>

        </tr>

    `).join("");
}

function updateStats() {

    const schedules = getSchedules();

    document.getElementById("totalSchedules").textContent =
        schedules.length;

    const today = new Date()
        .toISOString()
        .split("T")[0];

    const upcoming = schedules.filter(
        schedule => schedule.date >= today &&
                    schedule.status !== "Completed"
    );

    document.getElementById("upcomingSchedules").textContent =
        upcoming.length;

    document.getElementById("examSchedules").textContent =
        schedules.filter(
            schedule => schedule.type === "Examination"
        ).length;

    document.getElementById("eventSchedules").textContent =
        schedules.filter(
            schedule => schedule.type === "Event"
        ).length;
}

function viewSchedule(id) {

    window.location.href =
        `schedule-show.html?id=${encodeURIComponent(id)}`;
}

function editSchedule(id) {

    window.location.href =
        `schedule-edit.html?id=${encodeURIComponent(id)}`;
}

function deleteSchedule(id) {

    const schedules = getSchedules();

    const schedule = schedules.find(
        item => item.id === id
    );

    if (!schedule) return;

    if (
        confirm(
            `Are you sure you want to delete "${schedule.title}"?`
        )
    ) {

        const updated = schedules.filter(
            item => item.id !== id
        );

        saveSchedules(updated);

        renderSchedules();
        updateStats();
    }
}

function clearFilters() {

    document.getElementById("searchInput").value = "";
    document.getElementById("typeFilter").value = "";
    document.getElementById("statusFilter").value = "";
    document.getElementById("dateFilter").value = "";

    renderSchedules();
}

function toggleSidebar() {
    document
        .getElementById("sidebar")
        .classList.toggle("show");
}

document
    .getElementById("searchInput")
    .addEventListener("input", renderSchedules);

document
    .getElementById("globalSearch")
    .addEventListener("input", function () {

        document.getElementById("searchInput").value =
            this.value;

        renderSchedules();
    });

document
    .getElementById("typeFilter")
    .addEventListener("change", renderSchedules);

document
    .getElementById("statusFilter")
    .addEventListener("change", renderSchedules);

document
    .getElementById("dateFilter")
    .addEventListener("change", renderSchedules);

renderSchedules();
updateStats();

</script>

@endsection