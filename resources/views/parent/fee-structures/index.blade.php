@extends('layouts/parent')
@section('title', 'show year')

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f7fb;
    color:#1f2937;
}

.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:250px;
    height:100vh;
    background:#111827;
    color:white;
    padding:24px 15px;
    overflow-y:auto;
}

.logo{
    font-size:23px;
    font-weight:bold;
    padding:0 15px 28px;
}

.menu-title{
    color:#9ca3af;
    font-size:11px;
    margin:20px 15px 8px;
    letter-spacing:1px;
}

.sidebar a{
    display:block;
    text-decoration:none;
    color:#d1d5db;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:4px;
    font-size:14px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
    color:white;
}

.main{
   width: 100%;
}

.topbar{
    height:70px;
    background:white;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    align-items:center;
    justify-content:flex-end;
    padding:0 30px;
}

.admin{
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#2563eb;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
}

.content{
    padding:30px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h1{
    font-size:27px;
    margin-bottom:6px;
}

.page-header p{
    color:#6b7280;
    font-size:14px;
}

.btn{
    display:inline-block;
    padding:11px 17px;
    border:none;
    border-radius:7px;
    text-decoration:none;
    cursor:pointer;
    font-size:14px;
}

.primary{
    background:#2563eb;
    color:white;
}

.primary:hover{
    background:#1d4ed8;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.stat-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:20px;
}

.stat-card span{
    color:#6b7280;
    font-size:13px;
}

.stat-card h2{
    margin-top:8px;
    font-size:26px;
}

.filter-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:20px;
    margin-bottom:20px;
}

.filter-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr;
    gap:15px;
}

input,
select{
    width:100%;
    padding:11px 12px;
    border:1px solid #d1d5db;
    border-radius:7px;
    outline:none;
    background:white;
}

input:focus,
select:focus{
    border-color:#2563eb;
}

.table-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    overflow:hidden;
}

.table-header{
    padding:18px 20px;
    border-bottom:1px solid #e5e7eb;
    font-weight:bold;
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    min-width:1100px;
    border-collapse:collapse;
}

th,
td{
    padding:15px 20px;
    border-bottom:1px solid #eef0f3;
    text-align:left;
    font-size:14px;
}

th{
    background:#f9fafb;
    color:#6b7280;
    font-size:12px;
    text-transform:uppercase;
}

.structure-name{
    font-weight:bold;
}

.subtext{
    color:#6b7280;
    font-size:12px;
    margin-top:4px;
}

.amount{
    font-weight:bold;
    color:#111827;
}

.badge{
    display:inline-block;
    padding:5px 9px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.active{
    background:#dcfce7;
    color:#166534;
}

.inactive{
    background:#fee2e2;
    color:#991b1b;
}

.actions{
    display:flex;
    gap:7px;
}

.action{
    border:none;
    padding:7px 10px;
    border-radius:6px;
    font-size:12px;
    cursor:pointer;
    text-decoration:none;
}

.view{
    background:#eff6ff;
    color:#2563eb;
}

.edit{
    background:#fef3c7;
    color:#92400e;
}

.delete{
    background:#fee2e2;
    color:#dc2626;
}

.empty{
    text-align:center;
    padding:45px;
    color:#6b7280;
}

@media(max-width:1000px){

    .stats{
        grid-template-columns:repeat(2,1fr);
    }

    .filter-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:700px){

    .sidebar{
        display:none;
    }

    .main{
        margin-left:0;
    }

    .content{
        padding:20px;
    }

    .page-header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .stats{
        grid-template-columns:1fr;
    }

    .filter-grid{
        grid-template-columns:1fr;
    }
}
</style>




    @section('content')


<main class="main">




<section class="content">

<div class="page-header">

    <div>

        <h1>Fee Structures</h1>

        <p>
            Manage school fees assigned to classes,
            academic years and terms.
        </p>

    </div>

    <a
        href="fee-structures-create.html"
        class="btn primary"
    >
        + Add Fee Structure
    </a>

</div>


<div class="stats">

    <div class="stat-card">

        <span>Total Structures</span>

        <h2 id="totalStructures">
            0
        </h2>

    </div>


    <div class="stat-card">

        <span>Active Structures</span>

        <h2 id="activeStructures">
            0
        </h2>

    </div>


    <div class="stat-card">

        <span>Total Fee Value</span>

        <h2 id="totalAmount">
            ₦0
        </h2>

    </div>


    <div class="stat-card">

        <span>Classes Covered</span>

        <h2 id="classesCovered">
            0
        </h2>

    </div>

</div>


<div class="filter-card">

    <div class="filter-grid">

        <input
            type="text"
            id="search"
            placeholder="Search fee structure..."
        >

        <select id="classFilter">

            <option value="">
                All Classes
            </option>

            <option value="JSS 1">JSS 1</option>
            <option value="JSS 2">JSS 2</option>
            <option value="JSS 3">JSS 3</option>
            <option value="SS 1">SS 1</option>
            <option value="SS 2">SS 2</option>
            <option value="SS 3">SS 3</option>

        </select>


        <select id="termFilter">

            <option value="">
                All Terms
            </option>

            <option value="First Term">
                First Term
            </option>

            <option value="Second Term">
                Second Term
            </option>

            <option value="Third Term">
                Third Term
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
    Fee Structure List
</div>

<div class="table-wrapper">

<table>

<thead>

<tr>
    <th>Structure ID</th>
    <th>Fee Category</th>
    <th>Academic Year</th>
    <th>Term</th>
    <th>Class</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

</thead>

<tbody id="structureTable"></tbody>

</table>

</div>

</div>

</section>

</main>


<script>

const storageKey = "schoolFeeStructures";


function getStructures(){

    return JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];

}


