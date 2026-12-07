@extends($layout)

@section('title', 'Edit Leave Request')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined"
        rel="stylesheet">

    <style>
        .leave-edit,
        .leave-edit * {
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        .leave-edit {
            width: 100%;
            max-width: 1100px;
            padding: 28px;
            color: #1f2937;
        }

        .leave-edit .page-header {
            margin-bottom: 25px;
        }

        .leave-edit .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
            font-weight: 700;
        }

        .leave-edit .page-header p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .leave-edit .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .leave-edit .section-title {
            font-size: 16px;
            padding-bottom: 15px;
            margin: 0 0 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .leave-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .leave-edit .full {
            grid-column: 1 / -1;
        }

        .leave-edit .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #475569;
        }

        .leave-edit .form-group input,
        .leave-edit .form-group select,
        .leave-edit .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            color: #1f2937;
            background: #fff;
        }

        .leave-edit .form-group input:focus,
        .leave-edit .form-group select:focus,
        .leave-edit .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .leave-edit .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .leave-edit .form-group input[readonly] {
            background: #f8fafc;
            color: #64748b;
        }

        .leave-edit .field-error {
            display: block;
            color: #dc2626;
            font-size: 11px;
            margin-top: 5px;
        }

        .leave-edit .hint {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-top: 5px;
        }

        .leave-edit .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .leave-edit .btn {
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

        .leave-edit .btn-primary {
            background: #2563eb;
            color: white;
        }

        .leave-edit .btn-primary:hover {
            background: #1d4ed8;
        }

        .leave-edit .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .leave-edit .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        .leave-edit .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .leave-edit .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .leave-edit .required {
            color: #dc2626;
        }

        @media (max-width: 768px) {
            .leave-edit {
                padding: 18px;
            }

            .leave-edit .form-card {
                padding: 18px;
            }

            .leave-edit .form-grid {
                grid-template-columns: 1fr;
            }

            .leave-edit .full {
                grid-column: auto;
            }

            .leave-edit .form-actions .btn {
                flex: 1;
            }
        }
    </style>

    <div class="leave-edit">

        <div class="page-header">
            <h1>Edit Leave Request</h1>
            <p>
                Update the details of leave request
                #{{ $leaveRequest->getKey() }}.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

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

        @php
            $enumValue = static function ($value) {
                return $value instanceof \BackedEnum ? $value->value : $value;
            };

            $enumLabel = static function ($value) {
                if ($value instanceof \BackedEnum) {
                    return method_exists($value, 'label')
                        ? $value->label()
                        : \Illuminate\Support\Str::headline($value->value);
                }

                return \Illuminate\Support\Str::headline((string) $value);
            };

            $currentLeaveType = old('leave_type', $enumValue($leaveRequest->leave_type));

            $currentPriority = old('priority', $enumValue($leaveRequest->priority));

            $startDate = old(
                'start_date',
                $leaveRequest->start_date
                    ? \Illuminate\Support\Carbon::parse($leaveRequest->start_date)->format('Y-m-d')
                    : '',
            );

            $endDate = old(
                'end_date',
                $leaveRequest->end_date
                    ? \Illuminate\Support\Carbon::parse($leaveRequest->end_date)->format('Y-m-d')
                    : '',
            );
        @endphp

        <div class="form-card">

            <h3 class="section-title">Leave Information</h3>

            <form id="editLeaveForm" action="{{ route($leaveRoutePrefix . '.leaves.update', $leaveRequest) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    {{-- Request owner --}}
                    <div class="form-group full">
                        <label>Requesting Staff Member</label>

                        <input type="text"
                            value="{{ trim(($leaveRequest->user?->first_name ?? '') . ' ' . ($leaveRequest->user?->last_name ?? '')) ?: $leaveRequest->user?->email ?? 'User #' . $leaveRequest->user_id }}"
                            readonly>

                        <small class="hint">
                            The request owner cannot be changed from this form.
                        </small>
                    </div>

                    {{-- Leave type --}}
                    <div class="form-group">
                        <label for="leave_type">
                            Leave Type <span class="required">*</span>
                        </label>

                        <select id="leave_type" name="leave_type" required>
                            <option value="">Select leave type</option>

                            @foreach ($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->value }}" @selected($currentLeaveType === $leaveType->value)>
                                    {{ $enumLabel($leaveType) }}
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
                                <option value="{{ $priority->value }}" @selected($currentPriority === $priority->value)>
                                    {{ $enumLabel($priority) }}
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

                        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" required>

                        @error('start_date')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- End date --}}
                    <div class="form-group">
                        <label for="end_date">
                            End Date <span class="required">*</span>
                        </label>

                        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" required>

                        @error('end_date')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Number of days --}}
                    <div class="form-group">
                        <label for="days">Number of Days</label>

                        <input type="number" id="days" value="{{ old('days', $leaveRequest->days ?? '') }}" readonly
                            placeholder="Calculated automatically">

                        <small class="hint">
                            Includes both the start and end dates.
                        </small>
                    </div>

                    {{-- Status is intentionally not editable here --}}
                    <div class="form-group">
                        <label>Current Status</label>

                        <input type="text" value="{{ $enumLabel($leaveRequest->status) }}" readonly>

                        <small class="hint">
                            Status changes are handled by the approval, rejection,
                            and cancellation actions.
                        </small>
                    </div>

                    {{-- Reason --}}
                    <div class="form-group full">
                        <label for="reason">
                            Reason for Leave <span class="required">*</span>
                        </label>

                        <textarea id="reason" name="reason" required placeholder="Explain why you are requesting leave...">{{ old('reason', $leaveRequest->reason) }}</textarea>

                        @error('reason')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Notes: include only if supported by your migration/request --}}
                    <div class="form-group full">
                        <label for="notes">Additional Notes</label>

                        <textarea id="notes" name="notes" placeholder="Enter any additional information...">{{ old('notes', $leaveRequest->notes ?? '') }}</textarea>

                        @error('notes')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route($leaveRoutePrefix . '.leaves.show', $leaveRequest) }}" class="btn btn-secondary">
                        <span class="material-symbols-outlined" style="font-size:18px;">
                            close
                        </span>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-outlined" style="font-size:18px;">
                            save
                        </span>
                        Update Request
                    </button>

                </div>
            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editLeaveForm');
            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');
            const daysInput = document.getElementById('days');

            function calculateDays() {
                const start = startInput.value;
                const end = endInput.value;

                if (!start || !end) {
                    daysInput.value = '';
                    endInput.setCustomValidity('');
                    return;
                }

                const startDate = new Date(start + 'T00:00:00Z');
                const endDate = new Date(end + 'T00:00:00Z');

                if (endDate < startDate) {
                    daysInput.value = '';
                    endInput.setCustomValidity(
                        'End date cannot be before start date.'
                    );
                    return;
                }

                endInput.setCustomValidity('');

                const difference = endDate.getTime() - startDate.getTime();

                daysInput.value =
                    Math.floor(difference / 86400000) + 1;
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

            calculateDays();
        });
    </script>

@endsection
