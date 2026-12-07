@extends('layouts.admin')

@section('title', 'Fee Category Details')

@section('content')

    <style>
        .main {
            width: 100%;
            min-width: 0;
        }

        .content {
            padding: 30px;
            max-width: 1100px;
            margin: 0 auto;
            color: #1f2937;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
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

        .category-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
        }

        .hero h2 {
            margin-bottom: 6px;
            font-size: 22px;
        }

        .hero p {
            color: #6b7280;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .hero .badge {
            margin-left: auto;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .mandatory {
            background: #dbeafe;
            color: #1e40af;
        }

        .optional {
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
            font-weight: 700;
            font-size: 16px;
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
            font-weight: 600;
        }

        .category-id {
            color: #2563eb;
            font-size: 18px;
        }

        .description-box {
            padding: 22px;
            line-height: 1.7;
            color: #4b5563;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .message {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-description {
            color: #9ca3af;
            font-style: italic;
        }

        @media (max-width: 700px) {
            .content {
                padding: 20px 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero {
                align-items: flex-start;
            }

            .hero .badge {
                margin-left: 0;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .detail:nth-child(odd) {
                border-right: none;
            }
        }
    </style>

    <main class="main">
        <section class="content">

            <div class="page-header">
                <div>
                    <h1>Fee Category Details</h1>
                    <p>View complete information about this fee category.</p>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.fee-categories.index') }}" class="btn back">
                        Back
                    </a>

                    <a href="{{ route('admin.fee-categories.edit', $feeCategory) }}" class="btn edit">
                        Edit Category
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="message error">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $categoryName = $feeCategory->name ?? 'Unnamed Category';

                $initials = collect(explode(' ', trim($categoryName)))
                    ->filter()
                    ->take(2)
                    ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                    ->implode('');

                $status = $feeCategory->status ?? 'Inactive';
                $type = $feeCategory->type ?? 'Optional';

                $statusClass = strtolower($status) === 'active' ? 'active' : 'inactive';

                $typeClass = strtolower($type) === 'mandatory' ? 'mandatory' : 'optional';
            @endphp

            {{-- Category overview --}}
            <div class="hero">
                <div class="category-icon">
                    {{ $initials ?: 'FC' }}
                </div>

                <div>
                    <h2>{{ $feeCategory->name }}</h2>

                    <p>
                        {{ $feeCategory->category_no ?: 'No category number assigned' }}
                    </p>
                </div>

                <span class="badge {{ $statusClass }}">
                    {{ $status }}
                </span>
            </div>

            {{-- Category information --}}
            <div class="card">
                <div class="card-title">
                    Fee Category Information
                </div>

                <div class="details">

                    <div class="detail">
                        <div class="label">Category Number</div>
                        <div class="value category-id">
                            {{ $feeCategory->category_no ?: 'Not assigned' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Fee Category</div>
                        <div class="value">
                            {{ $feeCategory->name }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Fee Type</div>
                        <div>
                            <span class="badge {{ $typeClass }}">
                                {{ $type }}
                            </span>
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Payment Frequency</div>
                        <div class="value">
                            {{ $feeCategory->frequency ?: 'Not specified' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Applicable To</div>
                        <div class="value">
                            {{ $feeCategory->applicable_to ?: 'Not specified' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Status</div>
                        <div>
                            <span class="badge {{ $statusClass }}">
                                {{ $status }}
                            </span>
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Associated Fee Structures</div>
                        <div class="value">
                            {{ $feeCategory->fee_structures_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Date Created</div>
                        <div class="value">
                            {{ $feeCategory->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="label">Last Updated</div>
                        <div class="value">
                            {{ $feeCategory->updated_at?->format('d M Y, h:i A') ?? 'Not available' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Description --}}
            <div class="card">
                <div class="card-title">
                    Description
                </div>

                <div class="description-box">
                    @if (filled($feeCategory->description))
                        {{ $feeCategory->description }}
                    @else
                        <span class="empty-description">
                            No description has been provided for this fee category.
                        </span>
                    @endif
                </div>
            </div>

            {{-- Related fee structures --}}
            <div class="card">
                <div class="card-title">
                    Associated Fee Structures
                </div>

                @if ($feeCategory->feeStructures->isNotEmpty())
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background: #f9fafb;">
                                    <th style="padding: 14px 18px;">Fee Structure</th>
                                    <th style="padding: 14px 18px;">Amount</th>
                                    <th style="padding: 14px 18px;">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($feeCategory->feeStructures as $structure)
                                    <tr>
                                        <td style="padding: 14px 18px; border-top: 1px solid #eef0f3;">
                                            {{ $structure->name ?? ($structure->fee_structure_no ?? 'Fee Structure #' . $structure->id) }}
                                        </td>

                                        <td style="padding: 14px 18px; border-top: 1px solid #eef0f3;">
                                            @if (isset($structure->amount))
                                                {{ number_format((float) $structure->amount, 2) }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td style="padding: 14px 18px; border-top: 1px solid #eef0f3;">
                                            {{ $structure->status ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="description-box">
                        No fee structures are associated with this category yet.
                    </div>
                @endif
            </div>

        </section>
    </main>

@endsection
