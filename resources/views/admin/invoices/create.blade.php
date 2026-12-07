@extends('layouts.admin')

@section('title', 'Create Invoice')

@section('content')

    @php
        // Student data for the searchable student field (filtered by academic year in the browser).
        $studentData = collect($students)
            ->map(
                fn($student) => [
                    'id' => (string) $student->id,
                    'name' => trim($student->first_name . ' ' . $student->last_name),
                    'admission_no' => (string) ($student->admission_no ?? ''),
                    'year' => (string) ($student->academic_year_id ?? ''),
                ],
            )
            ->values();
    @endphp

    <style>
        .invoice-create {
            padding: 30px;
            max-width: 1400px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .invoice-create * {
            box-sizing: border-box;
        }

        .invoice-create a {
            text-decoration: none;
        }

        .invoice-create .breadcrumb {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .invoice-create .breadcrumb a {
            color: #2563eb;
        }

        .invoice-create .page-title {
            margin-bottom: 25px;
        }

        .invoice-create .page-title h2 {
            font-size: 24px;
            margin: 0 0 7px;
        }

        .invoice-create .page-title p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .invoice-create .layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .invoice-create .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            /* overflow stays visible so the student search list is not clipped */
        }

        .invoice-create .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 10px 10px 0 0;
        }

        .invoice-create .card-header h3 {
            font-size: 15px;
            margin: 0;
        }

        .invoice-create .card-header p {
            color: #6b7280;
            font-size: 11px;
            margin: 5px 0 0;
        }

        .invoice-create .card-body {
            padding: 22px;
        }

        .invoice-create .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .invoice-create .form-group {
            min-width: 0;
        }

        .invoice-create .full {
            grid-column: 1 / -1;
        }

        .invoice-create label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .invoice-create .required {
            color: #dc2626;
        }

        .invoice-create input,
        .invoice-create select,
        .invoice-create textarea {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .invoice-create input:focus,
        .invoice-create select:focus,
        .invoice-create textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .1);
        }

        .invoice-create select:disabled,
        .invoice-create input:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .invoice-create .readonly {
            background: #f3f4f6;
        }

        .invoice-create .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .invoice-create .hint {
            color: #6b7280;
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.5;
        }

        /* ---------- Searchable student field ---------- */

        .invoice-create .combo {
            position: relative;
        }

        .invoice-create .combo-input {
            padding-right: 36px;
        }

        .invoice-create .combo-icon {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 12px;
            pointer-events: none;
        }

        .invoice-create .combo-list {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 30;
            max-height: 260px;
            margin: 0;
            padding: 4px;
            overflow-y: auto;
            list-style: none;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
        }

        .invoice-create .combo.open .combo-list {
            display: block;
        }

        .invoice-create .combo-option {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 9px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .invoice-create .combo-option small {
            color: #6b7280;
            font-size: 11px;
        }

        .invoice-create .combo-option:hover,
        .invoice-create .combo-option.active {
            background: #eff6ff;
        }

        .invoice-create .combo-option.selected {
            background: #dbeafe;
            font-weight: 600;
        }

        .invoice-create .combo-empty {
            padding: 12px 10px;
            color: #6b7280;
            font-size: 12px;
            text-align: center;
        }

        /* ---------- Summary ---------- */

        .invoice-create .summary {
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .invoice-create .summary h4 {
            font-size: 14px;
            margin: 0 0 17px;
        }

        .invoice-create .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
            font-size: 12px;
        }

        .invoice-create .summary-row span {
            color: #6b7280;
        }

        .invoice-create .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .invoice-create .summary-total {
            border-top: 1px solid #d1d5db;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
        }

        .invoice-create .summary-total span {
            color: #111827;
            font-weight: bold;
        }

        .invoice-create .info-box {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 7px;
            padding: 12px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 16px;
        }

        .invoice-create .actions {
            padding: 20px;
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .invoice-create .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .invoice-create .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .invoice-create .btn-primary:hover {
            background: #1d4ed8;
        }

        .invoice-create .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .invoice-create .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .invoice-create .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .invoice-create .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 900px) {
            .invoice-create .layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .invoice-create {
                padding: 18px;
            }

            .invoice-create .form-grid {
                grid-template-columns: 1fr;
            }

            .invoice-create .full {
                grid-column: auto;
            }

            .invoice-create .card-body {
                padding: 16px;
            }

            .invoice-create .actions {
                padding: 16px;
            }

            .invoice-create .btn {
                flex: 1;
            }
        }
    </style>

    <div class="invoice-create">

        <div class="breadcrumb">
            <a href="{{ route('admin.invoices.index') }}">Invoices</a>
            &nbsp; / &nbsp;
            Create Invoice
        </div>

        <div class="page-title">
            <h2>Create New Invoice</h2>
            <p>Generate an invoice for a student's school fees.</p>
        </div>

        {{-- Success and error messages --}}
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

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="invoiceForm" action="{{ route('admin.invoices.store') }}" method="POST">
            @csrf

            <div class="layout">

                {{-- LEFT COLUMN --}}
                <div>

                    {{-- Invoice information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Information</h3>
                            <p>Invoice number is generated automatically when you save.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="invoice_date">
                                        Invoice Date
                                        <span class="required">*</span>
                                    </label>

                                    <input type="date" id="invoice_date" name="invoice_date"
                                        value="{{ old('invoice_date', now()->toDateString()) }}" required>

                                    @error('invoice_date')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Academic year comes first: it decides which students are listed --}}
                                <div class="form-group">
                                    <label for="academic_year_id">
                                        Academic Year
                                        <span class="required">*</span>
                                    </label>

                                    <select id="academic_year_id" name="academic_year_id" required>
                                        <option value="">Select academic year</option>

                                        @foreach ($academicYears as $academicYear)
                                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                                {{ $academicYear->name ??
                                                    ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('academic_year_id')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Searchable student field --}}
                                <div class="form-group">
                                    <label for="student_search">
                                        Student
                                        <span class="required">*</span>
                                    </label>

                                    <div class="combo" id="studentCombo">
                                        {{-- This hidden input is what gets submitted --}}
                                        <input type="hidden" id="student_id" name="student_id"
                                            value="{{ old('student_id') }}">

                                        <input type="text" id="student_search" class="combo-input"
                                            placeholder="Select academic year first" autocomplete="off" role="combobox"
                                            aria-autocomplete="list" aria-expanded="false" aria-controls="studentList"
                                            disabled>

                                        <span class="combo-icon" aria-hidden="true">&#9662;</span>

                                        <ul class="combo-list" id="studentList" role="listbox"></ul>
                                    </div>

                                    <div class="hint">
                                        Type a name or admission number to search. Only students in the selected
                                        academic year are listed.
                                    </div>

                                    <div class="field-error" id="studentError" style="display:none"></div>

                                    @error('student_id')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="term">
                                        Term
                                        <span class="required">*</span>
                                    </label>

                                    <select id="term" name="term" required>
                                        <option value="">Select term</option>

                                        @foreach ($terms as $termOption)
                                            <option value="{{ $termOption->value }}" @selected(old('term') === $termOption->value)>
                                                {{ $termOption->label() }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('term')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="due_date">
                                        Due Date
                                        <span class="required">*</span>
                                    </label>

                                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"
                                        required>

                                    @error('due_date')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Invoice amount --}}
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Amount</h3>
                            <p>Enter the total amount for this invoice.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="amount">
                                        Subtotal (₦)
                                        <span class="required">*</span>
                                    </label>

                                    <input type="number" id="amount" name="subtotal"
                                        value="{{ old('subtotal', old('amount')) }}" min="0.01" step="0.01"
                                        placeholder="e.g. 250000" required>

                                    @error('subtotal')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror

                                    <div class="hint">
                                        Enter the full amount due for this invoice.
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="amount_paid">Amount Paid (₦)</label>

                                    <input type="number" id="amount_paid"
                                        value="0.00" min="0" step="0.01" readonly>

                                    <div class="hint">
                                        Payments are recorded separately and counted after completion.
                                    </div>
                                </div>

                                <div class="form-group full">
                                    <label>Invoice Status</label>
                                    <div class="readonly">Pending — updated after a completed payment.</div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN --}}
                <div>
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Summary</h3>
                        </div>

                        <div class="card-body">
                            <div class="summary">

                                <h4>Payment Summary</h4>

                                <div class="summary-row">
                                    <span>Student</span>
                                    <strong id="summaryStudent">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Admission No.</span>
                                    <strong id="summaryAdmission">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Term</span>
                                    <strong id="summaryTerm">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Academic Year</span>
                                    <strong id="summaryYear">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Invoice Amount</span>
                                    <strong id="summaryAmount">₦0.00</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Amount Paid</span>
                                    <strong id="summaryPaid">₦0.00</strong>
                                </div>

                                <div class="summary-row summary-total">
                                    <span>Balance</span>
                                    <strong id="summaryBalance">₦0.00</strong>
                                </div>

                            </div>

                            <div class="info-box">
                                <strong>Important:</strong>
                                This form creates one invoice with a single total.
                                Individual fee items and discounts require additional
                                database fields or a separate invoice-items table.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="card">
                <div class="actions">
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Create Invoice
                    </button>
                </div>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('invoiceForm');
            const academicYearSelect = document.getElementById('academic_year_id');
            const termSelect = document.getElementById('term');
            const amountInput = document.getElementById('amount');
            const amountPaidInput = document.getElementById('amount_paid');

            // Searchable student field
            const combo = document.getElementById('studentCombo');
            const studentIdInput = document.getElementById('student_id');
            const searchInput = document.getElementById('student_search');
            const listEl = document.getElementById('studentList');
            const studentError = document.getElementById('studentError');

            const allStudents = @json($studentData);

            const money = new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            let yearStudents = []; // students of the selected academic year
            let visible = []; // students currently shown in the list
            let activeIndex = -1;

            const findStudent = id => allStudents.find(student => student.id === String(id)) || null;
            const selectedStudent = () => findStudent(studentIdInput.value);

            const labelFor = student => student.admission_no ?
                student.name + ' — ' + student.admission_no :
                student.name;

            function showError(message) {
                studentError.textContent = message || '';
                studentError.style.display = message ? 'block' : 'none';
            }

            function openList() {
                if (searchInput.disabled) return;
                combo.classList.add('open');
                searchInput.setAttribute('aria-expanded', 'true');
            }

            function closeList() {
                combo.classList.remove('open');
                searchInput.setAttribute('aria-expanded', 'false');
                activeIndex = -1;
            }

            // Show the chosen student's name in the box (or empty it when nothing is chosen).
            function restoreSearchText() {
                const student = selectedStudent();
                searchInput.value = student ? labelFor(student) : '';
            }

            function setActive(index) {
                const options = listEl.querySelectorAll('.combo-option');

                options.forEach(option => option.classList.remove('active'));

                if (!options.length) {
                    activeIndex = -1;
                    return;
                }

                activeIndex = (index + options.length) % options.length;
                options[activeIndex].classList.add('active');
                options[activeIndex].scrollIntoView({
                    block: 'nearest'
                });
            }

            function chooseStudent(student) {
                studentIdInput.value = student.id;
                searchInput.value = labelFor(student);
                showError('');
                closeList();
                updateSummary();
            }

            /**
             * Fill the list with students matching the typed text.
             * Every word typed must appear in the name or admission number.
             */
            function renderList(query) {
                const words = String(query || '').toLowerCase().split(/\s+/).filter(Boolean);

                visible = yearStudents.filter(student => {
                    const haystack = (student.name + ' ' + student.admission_no).toLowerCase();
                    return words.every(word => haystack.includes(word));
                });

                listEl.innerHTML = '';

                if (!visible.length) {
                    const empty = document.createElement('li');
                    empty.className = 'combo-empty';
                    empty.textContent = yearStudents.length ?
                        'No student matches your search.' :
                        'No students in this academic year.';
                    listEl.appendChild(empty);
                    activeIndex = -1;
                    return;
                }

                visible.forEach(function(student) {
                    const item = document.createElement('li');
                    item.className = 'combo-option';
                    item.setAttribute('role', 'option');

                    if (student.id === studentIdInput.value) {
                        item.classList.add('selected');
                    }

                    const name = document.createElement('span');
                    name.textContent = student.name;
                    item.appendChild(name);

                    if (student.admission_no) {
                        const meta = document.createElement('small');
                        meta.textContent = 'Admission No. ' + student.admission_no;
                        item.appendChild(meta);
                    }

                    // mousedown fires before the input loses focus, so the click is not lost.
                    item.addEventListener('mousedown', function(event) {
                        event.preventDefault();
                        chooseStudent(student);
                    });

                    listEl.appendChild(item);
                });

                setActive(0);
            }

            /**
             * Load the students of the given academic year into the search field.
             * `keepSelection` keeps the chosen student when they belong to that year.
             */
            function loadStudents(yearId, keepSelection) {
                yearStudents = yearId ?
                    allStudents.filter(student => student.year === String(yearId)) : [];

                const stillValid = keepSelection &&
                    yearStudents.some(student => student.id === studentIdInput.value);

                if (!stillValid) {
                    studentIdInput.value = '';
                }

                if (!yearId) {
                    searchInput.disabled = true;
                    searchInput.placeholder = 'Select academic year first';
                } else {
                    searchInput.disabled = false;
                    searchInput.placeholder = yearStudents.length ?
                        'Search student by name or admission number' :
                        'No students in this academic year';
                }

                restoreSearchText();
                renderList('');
                closeList();
            }

            function updateSummary() {
                const student = selectedStudent();
                const yearOption = academicYearSelect.options[academicYearSelect.selectedIndex];

                const amount = Math.max(0, Number(amountInput.value) || 0);
                const paid = Math.max(0, Number(amountPaidInput.value) || 0);
                const balance = Math.max(0, amount - paid);

                document.getElementById('summaryStudent').textContent = student ? student.name : '—';
                document.getElementById('summaryAdmission').textContent =
                    student && student.admission_no ? student.admission_no : '—';

                document.getElementById('summaryTerm').textContent =
                    termSelect.selectedOptions[0]?.value ?
                    termSelect.selectedOptions[0].textContent.trim() : '—';

                document.getElementById('summaryYear').textContent =
                    yearOption && yearOption.value ? yearOption.textContent.trim() : '—';

                document.getElementById('summaryAmount').textContent = money.format(amount);
                document.getElementById('summaryPaid').textContent = money.format(paid);
                document.getElementById('summaryBalance').textContent = money.format(balance);
            }

            // ---------- Search field events ----------

            searchInput.addEventListener('focus', function() {
                if (searchInput.disabled) return;
                searchInput.select();
                renderList('');
                openList();
            });

            searchInput.addEventListener('input', function() {
                // Typing means the person is looking for someone else, so clear the old choice.
                if (studentIdInput.value) {
                    studentIdInput.value = '';
                    updateSummary();
                }

                showError('');
                renderList(searchInput.value);
                openList();
            });

            searchInput.addEventListener('keydown', function(event) {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    openList();
                    setActive(activeIndex + 1);
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    openList();
                    setActive(activeIndex - 1);
                } else if (event.key === 'Enter') {
                    // Pick the highlighted student instead of submitting the form.
                    if (combo.classList.contains('open')) {
                        event.preventDefault();

                        if (visible[activeIndex]) {
                            chooseStudent(visible[activeIndex]);
                        }
                    }
                } else if (event.key === 'Escape') {
                    restoreSearchText();
                    closeList();
                }
            });

            searchInput.addEventListener('blur', function() {
                // Leaving the box without picking someone discards the half-typed text.
                restoreSearchText();
                closeList();
            });

            // ---------- Other form events ----------

            academicYearSelect.addEventListener('change', function() {
                loadStudents(academicYearSelect.value, false);
                showError('');
                updateSummary();
            });

            [termSelect, amountInput, amountPaidInput].forEach(function(element) {
                element.addEventListener('change', updateSummary);
                element.addEventListener('input', updateSummary);
            });

            form.addEventListener('submit', function(event) {
                // The visible search box is not what is submitted, so check the hidden value here.
                if (!studentIdInput.value) {
                    event.preventDefault();
                    showError(academicYearSelect.value ?
                        'Please choose a student from the list.' :
                        'Please select an academic year, then choose a student.');
                    (academicYearSelect.value ? searchInput : academicYearSelect).focus();
                    return;
                }

                const amount = Number(amountInput.value) || 0;
                const paid = Number(amountPaidInput.value) || 0;

                if (paid > amount) {
                    event.preventDefault();
                    alert('The amount already paid cannot exceed the invoice amount.');
                    amountPaidInput.focus();
                }
            });

            // Initial state keeps the previously chosen student after a failed validation.
            loadStudents(academicYearSelect.value, true);
            updateSummary();
        });
    </script>

@endsection
