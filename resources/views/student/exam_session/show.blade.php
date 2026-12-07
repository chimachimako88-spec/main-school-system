@extends('layouts/student')
@section('title', 'show fee')
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

:root{
    --primary:#2563eb;
    --primary-dark:#1d4ed8;
    --sidebar:#111827;
    --bg:#f5f7fb;
    --white:#fff;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
}

body{
    background:var(--bg);
    color:var(--text);
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:var(--sidebar);
    color:white;
    overflow-y:auto;
}

.logo{
    height:70px;
    display:flex;
    align-items:center;
    padding:0 22px;
    border-bottom:1px solid #374151;
    font-size:20px;
    font-weight:bold;
}

.logo span{
    width:38px;
    height:38px;
    background:var(--primary);
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:10px;
}

.nav{
    padding:15px 12px;
}

.nav-title{
    color:#9ca3af;
    font-size:11px;
    text-transform:uppercase;
    margin:18px 10px 8px;
}

.nav a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px;
    color:#d1d5db;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:3px;
    font-size:14px;
}

.nav a:hover,
.nav a.active{
    background:var(--primary);
    color:white;
}

.main{
   width: 100%;
}

.topbar{
    height:70px;
    background:white;
    border-bottom:1px solid var(--border);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
}

.menu-btn{
    display:none;
    border:0;
    background:none;
    font-size:25px;
}

