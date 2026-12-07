@extends('layouts/staff')
@section('title', 'show schedule')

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
            font-weight: 700;
        }

        .menu-title {
            padding: 22px 20px 8px;
            color: #8b95a7;
            font-size: 11px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 10px 15px;
            border-radius: 7px;
            border: none;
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

        .details-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .details-header {
            padding: 25px;
            background: linear-gradient(
                135deg,
                #eff6ff,
                #ffffff
            );
            border-bottom: 1px solid #e5e7eb;
        }

        .schedule-id {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 12px;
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
            gap: 20px;
        }

        .info-item {
            padding: 17px;
            background: #f9fafb;
            border: 1px solid #edf0f3;
            border-radius: 8px;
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

        .type {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .completed {
            background: #e2e8f0;
            color: #475569;
        }

        .description-box {
            line-height: 1.7;
            color: #4b5563;
            font-size: 13px;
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
            cursor: pointer;
            font-size: 22px;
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

                <h1>Schedule Details</h1>

                <p>
                    View complete information about this schedule.
                </p>

            </div>

            <div class="actions">

                <a href="schedule-index.html">

                    <button class="btn btn-secondary">
                        Back
                    </button>

                </a>

                <button
                    class="btn btn-danger"
                    onclick="deleteSchedule()">
                    Delete
                </button>

                <button
                    class="btn btn-primary"
                    onclick="editSchedule()">
                    Edit Schedule
                </button>

            </div>

        </div>

        <div class="details-card">

            <div class="details-header">

                <div
                    class="schedule-id"
                    id="scheduleId">
                </div>

                <h2 id="title"></h2>

                <p id="descriptionPreview"></p>

            </div>

            <div class="details-body">

                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Schedule Type
                        </div>

                        <div class="info-value">
                            <span
                                class="badge type"
                                id="type">
                            </span>
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Status
                        </div>

                        <div class="info-value">
                            <span
                                class="badge"
                                id="status">
                            </span>
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Class
                        </div>

                        <div
                            class="info-value"
                            id="className">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Date
                        </div>

                        <div
                            class="info-value"
                            id="date">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Start Time
                        </div>

                        <div
                            class="info-value"
                            id="startTime">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            End Time
                        </div>

                        <div
                            class="info-value"
                            id="endTime">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Location
                        </div>

                        <div
                            class="info-value"
                            id="location">
                        </div>

                    </div>

                    <div class="info-item">

                        <div class="info-label">
                            Organizer
                        </div>

                        <div
                            class="info-value"
                            id="organizer">
                        </div>

                    </div>

                    <div class="info-item full">

                        <div class="info-label">
                            Description
                        </div>

                        <div
                            class="description-box"
                            id="description">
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

        <h2>Schedule Not Found</h2>

        <p style="margin:10px 0 20px;color:#6b7280;">
            The schedule you requested does not exist.
        </p>

        <a href="schedule-index.html">

            <button class="btn btn-primary">
                Back to Schedules
            </button>

        </a>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolSchedules";

const params =
    new URLSearchParams(window.location.search);

const scheduleId =
    params.get("id");

let schedules =
    JSON.parse(
        localStorage.getItem(STORAGE_KEY) || "[]"
    );

const schedule =
    schedules.find(
        item => item.id === scheduleId
    );

if (!schedule) {

    document.getElementById("content")
        .style.display = "none";

    document.getElementById("notFound")
        .style.display = "block";

} else {

    document.getElementById("scheduleId")
        .textContent = schedule.id;

    document.getElementById("title")
        .textContent = schedule.title;

    document.getElementById("descriptionPreview")
        .textContent =
        schedule.description ||
        "No description provided.";

    document.getElementById("type")
        .textContent = schedule.type;

    document.getElementById("className")
        .textContent = schedule.className;

    document.getElementById("date")
        .textContent = formatDate(schedule.date);

    document.getElementById("startTime")
        .textContent = formatTime(schedule.startTime);

    document.getElementById("endTime")
        .textContent = formatTime(schedule.endTime);

    document.getElementById("location")
        .textContent =
        schedule.location || "Not specified";

    document.getElementById("organizer")
        .textContent =
        schedule.organizer || "Not specified";

    document.getElementById("description")
        .textContent =
        schedule.description || "No description provided.";

    const statusElement =
        document.getElementById("status");

    statusElement.textContent =
        schedule.status;

    if (schedule.status === "Active") {

        statusElement.classList.add("active");

    } else if (schedule.status === "Pending") {

        statusElement.classList.add("pending");

    } else {

        statusElement.classList.add("completed");

    }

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

function formatTime(time) {

    if (!time) return "-";

    const [hour, minute] =
        time.split(":");

    const date = new Date();

    date.setHours(hour);
    date.setMinutes(minute);

    return date.toLocaleTimeString("en-US", {
        hour: "numeric",
        minute: "2-digit"
    });

}

function editSchedule() {

    window.location.href =
        `schedule-edit.html?id=${encodeURIComponent(scheduleId)}`;

}

function deleteSchedule() {

    if (
        !confirm(
            `Delete "${schedule.title}"?`
        )
    ) {
        return;
    }

    schedules =
        schedules.filter(
            item => item.id !== scheduleId
        );

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(schedules)
    );

    window.location.href =
        "schedule-index.html";

}

function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("show");

}

</script>

@endsection