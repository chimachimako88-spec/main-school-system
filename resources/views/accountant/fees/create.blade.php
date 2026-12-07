@extends('layouts.accountants')

@section('title', 'Create Fee')

@section('content')

    @php
        // Classes passed to JavaScript so the Class dropdown can follow the selected academic year.
        $classOptions = $classes
            ->map(
                fn($class) => [
                    'id' => $class->id,
                    'name' => $class->class_name,
                    'academic_year_id' => $class->academic_year_id,
                ],
            )
            ->values();

        // Students passed to JavaScript so the Student dropdown can follow the selected class.
        // Assumes students store their class in school_class_id (falls back to class_id).
        $studentOptions = $students
            ->map(
                fn($student) => [
                    'id' => $student->id,
                    'name' => trim(
                        $student->first_name .
                            ' ' .
                            $student->last_name .
                            ($student->admission_no ? ' — ' . $student->admission_no : ''),
                    ),
                    'school_class_id' => $student->school_class_id ?? ($student->class_id ?? null),
                ],
            )
            ->values();
    @endphp

    <style>
        .main {
            width: 100%;
            min-width: 0;
        }

        .content {
            padding: 28px;
            color: #1f2937;
        }

        .page-header {
            margin-bottom: 22px;
        }

        .page-header h1 {
            font-size: 26px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-header h3 {
            font-size: 16px;
        }

        .card-header p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }

        .card-body {
            padding: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
        }

        .required {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            font-size: 13px;
            outline: none;
            background: white;
            color: #1f2937;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #4f46e5;
        }

        .form-group select:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
        }

        .input-error {
            border-color: #dc2626 !important;
        }

        .summary {
            padding: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .summary-row span {
            color: #6b7280;
        }

        .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .summary-row.total {
            font-size: 17px;
            font-weight: bold;
            border-bottom: none;
            padding-top: 17px;
        }

        .summary-row.balance {
            color: #dc2626;
            font-weight: bold;
        }

        .status-box {
            margin-top: 15px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 7px;
            text-align: center;
            font-size: 13px;
        }

        .status-box span {
            font-weight: bold;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 7px;
            font-size: 13px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .help-text {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.5;
        }

        @media(max-width: 950px) {
            .form-layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media(max-width: 600px) {
            .content {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>

    <main class="main">
        <section class="content">

            <div class="page-header">
                <h1>Create Fee</h1>
                <p>Create a new student fee record.</p>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Please correct the following errors:</strong>

                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.fees.store') }}" method="POST">
                @csrf

                <div class="form-layout">

                    {{-- Main form --}}
                    <div>

                        {{-- Student and academic information --}}
                        <div class="card">
                            <div class="card-header">
                                <h3>Student & Academic Information</h3>
                                <p>Select the student and academic period.</p>
                            </div>

                            <div class="card-body">
                                <div class="form-grid">

                                    {{-- Academic year comes first because it controls the class list --}}
                                    <div class="form-group">
                                        <label for="academic_year_id">
                                            Academic Year <span class="required">*</span>
                                        </label>

                                        <select name="academic_year_id" id="academic_year_id"
                                            class="@error('academic_year_id') input-error @enderror" required>
                                            <option value="">Select academic year</option>

                                            @foreach ($academicYears as $academicYear)
                                                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                                    {{ $academicYear->name ??
                                                        ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('academic_year_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Class (filled by JavaScript based on the selected academic year) --}}
                                    <div class="form-group">
                                        <label for="school_class_id">
                                            Class <span class="required">*</span>
                                        </label>

                                        <select name="school_class_id" id="school_class_id"
                                            class="@error('school_class_id') input-error @enderror" required disabled>
                                            <option value="">Select an academic year first</option>
                                        </select>

                                        <span id="classHint" class="help-text"></span>

                                        @error('school_class_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="term">
                                            Term <span class="required">*</span>
                                        </label>

                                        <select name="term" id="term" class="@error('term') input-error @enderror"
                                            required>
                                            <option value="">Select term</option>

                                            @foreach (['First Term', 'Second Term', 'Third Term'] as $term)
                                                <option value="{{ $term }}" @selected(old('term') === $term)>
                                                    {{ $term }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('term')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Student (filled by JavaScript based on the selected class) --}}
                                    <div class="form-group">
                                        <label for="student_id">
                                            Student <span class="required">*</span>
                                        </label>

                                        <select name="student_id" id="student_id"
                                            class="@error('student_id') input-error @enderror" required disabled>
                                            <option value="">Select a class first</option>
                                        </select>

                                        <span id="studentHint" class="help-text"></span>

                                        @error('student_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Fee details --}}
                        <div class="card">
                            <div class="card-header">
                                <h3>Fee Details</h3>
                                <p>Enter the fee amount and payment information.</p>
                            </div>

                            <div class="card-body">
                                <div class="form-grid">

                                    <div class="form-group">
                                        <label for="amount">
                                            Fee Amount (₦) <span class="required">*</span>
                                        </label>

                                        <input type="number" name="amount" id="amount" min="0.01" step="0.01"
                                            value="{{ old('amount') }}" placeholder="e.g. 150000"
                                            class="@error('amount') input-error @enderror" required>

                                        @error('amount')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="amount_paid">
                                            Amount Paid (₦)
                                        </label>

                                        <input type="number" name="amount_paid" id="amount_paid" min="0"
                                            step="0.01" value="{{ old('amount_paid', '0') }}" placeholder="e.g. 50000"
                                            class="@error('amount_paid') input-error @enderror">

                                        @error('amount_paid')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror

                                        <span class="help-text">
                                            Enter zero if the student has not paid yet.
                                        </span>
                                    </div>

                                    <div class="form-group">
                                        <label for="due_date">
                                            Due Date <span class="required">*</span>
                                        </label>

                                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}"
                                            class="@error('due_date') input-error @enderror" required>

                                        @error('due_date')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="status">
                                            Fee Status <span class="required">*</span>
                                        </label>

                                        <select name="status" id="status" class="@error('status') input-error @enderror"
                                            required>
                                            @foreach (['Pending', 'Partially Paid', 'Paid', 'Overdue'] as $status)
                                                <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('status')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Fee summary --}}
                    <aside>

                        <div class="card">
                            <div class="card-header">
                                <h3>Fee Summary</h3>
                                <p>Review the amount due for this fee.</p>
                            </div>

                            <div class="summary">

                                <div class="summary-row">
                                    <span>Fee Amount</span>
                                    <strong id="summaryAmount">₦0.00</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Amount Paid</span>
                                    <strong id="summaryPaid">₦0.00</strong>
                                </div>

                                <div class="summary-row total">
                                    <span>Total Balance</span>
                                    <strong id="summaryBalance">₦0.00</strong>
                                </div>

                                <div class="status-box">
                                    Status:
                                    <span id="summaryStatus">Pending</span>
                                </div>

                                <p class="help-text" style="margin-top: 14px;">
                                    This summary is a preview. The fee record is saved
                                    using the values submitted to the controller.
                                </p>

                            </div>
                        </div>

                    </aside>

                </div>

                {{-- Form actions --}}
                <div class="form-actions">
                    <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Fee
                    </button>
                </div>

            </form>

        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* --------------------------------------------------
             * Class dropdown follows the selected academic year
             * -------------------------------------------------- */
            const allClasses = @json($classOptions);
            const previousClassId = @json((string) old('school_class_id'));

            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('school_class_id');
            const classHint = document.getElementById('classHint');

            function setPlaceholder(text) {
                classSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                classSelect.appendChild(option);
            }

            function loadClasses(selectedClassId) {
                const yearId = yearSelect.value;

                classHint.textContent = '';

                if (!yearId) {
                    setPlaceholder('Select an academic year first');
                    classSelect.disabled = true;
                    return;
                }

                const matching = allClasses.filter(function(item) {
                    return String(item.academic_year_id) === String(yearId);
                });

                if (matching.length === 0) {
                    setPlaceholder('No classes found for this academic year');
                    classSelect.disabled = true;
                    classHint.textContent = 'Create a class for this academic year before adding a fee.';
                    return;
                }

                setPlaceholder('Select class');

                matching.forEach(function(item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;

                    if (selectedClassId && String(item.id) === String(selectedClassId)) {
                        option.selected = true;
                    }

                    classSelect.appendChild(option);
                });

                classSelect.disabled = false;
            }

            /* --------------------------------------------------
             * Student dropdown follows the selected class
             * -------------------------------------------------- */
            const allStudents = @json($studentOptions);
            const previousStudentId = @json((string) old('student_id'));

            const studentSelect = document.getElementById('student_id');
            const studentHint = document.getElementById('studentHint');

            function setStudentPlaceholder(text) {
                studentSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                studentSelect.appendChild(option);
            }

            function loadStudents(selectedStudentId) {
                const classId = classSelect.value;

                studentHint.textContent = '';

                if (!classId) {
                    setStudentPlaceholder('Select a class first');
                    studentSelect.disabled = true;
                    return;
                }

                const matching = allStudents.filter(function(item) {
                    return String(item.school_class_id) === String(classId);
                });

                if (matching.length === 0) {
                    setStudentPlaceholder('No students found in this class');
                    studentSelect.disabled = true;
                    studentHint.textContent = 'There are no students assigned to this class yet.';
                    return;
                }

                setStudentPlaceholder('Select student');

                matching.forEach(function(item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;

                    if (selectedStudentId && String(item.id) === String(selectedStudentId)) {
                        option.selected = true;
                    }

                    studentSelect.appendChild(option);
                });

                studentSelect.disabled = false;
            }

            // Changing the academic year resets the class (and therefore the student).
            yearSelect.addEventListener('change', function() {
                loadClasses(null);
                loadStudents(null);
            });

            // Changing the class resets the student so a student from another class can't stay selected.
            classSelect.addEventListener('change', function() {
                loadStudents(null);
            });

            // On first load (and after a validation error) restore the previous class and student.
            loadClasses(previousClassId);
            loadStudents(previousStudentId);

            /* --------------------------------------------------
             * Fee summary
             * -------------------------------------------------- */
            const amountInput = document.getElementById('amount');
            const paidInput = document.getElementById('amount_paid');
            const statusInput = document.getElementById('status');

            const summaryAmount = document.getElementById('summaryAmount');
            const summaryPaid = document.getElementById('summaryPaid');
            const summaryBalance = document.getElementById('summaryBalance');
            const summaryStatus = document.getElementById('summaryStatus');

            function formatMoney(value) {
                return new Intl.NumberFormat('en-NG', {
                    style: 'currency',
                    currency: 'NGN',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value);
            }

            function updateSummary() {
                const amount = Math.max(0, Number(amountInput.value) || 0);
                const paid = Math.max(0, Number(paidInput.value) || 0);
                const balance = Math.max(0, amount - paid);

                summaryAmount.textContent = formatMoney(amount);
                summaryPaid.textContent = formatMoney(paid);
                summaryBalance.textContent = formatMoney(balance);

                // Suggest a status based on the entered amounts.
                // The user can still select another status if needed.
                let suggestedStatus = 'Pending';

                if (amount > 0 && paid >= amount) {
                    suggestedStatus = 'Paid';
                } else if (paid > 0) {
                    suggestedStatus = 'Partially Paid';
                }

                if (statusInput.dataset.changed !== 'true') {
                    statusInput.value = suggestedStatus;
                }

                summaryStatus.textContent = statusInput.value;
            }

            statusInput.addEventListener('change', function() {
                statusInput.dataset.changed = 'true';
                summaryStatus.textContent = statusInput.value;
            });

            amountInput.addEventListener('input', updateSummary);

            paidInput.addEventListener('input', function() {
                // Recalculate and suggest a status whenever payment changes.
                statusInput.dataset.changed = 'false';
                updateSummary();
            });

            updateSummary();
        });
    </script>

@endsection
