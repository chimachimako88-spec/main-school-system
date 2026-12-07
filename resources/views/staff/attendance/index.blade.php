@extends('layouts/staff')
@section("title", "staff attendance")
    <link rel="stylesheet" href="{{asset('admin/staffAtt/style.css') }}">
    @section("content")
       

    <!-- Main -->
    <main class="main">

        

        <div class="content">

            <!-- Page Heading -->
            <div class="page-heading">
                <div>
                    <h1>Staff Attendance</h1>
                    <p>Track and manage staff attendance records.</p>
                </div>

                <a href="create.html" class="btn btn-primary">
                    + Mark Attendance
                </a>
            </div>

            <!-- Statistics -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">👥</div>
                    <div>
                        <span>Total Staff</span>
                        <h2>48</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Present Today</span>
                        <h2>42</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">✕</div>
                    <div>
                        <span>Absent Today</span>
                        <h2>4</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">◷</div>
                    <div>
                        <span>Late Today</span>
                        <h2>2</h2>
                    </div>
                </div>

            </section>

            <!-- Attendance Table -->
            <section class="card">

                <div class="card-header">
                    <div>
                        <h2>Attendance Records</h2>
                        <p>View attendance records for your school staff.</p>
                    </div>
                </div>

                <!-- Filters -->
                <div class="filters">

                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" value="2026-08-27">
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <select>
                            <option>All Departments</option>
                            <option>Administration</option>
                            <option>Teaching</option>
                            <option>Finance</option>
                            <option>Security</option>
                            <option>Maintenance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select>
                            <option>All Status</option>
                            <option>Present</option>
                            <option>Absent</option>
                            <option>Late</option>
                            <option>Leave</option>
                        </select>
                    </div>

                    <div class="form-group search-box">
                        <label>Search</label>
                        <input type="text" placeholder="Search staff...">
                    </div>

                    <button class="btn btn-secondary filter-btn">
                        Filter
                    </button>

                </div>

                <!-- Table -->
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Staff</th>
                                <th>Staff No.</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <div class="staff-info">
                                        <div class="staff-avatar">JD</div>
                                        <div>
                                            <strong>John Doe</strong>
                                            <span>Teacher</span>
                                        </div>
                                    </div>
                                </td>
                                <td>STF-001</td>
                                <td>Teaching</td>
                                <td>27 Aug 2026</td>
                                <td>07:42 AM</td>
                                <td>04:15 PM</td>
                                <td>
                                    <span class="badge present">Present</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="show.html" class="view">View</a>
                                        <a href="edit.html" class="edit">Edit</a>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="staff-info">
                                        <div class="staff-avatar purple">MA</div>
                                        <div>
                                            <strong>Mary Adams</strong>
                                            <span>Accountant</span>
                                        </div>
                                    </div>
                                </td>
                                <td>STF-002</td>
                                <td>Finance</td>
                                <td>27 Aug 2026</td>
                                <td>08:03 AM</td>
                                <td>04:30 PM</td>
                                <td>
                                    <span class="badge present">Present</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="show.html" class="view">View</a>
                                        <a href="edit.html" class="edit">Edit</a>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="staff-info">
                                        <div class="staff-avatar orange">RW</div>
                                        <div>
                                            <strong>Robert Williams</strong>
                                            <span>Teacher</span>
                                        </div>
                                    </div>
                                </td>
                                <td>STF-003</td>
                                <td>Teaching</td>
                                <td>27 Aug 2026</td>
                                <td>08:26 AM</td>
                                <td>04:10 PM</td>
                                <td>
                                    <span class="badge late">Late</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="show.html" class="view">View</a>
                                        <a href="edit.html" class="edit">Edit</a>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="staff-info">
                                        <div class="staff-avatar green">SA</div>
                                        <div>
                                            <strong>Sarah Adams</strong>
                                            <span>Administrator</span>
                                        </div>
                                    </div>
                                </td>
                                <td>STF-004</td>
                                <td>Administration</td>
                                <td>27 Aug 2026</td>
                                <td>—</td>
                                <td>—</td>
                                <td>
                                    <span class="badge absent">Absent</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="show.html" class="view">View</a>
                                        <a href="edit.html" class="edit">Edit</a>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <span>Showing 1–4 of 48 records</span>

                    <div class="pages">
                        <button>‹</button>
                        <button class="current">1</button>
                        <button>2</button>
                        <button>3</button>
                        <button>4</button>
                        <button>›</button>
                    </div>
                </div>

            </section>

        </div>
    </main>
@endsection