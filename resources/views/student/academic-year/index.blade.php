@extends('layouts/student')
@section('title', 'show year')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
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
            padding: 20px 14px;
            overflow-y: auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 25px;
            border-bottom: 1px solid #293241;
            margin-bottom: 18px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .logo h2 {
            font-size: 18px;
        }

        .logo small {
            display: block;
            color: #9ca3af;
            font-size: 11px;
            margin-top: 3px;
        }

        .menu-title {
            color: #6b7280;
            font-size: 11px;
            font-weight: bold;
            padding: 14px 10px 7px;
            letter-spacing: .7px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 11px 12px;
            margin-bottom: 3px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a span {
            width: 28px;
            font-size: 17px;
        }

        /* MAIN */
        .main {
          width: 100%;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h3 {
            font-size: 17px;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .admin-info small {
            color: #6b7280;
            display: block;
            font-size: 11px;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .btn {
            border: none;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            display: inline-block;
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
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            font-size: 25px;
        }

        /* FILTER */
        .filter-card {
            background: white;
            padding: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 1fr 200px 160px;
            gap: 12px;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: white;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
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
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 15px 20px;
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

        tr:hover td {
            background: #fafafa;
        }

        .badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .active {
            background: #dcfce7;
            color: #15803d;
        }

        .inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .current {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action {
            padding: 7px 10px;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .view {
            background: #eff6ff;
            color: #2563eb;
        }

        .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .logo h2,
            .sidebar .logo small,
            .sidebar a:not(.active)::after,
            .menu-title {
                display: none;
            }

            .sidebar a {
                justify-content: center;
            }

            .sidebar a span {
                width: auto;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 18px;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

@section('content')

<main class="main">

   

    <section class="content">

        <div class="page-header">
            <div>
                <h1>Academic Years</h1>
                <p>Manage your school's academic years and active sessions.</p>
            </div>

            <a href="academic-years-create.html" class="btn btn-primary">
                + Add Academic Year
            </a>
        </div>


        <div class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Total Academic Years</p>
                        <h2 id="totalYears">0</h2>
                    </div>
                    <div class="stat-icon">📅</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Active Years</p>
                        <h2 id="activeYears">0</h2>
                    </div>
                    <div class="stat-icon">✓</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Current Year</p>
                        <h2 id="currentYear">—</h2>
                    </div>
                    <div class="stat-icon">★</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Inactive Years</p>
                        <h2 id="inactiveYears">0</h2>
                    </div>
                    <div class="stat-icon">○</div>
                </div>
            </div>

        </div>


        <div class="filter-card">

            <div class="filters">

                <input
                    type="text"
                    id="search"
                    placeholder="Search academic year..."
                >

                <select id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>

                <select id="currentFilter">
                    <option value="">All Years</option>
                    <option value="Current">Current</option>
                    <option value="Previous">Previous</option>
                </select>

            </div>

        </div>


        <div class="table-card">

            <div class="table-header">
                <h3>Academic Year List</h3>
                <span id="resultCount">0 records</span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Academic Year</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="academicYearTable"></tbody>

                </table>

            </div>

        </div>

    </section>

</main>


<script>

const STORAGE_KEY = "schoolAcademicYears";

function getYears() {
    return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
}

function saveYears(years) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(years));
}


/* SAMPLE DATA */
function initializeData() {

    if (!localStorage.getItem(STORAGE_KEY)) {

        const sampleYears = [

            {
                id: "AY-001",
                name: "2024/2025",
                startDate: "2024-09-09",
                endDate: "2025-07-31",
                status: "Inactive",
                current: false,
                description: "2024/2025 academic session.",
                createdAt: "2024-08-01"
            },

            {
                id: "AY-002",
                name: "2025/2026",
                startDate: "2025-09-08",
                endDate: "2026-07-31",
                status: "Inactive",
                current: false,
                description: "2025/2026 academic session.",
                createdAt: "2025-08-01"
            },

            {
                id: "AY-003",
                name: "2026/2027",
                startDate: "2026-09-07",
                endDate: "2027-07-30",
                status: "Active",
                current: true,
                description: "Current academic session.",
                createdAt: "2026-08-01"
            }

        ];

        saveYears(sampleYears);
    }
}


function formatDate(date) {

    if (!date) return "—";

    return new Date(date).toLocaleDateString("en-GB", {
        day: "2-digit",
        month: "short",
        year: "numeric"
    });
}


function renderYears() {

    const years = getYears();

    const search =
        document.getElementById("search").value
        .toLowerCase();

    const status =
        document.getElementById("statusFilter").value;

    const current =
        document.getElementById("currentFilter").value;


    const filtered = years.filter(year => {

        const matchesSearch =
            year.name.toLowerCase().includes(search);

        const matchesStatus =
            !status || year.status === status;

        const matchesCurrent =
            !current ||
            (current === "Current" && year.current) ||
            (current === "Previous" && !year.current);

        return matchesSearch &&
               matchesStatus &&
               matchesCurrent;
    });


    const tbody =
        document.getElementById("academicYearTable");

    tbody.innerHTML = "";


    if (filtered.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="empty">
                    No academic years found.
                </td>
            </tr>
        `;

    } else {

        filtered.forEach(year => {

            const row = document.createElement("tr");

            row.innerHTML = `

                <td><strong>${year.id}</strong></td>

                <td>
                    <strong>${year.name}</strong>
                </td>

                <td>${formatDate(year.startDate)}</td>

                <td>${formatDate(year.endDate)}</td>

                <td>
                    <span class="badge ${
                        year.status === "Active"
                        ? "active"
                        : "inactive"
                    }">
                        ${year.status}
                    </span>
                </td>

                <td>
                    ${
                        year.current
                        ? `<span class="badge current">Current</span>`
                        : "—"
                    }
                </td>

                <td>

                    <div class="actions">

                        <a
                            class="action view"
                            href="academic-years-show.html?id=${year.id}"
                        >
                            View
                        </a>

                        <a
                            class="action edit"
                            href="academic-years-edit.html?id=${year.id}"
                        >
                            Edit
                        </a>

                        <button
                            class="action delete"
                            onclick="deleteYear('${year.id}')"
                        >
                            Delete
                        </button>

                    </div>

                </td>
            `;

            tbody.appendChild(row);
        });
    }


    document.getElementById("resultCount").textContent =
        `${filtered.length} record${filtered.length !== 1 ? "s" : ""}`;


    updateStats();
}


function updateStats() {

    const years = getYears();

    const active =
        years.filter(y => y.status === "Active");

    const inactive =
        years.filter(y => y.status === "Inactive");

    const current =
        years.find(y => y.current === true);


    document.getElementById("totalYears").textContent =
        years.length;

    document.getElementById("activeYears").textContent =
        active.length;

    document.getElementById("inactiveYears").textContent =
        inactive.length;

    document.getElementById("currentYear").textContent =
        current ? current.name : "—";
}


function deleteYear(id) {

    const years = getYears();

    const year = years.find(y => y.id === id);

    if (!year) return;


    if (year.current) {

        alert(
            "The current academic year cannot be deleted. " +
            "Set another year as current first."
        );

        return;
    }


    if (!confirm(
        `Delete academic year ${year.name}?`
    )) {
        return;
    }


    const updated =
        years.filter(y => y.id !== id);

    saveYears(updated);

    renderYears();
}


document.getElementById("search")
    .addEventListener("input", renderYears);

document.getElementById("statusFilter")
    .addEventListener("change", renderYears);

document.getElementById("currentFilter")
    .addEventListener("change", renderYears);


initializeData();
renderYears();

</script>

@endsection