function saveStructures(data){

    localStorage.setItem(
        storageKey,
        JSON.stringify(data)
    );

}


/* SAMPLE DATA */

function initializeData(){

    let structures = getStructures();

    if(structures.length === 0){

        structures = [

            {
                id:1,
                structureId:"FS-001",
                category:"Tuition Fee",
                academicYear:"2026/2027",
                term:"First Term",
                className:"JSS 1",
                amount:50000,
                status:"Active"
            },

            {
                id:2,
                structureId:"FS-002",
                category:"Examination Fee",
                academicYear:"2026/2027",
                term:"First Term",
                className:"JSS 1",
                amount:5000,
                status:"Active"
            },

            {
                id:3,
                structureId:"FS-003",
                category:"Tuition Fee",
                academicYear:"2026/2027",
                term:"First Term",
                className:"JSS 2",
                amount:55000,
                status:"Active"
            },

            {
                id:4,
                structureId:"FS-004",
                category:"Transportation Fee",
                academicYear:"2026/2027",
                term:"First Term",
                className:"JSS 1",
                amount:30000,
                status:"Active"
            },

            {
                id:5,
                structureId:"FS-005",
                category:"Sports Fee",
                academicYear:"2026/2027",
                term:"First Term",
                className:"SS 1",
                amount:10000,
                status:"Inactive"
            }

        ];

        saveStructures(structures);

    }

}


function formatMoney(amount){

    return "₦" +
        Number(amount).toLocaleString(
            "en-NG"
        );

}


function renderStructures(){

    const table =
        document.getElementById(
            "structureTable"
        );

    const search =
        document.getElementById("search")
        .value
        .toLowerCase();

    const classFilter =
        document.getElementById(
            "classFilter"
        ).value;

    const termFilter =
        document.getElementById(
            "termFilter"
        ).value;

    const statusFilter =
        document.getElementById(
            "statusFilter"
        ).value;


    let structures =
        getStructures();


    structures =
        structures.filter(item => {

            const matchesSearch =

                item.structureId
                    .toLowerCase()
                    .includes(search)

                ||

                item.category
                    .toLowerCase()
                    .includes(search)

                ||

                item.className
                    .toLowerCase()
                    .includes(search);


            const matchesClass =
                !classFilter ||
                item.className === classFilter;


            const matchesTerm =
                !termFilter ||
                item.term === termFilter;


            const matchesStatus =
                !statusFilter ||
                item.status === statusFilter;


            return (
                matchesSearch &&
                matchesClass &&
                matchesTerm &&
                matchesStatus
            );

        });


    table.innerHTML = "";


    if(structures.length === 0){

        table.innerHTML = `

            <tr>

                <td
                    colspan="8"
                    class="empty"
                >
                    No fee structures found.
                </td>

            </tr>

        `;

        return;

    }


    structures.forEach(item => {

        const statusClass =
            item.status === "Active"
            ? "active"
            : "inactive";


        table.innerHTML += `

            <tr>

                <td>
                    <strong>
                        ${item.structureId}
                    </strong>
                </td>


                <td>

                    <div class="structure-name">
                        ${item.category}
                    </div>

                    <div class="subtext">
                        School Fee
                    </div>

                </td>


                <td>
                    ${item.academicYear}
                </td>


                <td>
                    ${item.term}
                </td>


                <td>
                    ${item.className}
                </td>


                <td>

                    <span class="amount">
                        ${formatMoney(item.amount)}
                    </span>

                </td>


                <td>

                    <span class="badge ${statusClass}">
                        ${item.status}
                    </span>

                </td>


                <td>

                    <div class="actions">

                        <a
                            href="fee-structures-show.html?id=${item.id}"
                            class="action view"
                        >
                            View
                        </a>

                        <a
                            href="fee-structures-edit.html?id=${item.id}"
                            class="action edit"
                        >
                            Edit
                        </a>

                        <button
                            class="action delete"
                            onclick="deleteStructure(${item.id})"
                        >
                            Delete
                        </button>

                    </div>

                </td>

            </tr>

        `;

    });

}


function updateStats(){

    const structures =
        getStructures();


    document.getElementById(
        "totalStructures"
    ).textContent =
        structures.length;


    document.getElementById(
        "activeStructures"
    ).textContent =
        structures.filter(
            item => item.status === "Active"
        ).length;


    const total =
        structures.reduce(
            (sum,item) =>
                sum + Number(item.amount),
            0
        );


    document.getElementById(
        "totalAmount"
    ).textContent =
        formatMoney(total);


    const classes =
        new Set(
            structures.map(
                item => item.className
            )
        );


    document.getElementById(
        "classesCovered"
    ).textContent =
        classes.size;

}


function deleteStructure(id){

    if(
        !confirm(
            "Are you sure you want to delete this fee structure?"
        )
    ){

        return;

    }


    let structures =
        getStructures();


    structures =
        structures.filter(
            item => item.id !== id
        );


    saveStructures(structures);

    renderStructures();

    updateStats();

}


document
    .getElementById("search")
    .addEventListener(
        "input",
        renderStructures
    );


document
    .getElementById("classFilter")
    .addEventListener(
        "change",
        renderStructures
    );


document
    .getElementById("termFilter")
    .addEventListener(
        "change",
        renderStructures
    );


document
    .getElementById("statusFilter")
    .addEventListener(
        "change",
        renderStructures
    );


initializeData();

renderStructures();

updateStats();

</script>
@endsection