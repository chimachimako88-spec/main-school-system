@extends('layouts/admin')
@section("title", "create overview")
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

        .title {
            margin-bottom: 25px;
        }

        .title h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .title p {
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
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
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

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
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
            justify-content: flex-end;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .cancel {
            background: #f3f4f6;
            color: #374151;
        }

        .save {
            background: #2563eb;
            color: white;
        }

        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
@section("content")

<body>



<div class="main">

    <div class="title">
        <h1>Create Overview</h1>
        <p>Enter the school information and statistics for the overview.</p>
    </div>

    <form class="form-card">

        <div class="section">

            <h3>School Information</h3>

            <div class="grid">

                <div class="field">
                    <label>School Name</label>
                    <input type="text" placeholder="Enter school name">
                </div>

                <div class="field">
                    <label>Academic Session</label>
                    <select>
                        <option>Select session</option>
                        <option>2025/2026</option>
                        <option>2026/2027</option>
                        <option>2027/2028</option>
                    </select>
                </div>

                <div class="field">
                    <label>Term</label>
                    <select>
                        <option>Select term</option>
                        <option>First Term</option>
                        <option>Second Term</option>
                        <option>Third Term</option>
                    </select>
                </div>

                <div class="field">
                    <label>Overview Date</label>
                    <input type="date">
                </div>

            </div>

        </div>

        <div class="section">

            <h3>School Statistics</h3>

            <div class="grid">

                <div class="field">
                    <label>Total Students</label>
                    <input type="number" placeholder="e.g. 1248">
                </div>

                <div class="field">
                    <label>Total Teachers</label>
                    <input type="number" placeholder="e.g. 86">
                </div>

                <div class="field">
                    <label>Total Classes</label>
                    <input type="number" placeholder="e.g. 42">
                </div>

                <div class="field">
                    <label>Total Subjects</label>
                    <input type="number" placeholder="e.g. 36">
                </div>

                <div class="field">
                    <label>Fees Collected</label>
                    <input type="number" placeholder="Enter amount">
                </div>

                <div class="field">
                    <label>Outstanding Fees</label>
                    <input type="number" placeholder="Enter amount">
                </div>

            </div>

        </div>

        <div class="section">

            <h3>Overview Description</h3>

            <div class="grid">

                <div class="field full">
                    <label>Description</label>
                    <textarea placeholder="Enter a brief description of the school overview..."></textarea>
                </div>

            </div>

        </div>

        <div class="actions">
            <a href="index.html" class="btn cancel">Cancel</a>
            <button type="submit" class="btn save">Save Overview</button>
        </div>

    </form>

</div>

@endsection