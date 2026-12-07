@extends('layouts/student')
@section('title', 'show event')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined"
          rel="stylesheet">

    <link rel="stylesheet" href="{{asset('admin/events/index.css')}}">
    @section('content')

           

         
    <!-- MAIN -->

    <main class="main">


        <section class="content">


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <div class="breadcrumb">

                        Events

                        <span class="material-icons-outlined">
                            chevron_right
                        </span>

                        Event Details

                    </div>


                    <h1>
                        Event Details
                    </h1>


                    <p>
                        View complete information about this event.
                    </p>

                </div>


                <div class="header-buttons">

                    <a href="events-edit.html"
                       class="secondary-btn">

                        <span class="material-icons-outlined">
                            edit
                        </span>

                        Edit

                    </a>


                    <a href="events-index.html"
                       class="cancel-btn">

                        Back to Events

                    </a>

                </div>

            </div>


            <!-- EVENT DETAILS -->

            <div class="event-show-grid">


                <!-- MAIN EVENT -->

                <div class="event-main-card">

                    <div class="event-cover">

                        <div class="large-event-icon">

                            <span class="material-icons-outlined">
                                school
                            </span>

                        </div>

                    </div>


                    <div class="event-main-content">


                        <div class="event-title-row">

                            <div>

                                <span class="badge academic">
                                    Academic
                                </span>

                                <h2>
                                    Mid-Term Examination
                                </h2>

                            </div>


                            <span class="status upcoming">
                                Upcoming
                            </span>

                        </div>


                        <p class="event-description">

                            The mid-term examination will be conducted
                            for all eligible students. Students are
                            expected to arrive at least 30 minutes before
                            the examination begins.

                        </p>


                        <!-- EVENT INFORMATION -->

                        <div class="event-info-grid">


                            <div class="info-item">

                                <div class="info-icon blue">

                                    <span class="material-icons-outlined">
                                        calendar_month
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Event Date
                                    </small>

                                    <strong>
                                        September 15, 2026
                                    </strong>

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-icon purple">

                                    <span class="material-icons-outlined">
                                        schedule
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Time
                                    </small>

                                    <strong>
                                        9:00 AM - 12:00 PM
                                    </strong>

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-icon orange">

                                    <span class="material-icons-outlined">
                                        location_on
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Location
                                    </small>

                                    <strong>
                                        School Hall
                                    </strong>

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-icon green">

                                    <span class="material-icons-outlined">
                                        person
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Organizer
                                    </small>

                                    <strong>
                                        Academic Department
                                    </strong>

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-icon blue">

                                    <span class="material-icons-outlined">
                                        groups
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Target Audience
                                    </small>

                                    <strong>
                                        Students
                                    </strong>

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-icon purple">

                                    <span class="material-icons-outlined">
                                        tag
                                    </span>

                                </div>

                                <div>

                                    <small>
                                        Event ID
                                    </small>

                                    <strong>
                                        EVT-001
                                    </strong>

                                </div>

                            </div>


                        </div>


                        <!-- DESCRIPTION -->

                        <div class="description-section">

                            <h3>
                                About This Event
                            </h3>

                            <p>

                                This examination is part of the
                                academic assessment program for the
                                current academic year. All students
                                are expected to participate according
                                to the examination timetable.

                            </p>

                        </div>


                        <!-- ATTACHMENTS -->

                        <div class="description-section">

                            <h3>
                                Attachments
                            </h3>


                            <div class="attachment">

                                <div class="attachment-icon">

                                    <span class="material-icons-outlined">
                                        picture_as_pdf
                                    </span>

                                </div>


                                <div>

                                    <strong>
                                        Examination Timetable.pdf
                                    </strong>

                                    <small>
                                        PDF • 245 KB
                                    </small>

                                </div>


                                <button class="download-btn">

                                    <span class="material-icons-outlined">
                                        download
                                    </span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- RIGHT SIDE -->

                <div class="event-side">


                    <!-- QUICK INFO -->

                    <div class="side-card">

                        <h3>
                            Event Summary
                        </h3>


                        <div class="summary-item">

                            <span>
                                Created By
                            </span>

                            <strong>
                                Admin
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Created Date
                            </span>

                            <strong>
                                01 Sep 2026
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Last Updated
                            </span>

                            <strong>
                                04 Sep 2026
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Status
                            </span>

                            <strong class="green-text">
                                Upcoming
                            </strong>

                        </div>

                    </div>


                    <!-- ACTIONS -->

                    <div class="side-card">

                        <h3>
                            Actions
                        </h3>


                        <a href="events-edit.html"
                           class="side-action">

                            <span class="material-icons-outlined">
                                edit
                            </span>

                            Edit Event

                        </a>


                        <button class="side-action delete-event">

                            <span class="material-icons-outlined">
                                delete
                            </span>

                            Delete Event

                        </button>


                        <button class="side-action">

                            <span class="material-icons-outlined">
                                print
                            </span>

                            Print Details

                        </button>

                    </div>

                </div>

            </div>

        </section>

    </main>


<script src="{{asset('admin/events/index.js')}}"></script>
@endsection
