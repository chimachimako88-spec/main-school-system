<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Schedule - BANG HS</title>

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
            font-size: 11px;
            color: #8b95a7;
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
            font-size: 14px;
            color: #6b7280;
        }

        .form-card {
            max-width: 1000px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .schedule-id {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 16px;
            padding-bottom: 12px;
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

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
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
            margin-bottom: 20px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 7px;
            font-size: 13px;
        }

        .not-found {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 50px;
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

    <div class="menu-title">Student</div>

    <nav class="menu">
        <a href="#">⌂ Dashboard</a>
    </nav>

    <div class="menu-title">Main</div>

    <nav class="menu">
        <a href="#">📚 Subjects</a>
        <a href="#">🏫 Classes</a>
        <a href="#">📝 Assignment</a>
        <a href="#">📊 Subject Result</a>
        <a href="#">✓ Student Attendance</a>
        <a href="#" class="active">🗓 Schedule</a>
        <a href="#">📅 Timetable</a>
        <a href="#">📢 Announcement</a>
        <a href="#">🎓 Academic Year</a>
        <a href="#">📖 Exams</a>
    </nav>

    <div class="menu-title">Finance</div>

    <nav class="menu">
        <a href="#">🧾 Invoice</a>
        <a href="#">💳 Transaction History</a>
    </nav>

    <div class="menu-title">System</div>

    <nav class="menu">
        <a href="#">🔔 Notifications</a>
        <a href="#">⚙ Settings</a>
    </nav>

    <div class="menu-title">Account</div>

    <nav class="menu">
        <a href="#">👤 My Profile</a>
        <a href="#">↪ Log out</a>
    </nav>

</aside>

<header class="header">

    <div class="mobile-menu" onclick="toggleSidebar()">☰</div>

    <div class="header-title">
        Edit Schedule
    </div>

    <div class="header-right">
        <span>💬</span>
        <span>🔔</span>

        <div class="profile">
            <img src="image/traknobang.jpg">

            <div>
                <strong>Chimako Chima</strong>
                <span>Student</span>
            </div>
        </div>
    </div>

</header>

<main class="main">

    <div class="page-heading">

        <h1>Edit Schedule</h1>

        <p>
            Update the selected school schedule.
        </p>

    </div>

    <div id="notFound" class="not-found" style="display:none;">

        <h2>Schedule Not Found</h2>

        <p style="margin:10px 0 20px;color:#6b7280;">
            The schedule you are trying to edit does not exist.
        </p>

        <a href="schedule-index.html">
            <button class="btn btn-primary">
                Back to Schedules
            </button>
        </a>

    </div>

    <div id="formContainer">

        <div id="successMessage" class="success">
            Schedule updated successfully.
        </div>

        <div class="form-card">

            <div class="schedule-id" id="scheduleId"></div>

            <form id="editForm">

                <h3 class="section-title">
                    Schedule Information
                </h3>

                <div class="form-grid">

                    <div class="form-group full">

                        <label>Schedule Title</label>

                        <input type="text" id="title">

                    </div>

                    <div class="form-group">

                        <label>Schedule Type</label>

                        <select id="type">

                            <option>Examination</option>
                            <option>Event</option>
                            <option>Meeting</option>
                            <option>Sports</option>
                            <option>Assignment</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Class</label>

                        <select id="className">

                            <option>All Classes</option>
                            <option>JSS 1</option>
                            <option>JSS 2</option>
                            <option>JSS 3</option>
                            <option>SS 1</option>
                            <option>SS 2</option>
                            <option>SS 3</option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Date</label>

                        <input type="date" id="date">

                    </div>

                    <div class="form-group">

                        <label>Start Time</label>

                        <input type="time" id="startTime">

                    </div>

                    <div class="form-group">

                        <label>End Time</label>

                        <input type="time" id="endTime">

                    </div>

                    <div class="form-group">

                        <label>Location</label>

                        <input type="text" id="location">

                    </div>

                    <div class="form-group">

                        <label>Organizer</label>

                        <input type="text" id="organizer">

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select id="status">

                            <option>Active</option>
                            <option>Pending</option>
                            <option>Completed</option>

                        </select>

                    </div>

                    <div class="form-group full">

                        <label>Description</label>

                        <textarea id="description"></textarea>

                    </div>

                </div>

                <div class="actions">

                    <button
                        type="button"
                        class="btn btn-danger"
                        onclick="deleteSchedule()">
                        Delete
                    </button>

                    <a href="schedule-index.html">

                        <button
                            type="button"
                            class="btn btn-secondary">
                            Cancel
                        </button>

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        Update Schedule
                    </button>

                </div>

            </form>

        </div>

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
    schedules.find(item => item.id === scheduleId);

if (!schedule) {

    document.getElementById("formContainer")
        .style.display = "none";

    document.getElementById("notFound")
        .style.display = "block";

} else {

    document.getElementById("scheduleId")
        .textContent = schedule.id;

    document.getElementById("title").value =
        schedule.title;

    document.getElementById("type").value =
        schedule.type;

    document.getElementById("className").value =
        schedule.className;

    document.getElementById("date").value =
        schedule.date;

    document.getElementById("startTime").value =
        schedule.startTime;

    document.getElementById("endTime").value =
        schedule.endTime;

    document.getElementById("location").value =
        schedule.location;

    document.getElementById("organizer").value =
        schedule.organizer;

    document.getElementById("status").value =
        schedule.status;

    document.getElementById("description").value =
        schedule.description;

}

document
    .getElementById("editForm")
    .addEventListener("submit", function(e) {

        e.preventDefault();

        const updatedSchedule = {

            id: schedule.id,

            title:
                document.getElementById("title").value.trim(),

            type:
                document.getElementById("type").value,

            className:
                document.getElementById("className").value,

            date:
                document.getElementById("date").value,

            startTime:
                document.getElementById("startTime").value,

            endTime:
                document.getElementById("endTime").value,

            location:
                document.getElementById("location").value.trim(),

            organizer:
                document.getElementById("organizer").value.trim(),

            status:
                document.getElementById("status").value,

            description:
                document.getElementById("description").value.trim()

        };

        const index =
            schedules.findIndex(
                item => item.id === scheduleId
            );

        schedules[index] = updatedSchedule;

        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(schedules)
        );

        document.getElementById("successMessage")
            .style.display = "block";

        setTimeout(() => {

            window.location.href =
                `schedule-show.html?id=${encodeURIComponent(scheduleId)}`;

        }, 700);

    });

function deleteSchedule() {

    if (
        !confirm(
            "Are you sure you want to delete this schedule?"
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

</body>
</html>