@extends('layouts/staff')
@section('title', 'show task')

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
            border-radius: 50%;
            object-fit: cover;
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
           width: 100%;
            padding: 1rem;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 10px 15px;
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

        /* CARD */

        .details-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .details-header {
            padding: 27px;
            background: linear-gradient(
                135deg,
                #eff6ff,
                #ffffff
            );
            border-bottom: 1px solid #e5e7eb;
        }

        .task-id {
            display: inline-block;
            padding: 5px 10px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 13px;
        }

        .details-header h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .details-header p {
            color: #6b7280;
            font-size: 13px;
        }

        .details-body {
            padding: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .info-item {
            background: #f9fafb;
            border: 1px solid #edf0f3;
            border-radius: 8px;
            padding: 17px;
        }

        .info-item.full {
            grid-column: 1 / -1;
        }

        .info-label {
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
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

        .progress-container {
            margin-top: 10px;
        }

        .progress-bar {
            height: 9px;
            width: 100%;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-top: 7px;
            color: #6b7280;
            font-size: 11px;
        }

        .description {
            line-height: 1.7;
            font-size: 13px;
            color: #4b5563;
            font-weight: 400;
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
            font-size: 22px;
            cursor: pointer;
        }

        @media(max-width: 900px) {

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .main {
                margin-left: 0;
            }

        }

        @media(max-width: 600px) {

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-item.full {
                grid-column: auto;
            }

            .main {
                padding: 90px 15px 30px;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .profile div {
                display: none;
            }

        }

    </style>
@section('content')

<main class="main">

    <div id="content">

        <div class="page-heading">

            <div>

                <h1>Task Details</h1>

                <p>
                    View complete information about this staff task.
                </p>

            </div>

            <div class="actions">

                <a href="staff-task-index.html">

                    <button class="btn btn-secondary">
                        Back
                    </button>

                </a>

                <button
                    class="btn btn-danger"
                    onclick="deleteTask()">

                    Delete

                </button>

                <button
                    class="btn btn-primary"
                    onclick="editTask()">

                    Edit Task

                </button>

            </div>

        </div>

        <div class="details-card">

            <div class="details-header">

                <div
                    class="task-id"
                    id="taskId">
                </div>

                <h2 id="title"></h2>

                <p id="descriptionPreview"></p>

            </div>

            <div class="details-body">

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Assigned Staff
                        </div>

                        <div
                            class="info-value"
                            id="staff">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Department
                        </div>

                        <div
                            class="info-value"
                            id="department">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Priority
                        </div>

                        <div
                            class="info-value"
                            id="priority">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Start Date
                        </div>

                        <div
                            class="info-value"
                            id="startDate">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Due Date
                        </div>

                        <div
                            class="info-value"
                            id="dueDate">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Status
                        </div>

                        <div
                            class="info-value"
                            id="status">
                        </div>

                    </div>

                    <div class="info-item full">

                        <div class="info-label">
                            Task Progress
                        </div>

                        <div class="progress-container">

                            <div class="progress-bar">

                                <div
                                    class="progress-fill"
                                    id="progressFill">
                                </div>

                            </div>

                            <div class="progress-label">

                                <span>
                                    Completion
                                </span>

                                <strong id="progressText">
                                    0%
                                </strong>

                            </div>

                        </div>

                    </div>

                    <div class="info-item full">

                        <div class="info-label">
                            Task Description
                        </div>

                        <div
                            class="description"
                            id="description">
                        </div>

                    </div>

                    <div class="info-item full">

                        <div class="info-label">
                            Additional Notes
                        </div>

                        <div
                            class="description"
                            id="notes">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div
        id="notFound"
        class="not-found"
        style="display:none;">

        <h2>
            Task Not Found
        </h2>

        <p style="margin:10px 0 20px;color:#6b7280;">

            The task you requested does not exist.

        </p>

        <a href="staff-task-index.html">

            <button class="btn btn-primary">
                Back to Tasks
            </button>

        </a>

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

    document.getElementById("content")
        .style.display = "none";

    document.getElementById("notFound")
        .style.display = "block";

} else {

    document.getElementById("taskId")
        .textContent = task.id;

    document.getElementById("title")
        .textContent = task.title;

    document.getElementById(
        "descriptionPreview"
    ).textContent =
        task.description ||
        "No description provided.";

    document.getElementById("staff")
        .textContent = task.staff;

    document.getElementById("department")
        .textContent = task.department;

    document.getElementById("startDate")
        .textContent =
        formatDate(task.startDate);

    document.getElementById("dueDate")
        .textContent =
        formatDate(task.dueDate);

    document.getElementById("description")
        .textContent =
        task.description ||
        "No description provided.";

    document.getElementById("notes")
        .textContent =
        task.notes ||
        "No additional notes.";

    /* PRIORITY */

    const priority =
        document.getElementById("priority");

    priority.textContent =
        task.priority;

    priority.className =
        "badge priority-" +
        task.priority.toLowerCase();

    /* STATUS */

    const status =
        document.getElementById("status");

    status.textContent =
        task.status;

    if (task.status === "Pending") {

        status.className =
            "badge status-pending";

    } else if (task.status === "In Progress") {

        status.className =
            "badge status-progress";

    } else if (task.status === "Completed") {

        status.className =
            "badge status-completed";

    } else {

        status.className =
            "badge status-overdue";

    }

    /* PROGRESS */

    document.getElementById(
        "progressFill"
    ).style.width =
        task.progress + "%";

    document.getElementById(
        "progressText"
    ).textContent =
        task.progress + "%";

}

function formatDate(date) {

    if (!date) return "-";

    return new Date(date + "T00:00:00")
        .toLocaleDateString("en-US", {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });

}

function editTask() {

    window.location.href =
        `staff-task-edit.html?id=${encodeURIComponent(taskId)}`;

}

function deleteTask() {

    if (
        !confirm(
            `Are you sure you want to delete "${task.title}"?`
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

@endsection