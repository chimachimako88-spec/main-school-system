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
            color: #d1d5db;
            text-decoration: none;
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

        .main {
           width: 100%;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 30px;
        }

        .admin {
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
            max-width: 1100px;
        }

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

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .back {
            background: #f3f4f6;
            color: #374151;
        }

        .edit {
            background: #2563eb;
            color: white;
        }

        .hero {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .category-icon {
            width: 65px;
            height: 65px;
            border-radius: 12px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
        }

        .hero h2 {
            margin-bottom: 6px;
        }

        .hero p {
            color: #6b7280;
        }

        .badge {
            margin-left: auto;
            padding: 7px 12px;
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

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-title {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .detail {
            padding: 20px 22px;
            border-bottom: 1px solid #eef0f3;
        }

        .detail:nth-child(odd) {
            border-right: 1px solid #eef0f3;
        }

        .label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
        }

        .category-id {
            color: #2563eb;
            font-size: 18px;
        }

        .description-box {
            padding: 22px;
            line-height: 1.7;
            color: #4b5563;
        }

        .not-found {
            background: white;
            border-radius: 12px;
            padding: 50px;
            text-align: center;
            color: #6b7280;
        }

        @media (max-width: 700px) {

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .hero {
                flex-wrap: wrap;
                align-items: flex-start;
            }

            .badge {
                margin-left: 0;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .detail:nth-child(odd) {
                border-right: none;
            }

        }

    </style>

@section('content')


<main class="main">

   
    <section class="content">

        <div class="page-header">

            <div>

                <h1>Fee Category Details</h1>

                <p>
                    View complete information about this fee category.
                </p>

            </div>


            <div class="actions">

                <a
                    href="fee-categories-index.html"
                    class="btn back"
                >
                    Back
                </a>

                <a
                    href="#"
                    id="editButton"
                    class="btn edit"
                >
                    Edit Category
                </a>

            </div>

        </div>


        <div id="content"></div>

    </section>

</main>


<script>

const storageKey =
    "schoolFeeCategories";


const params =
    new URLSearchParams(
        window.location.search
    );


const id =
    Number(params.get("id"));


const categories =
    JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];


const category =
    categories.find(
        item => item.id === id
    );


const content =
    document.getElementById("content");


if (!category) {

    content.innerHTML = `

        <div class="not-found">

            <h2>
                Fee Category Not Found
            </h2>

            <p>
                The requested fee category does not exist.
            </p>

            <br>

            <a
                href="fee-categories-index.html"
                class="btn edit"
            >
                Return to Fee Categories
            </a>

        </div>

    `;

} else {


    document.getElementById("editButton")
        .href =
        "fee-categories-edit.html?id=" +
        category.id;


    const statusClass =
        category.status === "Active"
            ? "active"
            : "inactive";


    const typeClass =
        category.type === "Mandatory"
            ? "mandatory"
            : "optional";


    const initials =
        category.name
            .split(" ")
            .map(word => word.charAt(0))
            .join("")
            .substring(0, 2)
            .toUpperCase();


    content.innerHTML = `

        <div class="hero">

            <div class="category-icon">
                ${initials}
            </div>

            <div>

                <h2>
                    ${category.name}
                </h2>

                <p>
                    ${category.categoryId}
                </p>

            </div>

            <span class="badge ${statusClass}">
                ${category.status}
            </span>

        </div>


        <div class="card">

            <div class="card-title">
                Fee Category Information
            </div>


            <div class="details">


                <div class="detail">

                    <div class="label">
                        Category ID
                    </div>

                    <div class="value category-id">
                        ${category.categoryId}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Fee Category
                    </div>

                    <div class="value">
                        ${category.name}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Fee Type
                    </div>

                    <div>
                        <span class="badge ${typeClass}">
                            ${category.type}
                        </span>
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Payment Frequency
                    </div>

                    <div class="value">
                        ${category.frequency}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Applicable To
                    </div>

                    <div class="value">
                        ${category.applicableTo}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Status
                    </div>

                    <div>

                        <span class="badge ${statusClass}">
                            ${category.status}
                        </span>

                    </div>

                </div>


            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Description
            </div>

            <div class="description-box">

                ${
                    category.description ||
                    "No description has been provided for this fee category."
                }

            </div>

        </div>

    `;

}

</script>

@endsection