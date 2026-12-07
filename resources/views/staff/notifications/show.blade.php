@extends('layouts/student')
@section('title', 'show notification')

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('admin/notification/show.css') }}">
    @section('content')

<div class="show-page">

    <header class="top-header">

        <div>

            <div class="breadcrumb">
                Notifications / Notification Details
            </div>

            <h1>Notification Details</h1>

        </div>


        <div class="header-actions">

            <a href="index.html" class="secondary-button">

                <span class="material-icons">
                    arrow_back
                </span>

                Back

            </a>



        </div>

    </header>


    <main class="content">

        <div class="details-grid">


            <!-- MAIN DETAILS -->

            <section class="details-card">

                <div class="notification-heading">

                    <div class="large-icon">
                        <span class="material-icons">
                            campaign
                        </span>
                    </div>

                    <div>

                        <span class="badge">
                            Announcement
                        </span>

                        <h2>
                            School Resumption Announcement
                        </h2>

                        <p>
                            Created on September 12, 2026 at 8:45 AM
                        </p>

                    </div>

                </div>


                <div class="message-box">

                    <h3>Notification Message</h3>

                    <p>
                        All students are reminded that the new academic
                        session begins on Monday, September 14, 2026.
                    </p>

                    <p>
                        Students are expected to report to school on time
                        and ensure that they have completed all registration
                        requirements before resumption.
                    </p>

                    <p>
                        Please contact the school administration if you
                        require additional information.
                    </p>

                </div>


                <div class="notification-info">

                    <div>

                        <span>Notification ID</span>

                        <strong>NOT-2026-00248</strong>

                    </div>


                    <div>

                        <span>Created By</span>

                        <strong>Chimako Chima</strong>

                    </div>


                    <div>

                        <span>Priority</span>

                        <strong class="important">
                            Important
                        </strong>

                    </div>


                    <div>

                        <span>Status</span>

                        <strong class="active-status">
                            Active
                        </strong>

                    </div>

                </div>

            </section>




             



        </div>



       

    </main>

</div>


<script src="{{asset('admin/notification/show.js') }}"></script>
@endsection