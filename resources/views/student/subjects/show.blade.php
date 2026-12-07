@extends(request()->routeIs('teacher.*') ? 'layouts.teacher' : 'layouts.student')

@section('title', 'Show Subject')

@section('content')

    @php
        $subjectsRoute = request()->routeIs('teacher.*') ? 'teacher.subjects' : 'student.subjects';
    @endphp

    <style>
        .subject-show {
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .subject-show * {
            box-sizing: border-box;
        }

        .subject-show a {
            text-decoration: none;
            color: inherit;
        }

        .subject-show .content {
            padding: 28px;
        }

        .subject-show .breadcrumb {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .subject-show .breadcrumb a {
            color: #2563eb;
        }

        .subject-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }

        .subject-show .page-header h1 {
            font-size: 25px;
            margin: 0;
        }

        .subject-show .page-header p {
            color: #6b7280;
            margin: 5px 0 0;
        }

        .subject-show .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .subject-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .subject-show .btn-primary {
            background: #2563eb;
            color: white;
        }

        .subject-show .btn-primary:hover {
            background: #1d4ed8;
        }

        .subject-show .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .subject-show .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .subject-show .subject-header {
            padding: 28px;
            background: linear-gradient(135deg, #eff6ff, #ffffff);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .subject-show .subject-info {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        .subject-show .subject-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            font-weight: 700;
        }

        .subject-show .subject-info h2 {
            font-size: 22px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .subject-show .subject-info p {
            color: #6b7280;
            margin: 5px 0 0;
            font-size: 13px;
        }

        .subject-show .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subject-show .status-active {
            background: #ecfdf5;
            color: #059669;
        }

        .subject-show .status-inactive {
            background: #fffbeb;
            color: #d97706;
        }

        .subject-show .status-other {
            background: #f3f4f6;
            color: #4b5563;
        }

        .subject-show .section-title {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            font-weight: 700;
        }

        .subject-show .details {
            padding: 22px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .subject-show .detail {
            min-width: 0;
        }

        .subject-show .detail span {
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            display: block;
        }

        .subject-show .detail strong {
            display: block;
            margin-top: 6px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .subject-show .description {
            padding: 22px;
            color: #4b5563;
            line-height: 1.7;
            font-size: 14px;
            white-space: pre-line;
        }

        .subject-show .info-grid {
            padding: 22px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .subject-show .info-box {
            padding: 20px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
        }

        .subject-show .info-box span {
            color: #6b7280;
            font-size: 12px;
        }

        .subject-show .info-box strong {
            display: block;
            font-size: 25px;
            color: #2563eb;
            margin-top: 7px;
            overflow-wrap: anywhere;
        }

        .subject-show .empty-value {
            color: #9ca3af;
            font-weight: 400;
        }

        .subject-show .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .subject-show .alert-success {
            color: #065f46;
            background: #d1fae5;
        }

        .subject-show .alert-error {
            color: #991b1b;
            background: #fee2e2;
        }

        @media (max-width: 1000px) {
            .subject-show .details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .subject-show .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .subject-show .content {
                padding: 18px;
            }

            .subject-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-show .actions {
                width: 100%;
            }

            .subject-show .subject-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-show .details,
            .subject-show .info-grid {
                grid-template-columns: 1fr;
            }

            .subject-show .subject-info h2 {
                font-size: 19px;
            }
        }

        @media (max-width: 420px) {
            .subject-show .subject-info {
                align-items: flex-start;
            }

            .subject-show .subject-icon {
                width: 48px;
                height: 48px;
                font-size: 20px;
            }

            .subject-show .actions .btn {
                flex: 1;
            }
        }
    </style>

    <div class="subject-show">
        <section class="content">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="breadcrumb">
                <a href="{{ route($subjectsRoute . '.index') }}">Subjects</a>
                &nbsp;/&nbsp;
                Subject Details
            </div>

            <div class="page-header">
                <div>
                    <h1>Subject Details</h1>
                    <p>View complete subject information.</p>
                </div>

                <div class="actions">
                    <a href="{{ route($subjectsRoute . '.index') }}" class="btn btn-secondary">
                        &larr; Back
                    </a>
                </div>
            </div>

            {{-- Subject heading --}}
            <div class="card">
                <div class="subject-header">

                    <div class="subject-info">
                        <div class="subject-icon">
                            {{ strtoupper(substr($subject->name ?? 'SU', 0, 2)) }}
                        </div>

                        <div>
                            <h2>{{ $subject->name }}</h2>

                            <p>
                                Subject Code:
                                {{ $subject->code ?: 'Not assigned' }}
                            </p>
                        </div>
                    </div>

                    @php
                        $statusValue =
                            $subject->status instanceof \BackedEnum
                                ? $subject->status->value
                                : (string) $subject->status;

                        $statusLabel =
                            $subject->status instanceof \BackedEnum && method_exists($subject->status, 'label')
                                ? $subject->status->label()
                                : \Illuminate\Support\Str::headline($statusValue);

                        $statusClass =
                            strtolower($statusValue) === 'active'
                                ? 'status-active'
                                : (strtolower($statusValue) === 'inactive'
                                    ? 'status-inactive'
                                    : 'status-other');
                    @endphp

                    <span class="status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>

                </div>
            </div>

            {{-- Subject information --}}
            <div class="card">
                <div class="section-title">
                    Subject Information
                </div>

                <div class="details">

                    <div class="detail">
                        <span>Subject ID</span>
                        <strong>{{ $subject->id }}</strong>
                    </div>

                    <div class="detail">
                        <span>Subject Name</span>
                        <strong>{{ $subject->name }}</strong>
                    </div>

                    <div class="detail">
                        <span>Subject Code</span>
                        <strong>{{ $subject->code ?: 'Not assigned' }}</strong>
                    </div>

                    <div class="detail">
                        <span>Category</span>
                        <strong>{{ $subject->category ?: 'Not specified' }}</strong>
                    </div>

                    <div class="detail">
                        <span>Level</span>
                        <strong>
                            @if ($subject->level instanceof \BackedEnum)
                                {{ method_exists($subject->level, 'label') ? $subject->level->label() : \Illuminate\Support\Str::headline($subject->level->value) }}
                            @else
                                {{ $subject->level ?: 'Not specified' }}
                            @endif
                        </strong>
                    </div>

                    <div class="detail">
                        <span>Subject Type</span>
                        <strong>
                            @if ($subject->type instanceof \BackedEnum)
                                {{ method_exists($subject->type, 'label') ? $subject->type->label() : \Illuminate\Support\Str::headline($subject->type->value) }}
                            @else
                                {{ $subject->type ?: 'Not specified' }}
                            @endif
                        </strong>
                    </div>

                    <div class="detail">
                        <span>Pass Mark</span>
                        <strong>
                            @if ($subject->pass_mark !== null && $subject->pass_mark !== '')
                                {{ $subject->pass_mark }}%
                            @else
                                Not specified
                            @endif
                        </strong>
                    </div>

                    <div class="detail">
                        <span>Status</span>
                        <strong>{{ $statusLabel }}</strong>
                    </div>

                </div>
            </div>

            {{-- Description --}}
            <div class="card">
                <div class="section-title">
                    Subject Description
                </div>

                <div class="description">
                    @if (filled($subject->description))
                        {{ $subject->description }}
                    @else
                        <span class="empty-value">
                            No description has been added for this subject.
                        </span>
                    @endif
                </div>
            </div>

            {{-- Subject configuration --}}
            <div class="card">
                <div class="section-title">
                    Subject Configuration
                </div>

                <div class="info-grid">

                    <div class="info-box">
                        <span>Maximum Score</span>
                        <strong>100</strong>
                    </div>

                    <div class="info-box">
                        <span>Pass Mark</span>
                        <strong>
                            {{ $subject->pass_mark !== null && $subject->pass_mark !== '' ? $subject->pass_mark . '%' : '—' }}
                        </strong>
                    </div>

                    <div class="info-box">
                        <span>Subject Type</span>
                        <strong style="font-size:18px;">
                            @if ($subject->type instanceof \BackedEnum)
                                {{ method_exists($subject->type, 'label') ? $subject->type->label() : \Illuminate\Support\Str::headline($subject->type->value) }}
                            @else
                                {{ $subject->type ?: 'Not specified' }}
                            @endif
                        </strong>
                    </div>

                </div>
            </div>

            {{-- Related exams --}}
            <div class="card">
                <div class="section-title">
                    Related Exams
                    <span style="color:#6b7280;font-size:13px;font-weight:400;">
                        ({{ $subject->exams->count() }})
                    </span>
                </div>

                @if ($subject->exams->isNotEmpty())
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;text-align:left;">
                            <thead>
                                <tr style="background:#f9fafb;">
                                    <th style="padding:14px 22px;border-bottom:1px solid #e5e7eb;">#</th>
                                    <th style="padding:14px 22px;border-bottom:1px solid #e5e7eb;">Exam</th>
                                    <th style="padding:14px 22px;border-bottom:1px solid #e5e7eb;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subject->exams as $exam)
                                    <tr>
                                        <td style="padding:14px 22px;border-bottom:1px solid #f3f4f6;">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td style="padding:14px 22px;border-bottom:1px solid #f3f4f6;">
                                            {{ $exam->title ?? ($exam->name ?? 'Exam') }}
                                        </td>
                                        <td style="padding:14px 22px;border-bottom:1px solid #f3f4f6;">
                                            {{ $exam->exam_date ?? ($exam->date ?? 'Not specified') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="description">
                        No exams are currently linked to this subject.
                    </div>
                @endif
            </div>

        </section>
    </div>

@endsection
