@extends('layouts/parent')
@section('title', 'show year')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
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
            padding: 24px 15px;
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            padding: 0 15px 28px;
        }

        .menu-title {
            color: #9ca3af;
            font-size: 11px;
            margin: 20px 15px 8px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #d1d5db;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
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

        .menu-btn {
            display: none;
            border: none;
            background: none;
            font-size: 25px;
            cursor: pointer;
        }

        .admin {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .content {
            padding: 30px;
        }

        /* HEADER */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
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
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        .stat-card span {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h2 {
            margin-top: 8px;
            font-size: 27px;
        }

        /* FILTER */
        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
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
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 20px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }

        .category-name {
            font-weight: bold;
        }

        .description {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
            max-width: 250px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .mandatory {
            background: #dbeafe;
            color: #1e40af;
        }

        .optional {
            background: #f3f4f6;
            color: #374151;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action {
            border: none;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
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
            padding: 45px;
            color: #6b7280;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-btn {
                display: block;
            }

            .content {
                padding: 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@section('content')

<main class="main">

    

    <section class="content">

        <div class="page-header">

            <div>
                <h1>Fee Categories</h1>

                <p>
                    Create and manage the different types of school fees.
                </p>
            </div>

            <a
                href="fee-categories-create.html"
                class="btn btn-primary"
            >
                + Add Fee Category
            </a>

        </div>


        <div class="stats">

            <div class="stat-card">
                <span>Total Categories</span>
                <h2 id="totalCategories">0</h2>
            </div>

            <div class="stat-card">
                <span>Active Categories</span>
                <h2 id="activeCategories">0</h2>
            </div>

            <div class="stat-card">
                <span>Mandatory</span>
                <h2 id="mandatoryCategories">0</h2>
            </div>

            <div class="stat-card">
                <span>Optional</span>
                <h2 id="optionalCategories">0</h2>
            </div>

        </div>


        <div class="filter-card">

            <div class="filter-grid">

                <input
                    type="text"
                    id="search"
                    placeholder="Search fee category..."
                >

                <select id="typeFilter">

                    <option value="">
                        All Types
                    </option>

                    <option value="Mandatory">
                        Mandatory
                    </option>

                    <option value="Optional">
                        Optional
                    </option>

                </select>

                <select id="statusFilter">

                    <option value="">
                        All Status
                    </option>

                    <option value="Active">
                        Active
                    </option>

                    <option value="Inactive">
                        Inactive
                    </option>

                </select>

            </div>

        </div>


        <div class="table-card">

            <div class="table-header">
                Fee Category List
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>

                    <tr>
                        <th>Category ID</th>
                        <th>Fee Category</th>
                        <th>Type</th>
                        <th>Frequency</th>
                        <th>Applicable To</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                    </thead>

                    <tbody id="categoryTable"></tbody>

                </table>

            </div>

        </div>

    </section>

</main>


<script>

const storageKey = "schoolFeeCategories";


function getCategories() {

    return JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];

}


function saveCategories(data) {

    localStorage.setItem(
        storageKey,
        JSON.stringify(data)
    );

}


/* Sample data */

function initializeData() {

    let categories = getCategories();

    if (categories.length === 0) {

        categories = [

            {
                id: 1,
                categoryId: "FEE-001",
                name: "Tuition Fee",
                description: "Main academic tuition fee.",
                type: "Mandatory",
                frequency: "Termly",
                applicableTo: "All Students",
                status: "Active"
            },

            {
                id: 2,
                categoryId: "FEE-002",
                name: "Examination Fee",
                description: "Fee charged for examinations.",
                type: "Mandatory",
                frequency: "Termly",
                applicableTo: "All Students",
                status: "Active"
            },

            {
                id: 3,
                categoryId: "FEE-003",
                name: "Transportation Fee",
                description: "School bus and transportation service.",
                type: "Optional",
                frequency: "Termly",
                applicableTo: "Transport Users",
                status: "Active"
            },

            {
                id: 4,
                categoryId: "FEE-004",
                name: "Sports Fee",
                description: "Sports and physical education activities.",
                type: "Optional",
                frequency: "Annually",
                applicableTo: "All Students",
                status: "Active"
            },

            {
                id: 5,
                categoryId: "FEE-005",
                name: "Library Fee",
                description: "Library maintenance and resources.",
                type: "Mandatory",
                frequency: "Annually",
                applicableTo: "All Students",
                status: "Inactive"
            }

        ];

        saveCategories(categories);

    }

}


function renderCategories() {

    const table =
        document.getElementById("categoryTable");

    const search =
        document.getElementById("search")
        .value
        .toLowerCase();

    const type =
        document.getElementById("typeFilter").value;

    const status =
        document.getElementById("statusFilter").value;


    let categories = getCategories();


    categories = categories.filter(item => {

        const matchesSearch =
            item.name.toLowerCase().includes(search) ||
            item.categoryId.toLowerCase().includes(search) ||
            item.description.toLowerCase().includes(search);

        const matchesType =
            !type || item.type === type;

        const matchesStatus =
            !status || item.status === status;

        return matchesSearch &&
               matchesType &&
               matchesStatus;

    });


    table.innerHTML = "";


    if (categories.length === 0) {

        table.innerHTML = `

            <tr>

                <td
                    colspan="7"
                    class="empty"
                >
                    No fee categories found.
                </td>

            </tr>

        `;

        return;

    }


    categories.forEach(item => {

        const statusClass =
            item.status === "Active"
                ? "active"
                : "inactive";

        const typeClass =
            item.type === "Mandatory"
                ? "mandatory"
                : "optional";


        table.innerHTML += `

            <tr>

                <td>
                    <strong>
                        ${item.categoryId}
                    </strong>
                </td>

                <td>

                    <div class="category-name">
                        ${item.name}
                    </div>

                    <div class="description">
                        ${item.description}
                    </div>

                </td>

                <td>

                    <span class="badge ${typeClass}">
                        ${item.type}
                    </span>

                </td>

                <td>
                    ${item.frequency}
                </td>

                <td>
                    ${item.applicableTo}
                </td>

                <td>

                    <span class="badge ${statusClass}">
                        ${item.status}
                    </span>

                </td>

                <td>

                    <div class="actions">

                        <a
                            href="fee-categories-show.html?id=${item.id}"
                            class="action view"
                        >
                            View
                        </a>

                        <a
                            href="fee-categories-edit.html?id=${item.id}"
                            class="action edit"
                        >
                            Edit
                        </a>

                        <button
                            class="action delete"
                            onclick="deleteCategory(${item.id})"
                        >
                            Delete
                        </button>

                    </div>

                </td>

            </tr>

        `;

    });

}


function updateStats() {

    const categories = getCategories();

    document.getElementById("totalCategories")
        .textContent = categories.length;

    document.getElementById("activeCategories")
        .textContent =
        categories.filter(
            item => item.status === "Active"
        ).length;

    document.getElementById("mandatoryCategories")
        .textContent =
        categories.filter(
            item => item.type === "Mandatory"
        ).length;

    document.getElementById("optionalCategories")
        .textContent =
        categories.filter(
            item => item.type === "Optional"
        ).length;

}


function deleteCategory(id) {

    if (
        !confirm(
            "Are you sure you want to delete this fee category?"
        )
    ) {
        return;
    }


    let categories = getCategories();

    categories =
        categories.filter(
            item => item.id !== id
        );

    saveCategories(categories);

    renderCategories();

    updateStats();

}


function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("show");

}


document
    .getElementById("search")
    .addEventListener(
        "input",
        renderCategories
    );


document
    .getElementById("typeFilter")
    .addEventListener(
        "change",
        renderCategories
    );


document
    .getElementById("statusFilter")
    .addEventListener(
        "change",
        renderCategories
    );


initializeData();

renderCategories();

updateStats();

</script>

@endsection