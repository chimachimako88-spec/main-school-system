@extends('layouts.parent')

@section('title', $title)

@section('content')

    <main class="parent-history">
        <div class="history-container">

            {{-- Page Header --}}
            <header class="history-header">
                <div class="history-heading">
                    <span class="history-subtitle">PARENT PORTAL</span>
                    <h1>{{ $title }}</h1>
                    <p>View and monitor your children's academic and school activity history.</p>
                </div>
            </header>

            {{-- History Card --}}
            <section class="history-card">

                {{-- Card Header --}}
                <div class="card-header">
                    <div>
                        <h2>History Records</h2>
                        <p>Review and filter your children's records below.</p>
                    </div>

                    <div class="record-count">
                        <i class="fas fa-folder-open"></i>
                        <span>{{ $records->total() }} Records</span>
                    </div>
                </div>

                {{-- Filters --}}
                <form method="GET" action="{{ route('parent.' . $type . '.index') }}" class="history-filters">

                    <div class="filter-group child-filter">
                        <label for="student_id">Select Child</label>
                        <select name="student_id" id="student_id">
                            <option value="">All Children</option>
                            @foreach ($children as $child)
                                <option value="{{ $child->id }}" @selected((string) request('student_id') === (string) $child->id || (!request('student_id') && $selectedChild?->id === $child->id))>
                                    {{ $child->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if ($type === 'attendances')
                        <div class="filter-group">
                            <label for="status">Attendance Status</label>
                            <select name="status" id="status">
                                <option value="">All Statuses</option>
                                @foreach (['present', 'absent', 'late', 'excused'] as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="from_date">From Date</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}">
                        </div>

                        <div class="filter-group">
                            <label for="to_date">To Date</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}">
                        </div>
                    @endif

                    <div class="filter-actions">
                        <button type="submit" class="filter-btn">
                            <i class="fas fa-filter"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('parent.' . $type . '.index') }}" class="reset-btn">
                            <i class="fas fa-rotate-left"></i>
                            Reset
                        </a>
                    </div>
                </form>

                {{-- Table --}}
                <div class="table-container">
                    <table class="history-table">
                        <thead>
                            <tr>
                                @foreach ($columns as $column)
                                    <th>{{ $column }}</th>
                                @endforeach
                                <th class="action-column">ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($records as $row)
                                <tr>
                                    @foreach ($row['cells'] as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach

                                    <td>
                                        <a href="{{ $row['url'] }}" class="view-btn">
                                            <i class="fas fa-eye"></i>
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) + 1 }}">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fas fa-folder-open"></i>
                                            </div>
                                            <h3>No Records Found</h3>
                                            <p>There are no records matching your selected filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($records->hasPages())
                    <div class="history-pagination">
                        {{ $records->withQueryString()->links() }}
                    </div>
                @endif

            </section>
        </div>
    </main>

    <style>
        .parent-history {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --background: #f5f7fb;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;

            min-height: 100vh;
            padding: 28px;
            background: var(--background);
            color: var(--text);
        }

        .history-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* Header */
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .history-subtitle {
            display: inline-block;
            margin-bottom: 8px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .history-heading h1 {
            margin: 0;
            font-size: 27px;
            font-weight: 750;
            color: var(--text);
        }

        .history-heading p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        /* Main Card */
        .history-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 22px 24px;
            border-bottom: 1px solid var(--border);
        }

        .card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .card-header p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .record-count {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            color: var(--primary);
            background: #eff6ff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 650;
            white-space: nowrap;
        }

        /* Filters */
        .history-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
            padding: 22px 24px;
            background: #fafbfc;
            border-bottom: 1px solid var(--border);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
            min-width: 145px;
        }

        .filter-group label {
            color: #374151;
            font-size: 12px;
            font-weight: 650;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            color: #374151;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .filter-btn,
        .reset-btn {
            display: inline-flex;
            height: 42px;
            padding: 0 15px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .filter-btn {
            color: #fff;
            background: var(--primary);
            border: 1px solid var(--primary);
        }

        .filter-btn:hover {
            background: var(--primary-dark);
        }

        .reset-btn {
            color: #4b5563;
            background: #fff;
            border: 1px solid #d1d5db;
        }

        .reset-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
        }

        /* Table */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .history-table thead {
            background: #f9fafb;
        }

        .history-table th {
            padding: 15px 20px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .5px;
            text-align: left;
            white-space: nowrap;
        }

        .history-table td {
            padding: 16px 20px;
            color: #374151;
            font-size: 13px;
            border-top: 1px solid #f0f1f3;
            white-space: nowrap;
        }

        .history-table tbody tr {
            transition: background .2s;
        }

        .history-table tbody tr:hover {
            background: #f9fbff;
        }

        .action-column {
            text-align: center !important;
        }

        /* View Button */
        .view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 12px;
            color: var(--primary);
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            transition: .2s;
        }

        .view-btn:hover {
            color: #fff;
            background: var(--primary);
            border-color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            padding: 45px 15px;
            text-align: center;
        }

        .empty-icon {
            display: flex;
            width: 55px;
            height: 55px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            color: #9ca3af;
            background: #f3f4f6;
            border-radius: 50%;
            font-size: 21px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            color: #374151;
            font-size: 15px;
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            white-space: normal;
        }

        /* Pagination */
        .history-pagination {
            display: flex;
            justify-content: flex-end;
            padding: 18px 24px;
            border-top: 1px solid var(--border);
        }

        .history-pagination nav {
            display: flex;
            align-items: center;
        }

        .history-pagination p {
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .parent-history {
                padding: 18px 12px;
            }

            .history-heading h1 {
                font-size: 23px;
            }

            .card-header {
                padding: 18px 15px;
            }

            .history-filters {
                padding: 18px 15px;
            }

            .filter-group {
                flex-basis: calc(50% - 10px);
            }

            .filter-actions {
                width: 100%;
            }

            .filter-btn,
            .reset-btn {
                flex: 1;
            }

            .history-table th,
            .history-table td {
                padding: 13px 14px;
            }
        }

        @media (max-width: 480px) {
            .filter-group {
                flex-basis: 100%;
            }

            .record-count {
                font-size: 11px;
                padding: 7px 9px;
            }

            .card-header h2 {
                font-size: 15px;
            }

            .history-pagination {
                padding: 15px;
            }
        }
    </style>

@endsection
