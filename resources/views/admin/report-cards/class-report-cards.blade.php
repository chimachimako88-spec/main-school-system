@extends('layouts.admin')

@section('title', 'Class Report Cards')

<link rel="stylesheet" href="{{ asset('admin/report-cards/class-report-cards.css') }}">

@section('content')

    @php
        use App\Models\ReportCard;

        $classId = request('school_class_id');

        $query = ReportCard::with(['student', 'schoolClass', 'academicYear', 'teacher']);

        if ($classId) {
            $query->where('school_class_id', $classId);
        }

        $reportCards = $query->latest('id')->paginate(15)->withQueryString();

        $totalReportCards = (clone $query)->count();
        $publishedReportCards = (clone $query)->published()->count();
        $pendingReportCards = (clone $query)->unpublished()->count();

        $classesWithReports = (clone $query)->distinct()->count('school_class_id');

        $formatTerm = function ($term) {
            $value = $term instanceof \BackedEnum ? $term->value : $term;

            return match ($value) {
                'first' => 'First Term',
                'second' => 'Second Term',
                'third' => 'Third Term',
                default => ucfirst((string) $value),
            };
        };

        $studentName = function ($student) {
            if (!$student) {
                return 'Student not found';
            }

            return trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Student #' . $student->id;
        };
    @endphp

    <div class="main">

        {{-- Page Header --}}
        <div class="top">
            <h4>Class Report Cards</h4>

            <a href="{{ route('admin.report-cards.create') }}">
                + Generate Report Card
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Summary Cards --}}
        <div class="cards">

            <div class="card">
                <div class="icon">
                    <span class="material-icons">description</span>
                </div>

                <div class="note">
                    <span class="h1">{{ number_format($totalReportCards) }}</span>
                    <span class="p">Total Report Cards</span>
                    <span class="span">
                        {{ $classId ? 'Selected class' : 'All classes' }}
                    </span>
                </div>
            </div>

            <div class="card">
                <div class="icon">
                    <span class="material-icons">check_circle</span>
                </div>

                <div class="note">
                    <span class="h1">{{ number_format($publishedReportCards) }}</span>
                    <span class="p">Published</span>
                    <span class="span">Published report cards</span>
                </div>
            </div>

            <div class="card">
                <div class="icon">
                    <span class="material-icons">pending_actions</span>
                </div>

                <div class="note">
                    <span class="h1">{{ number_format($pendingReportCards) }}</span>
                    <span class="p">Draft / Scheduled</span>
                    <span class="span">Not yet published report cards</span>
                </div>
            </div>

            <div class="card">
                <div class="icon">
                    <span class="material-icons">school</span>
                </div>

                <div class="note">
                    <span class="h1">{{ number_format($classesWithReports) }}</span>
                    <span class="p">Classes</span>
                    <span class="span">With report cards</span>
                </div>
            </div>

        </div>

        {{-- Class Filter --}}
        <form action="{{ route('admin.report-cards.index') }}" method="GET" class="filter-form">
            <label for="school_class_id">Select Class</label>

            <select name="school_class_id" id="school_class_id">
                <option value="">All Classes</option>

                @foreach (\App\Models\SchoolClass::orderBy('name')->get() as $schoolClass)
                    <option value="{{ $schoolClass->id }}"
                        {{ (string) $classId === (string) $schoolClass->id ? 'selected' : '' }}>
                        {{ $schoolClass->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Filter</button>

            <a href="{{ route('admin.report-cards.index') }}">
                Reset
            </a>
        </form>

        {{-- Report Cards Table --}}
        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Admission No</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Term</th>
                        <th>Generated On</th>
                        <th>Published On</th>
                        <th>Status</th>
                        <th>Generated By</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reportCards as $reportCard)
                        @php
                            $student = $reportCard->student;
                            $teacher = $reportCard->teacher;

                            $teacherName = $teacher
                                ? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? ''))
                                : 'Not specified';

                            $publicationStatus = $reportCard->publicationStatus();
                        @endphp

                        <tr>
                            <td>
                                {{ $reportCards->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $student->admission_no ?? ($student->admission_number ?? '—') }}
                            </td>

                            <td>{{ $studentName($student) }}</td>

                            <td>
                                {{ $reportCard->schoolClass->name ?? '—' }}
                            </td>

                            <td>{{ $formatTerm($reportCard->term) }}</td>

                            <td>
                                {{ $reportCard->created_at ? $reportCard->created_at->format('d M Y') : '—' }}
                            </td>

                            <td>
                                {{-- Replace published_at if your schema uses another field. --}}
                                {{ !empty($reportCard->published_at)
                                    ? \Illuminate\Support\Carbon::parse($reportCard->published_at)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                @if ($publicationStatus === 'published')
                                    <span class="status published">Published</span>
                                @elseif ($publicationStatus === 'scheduled')
                                    <span class="status pending">Scheduled for {{ $reportCard->published_at?->format('d M Y') }}</span>
                                @else
                                    <span class="status pending">Draft</span>
                                @endif
                            </td>

                            <td>{{ $teacherName ?: 'Not specified' }}</td>

                            <td>
                                <a href="{{ route('admin.report-cards.show', $reportCard) }}">
                                    View Card
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                No report cards found for this class.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination">
            {{ $reportCards->links() }}
        </div>

    </div>

@endsection
