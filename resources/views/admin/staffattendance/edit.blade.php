@extends('layouts/admin')
@section("title", "edit staff attendance")
    <link rel="stylesheet" href="{{asset('admin/staffAtt/style.css') }}">
@section("content")

    <main class="main">

        <header class="topbar">
            <span class="page-location">
                Staff Attendance / Edit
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
                        Staff Attendance / Edit Attendance
                    </div>

                    <h1>Edit Attendance</h1>
                    <p>Update the staff attendance record.</p>
                </div>

                <a href="index.html" class="btn btn-light">
                    ← Back
                </a>
            </div>

            <form>

                <section class="card">

                    <div class="card-header">
                        <div>
                            <h2>Attendance Details</h2>
                            <p>Modify the information below.</p>
                        </div>

                        <span class="badge present">Present</span>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Staff Member</label>
                            <select>
                                <option>John Doe — STF-001</option>
                                <option>Mary Adams — STF-002</option>
                                <option>Robert Williams — STF-003</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Attendance Date</label>
                            <input type="date" value="2026-08-27">
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select>
                                <option selected>Present</option>
                                <option>Absent</option>
                                <option>Late</option>
                                <option>Leave</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Check In Time</label>
                            <input type="time" value="07:42">
                        </div>

                        <div class="form-group">
                            <label>Check Out Time</label>
                            <input type="time" value="16:15">
                        </div>

                        <div class="form-group">
                            <label>Attendance Type</label>
                            <select>
                                <option selected>Regular</option>
                                <option>Half Day</option>
                                <option>Work From Home</option>
                                <option>Official Duty</option>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label>Remarks</label>
                            <textarea>Staff reported on time and completed the regular working schedule.</textarea>
                        </div>

                    </div>

                </section>

                <div class="form-actions">
                    <a href="index.html" class="btn btn-light">Cancel</a>

                    <button type="submit" class="btn btn-primary">
                        Update Attendance
                    </button>
                </div>

            </form>

        </div>
    </main>
@endsection