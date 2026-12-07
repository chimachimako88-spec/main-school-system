@extends('layouts/student')
@section('title', 'subject result index')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Arial, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    button,
    input,
    select {
        font: inherit;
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
        padding: 0 22px;
        border-bottom: 1px solid #273244;
        font-size: 19px;
        font-weight: 700;
    }

    .logo span {
        color: #60a5fa;
        margin-right: 9px;
    }

    .menu-title {
        color: #9ca3af;
        font-size: 11px;
        text-transform: uppercase;
        padding: 22px 22px 8px;
        letter-spacing: .7px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        margin: 3px 10px;
        border-radius: 8px;
        color: #d1d5db;
        font-size: 14px;
        transition: .2s;
    }

    .nav-link:hover,
    .nav-link.active {
        background: #2563eb;
        color: #fff;
    }

    .nav-icon {
        width: 22px;
        text-align: center;
        font-size: 16px;
    }

    /* MAIN */
    .main {
        width: 100%;
        min-height: 100vh;
    }

    /* TOPBAR */
    .topbar {
        height: 70px;
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .page-title {
        font-size: 20px;
        font-weight: 700;
    }

    .top-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .notification {
        position: relative;
        font-size: 20px;
        cursor: pointer;
    }

    .notification-badge {
        position: absolute;
        top: -7px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: 9px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .avatar {
        width: 38px;
        height: 38px;
        background: #2563eb;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .profile-text strong {
        display: block;
        font-size: 13px;
    }

    .profile-text small {
        color: #6b7280;
        font-size: 11px;
    }

    /* CONTENT */
    .content {
        padding: 28px;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 25px;
    }

    .page-header p {
        color: #6b7280;
        margin-top: 5px;
        font-size: 14px;
    }

    .btn {
        border: none;
        border-radius: 7px;
        padding: 11px 17px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    /* STATS */
    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info span {
        color: #6b7280;
        font-size: 13px;
    }

    .stat-info h2 {
        margin-top: 7px;
        font-size: 25px;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    /* CARD */
    .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header h3 {
        font-size: 16px;
    }

    .filters {
        padding: 18px 20px;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
        gap: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        background: white;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #2563eb;
    }

    /* TABLE */
    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    td {
        padding: 15px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
    }

    tbody tr:hover {
        background: #fafafa;
    }

    .student {
        font-weight: 600;
    }

    .admission {
        color: #6b7280;
        font-size: 11px;
        margin-top: 3px;
    }

    .grade {
        display: inline-flex;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 700;
    }

    .badge {
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-success {
        background: #ecfdf5;
        color: #059669;
    }

    .badge-warning {
        background: #fffbeb;
        color: #d97706;
    }

    .badge-danger {
        background: #fef2f2;
        color: #dc2626;
    }

    .actions {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 31px;
        height: 31px;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn:hover {
        background: #f3f4f6;
    }

    .empty {
        padding: 50px;
        text-align: center;
        color: #6b7280;
    }

    /* MOBILE */
    .menu-toggle {
        display: none;
        border: none;
        background: none;
        font-size: 22px;
        cursor: pointer;
    }

    @media(max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .filters {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: .3s;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main {
            margin-left: 0;
        }

        .menu-toggle {
            display: block;
        }

        .topbar {
            padding: 0 16px;
        }

        .content {
            padding: 18px;
        }

        .page-header {
            align-items: flex-start;
            gap: 15px;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .filters {
            grid-template-columns: 1fr;
        }

        .profile-text {
            display: none;
        }
    }
</style>

@section('content')

    <main class="main">


        <section class="content">

            <div class="page-header">

                <div>
                    <h1>Subject Results</h1>
                    <p>Manage student subject results and examination scores.</p>
                </div>

                <a href="subject-results-create.html" class="btn btn-primary">
                    ＋ Add Result
                </a>

            </div>

            <!-- STATISTICS -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-info">
                        <span>Total Results</span>
                        <h2 id="totalResults">0</h2>
                    </div>
                    <div class="stat-icon">▥</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <span>Published</span>
                        <h2 id="publishedResults">0</h2>
                    </div>
                    <div class="stat-icon">✓</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <span>Draft</span>
                        <h2 id="draftResults">0</h2>
                    </div>
                    <div class="stat-icon">◷</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <span>Failed</span>
                        <h2 id="failedResults">0</h2>
                    </div>
                    <div class="stat-icon">!</div>
                </div>

            </div>

            <!-- RESULTS -->
            <div class="card">

                <div class="card-header">
                    <h3>All Subject Results</h3>
                </div>

                <div class="filters">

                    <input type="text" id="search" class="form-control"
                        placeholder="Search student, admission number or subject...">

                    <select id="academicYear" class="form-control">
                        <option value="">Academic Year</option>
                        <option value="2026/2027">2026/2027</option>
                        <option value="2025/2026">2025/2026</option>
                    </select>

                    <select id="term" class="form-control">
                        <option value="">All Terms</option>
                        <option value="First Term">First Term</option>
                        <option value="Second Term">Second Term</option>
                        <option value="Third Term">Third Term</option>
                    </select>

                    <select id="classFilter" class="form-control">
                        <option value="">All Classes</option>
                        <option value="JSS 2A">JSS 2A</option>
                        <option value="JSS 2B">JSS 2B</option>
                    </select>

                    <select id="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="Published">Published</option>
                        <option value="Draft">Draft</option>
                    </select>

                </div>

                <div class="table-container">

                    <table>

                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Exam Session</th>
                                <th>CA</th>
                                <th>Exam</th>
                                <th>Total</th>
                                <th>Grade</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="resultsTable"></tbody>

                    </table>

                    <div id="emptyState" class="empty" style="display:none;">
                        No subject results found.
                    </div>

                </div>

            </div>

        </section>

    </main>

    <script>
        const STORAGE_KEY = "schoolSubjectResults";

        const sampleResults = [{
                id: "RES-001",
                studentId: "STU-001",
                studentName: "John Doe",
                admissionNo: "ADM-2026-001",
                className: "JSS 2A",
                subjectId: "SUB-001",
                subjectName: "Mathematics",
                examSessionId: "EXAM-001",
                examSession: "First Term Examination 2026/2027",
                academicYear: "2026/2027",
                term: "First Term",
                caScore: 35,
                examScore: 50,
                total: 85,
                grade: "A",
                gradePoint: 5,
                remark: "Excellent",
                status: "Published"
            },
            {
                id: "RES-002",
                studentId: "STU-002",
                studentName: "Mary Smith",
                admissionNo: "ADM-2026-002",
                className: "JSS 2A",
                subjectId: "SUB-002",
                subjectName: "English Language",
                examSessionId: "EXAM-001",
                examSession: "First Term Examination 2026/2027",
                academicYear: "2026/2027",
                term: "First Term",
                caScore: 30,
                examScore: 45,
                total: 75,
                grade: "B",
                gradePoint: 4,
                remark: "Very Good",
                status: "Published"
            },
            {
                id: "RES-003",
                studentId: "STU-003",
                studentName: "David Okoro",
                admissionNo: "ADM-2026-003",
                className: "JSS 2B",
                subjectId: "SUB-003",
                subjectName: "Basic Science",
                examSessionId: "EXAM-001",
                examSession: "First Term Examination 2026/2027",
                academicYear: "2026/2027",
                term: "First Term",
                caScore: 25,
                examScore: 38,
                total: 63,
                grade: "C",
                gradePoint: 3,
                remark: "Good",
                status: "Published"
            },
            {
                id: "RES-004",
                studentId: "STU-004",
                studentName: "Grace Ibrahim",
                admissionNo: "ADM-2026-004",
                className: "JSS 2A",
                subjectId: "SUB-001",
                subjectName: "Mathematics",
                examSessionId: "EXAM-001",
                examSession: "First Term Examination 2026/2027",
                academicYear: "2026/2027",
                term: "First Term",
                caScore: 15,
                examScore: 22,
                total: 37,
                grade: "F",
                gradePoint: 0,
                remark: "Fail",
                status: "Draft"
            }
        ];

        function getResults() {

            let results = localStorage.getItem(STORAGE_KEY);

            if (!results) {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(sampleResults));
                return sampleResults;
            }

            return JSON.parse(results);
        }

        function saveResults(results) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(results));
        }

        function escapeHTML(value) {
            return String(value)
                .replaceAll("&", "&amp;")
                .replaceAll("<", "&lt;")
                .replaceAll(">", "&gt;")
                .replaceAll('"', "&quot;")
                .replaceAll("'", "&#039;");
        }

        function renderResults() {

            const results = getResults();

            const search = document.getElementById("search").value.toLowerCase();
            const year = document.getElementById("academicYear").value;
            const term = document.getElementById("term").value;
            const className = document.getElementById("classFilter").value;
            const status = document.getElementById("status").value;

            const filtered = results.filter(result => {

                const matchesSearch =
                    result.studentName.toLowerCase().includes(search) ||
                    result.admissionNo.toLowerCase().includes(search) ||
                    result.subjectName.toLowerCase().includes(search);

                const matchesYear = !year || result.academicYear === year;

                const matchesTerm = !term || result.term === term;

                const matchesClass = !className || result.className === className;

                const matchesStatus = !status || result.status === status;

                return matchesSearch &&
                    matchesYear &&
                    matchesTerm &&
                    matchesClass &&
                    matchesStatus;
            });

            const table = document.getElementById("resultsTable");
            const empty = document.getElementById("emptyState");

            table.innerHTML = "";

            if (filtered.length === 0) {
                empty.style.display = "block";
                return;
            }

            empty.style.display = "none";

            filtered.forEach(result => {

                const statusClass =
                    result.status === "Published" ?
                    "badge-success" :
                    "badge-warning";

                table.innerHTML += `
            <tr>

                <td>
                    <div class="student">
                        ${escapeHTML(result.studentName)}
                    </div>

                    <div class="admission">
                        ${escapeHTML(result.admissionNo)}
                    </div>
                </td>

                <td>${escapeHTML(result.className)}</td>

                <td>
                    <strong>${escapeHTML(result.subjectName)}</strong>
                </td>

                <td>${escapeHTML(result.examSession)}</td>

                <td>${result.caScore}</td>

                <td>${result.examScore}</td>

                <td>
                    <strong>${result.total}</strong>/100
                </td>

                <td>
                    <span class="grade">
                        ${escapeHTML(result.grade)}
                    </span>
                </td>

                <td>
                    <span class="badge ${statusClass}">
                        ${escapeHTML(result.status)}
                    </span>
                </td>

                <td>

                    <div class="actions">

                        <a
                            href="subject-results-show.html?id=${result.id}"
                            class="action-btn"
                            title="View"
                        >
                            👁
                        </a>

                        <a
                            href="subject-results-edit.html?id=${result.id}"
                            class="action-btn"
                            title="Edit"
                        >
                            ✎
                        </a>

                        <button
                            class="action-btn"
                            onclick="deleteResult('${result.id}')"
                            title="Delete"
                        >
                            🗑
                        </button>

                    </div>

                </td>

            </tr>
        `;
            });
        }

        function updateStats() {

            const results = getResults();

            document.getElementById("totalResults").textContent =
                results.length;

            document.getElementById("publishedResults").textContent =
                results.filter(r => r.status === "Published").length;

            document.getElementById("draftResults").textContent =
                results.filter(r => r.status === "Draft").length;

            document.getElementById("failedResults").textContent =
                results.filter(r => r.grade === "F").length;
        }

        function deleteResult(id) {

            if (!confirm("Are you sure you want to delete this result?")) {
                return;
            }

            let results = getResults();

            results = results.filter(result => result.id !== id);

            saveResults(results);

            renderResults();
            updateStats();
        }

        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("open");
        }

        document.querySelectorAll(
            "#search, #academicYear, #term, #classFilter, #status"
        ).forEach(element => {
            element.addEventListener("input", renderResults);
            element.addEventListener("change", renderResults);
        });

        renderResults();
        updateStats();
    </script>

@endsection
