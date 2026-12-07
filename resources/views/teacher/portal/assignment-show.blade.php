@extends('layouts.teacher')

@section('title', 'Assignment Details')

@section('content')

    <style>
        .assignments-page,
        .assignments-page * {
            box-sizing: border-box;
        }

        .assignments-page {
            width: 100%;
            padding: 30px;
            color: #1f2937;
        }

        .assignments-page a {
            text-decoration: none;
        }

        .assignments-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .assignments-page .page-heading h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 7px;
            color: #111827;
            overflow-wrap: anywhere;
        }

        .assignments-page .page-heading p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .assignments-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s ease;
        }

        .assignments-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .assignments-page .btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .assignments-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .assignments-page .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .assignments-page .card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .assignments-page .card-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .assignments-page .card-body {
            padding: 24px;
        }

        .assignments-page .details-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .assignments-page .detail-item {
            min-width: 0;
        }

        .assignments-page .detail-item dt {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .assignments-page .detail-item dd {
            color: #1f2937;
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .assignments-page .detail-item.wide {
            grid-column: 1 / -1;
        }

        .assignments-page .instructions-box {
            padding: 16px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            color: #374151;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .assignments-page .attachment-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .assignments-page .attachment-info {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .assignments-page .attachment-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 8px;
            font-size: 19px;
        }

        .assignments-page .attachment-info h4 {
            color: #111827;
            font-size: 14px;
            margin: 0 0 5px;
        }

        .assignments-page .attachment-info p {
            color: #6b7280;
            font-size: 12px;
            margin: 0;
        }

        .assignments-page .muted {
            color: #6b7280;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .assignments-page .details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .assignments-page {
                padding: 18px 14px;
            }

            .assignments-page .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .assignments-page .page-heading .btn {
                width: 100%;
            }

            .assignments-page .details-grid {
                grid-template-columns: 1fr;
            }

            .assignments-page .detail-item.wide {
                grid-column: auto;
            }

            .assignments-page .card-body {
                padding: 18px;
            }

            .assignments-page .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .assignments-page .attachment-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .assignments-page .attachment-card .btn {
                width: 100%;
            }
        }
    </style>

    <div class="assignments-page">

        {{-- Page Heading --}}
        <div class="page-heading">
            <div>
                <h1>{{ $assignment->title }}</h1>

                <p>
                    {{ $assignment->schoolClass?->class_name }}
                    —
                    {{ $assignment->subject?->name }}
                </p>
            </div>

            <a href="{{ route('teacher.assignments.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i>
                Back to Assignments
            </a>
        </div>

        {{-- Assignment Information --}}
        <div class="card">

            <div class="card-header">
                <div>
                    <h3>Assignment Information</h3>
                    <p>Details and academic information for this assignment.</p>
                </div>
            </div>

            <div class="card-body">

                <dl class="details-grid">

                    <div class="detail-item">
                        <dt>Assignment Title</dt>
                        <dd>{{ $assignment->title }}</dd>
                    </div>

                    <div class="detail-item">
                        <dt>Class</dt>
                        <dd>{{ $assignment->schoolClass?->class_name ?? '—' }}</dd>
                    </div>

                    <div class="detail-item">
                        <dt>Subject</dt>
                        <dd>{{ $assignment->subject?->name ?? '—' }}</dd>
                    </div>

                    <div class="detail-item">
                        <dt>Academic Year</dt>
                        <dd>{{ $assignment->academicYear?->name ?? '—' }}</dd>
                    </div>

                    <div class="detail-item">
                        <dt>Total Marks</dt>
                        <dd>{{ $assignment->total_marks }}</dd>
                    </div>

                    <div class="detail-item">
                        <dt>Assigned Date</dt>
                        <dd>
                            {{ $assignment->assigned_date?->format('M j, Y') ?? '—' }}
                        </dd>
                    </div>

                    <div class="detail-item">
                        <dt>Due Date</dt>
                        <dd>
                            {{ $assignment->due_date?->format('M j, Y') ?? '—' }}
                        </dd>
                    </div>

                    {{-- Instructions --}}
                    <div class="detail-item wide">
                        <dt>Instructions</dt>

                        <dd class="instructions-box">{{ $assignment->instructions ?: '—' }}</dd>
                    </div>

                </dl>

            </div>
        </div>

        {{-- Attachment --}}
        @if ($assignment->attachment)
            <div class="attachment-card">

                <div class="attachment-info">
                    <div class="attachment-icon">
                        <i class="fas fa-paperclip"></i>
                    </div>

                    <div>
                        <h4>Assignment Attachment</h4>
                        <p>Open or view the file attached to this assignment.</p>
                    </div>
                </div>

                <a class="btn btn-primary" href="{{ asset('storage/' . ltrim($assignment->attachment, '/')) }}"
                    target="_blank" rel="noopener">
                    <i class="fas fa-external-link-alt"></i>
                    Open Attachment
                </a>

            </div>
        @endif

    </div>

@endsection
