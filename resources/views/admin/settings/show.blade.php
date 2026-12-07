<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Setting</title>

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

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
        }

        .header p {
            color: #6b7280;
            margin-top: 6px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h2 {
            font-size: 19px;
        }

        .details {
            padding: 25px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            padding: 17px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 600;
            color: #6b7280;
        }

        .value {
            color: #111827;
        }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #dcfce7;
            color: #166534;
        }

        .actions {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-back {
            background: #e5e7eb;
            color: #374151;
        }

        @media(max-width: 600px) {

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 7px;
            }

        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>View Setting</h1>
            <p>View details of this system setting.</p>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            <h2>Setting Details</h2>
        </div>

        <div class="details">

            <div class="detail-row">

                <div class="label">
                    Setting Name
                </div>

                <div class="value">
                    School Name
                </div>

            </div>

            <div class="detail-row">

                <div class="label">
                    Setting Key
                </div>

                <div class="value">
                    school_name
                </div>

            </div>

            <div class="detail-row">

                <div class="label">
                    Setting Value
                </div>

                <div class="value">
                    Bright Future Academy
                </div>

            </div>

            <div class="detail-row">

                <div class="label">
                    Status
                </div>

                <div class="value">
                    <span class="status">
                        Active
                    </span>
                </div>

            </div>

            <div class="detail-row">

                <div class="label">
                    Created At
                </div>

                <div class="value">
                    August 25, 2026
                </div>

            </div>

            <div class="detail-row">

                <div class="label">
                    Last Updated
                </div>

                <div class="value">
                    August 25, 2026
                </div>

            </div>

        </div>

        <div class="actions">

            <a
                href="edit.html"
                class="btn btn-edit"
            >
                Edit Setting
            </a>

            <a
                href="index.html"
                class="btn btn-back"
            >
                Back to Settings
            </a>

        </div>

    </div>

</div>

</body>
</html>