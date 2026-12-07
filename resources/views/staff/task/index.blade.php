@extends('layouts/staff')
@section('title', 'staff task')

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
            color: white;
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
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
        }

        .menu-title {
            padding: 22px 20px 8px;
            color: #8b95a7;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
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
            color: white;
        }

        .icon {
            width: 20px;
            text-align: center;
        }

        /* HEADER */

        .header {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 70px;
            background: white;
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
            padding: 11px 14px;
            border: 1px solid #dfe3e8;
            border-radius: 7px;
            outline: none;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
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
            font-size: 11px;
            color: #6b7280;
        }

        /* MAIN */

        .main {
           width: 100%;
           padding: 1rem;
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
            font-size: 14px;
            color: #6b7280;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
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
            background: white;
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
            background: white;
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
            background: white;
            font-size: 13px;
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
            color: #6b7280;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th,
        td {
            padding: 14px 18px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .task-title {
            font-weight: 600;
            color: #111827;
            margin-bottom: 4px;
        }

        .task-id {
            color: #6b7280;
            font-size: 11px;
        }

        .staff-name {
            font-weight: 600;
        }

        .department {
            color: #6b7280;
            font-size: 11px;
            margin-top: 3px;
        }

        /* BADGES */

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .priority-low {
            background: #dcfce7;
            color: #166534;
        }

        .priority-medium {
            background: #fef3c7;
            color: #92400e;
        }

        .priority-high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .priority-urgent {
            background: #7f1d1d;
            color: white;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-progress {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-overdue {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* PROGRESS */

        .progress-wrapper {
            width: 110px;
        }

        .progress-bar {
            height: 6px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .progress-text {
            font-size: 10px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* ACTIONS */

        .actions {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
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
            padding: 50px;
            text-align: center;
            color: #6b7280;
        }

        .mobile-menu {
            display: none;
            font-size: 22px;
            cursor: pointer;
        }

        /* RESPONSIVE */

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
                flex-direction: column;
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

            <h1>Staff Tasks</h1>

            <p>
                Manage tasks assigned to school staff.
            </p>

        </div>

        <a href="staff-task-create.html">

            <button class="btn btn-primary">
                + Create Task
            </button>

        </a>

    </div>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">

            <p>Total Tasks</p>

            <h2 id="totalTasks">0</h2>

        </div>

        <div class="stat-card">

            <p>Pending</p>

            <h2 id="pendingTasks">0</h2>

        </div>

        <div class="stat-card">

            <p>In Progress</p>

            <h2 id="progressTasks">0</h2>

        </div>

        <div class="stat-card">

            <p>Completed</p>

            <h2 id="completedTasks">0</h2>

        </div>

    </div>

    <!-- FILTER -->

    <div class="filter-card">

        <div class="filters">

            <input
                type="text"
                id="searchInput"
                placeholder="Search task or staff..."
            >

            <select id="statusFilter">

                <option value="">
                    All Status
                </option>

                <option value="Pending">
                    Pending
                </option>

                <option value="In Progress">
                    In Progress
                </option>

                <option value="Completed">
                    Completed
                </option>

                <option value="Overdue">
                    Overdue
                </option>

            </select>

            <select id="priorityFilter">

                <option value="">
                    All Priority
                </option>

                <option value="Low">
                    Low
                </option>

                <option value="Medium">
                    Medium
                </option>

                <option value="High">
                    High
                </option>

                <option value="Urgent">
                    Urgent
                </option>

            </select>

            <select id="departmentFilter">

                <option value="">
                    All Departments
                </option>

                <option value="Administration">
                    Administration
                </option>

                <option value="Academic">
                    Academic
                </option>

                <option value="Finance">
                    Finance
                </option>

                <option value="Human Resources">
                    Human Resources
                </option>

                <option value="ICT">
                    ICT
                </option>

                <option value="Maintenance">
                    Maintenance
                </option>

            </select>

            <button
                class="btn btn-primary"
                onclick="clearFilters()">

                Clear

            </button>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-card">

        <div class="table-header">

            <h3>Task List</h3>

            <span id="resultCount">
                0 tasks
            </span>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>Task</th>
                        <th>Assigned Staff</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody id="taskTable"></tbody>

            </table>

        </div>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolStaffTasks";

const defaultTasks = [

    {
        id: "TASK-001",
        title: "Prepare Attendance Report",
        staff: "Chimako Chima",
        staffId: "STF-001",
        department: "Administration",
        priority: "High",
        startDate: "2026-09-10",
        dueDate: "2026-09-16",
        status: "In Progress",
        progress: 60,
        description:
            "Prepare and submit the monthly staff attendance report.",
        notes:
            "Collect attendance information from all departments."
    },

    {
        id: "TASK-002",
        title: "Prepare Examination Materials",
        staff: "John Okafor",
        staffId: "STF-002",
        department: "Academic",
        priority: "Urgent",
        startDate: "2026-09-12",
        dueDate: "2026-09-18",
        status: "Pending",
        progress: 0,
        description:
            "Prepare examination papers and materials for the upcoming examinations.",
        notes:
            "All materials should be ready before Friday."
    },

    {
        id: "TASK-003",
        title: "Update Student Records",
        staff: "Amara Williams",
        staffId: "STF-003",
        department: "Administration",
        priority: "Medium",
        startDate: "2026-09-08",
        dueDate: "2026-09-14",
        status: "Completed",
        progress: 100,
        description:
            "Review and update student information in the school records.",
        notes:
            "Check student contact information."
    },

    {
        id: "TASK-004",
        title: "Repair ICT Laboratory",
        staff: "David James",
        staffId: "STF-004",
        department: "ICT",
        priority: "High",
        startDate: "2026-09-13",
        dueDate: "2026-09-20",
        status: "In Progress",
        progress: 40,
        description:
            "Inspect computers and repair faulty equipment in the ICT laboratory.",
        notes:
            "Replace damaged network cables."
    },

    {
        id: "TASK-005",
        title: "Prepare Financial Report",
        staff: "Grace Mensah",
        staffId: "STF-005",
        department: "Finance",
        priority: "Low",
        startDate: "2026-09-01",
        dueDate: "2026-09-12",
        status: "Completed",
        progress: 100,
        description:
            "Prepare the monthly financial report.",
        notes:
            "Submit final copy to the administrator."
    }

];

function getTasks() {

    const data =
        localStorage.getItem(STORAGE_KEY);

    if (!data) {

        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(defaultTasks)
        );

        return defaultTasks;
    }

    return JSON.parse(data);
}

function saveTasks(tasks) {

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(tasks)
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

function priorityBadge(priority) {

    const classMap = {

        Low: "priority-low",
        Medium: "priority-medium",
        High: "priority-high",
        Urgent: "priority-urgent"

    };

    return `
        <span class="badge ${classMap[priority]}">
            ${priority}
        </span>
    `;

}

function statusBadge(status) {

    const classMap = {

        Pending: "status-pending",
        "In Progress": "status-progress",
        Completed: "status-completed",
        Overdue: "status-overdue"

    };

    return `
        <span class="badge ${classMap[status] || "status-pending"}">
            ${status}
        </span>
    `;

}

function renderTasks() {

    const tasks = getTasks();

    const search =
        document.getElementById("searchInput")
        .value
        .toLowerCase();

    const status =
        document.getElementById("statusFilter").value;

    const priority =
        document.getElementById("priorityFilter").value;

    const department =
        document.getElementById("departmentFilter").value;

    const filtered =
        tasks.filter(task => {

            const matchesSearch =
                task.title.toLowerCase().includes(search) ||
                task.staff.toLowerCase().includes(search) ||
                task.id.toLowerCase().includes(search);

            const matchesStatus =
                !status ||
                task.status === status;

            const matchesPriority =
                !priority ||
                task.priority === priority;

            const matchesDepartment =
                !department ||
                task.department === department;

            return (
                matchesSearch &&
                matchesStatus &&
                matchesPriority &&
                matchesDepartment
            );

        });

    const table =
        document.getElementById("taskTable");

    document.getElementById("resultCount")
        .textContent =
        `${filtered.length} task${filtered.length !== 1 ? "s" : ""}`;

    if (!filtered.length) {

        table.innerHTML = `
            <tr>
                <td colspan="7" class="empty">
                    No tasks found.
                </td>
            </tr>
        `;

        return;
    }

    table.innerHTML =
        filtered.map(task => `

            <tr>

                <td>

                    <div class="task-title">
                        ${task.title}
                    </div>

                    <div class="task-id">
                        ${task.id}
                    </div>

                </td>

                <td>

                    <div class="staff-name">
                        ${task.staff}
                    </div>

                    <div class="department">
                        ${task.department}
                    </div>

                </td>

                <td>
                    ${priorityBadge(task.priority)}
                </td>

                <td>
                    ${formatDate(task.dueDate)}
                </td>

                <td>
                    ${statusBadge(task.status)}
                </td>

                <td>

                    <div class="progress-wrapper">

                        <div class="progress-bar">

                            <div
                                class="progress-fill"
                                style="width:${task.progress}%">
                            </div>

                        </div>

                        <div class="progress-text">
                            ${task.progress}% completed
                        </div>

                    </div>

                </td>

                <td>

                    <div class="actions">

                        <button
                            class="action-btn view"
                            onclick="viewTask('${task.id}')">
                            👁
                        </button>

                        <button
                            class="action-btn edit"
                            onclick="editTask('${task.id}')">
                            ✎
                        </button>

                        <button
                            class="action-btn delete"
                            onclick="deleteTask('${task.id}')">
                            🗑
                        </button>

                    </div>

                </td>

            </tr>

        `).join("");

}

function updateStats() {

    const tasks = getTasks();

    document.getElementById("totalTasks")
        .textContent = tasks.length;

    document.getElementById("pendingTasks")
        .textContent =
        tasks.filter(
            task => task.status === "Pending"
        ).length;

    document.getElementById("progressTasks")
        .textContent =
        tasks.filter(
            task => task.status === "In Progress"
        ).length;

    document.getElementById("completedTasks")
        .textContent =
        tasks.filter(
            task => task.status === "Completed"
        ).length;

}

function viewTask(id) {

    window.location.href =
        `staff-task-show.html?id=${encodeURIComponent(id)}`;

}

function editTask(id) {

    window.location.href =
        `staff-task-edit.html?id=${encodeURIComponent(id)}`;

}

function deleteTask(id) {

    const tasks = getTasks();

    const task =
        tasks.find(item => item.id === id);

    if (!task) return;

    if (
        !confirm(
            `Are you sure you want to delete "${task.title}"?`
        )
    ) {
        return;
    }

    const updated =
        tasks.filter(
            item => item.id !== id
        );

    saveTasks(updated);

    renderTasks();
    updateStats();

}

function clearFilters() {

    document.getElementById("searchInput").value = "";
    document.getElementById("statusFilter").value = "";
    document.getElementById("priorityFilter").value = "";
    document.getElementById("departmentFilter").value = "";

    renderTasks();

}

function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("show");

}

document
    .getElementById("searchInput")
    .addEventListener(
        "input",
        renderTasks
    );

document
    .getElementById("globalSearch")
    .addEventListener(
        "input",
        function () {

            document.getElementById("searchInput")
                .value = this.value;

            renderTasks();

        }
    );

document
    .getElementById("statusFilter")
    .addEventListener(
        "change",
        renderTasks
    );

document
    .getElementById("priorityFilter")
    .addEventListener(
        "change",
        renderTasks
    );

document
    .getElementById("departmentFilter")
    .addEventListener(
        "change",
        renderTasks
    );

renderTasks();
updateStats();

</script>

@endsection