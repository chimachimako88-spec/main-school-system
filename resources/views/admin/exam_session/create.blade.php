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
    display:flex;
    align-items:center;
    justify-content:center;
    background:var(--primary);
    border-radius:10px;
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

.nav-icon{
    width:22px;
    text-align:center;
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
    justify-content:center;
    align-items:center;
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
    border:1px solid var(--border);
    border-radius:8px;
    padding:12px 13px;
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

.help{
    font-size:11px;
    color:var(--muted);
    margin-top:6px;
}

.form-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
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

.btn-primary:hover{
    background:var(--primary-dark);
}

.btn-light{
    background:#f3f4f6;
    color:#374151;
}

.error{
    color:var(--danger);
    font-size:12px;
    margin-top:5px;
    display:none;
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
}
</style>
@section('content')
<main class="main">


<section class="content">

    <div class="page-header">

        <div>
            <h1>Create Exam Session</h1>
            <p>Create a new examination session for your school.</p>
        </div>

        <a href="exam-sessions-index.html" class="btn btn-light">
            ← Back to Exam Sessions
        </a>

    </div>

    <form id="examForm">

        <div class="card">

            <h3>Basic Information</h3>
            <p class="card-description">
                Enter the main details of the examination session.
            </p>

            <div class="form-grid">

                <div class="form-group">
                    <label>Exam Session Name <span>*</span></label>

                    <input
                        type="text"
                        id="name"
                        class="input"
                        placeholder="e.g. First Term Examination"
                        required
                    >
                </div>

                <div class="form-group">

                    <label>Academic Year <span>*</span></label>

                    <select id="session" class="select" required>

                        <option value="">Select academic year</option>
                        <option value="2026/2027">2026/2027</option>
                        <option value="2025/2026">2025/2026</option>
                        <option value="2024/2025">2024/2025</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Term <span>*</span></label>

                    <select id="term" class="select" required>

                        <option value="">Select term</option>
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
                Set the start and end dates for this examination session.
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
                        placeholder="e.g. JSS 1, JSS 2, JSS 3"
                        required
                    >

                    <small class="help">
                        Enter the classes participating in this examination.
                    </small>

                </div>

                <div class="form-group">

                    <label>Venue</label>

                    <input
                        type="text"
                        id="venue"
                        class="input"
                        placeholder="e.g. Main Examination Hall"
                    >

                </div>

            </div>

        </div>

        <div class="card">

            <h3>Management Information</h3>

            <p class="card-description">
                Assign the person responsible for managing the examination.
            </p>

            <div class="form-grid">

                <div class="form-group">

                    <label>Exam Coordinator</label>

                    <input
                        type="text"
                        id="coordinator"
                        class="input"
                        placeholder="e.g. Mr. James Williams"
                    >

                </div>

                <div class="form-group full">

                    <label>Description</label>

                    <textarea
                        id="description"
                        class="textarea"
                        placeholder="Enter a description for this examination session..."
                    ></textarea>

                </div>

                <div class="form-group full">

                    <label>Examination Instructions</label>

                    <textarea
                        id="instructions"
                        class="textarea"
                        placeholder="Enter instructions students should follow..."
                    ></textarea>

                </div>

            </div>

            <div class="form-actions">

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
                    Create Exam Session
                </button>

            </div>

        </div>

    </form>

</section>

</main>

<script>

const storageKey = "schoolExamSessions";

function getSessions(){

    return JSON.parse(
        localStorage.getItem(storageKey) || "[]"
    );

}

function generateId(){

    const sessions = getSessions();

    let highest = 0;

    sessions.forEach(item => {

        const match = item.id.match(/EXS-\d+-(\d+)/);

        if(match){
            highest = Math.max(highest, Number(match[1]));
        }

    });

    return `EXS-${new Date().getFullYear()}-${String(highest + 1).padStart(3,"0")}`;

}

document.getElementById("examForm").addEventListener("submit", function(e){

    e.preventDefault();

    const startDate = document.getElementById("startDate").value;
    const endDate = document.getElementById("endDate").value;

    const dateError = document.getElementById("dateError");

    if(endDate < startDate){

        dateError.style.display = "block";

        return;

    }

    dateError.style.display = "none";

    const session = {

        id: generateId(),

        name: document.getElementById("name").value.trim(),

        session: document.getElementById("session").value,

        term: document.getElementById("term").value,

        startDate: startDate,

        endDate: endDate,

        classes: document.getElementById("classes").value.trim(),

        venue: document.getElementById("venue").value.trim(),

        coordinator: document.getElementById("coordinator").value.trim(),

        status: document.getElementById("status").value,

        description: document.getElementById("description").value.trim(),

        instructions: document.getElementById("instructions").value.trim()

    };

    const sessions = getSessions();

    sessions.push(session);

    localStorage.setItem(
        storageKey,
        JSON.stringify(sessions)
    );

    window.location.href =
        `exam-sessions-show.html?id=${session.id}`;

});

document.getElementById("menuBtn").addEventListener("click",function(){

    document.getElementById("sidebar").classList.toggle("open");

});

</script>

@endsection