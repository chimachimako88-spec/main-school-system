@extends('layouts/student')
@section('title', 'events index')

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined">

    <link rel="stylesheet" href="{{ asset('admin/events/index.css') }}">
    @section('content')

    <!-- MAIN -->
    <main class="main">

        <!-- CONTENT -->
        <section class="content">

            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <div class="breadcrumb">

                        Dashboard

                        <span class="material-icons-outlined">
                            chevron_right
                        </span>

                        Events

                    </div>

                    <h1>Events</h1>

                    <p>
                        Manage school activities, programs,
                        meetings and special events.
                    </p>

                </div>


                <a href="events-create.html"
                   class="primary-btn">

                    <span class="material-icons-outlined">
                        add
                    </span>

                    Create Event

                </a>

            </div>


            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-icon blue">
                        <span class="material-icons-outlined">
                            event
                        </span>
                    </div>

                    <div>
                        <span>Total Events</span>
                        <h2>24</h2>
                        <small class="positive">
                            +5 this month
                        </small>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon green">
                        <span class="material-icons-outlined">
                            event_available
                        </span>
                    </div>

                    <div>
                        <span>Upcoming</span>
                        <h2>12</h2>
                        <small>Scheduled events</small>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon orange">
                        <span class="material-icons-outlined">
                            today
                        </span>
                    </div>

                    <div>
                        <span>Today</span>
                        <h2>2</h2>
                        <small>Events today</small>
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon purple">
                        <span class="material-icons-outlined">
                            check_circle
                        </span>
                    </div>

                    <div>
                        <span>Completed</span>
                        <h2>10</h2>
                        <small>This academic year</small>
                    </div>

                </div>

            </div>


            <!-- FILTER BAR -->

            <div class="event-list-section">

                <div class="section-heading">

                    <div>
                        <h2>All Events</h2>
                        <p>
                            View and manage all school events.
                        </p>
                    </div>


                    <div class="filters">

                        <select id="categoryFilter">

                            <option value="all">
                                All Categories
                            </option>

                            <option value="academic">
                                Academic
                            </option>

                            <option value="meeting">
                                Meeting
                            </option>

                            <option value="sports">
                                Sports
                            </option>

                            <option value="cultural">
                                Cultural
                            </option>

                            <option value="holiday">
                                Holiday
                            </option>

                        </select>


                        <select id="statusFilter">

                            <option value="all">
                                All Status
                            </option>

                            <option value="upcoming">
                                Upcoming
                            </option>

                            <option value="completed">
                                Completed
                            </option>

                        </select>

                    </div>

                </div>


                <!-- TABLE -->

                <div class="table-container">

                    <table id="eventsTable">

                        <thead>

                            <tr>

                                <th>EVENT</th>
                                <th>CATEGORY</th>
                                <th>DATE</th>
                                <th>TIME</th>
                                <th>LOCATION</th>
                                <th>STATUS</th>
                                <th>ACTION</th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr data-category="academic"
                                data-status="upcoming">

                                <td>

                                    <div class="table-event">

                                        <div class="small-event-icon blue">

                                            <span class="material-icons-outlined">
                                                school
                                            </span>

                                        </div>

                                        <div>

                                            <strong>
                                                Mid-Term Examination
                                            </strong>

                                            <small>
                                                Academic activity
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <span class="badge academic">
                                        Academic
                                    </span>
                                </td>


                                <td>
                                    15 Sep 2026
                                </td>


                                <td>
                                    9:00 AM
                                </td>


                                <td>
                                    School Hall
                                </td>


                                <td>
                                    <span class="status upcoming">
                                        Upcoming
                                    </span>
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="events-show.html"
                                           class="action-btn view">

                                            <span class="material-icons-outlined">
                                                visibility
                                            </span>

                                        </a>


                                        <a href="events-edit.html"
                                           class="action-btn edit">

                                            <span class="material-icons-outlined">
                                                edit
                                            </span>

                                        </a>


                                        <button class="action-btn delete">

                                            <span class="material-icons-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-category="meeting"
                                data-status="upcoming">

                                <td>

                                    <div class="table-event">

                                        <div class="small-event-icon purple">

                                            <span class="material-icons-outlined">
                                                groups
                                            </span>

                                        </div>

                                        <div>

                                            <strong>
                                                Parents Teachers Meeting
                                            </strong>

                                            <small>
                                                Parent engagement
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <span class="badge meeting">
                                        Meeting
                                    </span>
                                </td>


                                <td>
                                    20 Sep 2026
                                </td>


                                <td>
                                    10:00 AM
                                </td>


                                <td>
                                    Conference Hall
                                </td>


                                <td>
                                    <span class="status upcoming">
                                        Upcoming
                                    </span>
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="events-show.html"
                                           class="action-btn view">

                                            <span class="material-icons-outlined">
                                                visibility
                                            </span>

                                        </a>

                                        <a href="events-edit.html"
                                           class="action-btn edit">

                                            <span class="material-icons-outlined">
                                                edit
                                            </span>

                                        </a>

                                        <button class="action-btn delete">

                                            <span class="material-icons-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-category="sports"
                                data-status="upcoming">

                                <td>

                                    <div class="table-event">

                                        <div class="small-event-icon orange">

                                            <span class="material-icons-outlined">
                                                sports_soccer
                                            </span>

                                        </div>

                                        <div>

                                            <strong>
                                                Inter-House Sports
                                            </strong>

                                            <small>
                                                Sports activity
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <span class="badge sports">
                                        Sports
                                    </span>
                                </td>


                                <td>
                                    25 Sep 2026
                                </td>


                                <td>
                                    8:00 AM
                                </td>


                                <td>
                                    School Field
                                </td>


                                <td>
                                    <span class="status upcoming">
                                        Upcoming
                                    </span>
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="events-show.html"
                                           class="action-btn view">

                                            <span class="material-icons-outlined">
                                                visibility
                                            </span>

                                        </a>

                                        <a href="events-edit.html"
                                           class="action-btn edit">

                                            <span class="material-icons-outlined">
                                                edit
                                            </span>

                                        </a>

                                        <button class="action-btn delete">

                                            <span class="material-icons-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-category="cultural"
                                data-status="upcoming">

                                <td>

                                    <div class="table-event">

                                        <div class="small-event-icon green">

                                            <span class="material-icons-outlined">
                                                celebration
                                            </span>

                                        </div>

                                        <div>

                                            <strong>
                                                Cultural Day
                                            </strong>

                                            <small>
                                                School celebration
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <span class="badge cultural">
                                        Cultural
                                    </span>
                                </td>


                                <td>
                                    30 Sep 2026
                                </td>


                                <td>
                                    11:00 AM
                                </td>


                                <td>
                                    School Auditorium
                                </td>


                                <td>
                                    <span class="status upcoming">
                                        Upcoming
                                    </span>
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="events-show.html"
                                           class="action-btn view">

                                            <span class="material-icons-outlined">
                                                visibility
                                            </span>

                                        </a>

                                        <a href="events-edit.html"
                                           class="action-btn edit">

                                            <span class="material-icons-outlined">
                                                edit
                                            </span>

                                        </a>

                                        <button class="action-btn delete">

                                            <span class="material-icons-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-category="academic"
                                data-status="completed">

                                <td>

                                    <div class="table-event">

                                        <div class="small-event-icon blue">

                                            <span class="material-icons-outlined">
                                                assignment
                                            </span>

                                        </div>

                                        <div>

                                            <strong>
                                                Student Orientation
                                            </strong>

                                            <small>
                                                Academic activity
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    <span class="badge academic">
                                        Academic
                                    </span>
                                </td>


                                <td>
                                    05 Sep 2026
                                </td>


                                <td>
                                    9:00 AM
                                </td>


                                <td>
                                    School Hall
                                </td>


                                <td>
                                    <span class="status completed">
                                        Completed
                                    </span>
                                </td>


                                <td>

                                    <div class="actions">

                                        <a href="events-show.html"
                                           class="action-btn view">

                                            <span class="material-icons-outlined">
                                                visibility
                                            </span>

                                        </a>

                                        <a href="events-edit.html"
                                           class="action-btn edit">

                                            <span class="material-icons-outlined">
                                                edit
                                            </span>

                                        </a>

                                        <button class="action-btn delete">

                                            <span class="material-icons-outlined">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

<script src="{{ asset('admin/events/index.js') }}"></script>
@endsection
