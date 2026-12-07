@extends('layouts.student')

@section('title', $title)

@section('content')
    <section class="student-portal-page">
        <header>
            <div>
                <h1>{{ $title }}</h1>
                <p>{{ $description }}</p>
            </div>
            @if ($schoolClass)
                <p class="class-context">
                    {{ $schoolClass->class_name }}{{ $schoolClass->section ? ' · ' . $schoolClass->section : '' }}
                    @if ($schoolClass->academicYear)
                        · {{ $schoolClass->academicYear->name }}
                    @endif
                </p>
            @endif
        </header>

        <div class="portal-card">
            <form action="{{ url()->current() }}" method="GET" class="portal-search-form">
                <label for="portalIndexSearch">Search all {{ strtolower($title) }}</label>
                <div class="portal-search-controls">
                    <input type="search" id="portalIndexSearch" name="search" value="{{ $search }}"
                        placeholder="Search {{ strtolower($title) }}..." aria-label="Search all {{ strtolower($title) }}">
                    @if (request('per_page') === 'all')
                        <input type="hidden" name="per_page" value="all">
                    @endif
                    @if ($search !== '')
                        <a href="{{ url()->current() }}">Clear search</a>
                    @endif
                </div>
            </form>
            <div class="portal-table-scroll">
                <table>
                    <thead>
                        <tr>
                            @foreach ($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                @foreach ($record['cells'] as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                                <td>
                                    @if ($record['url'])
                                        <a href="{{ $record['url'] }}">View</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}">{{ $emptyMessage }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $records->links() }}</div>
        </div>
    </section>

    <style>
        .student-portal-page {
            padding: 28px;
            color: #1f2937;
        }

        .student-portal-page header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }

        .student-portal-page h1 {
            margin: 0 0 6px;
            font-size: 25px;
        }

        .student-portal-page header p {
            margin: 0;
            color: #6b7280;
        }

        .student-portal-page .class-context {
            padding: 9px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #fff;
        }

        .portal-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .portal-search-form {
            display: grid;
            gap: 7px;
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .portal-search-form label {
            color: #4b5563;
            font-size: 13px;
            font-weight: 600;
        }

        .portal-search-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .portal-search-controls input {
            width: min(100%, 420px);
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        .portal-search-controls a {
            color: #1d4ed8;
        }

        .portal-table-scroll {
            overflow-x: auto;
        }

        .portal-table-scroll table {
            width: 100%;
            border-collapse: collapse;
        }

        .portal-table-scroll th,
        .portal-table-scroll td {
            padding: 13px 15px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .portal-table-scroll th {
            background: #f9fafb;
            color: #4b5563;
            font-size: 12px;
        }

        .portal-table-scroll a {
            color: #1d4ed8;
        }

        .portal-pagination {
            padding: 14px;
        }
    </style>
@endsection
