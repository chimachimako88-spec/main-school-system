@extends('layouts/student')
@section('title', 'show annoucement')
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f5f7fb;
    color: #1f2937;
}

.page {
    max-width: 1000px;
    margin: auto;
    padding: 35px 20px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header h1 {
    font-size: 27px;
}

.btn {
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
}

.back {
    background: white;
    color: #374151;
    border: 1px solid #d1d5db;
}

.card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 32px;
}

.title-section {
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 25px;
    margin-bottom: 25px;
}

.title-section h2 {
    font-size: 25px;
    color: #111827;
    margin-bottom: 15px;
}

.meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    color: #6b7280;
    font-size: 13px;
}

.badge {
    background: #dcfce7;
    color: #166534;
    padding: 5px 11px;
    border-radius: 20px;
    font-weight: 600;
}

.details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.detail {
    background: #f9fafb;
    padding: 16px;
    border-radius: 8px;
}

.detail span {
    display: block;
    color: #6b7280;
    font-size: 12px;
    margin-bottom: 6px;
}

.detail strong {
    font-size: 14px;
    color: #111827;
}

.message {
    line-height: 1.8;
    color: #374151;
    font-size: 15px;
}

.message h3 {
    margin-bottom: 15px;
    color: #111827;
}

.message p {
    margin-bottom: 15px;
}

.footer-actions {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.edit {
    background: #2563eb;
    color: white;
}

.delete {
    background: #fee2e2;
    color: #dc2626;
}

@media (max-width: 700px) {

    .header {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .details {
        grid-template-columns: 1fr;
    }

    .card {
        padding: 22px;
    }

    .footer-actions {
        flex-direction: column;
    }

    .footer-actions .btn {
        text-align: center;
    }
}
</style>
@section('content')


<div class="page">

    <div class="headerr">

        <a href="index.html" class="btn back">
            ← Back to Announcements
        </a>

    </div>

    <div class="card">

        <div class="title-section">

            <h2>Mid-Term Examination Schedule</h2>

            <div class="meta">
                <span>Published by: Admin</span>
                <span>20 August 2026</span>
                <span class="badge">Published</span>
            </div>

        </div>

        <div class="details">

            <div class="detail">
                <span>Audience</span>
                <strong>All Students</strong>
            </div>

            <div class="detail">
                <span>Published Date</span>
                <strong>20 August 2026</strong>
            </div>

            <div class="detail">
                <span>Expiry Date</span>
                <strong>30 August 2026</strong>
            </div>

        </div>

        <div class="message">

            <h3>Announcement Message</h3>

            <p>
                Dear Students,
            </p>

            <p>
                This is to inform all students that the mid-term
                examination will commence according to the approved
                examination timetable.
            </p>

            <p>
                Students are advised to prepare adequately and ensure
                that all outstanding requirements are completed before
                the examination date.
            </p>

            <p>
                Please contact the academic office if you require
                additional information regarding the examination.
            </p>

            <p>
                Thank you.
            </p>

        </div>

        <div class="footer-actions">

            <a href="edit.html" class="btn edit">
                Edit Announcement
            </a>

            <a href="#" class="btn delete">
                Delete Announcement
            </a>

        </div>

    </div>

</div>

@endsection