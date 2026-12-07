@extends('layouts.admin')

@section('title', 'Timetable Lesson Details')

@section('content')

    <div class="timetable-show-page">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Timetable Lesson Details</h1>
                <p>View the complete information for this scheduled lesson.</p>
            </div>

            <a href="{{ route('admin.timetables.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Timetables
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Timetable Details Card --}}
        <div class="details-card">

            <div class="card-header">
                <div>
                    <span class="header-label">LESSON INFORMATION</span>
                    <h2>
                        {{ $timetable->subject?->name ?? 'Subject not assigned' }}
                    </h2>
                    <p>
                        {{ $timetable->schoolClass?->class_name ?? 'Class not assigned' }}
                        @if ($timetable->schoolClass?->section)
                            · {{ $timetable->schoolClass->section }}
                        @endif
                    </p>
                </div>

                <span class="lesson-badge">
                    {{ ucfirst($timetable->day_of_week ?? 'Not specified') }}
                </span>
            </div>

            <div class="details-body">

                {{-- Class --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-school"></i>
                    </div>

                    <div>
                        <span class="detail-label">Class</span>
                        <strong>
                            {{ $timetable->schoolClass?->class_name ?? 'Not assigned' }}

                            @if ($timetable->schoolClass?->section)
                                - {{ $timetable->schoolClass->section }}
                            @endif
                        </strong>
                    </div>
                </div>

                {{-- Subject --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-book"></i>
                    </div>

                    <div>
                        <span class="detail-label">Subject</span>
                        <strong>
                            {{ $timetable->subject?->name ?? 'Not assigned' }}
                        </strong>

                        @if ($timetable->subject?->code)
                            <small>{{ $timetable->subject->code }}</small>
                        @endif
                    </div>
                </div>

                {{-- Teacher --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>

                    <div>
                        <span class="detail-label">Teacher</span>
                        <strong>
                            {{ $timetable->teacher?->full_name ?? 'Not assigned' }}
                        </strong>
                    </div>
                </div>

                {{-- Day --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>

                    <div>
                        <span class="detail-label">Day of Week</span>
                        <strong>
                            {{ ucfirst($timetable->day_of_week ?? 'Not specified') }}
                        </strong>
                    </div>
                </div>

                {{-- Start Time --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-clock"></i>
                    </div>

                    <div>
                        <span class="detail-label">Start Time</span>
                        <strong>
                            {{ $timetable->start_time ? \Carbon\Carbon::parse($timetable->start_time)->format('h:i A') : 'Not specified' }}
                        </strong>
                    </div>
                </div>

                {{-- End Time --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-hourglass-end"></i>
                    </div>

                    <div>
                        <span class="detail-label">End Time</span>
                        <strong>
                            {{ $timetable->end_time ? \Carbon\Carbon::parse($timetable->end_time)->format('h:i A') : 'Not specified' }}
                        </strong>
                    </div>
                </div>

                {{-- Room --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-door-open"></i>
                    </div>

                    <div>
                        <span class="detail-label">Classroom / Room</span>
                        <strong>
                            {{ $timetable->room ?: 'Not assigned' }}
                        </strong>
                    </div>
                </div>

                {{-- Lesson Duration --}}
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-stopwatch"></i>
                    </div>

                    <div>
                        <span class="detail-label">Lesson Duration</span>
                        <strong>
                            @if ($timetable->start_time && $timetable->end_time)
                                @php
                                    $start = \Carbon\Carbon::parse($timetable->start_time);
                                    $end = \Carbon\Carbon::parse($timetable->end_time);

                                    $duration = $start->diffInMinutes($end);
                                @endphp

                                {{ intdiv($duration, 60) > 0 ? intdiv($duration, 60) . ' hr ' : '' }}
                                {{ $duration % 60 > 0 ? $duration % 60 . ' mins' : '' }}
                            @else
                                Not available
                            @endif
                        </strong>
                    </div>
                </div>

            </div>

            {{-- Card Footer --}}
            <div class="card-footer">

                <div class="record-info">
                    <span>Lesson ID</span>
                    <strong>#{{ $timetable->id }}</strong>
                </div>

                <div class="action-buttons">

                    <a href="{{ route('admin.timetables.edit', $timetable) }}" class="edit-btn">
                        <i class="fas fa-edit"></i>
                        Edit Lesson
                    </a>

                    <form action="{{ route('admin.timetables.destroy', $timetable) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this timetable lesson? This action cannot be undone.');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">
                            <i class="fas fa-trash-alt"></i>
                            Delete Lesson
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

    <style>
        .timetable-show-page {
            max-width: 1100px;
            margin: 25px auto;
            padding: 0 20px 30px;
            color: #1f2937;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            font-size: 25px;
            font-weight: 700;
            color: #111827;
        }

        .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            color: #374151;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .back-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .details-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 27px 30px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        .header-label {
            display: block;
            margin-bottom: 9px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .card-header h2 {
            margin: 0 0 6px;
            color: #111827;
            font-size: 23px;
            font-weight: 700;
        }

        .card-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .lesson-badge {
            padding: 8px 14px;
            color: #1d4ed8;
            background: #dbeafe;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .details-body {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
            padding: 10px 30px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 22px 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            color: #2563eb;
            background: #eff6ff;
            border-radius: 9px;
            font-size: 16px;
        }

        .detail-item>div:last-child {
            display: grid;
            gap: 5px;
            min-width: 0;
        }

        .detail-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
        }

        .detail-item strong {
            overflow-wrap: anywhere;
            color: #111827;
            font-size: 14px;
            font-weight: 650;
        }

        .detail-item small {
            color: #9ca3af;
            font-size: 12px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 30px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .record-info {
            display: grid;
            gap: 5px;
        }

        .record-info span {
            color: #6b7280;
            font-size: 11px;
        }

        .record-info strong {
            color: #374151;
            font-size: 13px;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-buttons form {
            margin: 0;
        }

        .edit-btn,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .edit-btn {
            color: #fff;
            background: #2563eb;
        }

        .edit-btn:hover {
            color: #fff;
            background: #1d4ed8;
        }

        .delete-btn {
            color: #fff;
            background: #dc2626;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        @media (max-width: 700px) {
            .timetable-show-page {
                margin-top: 15px;
                padding: 0 12px 25px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .details-body {
                grid-template-columns: 1fr;
                padding: 5px 20px;
            }

            .card-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .action-buttons {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons form,
            .edit-btn,
            .delete-btn {
                width: 100%;
            }
        }
    </style>

@endsection
