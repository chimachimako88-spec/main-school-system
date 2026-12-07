@extends('layouts/staff')
@section('title', 'notifications')
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin/notification/index.css') }}">
    @section('content')
    <!-- Main -->
    <main class="main-content">

        <!-- Header -->
        <header class="topbarr">


          

           
        </header>


        <!-- Content -->
        <section class="content">

            <!-- Statistics -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">
                        <span class="material-icons">notifications</span>
                    </div>

                    <div>
                        <span>Total Notifications</span>
                        <h2>248</h2>
                    </div>
                </div>


                <div class="stat-card">
                    <div class="stat-icon orange">
                        <span class="material-icons">mark_email_unread</span>
                    </div>

                    <div>
                        <span>Unread</span>
                        <h2>18</h2>
                    </div>
                </div>


                <div class="stat-card">
                    <div class="stat-icon green">
                        <span class="material-icons">mark_email_read</span>
                    </div>

                    <div>
                        <span>Read</span>
                        <h2>230</h2>
                    </div>
                </div>


                <div class="stat-card">
                    <div class="stat-icon purple">
                        <span class="material-icons">send</span>
                    </div>

                    <div>
                        <span>Sent This Month</span>
                        <h2>42</h2>
                    </div>
                </div>

            </div>


            <!-- Notification Card -->
            <div class="notification-card">

                <div class="card-header">

                    <div>
                        <h2>All Notifications</h2>
                        <p>View and manage notifications sent to users.</p>
                    </div>

                    <a href="create.html" class="primary-button">
                        <span class="material-icons">add</span>
                        Create Notification
                    </a>

                </div>


                <!-- Tabs -->
                <div class="notification-tabs">

                    <button class="tab active" data-filter="all">
                        All
                        <span>248</span>
                    </button>

                    <button class="tab" data-filter="unread">
                        Unread
                        <span>18</span>
                    </button>

                    <button class="tab" data-filter="read">
                        Read
                        <span>230</span>
                    </button>

                </div>


                <!-- Toolbar -->
                <div class="toolbar">

                    <div class="search-box">

                        <span class="material-icons">search</span>

                        <input
                            type="text"
                            id="notificationSearch"
                            data-filter-target="#notificationList"
                            placeholder="Search notifications..."
                            aria-label="Search notifications"
                        >

                    </div>


                    <select id="typeFilter">

                        <option value="all">All Types</option>
                        <option value="announcement">Announcement</option>
                        <option value="payment">Payment</option>
                        <option value="attendance">Attendance</option>
                        <option value="academic">Academic</option>
                        <option value="system">System</option>

                    </select>


                    <select id="recipientFilter">

                        <option value="all">All Recipients</option>
                        <option value="students">Students</option>
                        <option value="teachers">Teachers</option>
                        <option value="parents">Parents</option>
                        <option value="staff">Staff</option>
                        <option value="all-users">All Users</option>

                    </select>

                </div>


                <!-- Notifications -->
                <div class="notification-list" id="notificationList">


                    <!-- Notification 1 -->
                    <div
                        class="notification-item unread"
                        data-status="unread"
                        data-type="announcement"
                        data-recipient="students"
                    >

                        <div class="notification-icon announcement">
                            <span class="material-icons">campaign</span>
                        </div>

                        <div class="notification-body">

                            <div class="notification-title-row">

                                <h3>School Resumption Announcement</h3>

                                <span class="status-badge unread-badge">
                                    Unread
                                </span>

                            </div>

                            <p>
                                All students are reminded that the new academic
                                session begins on Monday, September 14, 2026.
                            </p>

                            <div class="notification-meta">

                                <span>
                                    <span class="material-icons">group</span>
                                    Students
                                </span>

                                <span>
                                    <span class="material-icons">schedule</span>
                                    10 minutes ago
                                </span>

                                <span class="type-label">
                                    Announcement
                                </span>

                            </div>

                        </div>

                        <div class="notification-actions">

                            <button
                                class="action-button mark-read"
                                title="Mark as read"
                            >
                                <span class="material-icons">
                                    mark_email_read
                                </span>
                            </button>

                            <a
                                href="show.html"
                                class="action-button"
                                title="View"
                            >
                                <span class="material-icons">visibility</span>
                            </a>

                            <a
                                href="edit.html"
                                class="action-button"
                                title="Edit"
                            >
                                <span class="material-icons">edit</span>
                            </a>

                            <button
                                class="action-button delete-button"
                                title="Delete"
                            >
                                <span class="material-icons">delete</span>
                            </button>

                        </div>

                    </div>


                    <!-- Notification 2 -->
                    <div
                        class="notification-item unread"
                        data-status="unread"
                        data-type="payment"
                        data-recipient="parents"
                    >

                        <div class="notification-icon payment">
                            <span class="material-icons">payments</span>
                        </div>

                        <div class="notification-body">

                            <div class="notification-title-row">

                                <h3>School Fees Payment Reminder</h3>

                                <span class="status-badge unread-badge">
                                    Unread
                                </span>

                            </div>

                            <p>
                                Parents are reminded to complete outstanding
                                school fee payments before the deadline.
                            </p>

                            <div class="notification-meta">

                                <span>
                                    <span class="material-icons">group</span>
                                    Parents
                                </span>

                                <span>
                                    <span class="material-icons">schedule</span>
                                    1 hour ago
                                </span>

                                <span class="type-label">
                                    Payment
                                </span>

                            </div>

                        </div>

                        <div class="notification-actions">

                            <button class="action-button mark-read">
                                <span class="material-icons">
                                    mark_email_read
                                </span>
                            </button>

                            <a href="show.html" class="action-button">
                                <span class="material-icons">visibility</span>
                            </a>

                            <a href="edit.html" class="action-button">
                                <span class="material-icons">edit</span>
                            </a>

                            <button class="action-button delete-button">
                                <span class="material-icons">delete</span>
                            </button>

                        </div>

                    </div>


                    <!-- Notification 3 -->
                    <div
                        class="notification-item read"
                        data-status="read"
                        data-type="attendance"
                        data-recipient="parents"
                    >

                        <div class="notification-icon attendance">
                            <span class="material-icons">event_available</span>
                        </div>

                        <div class="notification-body">

                            <div class="notification-title-row">

                                <h3>Attendance Alert</h3>

                                <span class="status-badge read-badge">
                                    Read
                                </span>

                            </div>

                            <p>
                                Your child's attendance record has been updated
                                for the current week.
                            </p>

                            <div class="notification-meta">

                                <span>
                                    <span class="material-icons">group</span>
                                    Parents
                                </span>

                                <span>
                                    <span class="material-icons">schedule</span>
                                    Yesterday
                                </span>

                                <span class="type-label">
                                    Attendance
                                </span>

                            </div>

                        </div>

                        <div class="notification-actions">

                            <button class="action-button mark-unread">
                                <span class="material-icons">
                                    mark_email_unread
                                </span>
                            </button>

                            <a href="show.html" class="action-button">
                                <span class="material-icons">visibility</span>
                            </a>

                            <a href="edit.html" class="action-button">
                                <span class="material-icons">edit</span>
                            </a>

                            <button class="action-button delete-button">
                                <span class="material-icons">delete</span>
                            </button>

                        </div>

                    </div>


                    <!-- Notification 4 -->
                    <div
                        class="notification-item read"
                        data-status="read"
                        data-type="academic"
                        data-recipient="students"
                    >

                        <div class="notification-icon academic">
                            <span class="material-icons">school</span>
                        </div>

                        <div class="notification-body">

                            <div class="notification-title-row">

                                <h3>Examination Timetable Released</h3>

                                <span class="status-badge read-badge">
                                    Read
                                </span>

                            </div>

                            <p>
                                The first term examination timetable is now
                                available for students.
                            </p>

                            <div class="notification-meta">

                                <span>
                                    <span class="material-icons">group</span>
                                    Students
                                </span>

                                <span>
                                    <span class="material-icons">schedule</span>
                                    2 days ago
                                </span>

                                <span class="type-label">
                                    Academic
                                </span>

                            </div>

                        </div>

                        <div class="notification-actions">

                            <button class="action-button mark-unread">
                                <span class="material-icons">
                                    mark_email_unread
                                </span>
                            </button>

                            <a href="show.html" class="action-button">
                                <span class="material-icons">visibility</span>
                            </a>

                            <a href="edit.html" class="action-button">
                                <span class="material-icons">edit</span>
                            </a>

                            <button class="action-button delete-button">
                                <span class="material-icons">delete</span>
                            </button>

                        </div>

                    </div>


                    <!-- Notification 5 -->
                    <div
                        class="notification-item read"
                        data-status="read"
                        data-type="system"
                        data-recipient="all-users"
                    >

                        <div class="notification-icon system">
                            <span class="material-icons">settings</span>
                        </div>

                        <div class="notification-body">

                            <div class="notification-title-row">

                                <h3>System Maintenance</h3>

                                <span class="status-badge read-badge">
                                    Read
                                </span>

                            </div>

                            <p>
                                The school management system will undergo
                                scheduled maintenance this weekend.
                            </p>

                            <div class="notification-meta">

                                <span>
                                    <span class="material-icons">group</span>
                                    All Users
                                </span>

                                <span>
                                    <span class="material-icons">schedule</span>
                                    3 days ago
                                </span>

                                <span class="type-label">
                                    System
                                </span>

                            </div>

                        </div>

                        <div class="notification-actions">

                            <button class="action-button mark-unread">
                                <span class="material-icons">
                                    mark_email_unread
                                </span>
                            </button>

                            <a href="show.html" class="action-button">
                                <span class="material-icons">visibility</span>
                            </a>

                            <a href="edit.html" class="action-button">
                                <span class="material-icons">edit</span>
                            </a>

                            <button class="action-button delete-button">
                                <span class="material-icons">delete</span>
                            </button>

                        </div>

                    </div>

                </div>


                <!-- Pagination -->
                <div class="pagination">

                    <span>
                        Showing 1–5 of 248 notifications
                    </span>

                    <div class="pagination-buttons">

                        <button disabled>
                            <span class="material-icons">
                                chevron_left
                            </span>
                        </button>

                        <button class="current">1</button>
                        <button>2</button>
                        <button>3</button>
                        <button>4</button>

                        <button>
                            <span class="material-icons">
                                chevron_right
                            </span>
                        </button>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>


<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">

    <div class="delete-modal">

        <div class="delete-icon">
            <span class="material-icons">delete_forever</span>
        </div>

        <h2>Delete Notification?</h2>

        <p>
            Are you sure you want to delete this notification?
            This action cannot be undone.
        </p>

        <div class="modal-actions">

            <button id="cancelDelete" class="cancel-button">
                Cancel
            </button>

            <button id="confirmDelete" class="danger-button">
                Delete Notification
            </button>

        </div>

    </div>

</div>


<script src="{{asset('admin/notification/index.js') }}"></script>

@endsection