@extends('layouts/admin')
@section("title", "edit overview")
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
            background: white;
            height: 70px;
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

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h3 {
            font-size: 17px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .input,
        select,
        textarea {
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .right-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 19px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .view {
            background: #f3f4f6;
            color: #374151;
        }

        .cancel {
            background: #f3f4f6;
            color: #374151;
        }

        .update {
            background: #2563eb;
            color: white;
        }

        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .actions {
                flex-direction: column;
                gap: 12px;
            }

            .right-actions {
                width: 100%;
            }

            .right-actions .btn {
                flex: 1;
            }
        }
    </style>
@section("content")



<div class="main">

    <div class="page-title">
        <h1>Edit Overview</h1>
        <p>Update the school's overview information and statistics.</p>
    </div>

    <form class="form-card">

        <div class="section">

            <h3>School Information</h3>

            <div class="grid">

                <div class="field">
                    <label>School Name</label>
                    <input type="text" value="Greenfield International School" class="input">
                </div>

                <div class="field">
                    <label>Academic Session</label>
                    <select>
                        <option>2026/2027</option>
                        <option>2025/2026</option>
                        <option>2027/2028</option>
                    </select>
                </div>

                <div class="field">
                    <label>Term</label>
                    <select>
                        <option>First Term</option>
                        <option>Second Term</option>
                        <option>Third Term</option>
                    </select>
                </div>

                <div class="field">
                    <label>Overview Date</label>
                    <input type="date" value="2026-08-27" class="input">
                </div>

            </div>

        </div>

        <div class="section">

            <h3>School Statistics</h3>

            <div class="grid">

                <div class="field">
                    <label>Total Students</label>
                    <input type="number" value="1248" class="input">
                </div>

                <div class="field">
                    <label>Total Teachers</label>
                    <input type="number" value="86" class="input">
                </div>

                <div class="field">
                    <label>Total Classes</label>
                    <input type="number" value="42" class="input">
                </div>

                <div class="field">
                    <label>Total Subjects</label>
                    <input type="number" value="36" class="input">
                </div>

                <div class="field">
                    <label>Fees Collected</label>
                    <input type="number" value="24800000" class="input">
                </div>

                <div class="field">
                    <label>Outstanding Fees</label>
                    <input type="number" value="7350000" class="input">
                </div>

            </div>

        </div>

        <div class="section">

            <h3>Overview Description</h3>

            <div class="grid">

                <div class="field full">
                    <label>Description</label>

                    <textarea>School overview for the current academic session, including student enrollment, staff statistics, classes and financial performance.</textarea>

                </div>

            </div>

        </div>

        <div class="actions">

            <a href="show.html" class="btn view">
                View Overview
            </a>

            <div class="right-actions">
                <a href="index.html" class="btn cancel">
                    Cancel
                </a>

                <button type="submit" class="btn update">
                    Update Overview
                </button>
            </div>

        </div>

    </form>

</div>
@endsection