.profile{
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar{
    width:40px;
    height:40px;
    background:#dbeafe;
    color:var(--primary);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.profile small{
    color:var(--muted);
}

.content{
    padding:30px;
    max-width:1200px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h1{
    font-size:26px;
    margin-bottom:6px;
}

.page-header p{
    color:var(--muted);
    font-size:14px;
}

.header-actions{
    display:flex;
    gap:10px;
}

.btn{
    padding:11px 17px;
    border:0;
    border-radius:8px;
    cursor:pointer;
    text-decoration:none;
    font-size:14px;
}

.btn-primary{
    background:var(--primary);
    color:white;
}

.btn-light{
    background:#f3f4f6;
    color:#374151;
}

.hero{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    padding:28px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.hero-left{
    display:flex;
    align-items:center;
    gap:18px;
}

.exam-icon{
    width:65px;
    height:65px;
    border-radius:14px;
    background:#dbeafe;
    color:var(--primary);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:30px;
}

.hero h2{
    font-size:23px;
    margin-bottom:7px;
}

.code{
    color:var(--primary);
    font-size:13px;
    font-weight:bold;
}

.badge{
    padding:7px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.badge-scheduled{
    background:#dbeafe;
    color:#1d4ed8;
}

.badge-ongoing{
    background:#fef3c7;
    color:#b45309;
}

.badge-completed{
    background:#dcfce7;
    color:#15803d;
}

.badge-cancelled{
    background:#fee2e2;
    color:#b91c1c;
}

.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

.card{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    padding:24px;
    margin-bottom:20px;
}

.card h3{
    font-size:17px;
    padding-bottom:15px;
    border-bottom:1px solid var(--border);
    margin-bottom:20px;
}

.details{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.detail label{
    display:block;
    color:var(--muted);
    font-size:12px;
    margin-bottom:6px;
}

.detail strong{
    font-size:14px;
}

.description{
    color:#4b5563;
    font-size:14px;
    line-height:1.7;
}

.instruction{
    background:#eff6ff;
    border-left:4px solid var(--primary);
    padding:16px;
    border-radius:6px;
    color:#374151;
    line-height:1.7;
    font-size:14px;
}

.side-info{
    display:flex;
    flex-direction:column;
    gap:16px;
}

.info-item{
    padding-bottom:15px;
    border-bottom:1px solid var(--border);
}

.info-item:last-child{
    border-bottom:0;
}

.info-item label{
    display:block;
    color:var(--muted);
    font-size:12px;
    margin-bottom:6px;
}

.info-item strong{
    font-size:14px;
}

.timeline{
    position:relative;
    padding-left:25px;
}

.timeline:before{
    content:"";
    position:absolute;
    left:5px;
    top:5px;
    bottom:5px;
    width:2px;
    background:#dbeafe;
}

.timeline-item{
    position:relative;
    margin-bottom:25px;
}

.timeline-item:last-child{
    margin-bottom:0;
}

.timeline-item:before{
    content:"";
    position:absolute;
    left:-25px;
    top:3px;
    width:10px;
    height:10px;
    border-radius:50%;
    background:var(--primary);
    border:3px solid #dbeafe;
}

.timeline-item label{
    color:var(--muted);
    display:block;
    font-size:12px;
    margin-bottom:5px;
}

.timeline-item strong{
    font-size:14px;
}

@media print{

    .sidebar,
    .topbar,
    .header-actions{
        display:none !important;
    }

    .main{
        margin-left:0;
    }

    .content{
        padding:0;
        max-width:none;
    }

    body{
        background:white;
    }

    .hero,
    .card{
        border:1px solid #ccc;
        box-shadow:none;
    }

}

@media(max-width:768px){

    .sidebar{
        transform:translateX(-100%);
        transition:.3s;
        z-index:1000;
    }

    .sidebar.open{
        transform:translateX(0);
    }

    .main{
        margin-left:0;
    }

    .menu-btn{
        display:block;
    }

    .content{
        padding:20px 15px;
    }

    .page-header,
    .hero{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .header-actions{
        width:100%;
    }

    .header-actions a,
    .header-actions button{
        flex:1;
        text-align:center;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .details{
        grid-template-columns:1fr;
    }
}
</style>

@section('content')

<main class="main">



<section class="content">

    <div class="page-header">

        <div>
            <h1>Exam Session Details</h1>
            <p>View complete information about this examination session.</p>
        </div>

        <div class="header-actions">

            <a
                href="exam-sessions-index.html"
                class="btn btn-light"
            >
                ← Back
            </a>

            <button
                class="btn btn-light"
                onclick="window.print()"
            >
                🖨 Print
            </button>

            <a
                href="#"
                id="editLink"
                class="btn btn-primary"
            >
                Edit Session
            </a>

        </div>

    </div>

    <div id="examContent"></div>

</section>

</main>

<script>

const storageKey = "schoolExamSessions";

const params =
    new URLSearchParams(window.location.search);

const id = params.get("id");

const sessions =
    JSON.parse(
        localStorage.getItem(storageKey) || "[]"
    );

const exam =
    sessions.find(item => item.id === id);

function formatDate(date){

    if(!date) return "-";

    return new Date(date + "T00:00:00")
        .toLocaleDateString("en-US",{
            day:"2-digit",
            month:"long",
            year:"numeric"
        });

}

function statusBadge(status){

    let cls = "";

    if(status === "Scheduled")
        cls = "badge-scheduled";

    if(status === "Ongoing")
        cls = "badge-ongoing";

    if(status === "Completed")
        cls = "badge-completed";

    if(status === "Cancelled")
        cls = "badge-cancelled";

    return `
        <span class="badge ${cls}">
            ${status}
        </span>
    `;

}

if(!exam){

    document.getElementById("examContent").innerHTML = `

        <div class="card">

            <h3>Exam Session Not Found</h3>

            <p>
                The exam session you are looking for does not exist.
            </p>

        </div>

    `;

}else{

    document.getElementById("editLink").href =
        `exam-sessions-edit.html?id=${exam.id}`;

    document.getElementById("examContent").innerHTML = `

        <div class="hero">

            <div class="hero-left">

                <div class="exam-icon">
                    ◫
                </div>

                <div>

                    <h2>${exam.name}</h2>

                    <div class="code">
                        ${exam.id}
                    </div>

                </div>

            </div>

            <div>
                ${statusBadge(exam.status)}
            </div>

        </div>

        <div class="grid">

            <div>

                <div class="card">

                    <h3>Exam Session Information</h3>

                    <div class="details">

                        <div class="detail">
                            <label>Exam Session</label>
                            <strong>${exam.name}</strong>
                        </div>

                        <div class="detail">
                            <label>Exam Code</label>
                            <strong>${exam.id}</strong>
                        </div>

                        <div class="detail">
                            <label>Academic Year</label>
                            <strong>${exam.session}</strong>
                        </div>

                        <div class="detail">
                            <label>Term</label>
                            <strong>${exam.term}</strong>
                        </div>

                        <div class="detail">
                            <label>Start Date</label>
                            <strong>${formatDate(exam.startDate)}</strong>
                        </div>

                        <div class="detail">
                            <label>End Date</label>
                            <strong>${formatDate(exam.endDate)}</strong>
                        </div>

                        <div class="detail">
                            <label>Participating Classes</label>
                            <strong>${exam.classes}</strong>
                        </div>

                        <div class="detail">
                            <label>Venue</label>
                            <strong>${exam.venue || "-"}</strong>
                        </div>

                    </div>

                </div>

                <div class="card">

                    <h3>Description</h3>

                    <p class="description">
                        ${exam.description || "No description provided."}
                    </p>

                </div>

                <div class="card">

                    <h3>Examination Instructions</h3>

                    <div class="instruction">

                        ${
                            exam.instructions ||
                            "No special instructions have been provided for this examination session."
                        }

                    </div>

                </div>

            </div>

            <div>

                <div class="card">

                    <h3>Session Summary</h3>

                    <div class="side-info">

                        <div class="info-item">

                            <label>Status</label>

                            ${statusBadge(exam.status)}

                        </div>

                        <div class="info-item">

                            <label>Academic Year</label>

                            <strong>${exam.session}</strong>

                        </div>

                        <div class="info-item">

                            <label>Term</label>

                            <strong>${exam.term}</strong>

                        </div>

                        <div class="info-item">

                            <label>Coordinator</label>

                            <strong>
                                ${exam.coordinator || "-"}
                            </strong>

                        </div>

                        <div class="info-item">

                            <label>Venue</label>

                            <strong>
                                ${exam.venue || "-"}
                            </strong>

                        </div>

                    </div>

                </div>

                <div class="card">

                    <h3>Examination Timeline</h3>

                    <div class="timeline">

                        <div class="timeline-item">

                            <label>Start Date</label>

                            <strong>
                                ${formatDate(exam.startDate)}
                            </strong>

                        </div>

                        <div class="timeline-item">

                            <label>End Date</label>

                            <strong>
                                ${formatDate(exam.endDate)}
                            </strong>

                        </div>

                        <div class="timeline-item">

                            <label>Current Status</label>

                            <strong>
                                ${exam.status}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    `;

}

document.getElementById("menuBtn")
    .addEventListener("click",function(){

        document.getElementById("sidebar")
            .classList.toggle("open");

    });

</script>

@endsection