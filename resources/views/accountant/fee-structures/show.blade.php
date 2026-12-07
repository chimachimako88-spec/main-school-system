@extends('layouts.accountants')

@section('title', 'Fee Structure Details')

@section('content')

    @php
        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $indexRoute = $routePrefix . '.fee-structures.index';
        $editRoute = $routePrefix . '.fee-structures.edit';
        $destroyRoute = $routePrefix . '.fee-structures.destroy';

        // Works for both plain strings and PHP backed enums
        $plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

        $statusRaw = $plain($feeStructure->status);
        $status = strtolower($statusRaw);
        $statusLabel = ucfirst($status);
        $termLabel = $plain($feeStructure->term);

        $statusClass = match ($status) {
            'active' => 'status-active',
            'inactive' => 'status-inactive',
            default => 'status-other',
        };

        $academicYear = $feeStructure->academicYear;
    @endphp

    <style>
        .main {
            width: 100%;
            min-width: 0;
        }

        .content {
            padding: 30px;
            max-width: 1100px;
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
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .back {
            background: #f3f4f6;
            color: #374151;
        }

        .edit {
            background: #2563eb;
            color: white;
        }

        .edit:hover {
            background: #1d4ed8;
        }

        .hero {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .icon-box {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
        }

        .hero h2 {
            margin-bottom: 6px;
            font-size: 21px;
        }

        .hero p {
            color: #6b7280;
            font-size: 14px;
        }

        .badge {
            margin-left: auto;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-other {
            background: #f3f4f6;
            color: #374151;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-title {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .detail {
            padding: 20px 22px;
            border-bottom: 1px solid #eef0f3;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .detail:nth-child(odd) {
            border-right: 1px solid #eef0f3;
        }

        .label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
        }

        .amount {
            font-size: 25px;
            color: #2563eb;
            font-weight: bold;
        }

        .description {
            padding: 22px;
            color: #4b5563;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .description-empty {
            color: #9ca3af;
            font-style: italic;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        @media (max-width: 700px) {
            .content {
                padding: 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .detail:nth-child(odd) {
                border-right: none;
            }

            .badge {
                margin-left: 0;
            }

            .amount {
                font-size: 22px;
            }
        }
    </style>

    <main class="main">
        <section class="content">

            {{-- Page header --}}
            <div class="page-header">
                <div>
                    <h1>Fee Structure Details</h1>
                    <p>View complete information about this fee structure.</p>
                </div>

                <div class="actions">
                    <a href="{{ route($indexRoute) }}" class="btn back">Back</a>

                    <a href="{{ route($editRoute, $feeStructure) }}" class="btn edit">Edit Structure</a>
                </div>
            </div>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Fee structure overview --}}
            <div class="hero">
                <div class="icon-box">₦</div>

                <div>
                    <h2>{{ $feeStructure->feeCategory?->name ?? 'Fee Category Not Available' }}</h2>

                    <p>Structure ID: {{ $feeStructure->structure_id }}</p>
                </div>

                <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            {{-- Main information --}}
            <div class="card">
                <div class="card-title">Fee Structure Information</div>

                <div class="details">

                    <div class="detail">
                        <div class="label">Structure ID</div>
                        <div class="value">{{ $feeStructure->structure_id }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Fee Category</div>
                        <div class="value">{{ $feeStructure->feeCategory?->name ?? 'N/A' }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Academic Year</div>
                        <div class="value">
                            {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'N/A')) }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Term</div>
                        <div class="value">{{ $termLabel ?: 'N/A' }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Class</div>
                        <div class="value">{{ $feeStructure->schoolClass?->name ?? 'N/A' }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Status</div>
                        <div class="value">{{ $statusLabel ?: 'N/A' }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Fee Amount</div>
                        <div class="amount">₦{{ number_format((float) $feeStructure->amount, 2) }}</div>
                    </div>

                    <div class="detail">
                        <div class="label">Created</div>
                        <div class="value">
                            {{ $feeStructure->created_at ? $feeStructure->created_at->format('d M Y, h:i A') : 'N/A' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Last Updated</div>
                        <div class="value">
                            {{ $feeStructure->updated_at ? $feeStructure->updated_at->format('d M Y, h:i A') : 'N/A' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Description --}}
            <div class="card">
                <div class="card-title">Description</div>

                <div class="description">
                    @if (filled($feeStructure->description))
                        {{ $feeStructure->description }}
                    @else
                        <span class="description-empty">No description has been provided.</span>
                    @endif
                </div>
            </div>

            {{-- Delete action --}}
            <div class="actions">
                <form action="{{ route($destroyRoute, $feeStructure) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this fee structure? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;">
                        Delete Fee Structure
                    </button>
                </form>
            </div>

        </section>
    </main>

@endsection
