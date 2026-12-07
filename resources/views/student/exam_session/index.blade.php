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
    --sidebar-light:#1f2937;
    --bg:#f5f7fb;
    --white:#fff;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --success:#16a34a;
    --warning:#d97706;
    --danger:#dc2626;
    --info:#0891b2;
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
    z-index:1000;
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
    color:#d1d5db;
    text-decoration:none;
    padding:12px 13px;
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
    position:sticky;
    top:0;
    z-index:900;
}

.menu-btn{
    display:none;
    border:0;
    background:none;
    font-size:25px;
    cursor:pointer;
}

.top-search{
    width:320px;
    position:relative;
}

.top-search input{
    width:100%;
    padding:11px 15px 11px 40px;
    border:1px solid var(--border);
    border-radius:8px;
    outline:none;
}

.top-search span{
    position:absolute;
    left:14px;
    top:10px;
    color:var(--muted);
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

.btn{
    border:0;
    padding:11px 17px;
    border-radius:8px;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:7px;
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

.btn-danger{
    background:#fee2e2;
    color:#b91c1c;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.stat-card{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.stat-info p{
    color:var(--muted);
    font-size:13px;
    margin-bottom:8px;
}

.stat-info h2{
    font-size:27px;
}

.stat-icon{
    width:48px;
    height:48px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#dbeafe;
    color:var(--primary);
    font-size:22px;
}

.filter-card{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    padding:18px;
    margin-bottom:20px;
}

.filters{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr;
    gap:12px;
}

.input,
.select{
    width:100%;
    padding:11px 13px;
    border:1px solid var(--border);
    border-radius:8px;
    outline:none;
    background:white;
    color:var(--text);
}

.input:focus,
.select:focus{
    border-color:var(--primary);
}

.table-card{
    background:white;
    border:1px solid var(--border);
    border-radius:12px;
    overflow:hidden;
}

.table-header{
    padding:18px 20px;
    border-bottom:1px solid var(--border);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.table-header h3{
    font-size:16px;
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1000px;
}

th,td{
    padding:15px 18px;
    border-bottom:1px solid var(--border);
    text-align:left;
    font-size:13px;
}

th{
    background:#f9fafb;
    color:#6b7280;
    font-size:12px;
    text-transform:uppercase;
}

td{
    color:#374151;
}

.exam-title{
    font-weight:bold;
    color:#111827;
}

.exam-code{
    color:var(--primary);
    font-size:12px;
    margin-top:4px;
}

.badge{
    padding:5px 10px;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
    display:inline-block;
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

.actions{
    display:flex;
    gap:6px;
}

.action-btn{
    width:32px;
    height:32px;
    border:1px solid var(--border);
    background:white;
    border-radius:6px;
    cursor:pointer;
    text-decoration:none;
    display:flex;
    justify-content:center;
    align-items:center;
}

.action-btn:hover{
    background:#f3f4f6;
}

.empty{
    text-align:center;
    padding:45px;
    color:var(--muted);
}

.toast{
    position:fixed;
    right:25px;
    bottom:25px;
    background:#111827;
    color:white;
    padding:13px 18px;
    border-radius:8px;
    display:none;
    z-index:3000;
}

@media(max-width:1100px){
    .stats{
        grid-template-columns:repeat(2,1fr);
    }

    .filters{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:768px){
    .sidebar{
        transform:translateX(-100%);
        transition:.3s;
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

    .top-search{
        display:none;
    }

    .content{
        padding:20px 15px;
    }

    .page-header{
        align-items:flex-start;
        gap:15px;
    }

    .stats{
        grid-template-columns:1fr;
    }

    .filters{
        grid-template-columns:1fr;
    }

    .profile div{
        display:none;
    }
}
</style>
@section('content')

<main class="main">

   
    <section class="content">

        <div class="page-header">
            <div>
                <h1>Exam Sessions</h1>
                <p>Manage academic examination sessions and schedules.</p>
            </div>

            <a href="exam-sessions-create.html" class="btn btn-primary">
                + Create Exam Session
            </a>
        </div>

        <div class="stats">

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Sessions</p>
                    <h2 id="totalSessions">0</h2>
                </div>
                <div class="stat-icon">◫</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Scheduled</p>
                    <h2 id="scheduledSessions">0</h2>
                </div>
                <div class="stat-icon">◷</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Ongoing</p>
                    <h2 id="ongoingSessions">0</h2>
                </div>
                <div class="stat-icon">▶</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Completed</p>
                    <h2 id="completedSessions">0</h2>
                </div>
                <div class="stat-icon">✓</div>
            </div>

        </div>

        <div class="filter-card">

            <div class="filters">

                <input
                    type="text"
                    class="input"
                    id="search"
                    placeholder="Search by exam name, code, class..."
                >

                <select class="select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Ongoing">Ongoing</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>

                <select class="select" id="termFilter">
                    <option value="">All Terms</option>
                    <option value="First Term">First Term</option>
                    <option value="Second Term">Second Term</option>
                    <option value="Third Term">Third Term</option>
                </select>

                <select class="select" id="sessionFilter">
                    <option value="">All Academic Years</option>
                    <option value="2026/2027">2026/2027</option>
                    <option value="2025/2026">2025/2026</option>
                </select>

            </div>

        </div>

        <div class="table-card">

            <div class="table-header">
                <h3>All Exam Sessions</h3>
                <span id="resultCount">0 sessions</span>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Exam Session</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Classes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="examTable"></tbody>
                </table>

            </div>
        </div>

    </section>
</main>

<div class="toast" id="toast"></div>

<script>
const storageKey = "schoolExamSessions";

const defaultSessions = [
    {
        id:"EXS-2026-001",
        name:"First Term Examination",
        session:"2026/2027",
        term:"First Term",
        startDate:"2026-10-12",
        endDate:"2026-10-23",
        classes:"JSS 1, JSS 2, JSS 3",
        venue:"Main Examination Hall",
        coordinator:"Mr. James Williams",
        status:"Scheduled",
        description:"First term examination for all junior secondary school classes.",
        instructions:"Students must arrive at least 30 minutes before the examination."
    },
    {
        id:"EXS-2026-002",
        name:"First Term Senior Examination",
        session:"2026/2027",
        term:"First Term",
        startDate:"2026-10-19",
        endDate:"2026-10-30",
        classes:"SS 1, SS 2, SS 3",
        venue:"Senior Examination Hall",
        coordinator:"Mrs. Sarah Johnson",
        status:"Scheduled",
        description:"First term examination for senior secondary students.",
        instructions:"Students must come with their examination materials."
    },
    {
        id:"EXS-2026-003",
        name:"Second Term Examination",
        session:"2025/2026",
        term:"Second Term",
        startDate:"2026-03-09",
        endDate:"2026-03-20",
        classes:"JSS 1, JSS 2, JSS 3",
        venue:"Main Examination Hall",
        coordinator:"Mr. David Brown",
        status:"Completed",
        description:"Second term examination session.",
        instructions:"Students should follow all examination regulations."
    },
    {
        id:"EXS-2026-004",
        name:"Mock Examination",
        session:"2026/2027",
        term:"First Term",
        startDate:"2026-09-07",
        endDate:"2026-09-18",
        classes:"SS 3",
        venue:"Senior Examination Hall",
        coordinator:"Mrs. Sarah Johnson",
        status:"Ongoing",
        description:"Mock examination for SS3 students.",
        instructions:"All students must present their identity cards."
    }
];

function getSessions(){
    let sessions = JSON.parse(localStorage.getItem(storageKey));

    if(!sessions){
        localStorage.setItem(storageKey, JSON.stringify(defaultSessions));
        sessions = defaultSessions;
    }

    return sessions;
}

function formatDate(date){
    if(!date) return "-";

    return new Date(date + "T00:00:00").toLocaleDateString("en-US",{
        day:"2-digit",
        month:"short",
        year:"numeric"
    });
}

function statusBadge(status){

    let cls = "";

    if(status === "Scheduled") cls = "badge-scheduled";
    if(status === "Ongoing") cls = "badge-ongoing";
    if(status === "Completed") cls = "badge-completed";
    if(status === "Cancelled") cls = "badge-cancelled";

    return `<span class="badge ${cls}">${status}</span>`;
}

function render(){

    const sessions = getSessions();

    const search = document.getElementById("search").value.toLowerCase();
    const status = document.getElementById("statusFilter").value;
    const term = document.getElementById("termFilter").value;
    const session = document.getElementById("sessionFilter").value;

    const filtered = sessions.filter(item => {

        const matchesSearch =
            item.name.toLowerCase().includes(search) ||
            item.id.toLowerCase().includes(search) ||
            item.classes.toLowerCase().includes(search);

        const matchesStatus = !status || item.status === status;
        const matchesTerm = !term || item.term === term;
        const matchesSession = !session || item.session === session;

        return matchesSearch &&
               matchesStatus &&
               matchesTerm &&
               matchesSession;
    });

    document.getElementById("totalSessions").textContent = sessions.length;

    document.getElementById("scheduledSessions").textContent =
        sessions.filter(x => x.status === "Scheduled").length;

    document.getElementById("ongoingSessions").textContent =
        sessions.filter(x => x.status === "Ongoing").length;

    document.getElementById("completedSessions").textContent =
        sessions.filter(x => x.status === "Completed").length;

    document.getElementById("resultCount").textContent =
        `${filtered.length} session${filtered.length !== 1 ? "s" : ""}`;

    const tbody = document.getElementById("examTable");

    if(filtered.length === 0){

        tbody.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="empty">
                        No exam sessions found.
                    </div>
                </td>
            </tr>
        `;

        return;
    }

    tbody.innerHTML = filtered.map(item => `

        <tr>

            <td>
                <div class="exam-title">${item.name}</div>
                <div class="exam-code">${item.id}</div>
            </td>

            <td>${item.session}</td>

            <td>${item.term}</td>

            <td>${formatDate(item.startDate)}</td>

            <td>${formatDate(item.endDate)}</td>

            <td>${item.classes}</td>

            <td>${statusBadge(item.status)}</td>

            <td>
                <div class="actions">

                    <a
                        href="exam-sessions-show.html?id=${item.id}"
                        class="action-btn"
                        title="View"
                    >👁</a>

                    <a
                        href="exam-sessions-edit.html?id=${item.id}"
                        class="action-btn"
                        title="Edit"
                    >✎</a>

                    <button
                        class="action-btn"
                        onclick="deleteSession('${item.id}')"
                        title="Delete"
                    >🗑</button>

                </div>
            </td>

        </tr>

    `).join("");
}

function deleteSession(id){

    const sessions = getSessions();

    const item = sessions.find(x => x.id === id);

    if(!item) return;

    if(!confirm(`Delete "${item.name}"?`)) return;

    const updated = sessions.filter(x => x.id !== id);

    localStorage.setItem(storageKey, JSON.stringify(updated));

    showToast("Exam session deleted successfully.");

    render();
}

function showToast(message){

    const toast = document.getElementById("toast");

    toast.textContent = message;
    toast.style.display = "block";

    setTimeout(() => {
        toast.style.display = "none";
    },2500);
}

document.getElementById("search").addEventListener("input", render);
document.getElementById("statusFilter").addEventListener("change", render);
document.getElementById("termFilter").addEventListener("change", render);
document.getElementById("sessionFilter").addEventListener("change", render);

document.getElementById("menuBtn").addEventListener("click",function(){

    document.getElementById("sidebar").classList.toggle("open");

});

render();
</script>

@endsection