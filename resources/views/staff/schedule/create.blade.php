<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Schedule - BANG HS</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            background: #2563eb;
            border-radius: 9px;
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
            justify-content: space-between;
            align-items: center;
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
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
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

        .form-group.full {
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
            border: 1px solid #d9dee5;
            border-radius: 7px;
            padding: 12px;
            outline: none;
            font-size: 13px;
            background: white;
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
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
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
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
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

            .form-group.full {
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
        Create Schedule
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

        <h1>Create Schedule</h1>

        <p>
            Add a new school activity or planned event.
        </p>

    </div>

    <div id="successMessage" class="success">
        Schedule created successfully.
    </div>

    <div class="form-card">

        <form id="scheduleForm">

            <h3 class="section-title">
                Schedule Information
            </h3>

            <div class="form-grid">

                <div class="form-group full">

                    <label>
                        Schedule Title <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        placeholder="e.g. Mathematics Examination"
                    >

                    <small class="error-message" id="titleError"></small>

                </div>

                <div class="form-group">

                    <label>
                        Schedule Type <span>*</span>
                    </label>

                    <select id="type">

                        <option value="">
                            Select schedule type
                        </option>

                        <option value="Examination">
                            Examination
                        </option>

                        <option value="Event">
                            Event
                        </option>

                        <option value="Meeting">
                            Meeting
                        </option>

                        <option value="Sports">
                            Sports
                        </option>

                        <option value="Assignment">
                            Assignment
                        </option>

                    </select>

                    <small class="error-message" id="typeError"></small>

                </div>

                <div class="form-group">

                    <label>
                        Class
                    </label>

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

                    <label>
                        Date <span>*</span>
                    </label>

                    <input type="date" id="date">

                    <small class="error-message" id="dateError"></small>

                </div>

                <div class="form-group">

                    <label>
                        Start Time <span>*</span>
                    </label>

                    <input type="time" id="startTime">

                    <small class="error-message" id="startTimeError"></small>

                </div>

                <div class="form-group">

                    <label>
                        End Time <span>*</span>
                    </label>

                    <input type="time" id="endTime">

                    <small class="error-message" id="endTimeError"></small>

                </div>

                <div class="form-group">

                    <label>
                        Location
                    </label>

                    <input
                        type="text"
                        id="location"
                        placeholder="e.g. School Auditorium"
                    >

                </div>

                <div class="form-group">

                    <label>
                        Organizer
                    </label>

                    <input
                        type="text"
                        id="organizer"
                        placeholder="e.g. Academic Department"
                    >

                </div>

                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select id="status">

                        <option value="Active">
                            Active
                        </option>

                        <option value="Pending">
                            Pending
                        </option>

                        <option value="Completed">
                            Completed
                        </option>

                    </select>

                </div>

                <div class="form-group full">

                    <label>
                        Description
                    </label>

                    <textarea
                        id="description"
                        placeholder="Enter details about this schedule..."
                    ></textarea>

                </div>

            </div>

            <div class="form-actions">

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
                    Create Schedule
                </button>

            </div>

        </form>

    </div>

</main>

<script>

const STORAGE_KEY = "schoolSchedules";

function getSchedules() {

    return JSON.parse(
        localStorage.getItem(STORAGE_KEY) || "[]"
    );

}

function saveSchedules(schedules) {

    localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify(schedules)
    );

}

function generateId() {

    const schedules = getSchedules();

    let number = schedules.length + 1;

    let id = `SCH-${String(number).padStart(3, "0")}`;

    while (
        schedules.some(schedule => schedule.id === id)
    ) {

        number++;

        id =
            `SCH-${String(number).padStart(3, "0")}`;
    }

    return id;
}

function clearErrors() {

    document
        .querySelectorAll(".error-message")
        .forEach(error => {
            error.textContent = "";
        });

    document
        .querySelectorAll("input, select")
        .forEach(input => {
            input.classList.remove("error");
        });

}

document
    .getElementById("scheduleForm")
    .addEventListener("submit", function(e) {

        e.preventDefault();

        clearErrors();

        let valid = true;

        const title =
            document.getElementById("title").value.trim();

        const type =
            document.getElementById("type").value;

        const date =
            document.getElementById("date").value;

        const startTime =
            document.getElementById("startTime").value;

        const endTime =
            document.getElementById("endTime").value;

        if (!title) {

            document.getElementById("titleError")
                .textContent =
                "Schedule title is required.";

            document.getElementById("title")
                .classList.add("error");

            valid = false;
        }

        if (!type) {

            document.getElementById("typeError")
                .textContent =
                "Please select a schedule type.";

            document.getElementById("type")
                .classList.add("error");

            valid = false;
        }

        if (!date) {

            document.getElementById("dateError")
                .textContent =
                "Date is required.";

            document.getElementById("date")
                .classList.add("error");

            valid = false;
        }

        if (!startTime) {

            document.getElementById("startTimeError")
                .textContent =
                "Start time is required.";

            document.getElementById("startTime")
                .classList.add("error");

            valid = false;
        }

        if (!endTime) {

            document.getElementById("endTimeError")
                .textContent =
                "End time is required.";

            document.getElementById("endTime")
                .classList.add("error");

            valid = false;
        }

        if (
            startTime &&
            endTime &&
            startTime >= endTime
        ) {

            document.getElementById("endTimeError")
                .textContent =
                "End time must be after start time.";

            document.getElementById("endTime")
                .classList.add("error");

            valid = false;
        }

        if (!valid) return;

        const schedules = getSchedules();

        const newSchedule = {

            id: generateId(),

            title: title,

            type: type,

            date: date,

            startTime: startTime,

            endTime: endTime,

            location:
                document.getElementById("location").value.trim(),

            className:
                document.getElementById("className").value,

            organizer:
                document.getElementById("organizer").value.trim(),

            description:
                document.getElementById("description").value.trim(),

            status:
                document.getElementById("status").value

        };

        schedules.push(newSchedule);

        saveSchedules(schedules);

        document.getElementById("successMessage")
            .style.display = "block";

        setTimeout(() => {

            window.location.href =
                `schedule-show.html?id=${encodeURIComponent(newSchedule.id)}`;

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