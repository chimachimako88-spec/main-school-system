@extends($layout)

@section('title', 'Create Leave Request')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined"
        rel="stylesheet">

    <style>
        .leave-page,
        .leave-page * {
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        .leave-page {
            width: 100%;
            max-width: 1100px;
            padding: 28px;
            color: #1f2937;
        }

        .leave-page .page-header {
            margin-bottom: 25px;
        }

        .leave-page .page-header h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .leave-page .page-header p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .leave-page .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .leave-page .section-title {
            font-size: 16px;
            font-weight: 700;
            padding-bottom: 15px;
            margin: 0 0 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .leave-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .leave-page .full {
            grid-column: 1 / -1;
        }

        .leave-page .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #475569;
        }

        .leave-page .form-group input,
        .leave-page .form-group select,
        .leave-page .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .leave-page .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .leave-page .form-group input:focus,
        .leave-page .form-group select:focus,
        .leave-page .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .leave-page .form-group input[readonly] {
            background: #f8fafc;
            color: #64748b;
        }

        .leave-page .field-error {
            display: block;
            color: #dc2626;
            font-size: 11px;
            margin-top: 5px;
        }

        .leave-page .form-hint {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-top: 5px;
        }

        .leave-page .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .leave-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 18px;
            border-radius: 7px;
            border: 0;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .leave-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .leave-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .leave-page .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .leave-page .btn-secondary:hover {
            background: #e2e8f0;
        }

        .leave-page .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        .leave-page .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .leave-page .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .leave-page .required {
            color: #dc2626;
        }

        @media (max-width: 768px) {
            .leave-page {
                padding: 18px;
            }

            .leave-page .form-card {
                padding: 18px;
            }

            .leave-page .form-grid {
                grid-template-columns: 1fr;
            }

            .leave-page .full {
                grid-column: auto;
            }

            .leave-page .form-actions {
                justify-content: stretch;
            }

            .leave-page .form-actions .btn {
                flex: 1;
            }
        }
    </style>

    <div class="leave-page">

        <div class="page-header">
            <h1>Create Leave Request</h1>
            <p>Complete the form below to submit a leave application.</p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error message --}}
        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation summary --}}
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">

            <h3 class="section-title">Leave Information</h3>

            <form id="leaveForm" action="{{ route($leaveRoutePrefix . '.leaves.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    {{-- Request owner --}}
                    <div class="form-group full">
                        <label>Requesting Staff Member</label>
                        <input type="text" value="{{ auth()->user()->full_name }}" readonly>
                        <small class="form-hint">This request will be submitted for your account.</small>
                    </div>

                    {{-- Leave type --}}
                    <div class="form-group">
                        <label for="leave_type">
                            Leave Type <span class="required">*</span>
                        </label>

                        <select id="leave_type" name="leave_type" required>
                            <option value="">Select leave type</option>

                            @foreach ($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->value }}" @selected(old('leave_type') === $leaveType->value)>
                                    {{ method_exists($leaveType, 'label')
                                        ? $leaveType->label()
                                        : \Illuminate\Support\Str::headline($leaveType->value) }}
                                </option>
                            @endforeach
                        </select>

                        @error('leave_type')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Priority --}}
                    <div class="form-group">
                        <label for="priority">
                            Priority <span class="required">*</span>
                        </label>

                        <select id="priority" name="priority" required>
                            <option value="">Select priority</option>

                            @foreach ($priorities as $priority)
                                <option value="{{ $priority->value }}" @selected(old('priority', 'medium') === $priority->value)>
                                    {{ method_exists($priority, 'label') ? $priority->label() : \Illuminate\Support\Str::headline($priority->value) }}
                                </option>
                            @endforeach
                        </select>

                        @error('priority')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Start date --}}
                    <div class="form-group">
                        <label for="start_date">
                            Start Date <span class="required">*</span>
                        </label>

                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required>

                        @error('start_date')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- End date --}}
                    <div class="form-group">
                        <label for="end_date">
                            End Date <span class="required">*</span>
                        </label>

                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required>

                        @error('end_date')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Number of days --}}
                    <div class="form-group">
                        <label for="days">Number of Days</label>

                        <input type="number" id="days" name="days" value="{{ old('days') }}" min="1"
                            readonly placeholder="Calculated automatically">

                        <small class="form-hint">
                            Includes both the start date and end date.
                        </small>

                        @error('days')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Reason --}}
                    <div class="form-group full">
                        <label for="reason">
                            Reason for Leave <span class="required">*</span>
                        </label>

                        <textarea id="reason" name="reason" required placeholder="Explain why you are requesting leave...">{{ old('reason') }}</textarea>

                        @error('reason')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Additional notes --}}
                    <div class="form-group full">
                        <label for="notes">Additional Notes</label>

                        <textarea id="notes" name="notes" placeholder="Enter any additional information...">{{ old('notes') }}</textarea>

                        @error('notes')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route($leaveRoutePrefix . '.leaves.index') }}" class="btn btn-secondary">
                        <span class="material-symbols-outlined" style="font-size:18px;">
                            close
                        </span>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-outlined" style="font-size:18px;">
                            send
                        </span>
                        Submit Request
                    </button>

                </div>
            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');
            const daysInput = document.getElementById('days');
            const form = document.getElementById('leaveForm');

            function calculateDays() {
                const start = startInput.value;
                const end = endInput.value;

                if (!start || !end) {
                    daysInput.value = '';
                    endInput.setCustomValidity('');
                    return;
                }

                // ISO date strings are parsed as UTC to avoid local timezone issues.
                const startDate = new Date(start + 'T00:00:00Z');
                const endDate = new Date(end + 'T00:00:00Z');

                if (endDate < startDate) {
                    daysInput.value = '';
                    endInput.setCustomValidity(
                        'The end date cannot be before the start date.'
                    );
                    return;
                }

                endInput.setCustomValidity('');

                const difference = endDate.getTime() - startDate.getTime();
                daysInput.value = Math.floor(
                    difference / (1000 * 60 * 60 * 24)
                ) + 1;
            }

            startInput.addEventListener('change', calculateDays);
            endInput.addEventListener('change', calculateDays);

            form.addEventListener('submit', function(event) {
                calculateDays();

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                }
            });

            // Restore the calculated day count after validation errors.
            calculateDays();
        });
    </script>

@endsection
