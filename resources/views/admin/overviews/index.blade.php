@extends('layouts.admin')
@section('title', 'overview')
@section('content')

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

      

        /* MAIN */
        .main {
            width: 100%;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h2 {
            font-size: 20px;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .btn {
            border: none;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* KPI CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .card h3 {
            font-size: 28px;
            margin: 15px 0 5px;
        }

        .card p {
            color: #6b7280;
            font-size: 13px;
        }

        .growth {
            color: #16a34a;
            font-size: 12px;
        }

        /* CONTENT GRID */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .panel-header h2 {
            font-size: 17px;
        }

        .panel-header a {
            color: #2563eb;
            font-size: 13px;
            text-decoration: none;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            padding: 13px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        /* QUICK ACTIONS */
        .actions {
            display: grid;
            gap: 12px;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            text-decoration: none;
            color: #374151;
            font-size: 13px;
        }

        .action:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .action-icon {
            width: 35px;
            height: 35px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .content {
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>


      
    <div class="main">

        <header class="topbar">
            <h2>School Overview</h2>

            <div class="user">
                <div>
                    <strong>Admin</strong><br>
                    <small>Administrator</small>
                </div>
                <div class="avatar">A</div>
            </div>
        </header>

        <section class="content">

            <div class="page-header">
                <div>
                    <h1>Dashboard Overview</h1>
                    <p>Welcome back. Here's what's happening in your school.</p>
                </div>

                <a href="create.html" class="btn btn-primary">
                    + Create Overview
                </a>
            </div>

            <div class="cards">

                <div class="card">
                    <div class="card-top">
                        <span>Total Students</span>
                        <div class="card-icon">👨‍🎓</div>
                    </div>
                    <h3>1,248</h3>
                    <p><span class="growth">↑ 8.4%</span> from last term</p>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>Total Teachers</span>
                        <div class="card-icon">👨‍🏫</div>
                    </div>
                    <h3>86</h3>
                    <p><span class="growth">↑ 3.2%</span> from last term</p>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>Total Classes</span>
                        <div class="card-icon">🏫</div>
                    </div>
                    <h3>42</h3>
                    <p>Across all departments</p>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>Fees Collected</span>
                        <div class="card-icon">₦</div>
                    </div>
                    <h3>₦24.8M</h3>
                    <p><span class="growth">↑ 12.5%</span> this session</p>
                </div>

            </div>

            <div class="dashboard-grid">

                <div class="panel">

                    <div class="panel-header">
                        <h2>Recent Transactions</h2>
                        <a href="#">View All</a>
                    </div>

                    <table>

                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>#TRX-10245</td>
                                <td>Daniel Okoro</td>
                                <td>₦250,000</td>
                                <td>27 Aug 2026</td>
                                <td><span class="status paid">Paid</span></td>
                            </tr>

                            <tr>
                                <td>#TRX-10244</td>
                                <td>Sarah Williams</td>
                                <td>₦180,000</td>
                                <td>27 Aug 2026</td>
                                <td><span class="status paid">Paid</span></td>
                            </tr>

                            <tr>
                                <td>#TRX-10243</td>
                                <td>Michael James</td>
                                <td>₦120,000</td>
                                <td>26 Aug 2026</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>

                            <tr>
                                <td>#TRX-10242</td>
                                <td>Grace Johnson</td>
                                <td>₦300,000</td>
                                <td>26 Aug 2026</td>
                                <td><span class="status paid">Paid</span></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="panel">

                    <div class="panel-header">
                        <h2>Quick Actions</h2>
                    </div>

                    <div class="actions">

                        <a href="#" class="action">
                            <div class="action-icon">+</div>
                            Add Student
                        </a>

                        <a href="#" class="action">
                            <div class="action-icon">+</div>
                            Add Teacher
                        </a>

                        <a href="#" class="action">
                            <div class="action-icon">₦</div>
                            Record Payment
                        </a>

                        <a href="#" class="action">
                            <div class="action-icon">📊</div>
                            Generate Report
                        </a>

                    </div>

                </div>

            </div>

        </section>

</div>



@endsection