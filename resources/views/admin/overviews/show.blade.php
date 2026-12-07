@extends('layouts/admin')
@section("title", "show overview")
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        .header {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .header h2 {
            font-size: 20px;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        .main {
            width: 100%;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .edit {
            background: #2563eb;
            color: white;
        }

        .print {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        /* SCHOOL HEADER */
        .school-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .school-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .school-name {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .school-logo {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
        }

        .school-name h2 {
            margin-bottom: 6px;
        }

        .school-name p {
            color: #6b7280;
            font-size: 13px;
        }

        .session {
            text-align: right;
        }

        .session span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .session strong {
            font-size: 15px;
        }

        /* STATISTICS */
        .statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        .stat {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: bold;
            margin-top: 12px;
        }

        /* DETAILS */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
        }

        .panel h3 {
            font-size: 17px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .description {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.8;
        }

        .details {
            display: grid;
            gap: 15px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 12px;
            font-size: 13px;
        }

        .detail span {
            color: #6b7280;
        }

        .detail strong {
            color: #111827;
        }

        /* FINANCIAL */
        .financial {
            margin-top: 20px;
        }

        .money-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .money {
            padding: 18px;
            border-radius: 9px;
            background: #f9fafb;
        }

        .money p {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .money strong {
            font-size: 21px;
        }

        .collected {
            color: #15803d;
        }

        .outstanding {
            color: #b45309;
        }

        @media (max-width: 800px) {
            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .statistics {
                grid-template-columns: 1fr;
            }

            .school-info,
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .session {
                text-align: left;
            }

            .actions {
                width: 100%;
            }

            .btn {
                flex: 1;
                text-align: center;
            }
        }
    </style>
@section("content")




<div class="main">

    <div class="page-header">

        <div>
            <h1>School Overview Details</h1>
            <p>Complete overview of the school's current academic session.</p>
        </div>

        <div class="actions">
            <a href="edit.html" class="btn edit">Edit Overview</a>
            <a href="#" class="btn print">Print</a>
        </div>

    </div>

    <div class="school-card">

        <div class="school-info">

            <div class="school-name">

                <div class="school-logo">
                    G
                </div>

                <div>
                    <h2>Greenfield International School</h2>
                    <p>Excellence in Education and Character</p>
                </div>

            </div>

            <div class="session">
                <span>Academic Session</span>
                <strong>2026/2027</strong>
                <span style="margin-top: 8px;">First Term</span>
            </div>

        </div>

    </div>

    <div class="statistics">

        <div class="stat">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">1,248</div>
        </div>

        <div class="stat">
            <div class="stat-label">Total Teachers</div>
            <div class="stat-value">86</div>
        </div>

        <div class="stat">
            <div class="stat-label">Total Classes</div>
            <div class="stat-value">42</div>
        </div>

        <div class="stat">
            <div class="stat-label">Total Subjects</div>
            <div class="stat-value">36</div>
        </div>

    </div>

    <div class="content-grid">

        <div>

            <div class="panel">

                <h3>Overview Description</h3>

                <p class="description">
                    Greenfield International School currently has 1,248
                    registered students across 42 classes and 36 subjects.
                    The school has 86 teaching staff members managing the
                    academic activities for the 2026/2027 academic session.
                </p>

                <p class="description" style="margin-top: 15px;">
                    The current overview provides administrators with a
                    summary of student enrollment, staff strength, academic
                    structure and financial performance for the current term.
                </p>

            </div>

            <div class="panel financial">

                <h3>Financial Overview</h3>

                <div class="money-grid">

                    <div class="money">
                        <p>Total Fees Collected</p>
                        <strong class="collected">₦24,800,000</strong>
                    </div>

                    <div class="money">
                        <p>Outstanding Fees</p>
                        <strong class="outstanding">₦7,350,000</strong>
                    </div>

                </div>

            </div>

        </div>

        <div class="panel">

            <h3>Overview Information</h3>

            <div class="details">

                <div class="detail">
                    <span>School Name</span>
                    <strong>Greenfield International</strong>
                </div>

                <div class="detail">
                    <span>Academic Session</span>
                    <strong>2026/2027</strong>
                </div>

                <div class="detail">
                    <span>Term</span>
                    <strong>First Term</strong>
                </div>

                <div class="detail">
                    <span>Students</span>
                    <strong>1,248</strong>
                </div>

                <div class="detail">
                    <span>Teachers</span>
                    <strong>86</strong>
                </div>

                <div class="detail">
                    <span>Classes</span>
                    <strong>42</strong>
                </div>

                <div class="detail">
                    <span>Subjects</span>
                    <strong>36</strong>
                </div>

                <div class="detail">
                    <span>Created</span>
                    <strong>27 Aug 2026</strong>
                </div>

                <div class="detail">
                    <span>Last Updated</span>
                    <strong>27 Aug 2026</strong>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection