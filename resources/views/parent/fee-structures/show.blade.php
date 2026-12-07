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
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#111827;
    padding:24px 15px;
    overflow-y:auto;
}

.logo{
    color:white;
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
    color:#d1d5db;
    text-decoration:none;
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
    margin-left:250px;
    min-height:100vh;
}

.topbar{
    height:70px;
    background:white;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:flex-end;
    align-items:center;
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
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.content{
    padding:30px;
    max-width:1100px;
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

.actions{
    display:flex;
    gap:10px;
}

.btn{
    padding:11px 17px;
    border-radius:7px;
    text-decoration:none;
    font-size:14px;
}

.back{
    background:#f3f4f6;
    color:#374151;
}

.edit{
    background:#2563eb;
    color:white;
}

.hero{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:25px;
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:20px;
}

.icon{
    width:65px;
    height:65px;
    border-radius:12px;
    background:#dbeafe;
    color:#1d4ed8;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:24px;
    font-weight:bold;
}

.hero h2{
    margin-bottom:6px;
}

.hero p{
    color:#6b7280;
}

.badge{
    margin-left:auto;
    padding:7px 12px;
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

.card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    margin-bottom:20px;
    overflow:hidden;
}

.card-title{
    padding:18px 22px;
    border-bottom:1px solid #e5e7eb;
    font-weight:bold;
}

.details{
    display:grid;
    grid-template-columns:repeat(2,1fr);
}

.detail{
    padding:20px 22px;
    border-bottom:1px solid #eef0f3;
}

.detail:nth-child(odd){
    border-right:1px solid #eef0f3;
}

.label{
    color:#6b7280;
    font-size:12px;
    margin-bottom:7px;
}

.value{
    font-size:15px;
    font-weight:bold;
}

.amount{
    font-size:25px;
    color:#2563eb;
}

.description{
    padding:22px;
    color:#4b5563;
    line-height:1.7;
}

.not-found{
    background:white;
    border-radius:12px;
    padding:50px;
    text-align:center;
    color:#6b7280;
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

    .hero{
        flex-wrap:wrap;
    }

    .badge{
        margin-left:0;
    }

    .details{
        grid-template-columns:1fr;
    }

    .detail:nth-child(odd){
        border-right:none;
    }

}

</style>


@section('content')

<main class="main">

<section class="content">

<div class="page-header">

<div>

<h1>
    Fee Structure Details
</h1>

<p>
    View complete information about this fee structure.
</p>

</div>


<div class="actions">

<a
    href="fee-structures-index.html"
    class="btn back"
>
    Back
</a>

<a
    href="#"
    id="editButton"
    class="btn edit"
>
    Edit Structure
</a>

</div>

</div>


<div id="content"></div>

</section>

</main>


<script>

const storageKey =
    "schoolFeeStructures";


const params =
    new URLSearchParams(
        window.location.search
    );


const id =
    Number(params.get("id"));


const structures =
    JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];


const structure =
    structures.find(
        item => item.id === id
    );


const content =
    document.getElementById(
        "content"
    );


function formatMoney(amount){

    return "₦" +
        Number(amount).toLocaleString(
            "en-NG"
        );

}


if(!structure){

    content.innerHTML = `

        <div class="not-found">

            <h2>
                Fee Structure Not Found
            </h2>

            <p>
                The requested fee structure does not exist.
            </p>

            <br>

            <a
                href="fee-structures-index.html"
                class="btn edit"
            >
                Return to Fee Structures
            </a>

        </div>

    `;

}else{


    document.getElementById(
        "editButton"
    ).href =
        "fee-structures-edit.html?id=" +
        structure.id;


    const statusClass =
        structure.status === "Active"
        ? "active"
        : "inactive";


    content.innerHTML = `

        <div class="hero">

            <div class="icon">
                ₦
            </div>

            <div>

                <h2>
                    ${structure.category}
                </h2>

                <p>
                    ${structure.structureId}
                </p>

            </div>

            <span class="badge ${statusClass}">
                ${structure.status}
            </span>

        </div>


        <div class="card">

            <div class="card-title">
                Fee Structure Information
            </div>


            <div class="details">


                <div class="detail">

                    <div class="label">
                        Structure ID
                    </div>

                    <div class="value">
                        ${structure.structureId}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Fee Category
                    </div>

                    <div class="value">
                        ${structure.category}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Academic Year
                    </div>

                    <div class="value">
                        ${structure.academicYear}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Term
                    </div>

                    <div class="value">
                        ${structure.term}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Class
                    </div>

                    <div class="value">
                        ${structure.className}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Status
                    </div>

                    <div class="value">
                        ${structure.status}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Fee Amount
                    </div>

                    <div class="amount">
                        ${formatMoney(structure.amount)}
                    </div>

                </div>


                <div class="detail">

                    <div class="label">
                        Created
                    </div>

                    <div class="value">
                        ${
                            structure.createdAt
                            ? new Date(
                                structure.createdAt
                            ).toLocaleDateString(
                                "en-NG"
                            )
                            : "-"
                        }
                    </div>

                </div>


            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Description
            </div>

            <div class="description">

                ${
                    structure.description ||
                    "No description has been provided."
                }

            </div>

        </div>

    `;

}

</script>

@endsection