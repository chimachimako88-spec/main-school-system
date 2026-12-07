@extends('layouts/admin')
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
    --danger:#dc2626;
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
    align-items:center;
    justify-content:space-between;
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
    border-radius:50%;
    background:#dbeafe;
    color:var(--primary);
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

.card{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    padding:25px;
    margin-bottom:20px;
}

.card h3{
    font-size:17px;
    margin-bottom:5px;
}

.card-description{
    color:var(--muted);
    font-size:13px;
    margin-bottom:22px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group.full{
    grid-column:1/-1;
}

label{
    font-size:13px;
    font-weight:bold;
    margin-bottom:8px;
}

label span{
    color:var(--danger);
}

.input,
.select,
.textarea{
    width:100%;
    padding:12px 13px;
    border:1px solid var(--border);
    border-radius:8px;
    outline:none;
    font-size:14px;
    background:white;
}

.textarea{
    min-height:120px;
    resize:vertical;
}

.input:focus,
.select:focus,
.textarea:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px #dbeafe;
}

.error{
    display:none;
    color:var(--danger);
    font-size:12px;
    margin-top:5px;
}

.form-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:25px;
}

.action-right{
    display:flex;
    gap:10px;
}

.btn{
    padding:12px 18px;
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

.btn-danger{
    background:#fee2e2;
    color:#b91c1c;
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

    .form-grid{
        grid-template-columns:1fr;
    }

    .form-group.full{
        grid-column:auto;
    }

    .page-header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .form-actions{
        flex-direction:column;
        gap:15px;
        align-items:stretch;
    }

    .action-right{
        width:100%;
    }

    .action-right button,
    .action-right a{
        flex:1;
        text-align:center;
    }
}
</style>

@section('content')

<main class="main">

<section class="content">

    <div class="page-header">

        <div>
            <h1>Edit Exam Session</h1>
            <p>Update the examination session information.</p>
        </div>

        <a
            href="exam-sessions-index.html"
            class="btn btn-light"
        >
            ← Back to Exam Sessions
        </a>

    </div>

    <form id="examForm">

        <div class="card">

            <h3>Basic Information</h3>

            <p class="card-description">
                Update the basic details of this examination session.
            </p>

            <div class="form-grid">

                <div class="form-group">

                    <label>Exam Session Name <span>*</span></label>

                    <input
                        type="text"
                        id="name"
                        class="input"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Academic Year <span>*</span></label>

                    <select id="session" class="select" required>

                        <option value="2026/2027">2026/2027</option>
                        <option value="2025/2026">2025/2026</option>
                        <option value="2024/2025">2024/2025</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Term <span>*</span></label>

                    <select id="term" class="select" required>

                        <option value="First Term">First Term</option>
                        <option value="Second Term">Second Term</option>
                        <option value="Third Term">Third Term</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Status</label>

                    <select id="status" class="select">

                        <option value="Scheduled">Scheduled</option>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>

                    </select>

                </div>

            </div>

        </div>

        <div class="card">

            <h3>Examination Period</h3>

            <p class="card-description">
                Update the examination period and participating classes.
            </p>

            <div class="form-grid">

                <div class="form-group">

                    <label>Start Date <span>*</span></label>

                    <input
                        type="date"
                        id="startDate"
                        class="input"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>End Date <span>*</span></label>

                    <input
                        type="date"
                        id="endDate"
                        class="input"
                        required
                    >

                    <div class="error" id="dateError">
                        End date cannot be before start date.
                    </div>

                </div>

                <div class="form-group">

                    <label>Classes <span>*</span></label>

                    <input
                        type="text"
                        id="classes"
                        class="input"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Venue</label>

                    <input
                        type="text"
                        id="venue"
                        class="input"
                    >

                </div>

            </div>

        </div>

        <div class="card">

            <h3>Management Information</h3>

            <div class="form-grid">

                <div class="form-group">

                    <label>Exam Coordinator</label>

                    <input
                        type="text"
                        id="coordinator"
                        class="input"
                    >

                </div>

                <div class="form-group full">

                    <label>Description</label>

                    <textarea
                        id="description"
                        class="textarea"
                    ></textarea>

                </div>

                <div class="form-group full">

                    <label>Examination Instructions</label>

                    <textarea
                        id="instructions"
                        class="textarea"
                    ></textarea>

                </div>

            </div>

            <div class="form-actions">

                <button
                    type="button"
                    class="btn btn-danger"
                    id="deleteBtn"
                >
                    Delete Session
                </button>

                <div class="action-right">

                    <a
                        href="exam-sessions-index.html"
                        class="btn btn-light"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save Changes
                    </button>

                </div>

            </div>

        </div>

    </form>

</section>

</main>

<script>

const storageKey = "schoolExamSessions";

const params = new URLSearchParams(window.location.search);
const id = params.get("id");

function getSessions(){

    return JSON.parse(
        localStorage.getItem(storageKey) || "[]"
    );

}

function saveSessions(data){

    localStorage.setItem(
        storageKey,
        JSON.stringify(data)
    );

}

const sessions = getSessions();

const exam = sessions.find(item => item.id === id);

if(!exam){

    alert("Exam session not found.");

    window.location.href =
        "exam-sessions-index.html";

}

if(exam){

    document.getElementById("name").value = exam.name;
    document.getElementById("session").value = exam.session;
    document.getElementById("term").value = exam.term;
    document.getElementById("startDate").value = exam.startDate;
    document.getElementById("endDate").value = exam.endDate;
    document.getElementById("classes").value = exam.classes;
    document.getElementById("venue").value = exam.venue || "";
    document.getElementById("coordinator").value = exam.coordinator || "";
    document.getElementById("status").value = exam.status;
    document.getElementById("description").value = exam.description || "";
    document.getElementById("instructions").value = exam.instructions || "";

}

document.getElementById("examForm").addEventListener("submit",function(e){

    e.preventDefault();

    const startDate =
        document.getElementById("startDate").value;

    const endDate =
        document.getElementById("endDate").value;

    const dateError =
        document.getElementById("dateError");

    if(endDate < startDate){

        dateError.style.display = "block";

        return;

    }

    dateError.style.display = "none";

    const index =
        sessions.findIndex(item => item.id === id);

    sessions[index] = {

        id:id,

        name:
            document.getElementById("name").value.trim(),

        session:
            document.getElementById("session").value,

        term:
            document.getElementById("term").value,

        startDate:startDate,

        endDate:endDate,

        classes:
            document.getElementById("classes").value.trim(),

        venue:
            document.getElementById("venue").value.trim(),

        coordinator:
            document.getElementById("coordinator").value.trim(),

        status:
            document.getElementById("status").value,

        description:
            document.getElementById("description").value.trim(),

        instructions:
            document.getElementById("instructions").value.trim()

    };

    saveSessions(sessions);

    window.location.href =
        `exam-sessions-show.html?id=${id}`;

});

document.getElementById("deleteBtn").addEventListener("click",function(){

    if(!confirm("Are you sure you want to delete this exam session?"))
        return;

    const updated =
        sessions.filter(item => item.id !== id);

    saveSessions(updated);

    window.location.href =
        "exam-sessions-index.html";

});

document.getElementById("menuBtn").addEventListener("click",function(){

    document.getElementById("sidebar").classList.toggle("open");

});

</script>

@endsection