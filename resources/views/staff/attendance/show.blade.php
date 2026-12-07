@extends('layouts/staff')
@section('title', 'show staff attendance')
    <link rel="stylesheet" href="{{asset('admin/staffAtt/style.css') }}">

@section("content")    
    
    <main class="main">

        <header class="topbar">

            <span class="page-location">
                Staff Attendance / Attendance Details
            </span>

            <div class="profile">
                <div class="avatar">AD</div>

                <div>
                    <strong>Admin User</strong>
                    <span>Administrator</span>
                </div>
            </div>

        </header>

        <div class="content">

            <div class="page-heading">

                <div>
                    <div class="breadcrumb">
                        Staff Attendance / Details
                    </div>

                    <h1>Attendance Details</h1>

                    <p>
                        View the complete attendance record for this staff member.
                    </p>
                </div>

                <div class="heading-actions">
                    <a href="index.html" class="btn btn-light">
                        ← Back
                    </a>

                    <a href="edit.html" class="btn btn-primary">
                        Edit Attendance
                    </a>
                </div>

            </div>

            <!-- Staff Profile -->
            <section class="card staff-profile-card">

                <div class="large-avatar">
                    JD
                </div>

                <div class="staff-profile-info">

                    <h2>John Doe</h2>

                    <p>Mathematics Teacher</p>

                    <div class="profile-meta">
                        <span>Staff No: <strong>STF-001</strong></span>
                        <span>Department: <strong>Teaching</strong></span>
                        <span>Email: <strong>john.doe@edumanage.com</strong></span>
                    </div>

                </div>

                <div class="profile-status">
                    <span class="badge present">Present</span>
                </div>

            </section>

            <!-- Attendance Summary -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Present Days</span>
                        <h2>21</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">✕</div>
                    <div>
                        <span>Absent Days</span>
                        <h2>1</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">◷</div>
                    <div>
                        <span>Late Days</span>
                        <h2>2</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">%</div>
                    <div>
                        <span>Attendance Rate</span>
                        <h2>95.8%</h2>
                    </div>
                </div>

            </section>

            <!-- Record Information -->
            <section class="card">

                <div class="card-header">
                    <div>
                        <h2>Attendance Record</h2>
                        <p>Detailed information about this attendance entry.</p>
                    </div>
                </div>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Staff Name</span>
                        <strong>John Doe</strong>
                    </div>

                    <div class="detail-item">
                        <span>Staff Number</span>
                        <strong>STF-001</strong>
                    </div>

                    <div class="detail-item">
                        <span>Department</span>
                        <strong>Teaching</strong>
                    </div>

                    <div class="detail-item">
                        <span>Attendance Date</span>
                        <strong>27 August 2026</strong>
                    </div>

                    <div class="detail-item">
                        <span>Status</span>
                        <strong>
                            <span class="badge present">Present</span>
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Attendance Type</span>
                        <strong>Regular</strong>
                    </div>

                    <div class="detail-item">
                        <span>Check In</span>
                        <strong>07:42 AM</strong>
                    </div>

                    <div class="detail-item">
                        <span>Check Out</span>
                        <strong>04:15 PM</strong>
                    </div>

                    <div class="detail-item">
                        <span>Working Hours</span>
                        <strong>8h 33m</strong>
                    </div>

                    <div class="detail-item">
                        <span>Recorded By</span>
                        <strong>Admin User</strong>
                    </div>

                    <div class="detail-item full-detail">
                        <span>Remarks</span>
                        <strong>
                            Staff reported on time and completed the regular
                            working schedule.
                        </strong>
                    </div>

                </div>

            </section>

            <!-- Attendance History -->
            <section class="card">

                <div class="card-header">
                    <div>
                        <h2>Recent Attendance History</h2>
                        <p>Recent attendance records for John Doe.</p>
                    </div>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Working Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>27 Aug 2026</td>
                                <td>07:42 AM</td>
                                <td>04:15 PM</td>
                                <td>8h 33m</td>
                                <td>
                                    <span class="badge present">Present</span>
                                </td>
                            </tr>

                            <tr>
                                <td>26 Aug 2026</td>
                                <td>07:55 AM</td>
                                <td>04:10 PM</td>
                                <td>8h 15m</td>
                                <td>
                                    <span class="badge present">Present</span>
                                </td>
                            </tr>

                            <tr>
                                <td>25 Aug 2026</td>
                                <td>08:21 AM</td>
                                <td>04:05 PM</td>
                                <td>7h 44m</td>
                                <td>
                                    <span class="badge late">Late</span>
                                </td>
                            </tr>

                            <tr>
                                <td>24 Aug 2026</td>
                                <td>07:48 AM</td>
                                <td>04:20 PM</td>
                                <td>8h 32m</td>
                                <td>
                                    <span class="badge present">Present</span>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>
@endsection