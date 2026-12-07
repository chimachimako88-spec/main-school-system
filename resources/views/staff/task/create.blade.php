<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Staff Task - BANG HS</title>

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
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        .header {
            position: fixed;
            left: 250px;
            right: 0;
            top: 0;
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 900;
        }

        .header-title {
            font-size: 15px;
            font-weight: 600;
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
            object-fit: cover;
            border-radius: 50%;
        }

        .profile strong {
            display: block;
            font-size: 13px;
        }

        .profile span {
            font-size: 11px;
            color: #6b7280;
        }

        .main {
            margin-left: 250px;
            padding: 98px 30px 40px;
        }

        .page-heading {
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

        .form-card {
            max-width: 1000px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .section-title {
            font-size: 16px;
            padding-bottom: 13px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        label span {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9dee5;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .error {
            border-color: #dc2626 !important;
        }

        .error-message {
            color: #dc2626;
            font-size: 11px;
        }

        .success {
            display: none;
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .mobile-menu {
            display: none;
            font-size: 22px;
            cursor: pointer;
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

            .main {
                margin-left: 0;
            }

        }

        @media(max-width: 600px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .main {
                padding: 90px 15px;
            }

            .profile div {
                display: none;
            }

        }

    </style>

</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="logo">
        <div class="logo-icon">B</div>
        <div class="logo-text">BANG HS</div>
    </div>

    <div class="menu-title">Staff</div>

    <nav class="menu">
        <a href="#">⌂ Dashboard</a>
    </nav>

    <div class="menu-title">Main</div>

    <nav class="menu">

        <a href="#">👤 My Profile</a>

        <a href="#" class="active">✓ Tasks</a>

        <a href="#">📅 Schedule</a>

        <a href="#">📋 Attendance</a>

        <a href="#">📢 Announcements</a>

        <a href="#">🔔 Notifications</a>

    </nav>

    <div class="menu-title">System</div>

    <nav class="menu">
        <a href="#">⚙ Settings</a>
    </nav>

    <div class="menu-title">Account</div>

    <nav class="menu">
        <a href="#">↪ Log out</a>
    </nav>

</aside>

<header class="header">

    <div
        class="mobile-menu"
        onclick="toggleSidebar()">
        ☰
    </div>

    <div class="header-title">
        Create Staff Task
    </div>

    <div class="header-right">

        <span>💬</span>
        <span>🔔</span>

        <div class="profile">

            <img src="image/traknobang.jpg">

            <div>

                <strong>Administrator</strong>

                <span>Staff Management</span>

            </div>

        </div>

    </div>

</header>

<main class="main">

    <div class="page-heading">

        <h1>Create Staff Task</h1>

        <p>
            Assign a new task to a member of staff.
        </p>

    </div>

    <div
        class="success"
        id="successMessage">

        Task created successfully.

    </div>

    <div class="form-card">

        <form id="taskForm">

            <h3 class="section-title">
                Task Information
            </h3>

            <div class="form-grid">

                <div class="form-group full">

                    <label>
                        Task Title <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        placeholder="e.g. Prepare Attendance Report">

                    <small
                        class="error-message"
                        id="titleError">
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Assign Staff <span>*</span>
                    </label>

                    <select id="staff">

                        <option value="">
                            Select Staff
                        </option>

                        <option value="Chimako Chima">
                            Chimako Chima
                        </option>

                        <option value="John Okafor">
                            John Okafor
                        </option>

                        <option value="Amara Williams">
                            Amara Williams
                        </option>

                        <option value="David James">
                            David James
                        </option>

                        <option value="Grace Mensah">
                            Grace Mensah
                        </option>

                    </select>

                    <small
                        class="error-message"
                        id="staffError">
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Department <span>*</span>
                    </label>

                    <select id="department">

                        <option value="">
                            Select Department
                        </option>

                        <option>
                            Administration
                        </option>

                        <option>
                            Academic
                        </option>

                        <option>
                            Finance
                        </option>

                        <option>
                            Human Resources
                        </option>

                        <option>
                            ICT
                        </option>

                        <option>
                            Maintenance
                        </option>

                    </select>

                    <small
                        class="error-message"
                        id="departmentError">
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Priority
                    </label>

                    <select id="priority">

                        <option>Low</option>
                        <option selected>Medium</option>
                        <option>High</option>
                        <option>Urgent</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select id="status">

                        <option>Pending</option>
                        <option>In Progress</option>
                        <option>Completed</option>
                        <option>Overdue</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>
                        Start Date <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="startDate">

                    <small
                        class="error-message"
                        id="startDateError">
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Due Date <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="dueDate">

                    <small
                        class="error-message"
                        id="dueDateError">
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Progress
                    </label>

                    <input
                        type="number"
                        id="progress"
                        min="0"
                        max="100"
                        value="0">

                </div>

                <div class="form-group full">

                    <label>
                        Task Description
                    </label>

                    <textarea
                        id="description"
                        placeholder="Describe what the staff member needs to complete..."></textarea>

                </div>

                <div class="form-group full">

                    <label>
                        Additional Notes
                    </label>

                    <textarea
                        id="notes"
                        placeholder="Enter additional instructions or notes..."></textarea>

                </div>

            </div>

            <div class="form-actions">

                <a href="staff-task-index.html">

                    <button
                        type="button"
                        class="btn btn-secondary">
                        Cancel
                    </button>

                </a>

                <button
                    type="submit"
                    class="btn btn-primary">
                    Create Task
                </button>

            </div>

        </form>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolStaffTasks";

function getTasks() {

    return JSON.parse(
        localStorage.getItem(STORAGE_KEY) || "[]"
    );

}

function saveTasks(tasks) {

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(tasks)
    );

}

function generateId() {

    const tasks = getTasks();

    let number = tasks.length + 1;

    let id =
        `TASK-${String(number).padStart(3, "0")}`;

    while (
        tasks.some(task => task.id === id)
    ) {

        number++;

        id =
            `TASK-${String(number).padStart(3, "0")}`;

    }

    return id;

}

function clearErrors() {

    document
        .querySelectorAll(".error-message")
        .forEach(item => {
            item.textContent = "";
        });

    document
        .querySelectorAll("input, select")
        .forEach(item => {
            item.classList.remove("error");
        });

}

document
    .getElementById("taskForm")
    .addEventListener("submit", function(e) {

        e.preventDefault();

        clearErrors();

        let valid = true;

        const title =
            document.getElementById("title").value.trim();

        const staff =
            document.getElementById("staff").value;

        const department =
            document.getElementById("department").value;

        const startDate =
            document.getElementById("startDate").value;

        const dueDate =
            document.getElementById("dueDate").value;

        if (!title) {

            document.getElementById("titleError")
                .textContent =
                "Task title is required.";

            valid = false;

        }

        if (!staff) {

            document.getElementById("staffError")
                .textContent =
                "Please select a staff member.";

            valid = false;

        }

        if (!department) {

            document.getElementById("departmentError")
                .textContent =
                "Please select a department.";

            valid = false;

        }

        if (!startDate) {

            document.getElementById("startDateError")
                .textContent =
                "Start date is required.";

            valid = false;

        }

        if (!dueDate) {

            document.getElementById("dueDateError")
                .textContent =
                "Due date is required.";

            valid = false;

        }

        if (
            startDate &&
            dueDate &&
            dueDate < startDate
        ) {

            document.getElementById("dueDateError")
                .textContent =
                "Due date cannot be before start date.";

            valid = false;

        }

        if (!valid) return;

        const tasks = getTasks();

        const newTask = {

            id: generateId(),

            title: title,

            staff: staff,

            staffId: "",

            department: department,

            priority:
                document.getElementById("priority").value,

            startDate: startDate,

            dueDate: dueDate,

            status:
                document.getElementById("status").value,

            progress:
                Number(
                    document.getElementById("progress").value
                ),

            description:
                document.getElementById("description")
                    .value.trim(),

            notes:
                document.getElementById("notes")
                    .value.trim()

        };

        tasks.push(newTask);

        saveTasks(tasks);

        document.getElementById("successMessage")
            .style.display = "block";

        setTimeout(() => {

            window.location.href =
                `staff-task-show.html?id=${encodeURIComponent(newTask.id)}`;

        }, 700);

    });

function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("show");

}

</script>

</body>
</html>