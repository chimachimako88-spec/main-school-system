@extends('layouts/student')
@section('title', 'show academic year')
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Material Icons -->
    <link
        href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined"
        rel="stylesheet"
    >

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('admin/academic-year/show.css') }}">
    @section('content')

<!-- =====================================================
     MAIN
===================================================== -->

<div class="main">



    <!-- =================================================
         CONTENT
    ================================================= -->

    <main class="content">

        <!-- PAGE HEADER -->

        <div class="page-header">

            <div>

                <div class="breadcrumb">

                    <a href="academic-years.html">
                        Academic Years
                    </a>

                    <span class="material-icons-outlined">
                        chevron_right
                    </span>

                    <span>
                        2026/2027
                    </span>

                </div>

                <h1>
                    Academic Year Details
                </h1>

                <p>
                    View complete information about this academic year.
                </p>

            </div>


            <div class="header-actions">

                <a
                    href="academic-years.html"
                    class="btn btn-secondary"
                    id="backButton"
                >
                    <span class="material-icons-outlined">
                        arrow_back
                    </span>

                    Back
                </a>

                <a
                    href="academic-years-edit.html?id=AY-003"
                    class="btn btn-primary"
                    id="editButton"
                >
                    <span class="material-icons-outlined">
                        edit
                    </span>

                    Edit
                </a>

            </div>

        </div>


        <!-- =================================================
             TOP INFORMATION
        ================================================= -->

        <div class="overview-grid">

            <!-- Academic Year -->

            <div class="overview-card">

                <div class="overview-icon blue">
                    <span class="material-icons-outlined">
                        calendar_month
                    </span>
                </div>

                <div>

                    <span>
                        Academic Year
                    </span>

                    <strong id="academicYearName">
                        2026/2027
                    </strong>

                </div>

            </div>


            <!-- Status -->

            <div class="overview-card">

                <div class="overview-icon green">
                    <span class="material-icons-outlined">
                        check_circle
                    </span>
                </div>

                <div>

                    <span>
                        Status
                    </span>

                    <strong>
                        <span
                            class="badge active"
                            id="statusBadge"
                        >
                            Active
                        </span>
                    </strong>

                </div>

            </div>


            <!-- Current -->

            <div class="overview-card">

                <div class="overview-icon purple">
                    <span class="material-icons-outlined">
                        star
                    </span>
                </div>

                <div>

                    <span>
                        Current Session
                    </span>

                    <strong>
                        <span
                            class="badge current"
                            id="currentBadge"
                        >
                            Current
                        </span>
                    </strong>

                </div>

            </div>


            <!-- ID -->

            <div class="overview-card">

                <div class="overview-icon orange">
                    <span class="material-icons-outlined">
                        tag
                    </span>
                </div>

                <div>

                    <span>
                        Academic Year ID
                    </span>

                    <strong id="academicYearId">
                        AY-003
                    </strong>

                </div>

            </div>

        </div>


        <!-- =================================================
             DETAILS GRID
        ================================================= -->

        <div class="details-grid">


            <!-- LEFT COLUMN -->

            <section class="left-column">


                <!-- Academic Year Information -->

                <div class="card">

                    <div class="card-header">

                        <div>

                            <h3>
                                Academic Year Information
                            </h3>

                            <p>
                                Basic information about this academic session.
                            </p>

                        </div>

                        <span class="material-icons-outlined">
                            info
                        </span>

                    </div>


                    <div class="details">

                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    calendar_today
                                </span>

                                Academic Year
                            </div>

                            <div
                                class="detail-value"
                                id="detailName"
                            >
                                2026/2027
                            </div>

                        </div>


                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    event
                                </span>

                                Start Date
                            </div>

                            <div
                                class="detail-value"
                                id="startDate"
                            >
                                07 September 2026
                            </div>

                        </div>


                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    event
                                </span>

                                End Date
                            </div>

                            <div
                                class="detail-value"
                                id="endDate"
                            >
                                30 July 2027
                            </div>

                        </div>


                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    toggle_on
                                </span>

                                Status
                            </div>

                            <div class="detail-value">

                                <span
                                    class="badge active"
                                    id="detailStatus"
                                >
                                    Active
                                </span>

                            </div>

                        </div>


                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    star
                                </span>

                                Current Year
                            </div>

                            <div class="detail-value">

                                <span
                                    class="badge current"
                                    id="detailCurrent"
                                >
                                    Current
                                </span>

                            </div>

                        </div>


                        <div class="detail-row">

                            <div class="detail-label">
                                <span class="material-icons-outlined">
                                    fingerprint
                                </span>

                                Record ID
                            </div>

                            <div
                                class="detail-value"
                                id="detailId"
                            >
                                AY-003
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Description -->




                <!-- Session Timeline -->

                <div class="card">

                    <div class="card-header">

                        <div>

                            <h3>
                                Academic Session Timeline
                            </h3>

                            <p>
                                Important dates for this academic year.
                            </p>

                        </div>

                    </div>


                    <div class="timeline">

                        <div class="timeline-item">

                            <div class="timeline-icon start">
                                <span class="material-icons-outlined">
                                    play_arrow
                                </span>
                            </div>

                            <div>

                                <h4>
                                    Academic Year Starts
                                </h4>

                                <p>
                                    07 September 2026
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-item">

                            <div class="timeline-icon current-icon">
                                <span class="material-icons-outlined">
                                    school
                                </span>
                            </div>

                            <div>

                                <h4>
                                    Current Academic Session
                                </h4>

                                <p>
                                    2026/2027
                                </p>

                            </div>

                        </div>


                        <div class="timeline-line"></div>


                        <div class="timeline-item">

                            <div class="timeline-icon end">
                                <span class="material-icons-outlined">
                                    flag
                                </span>
                            </div>

                            <div>

                                <h4>
                                    Academic Year Ends
                                </h4>

                                <p>
                                    30 July 2027
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- RIGHT COLUMN -->

            <aside class="right-column">


                <!-- Status Card -->

                <div class="card status-card">

                    <div class="status-circle">

                        <span class="material-icons-outlined">
                            check
                        </span>

                    </div>

                    <h3>
                        Academic Year Active
                    </h3>

                    <p>
                        This is currently the active academic
                        session for the school.
                    </p>

                </div>


                <!-- Record Information -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Record Information
                        </h3>

                    </div>


                    <div class="record-details">

                        <div>

                            <span>
                                Created
                            </span>

                            <strong>
                                01 August 2026
                            </strong>

                        </div>


                        <div>

                            <span>
                                Created By
                            </span>

                            <strong>
                                Administrator
                            </strong>

                        </div>


                        <div>

                            <span>
                                Last Updated
                            </span>

                            <strong>
                                01 August 2026
                            </strong>

                        </div>


                        <div>

                            <span>
                                Year ID
                            </span>

                            <strong>
                                AY-003
                            </strong>

                        </div>

                    </div>

                </div>


                <!-- Actions -->

                <div class="card">

                    <div class="card-header">

                        <h3>
                            Actions
                        </h3>

                    </div>


                    <div class="actions">

                        <a
                            href="academic-years-edit.html?id=AY-003"
                            class="action edit"
                        >

                            <span class="material-icons-outlined">
                                edit
                            </span>

                            Edit Academic Year

                        </a>


                        <button
                            type="button"
                            class="action activate"
                            id="activateButton"
                        >

                            <span class="material-icons-outlined">
                                toggle_on
                            </span>

                            Set as Current

                        </button>


                        <button
                            type="button"
                            class="action delete"
                            id="deleteButton"
                        >

                            <span class="material-icons-outlined">
                                delete
                            </span>

                            Delete Academic Year

                        </button>

                    </div>

                </div>

            </aside>

        </div>

    </main>

</div>


<!-- =====================================================
     DELETE MODAL
===================================================== -->

<div
    class="modal-overlay"
    id="deleteModal"
>

    <div class="modal">

        <div class="modal-icon">

            <span class="material-icons-outlined">
                delete_forever
            </span>

        </div>

        <h2>
            Delete Academic Year?
        </h2>

        <p>
            Are you sure you want to delete the
            <strong>2026/2027</strong> academic year?
            This action cannot be undone.
        </p>


        <div class="modal-actions">

            <button
                type="button"
                class="btn btn-secondary"
                id="cancelDelete"
            >
                Cancel
            </button>

            <button
                type="button"
                class="btn btn-danger"
                id="confirmDelete"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="academic-years-show.js"></script>

@endsection