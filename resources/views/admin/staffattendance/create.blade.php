@extends('layouts/admin')
@section('title', 'create staff attendance')
    <link rel="stylesheet" href="{{asset('admin/staffAtt/style.css') }}">
    @section("content")



    <main class="main">

        
        <div class="content">

            <div class="page-heading">
                <div>
                    <div class="breadcrumb">
                        Staff Attendance / Mark Attendance
                    </div>
                    <h1>Mark Staff Attendance</h1>
                    <p>Record daily attendance for school staff.</p>
                </div>

                <a href="index.html" class="btn btn-light">
                    ← Back
                </a>
            </div>

            <form>

                <section class="card">

                    <div class="card-header">
                        <div>
                            <h2>Attendance Information</h2>
                            <p>Select the staff member and enter attendance details.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Staff Member <span>*</span></label>
                            <select>
                                <option>Select Staff Member</option>
                                <option>John Doe — STF-001</option>
                                <option>Mary Adams — STF-002</option>
                                <option>Robert Williams — STF-003</option>
                                <option>Sarah Adams — STF-004</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Attendance Date <span>*</span></label>
                            <input type="date" value="2026-08-27">
                        </div>

                        <div class="form-group">
                            <label>Status <span>*</span></label>
                            <select>
                                <option>Select Status</option>
                                <option>Present</option>
                                <option>Absent</option>
                                <option>Late</option>
                                <option>Leave</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Check In Time</label>
                            <input type="time">
                        </div>

                        <div class="form-group">
                            <label>Check Out Time</label>
                            <input type="time">
                        </div>

                        <div class="form-group">
                            <label>Attendance Type</label>
                            <select>
                                <option>Regular</option>
                                <option>Half Day</option>
                                <option>Work From Home</option>
                                <option>Official Duty</option>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label>Remarks</label>
                            <textarea placeholder="Enter attendance remarks..."></textarea>
                        </div>

                    </div>

                </section>

                <div class="form-actions">
                    <a href="index.html" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        Save Attendance
                    </button>
                </div>

            </form>

        </div>
    </main>
@endsection