<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Staff Task - BANG HS</title>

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

        .menu a:hover,
        .menu a.active {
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
            font-weight: 600;
            font-size: 15px;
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
            color: #6b7280;
            font-size: 11px;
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

        .task-id {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 16px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 13px;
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
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d9dee5;
            border-radius: 7px;
            padding: 12px;
            outline: none;
            font-size: 13px;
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

        .actions {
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

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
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

        .not-found {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 60px;
            text-align: center;
        }

        .mobile-menu {
            display: none;
            cursor: pointer;
            font-size: 22px;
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
                padding: 90px 15px 30px;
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

        <a href="#">
            ⌂ Dashboard
        </a>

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
        Edit Staff Task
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

        <h1>Edit Staff Task</h1>

        <p>
            Update the assigned staff task.
        </p>

    </div>

    <div
        class="not-found"
        id="notFound"
        style="display:none;">

        <h2>Task Not Found</h2>

        <p style="margin:10px 0 20px;color:#6b7280;">
            The task you are trying to edit does not exist.
        </p>

        <a href="staff-task-index.html">

            <button class="btn btn-primary">
                Back to Tasks
            </button>

        </a>

    </div>

    <div id="formContainer">

        <div
            class="success"
            id="successMessage">

            Task updated successfully.

        </div>

        <div class="form-card">

            <div
                class="task-id"
                id="taskId">
            </div>

            <form id="editForm">

                <h3 class="section-title">
                    Task Information
                </h3>

                <div class="form-grid">

                    <div class="form-group full">

                        <label>
                            Task Title
                        </label>

                        <input
                            type="text"
                            id="title">

                    </div>

                    <div class="form-group">

                        <label>
                            Assigned Staff
                        </label>

                        <select id="staff">

                            <option>
                                Chimako Chima
                            </option>

                            <option>
                                John Okafor
                            </option>

                            <option>
                                Amara Williams
                            </option>

                            <option>
                                David James
                            </option>

                            <option>
                                Grace Mensah
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            Department
                        </label>

                        <select id="department">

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

                    </div>

                    <div class="form-group">

                        <label>
                            Priority
                        </label>

                        <select id="priority">

                            <option>Low</option>
                            <option>Medium</option>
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
                            Start Date
                        </label>

                        <input
                            type="date"
                            id="startDate">

                    </div>

                    <div class="form-group">

                        <label>
                            Due Date
                        </label>

                        <input
                            type="date"
                            id="dueDate">

                    </div>

                    <div class="form-group">

                        <label>
                            Progress (%)
                        </label>

                        <input
                            type="number"
                            id="progress"
                            min="0"
                            max="100">

                    </div>

                    <div class="form-group full">

                        <label>
                            Description
                        </label>

                        <textarea
                            id="description"></textarea>

                    </div>

                    <div class="form-group full">

                        <label>
                            Additional Notes
                        </label>

                        <textarea
                            id="notes"></textarea>

                    </div>

                </div>

                <div class="actions">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="deleteTask()">

                        Delete

                    </button>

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

                        Update Task

                    </button>

                </div>

            </form>

        </div>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolStaffTasks";

const params =
    new URLSearchParams(
        window.location.search
    );

const taskId =
    params.get("id");

let tasks =
    JSON.parse(
        localStorage.getItem(STORAGE_KEY) || "[]"
    );

const task =
    tasks.find(
        item => item.id === taskId
    );

if (!task) {

    document.getElementById("formContainer")
        .style.display = "none";

    document.getElementById("notFound")
        .style.display = "block";

} else {

    document.getElementById("taskId")
        .textContent = task.id;

    document.getElementById("title")
        .value = task.title;

    document.getElementById("staff")
        .value = task.staff;

    document.getElementById("department")
        .value = task.department;

    document.getElementById("priority")
        .value = task.priority;

    document.getElementById("status")
        .value = task.status;

    document.getElementById("startDate")
        .value = task.startDate;

    document.getElementById("dueDate")
        .value = task.dueDate;

    document.getElementById("progress")
        .value = task.progress;

    document.getElementById("description")
        .value = task.description;

    document.getElementById("notes")
        .value = task.notes;

}

document
    .getElementById("editForm")
    .addEventListener(
        "submit",
        function(e) {

            e.preventDefault();

            const updatedTask = {

                id: task.id,

                title:
                    document
                        .getElementById("title")
                        .value
                        .trim(),

                staff:
                    document
                        .getElementById("staff")
                        .value,

                staffId:
                    task.staffId,

                department:
                    document
                        .getElementById("department")
                        .value,

                priority:
                    document
                        .getElementById("priority")
                        .value,

                startDate:
                    document
                        .getElementById("startDate")
                        .value,

                dueDate:
                    document
                        .getElementById("dueDate")
                        .value,

                status:
                    document
                        .getElementById("status")
                        .value,

                progress:
                    Number(
                        document
                            .getElementById("progress")
                            .value
                    ),

                description:
                    document
                        .getElementById("description")
                        .value
                        .trim(),

                notes:
                    document
                        .getElementById("notes")
                        .value
                        .trim()

            };

            const index =
                tasks.findIndex(
                    item => item.id === taskId
                );

            tasks[index] = updatedTask;

            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(tasks)
            );

            document.getElementById(
                "successMessage"
            ).style.display = "block";

            setTimeout(() => {

                window.location.href =
                    `staff-task-show.html?id=${encodeURIComponent(taskId)}`;

            }, 700);

        }
    );

function deleteTask() {

    if (
        !confirm(
            `Delete "${task.title}"?`
        )
    ) {
        return;
    }

    tasks =
        tasks.filter(
            item => item.id !== taskId
        );

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(tasks)
    );

    window.location.href =
        "staff-task-index.html";

}

function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("show");

}

</script>

</body>
</html>