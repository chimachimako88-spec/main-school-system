@extends('layouts.accountants')

@section('title', 'Create Fee Structure')

@section('content')

    @php
        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $storeRoute = $routePrefix . '.fee-structures.store';
        $indexRoute = $routePrefix . '.fee-structures.index';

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
    @endphp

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

        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 28px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .required {
            color: #dc2626;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
            color: #1f2937;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .form-control:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .field-hint {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-top: 6px;
        }

        .amount-box {
            position: relative;
        }

        .amount-symbol {
            position: absolute;
            left: 12px;
            top: 12px;
            color: #6b7280;
        }

        .amount-input {
            padding-left: 30px;
        }

        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.6;
            font-size: 14px;
        }

        .field-error {
            display: block;
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .primary:hover {
            background: #1d4ed8;
        }

        @media (max-width: 700px) {
            .content {
                padding: 20px 15px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>

    <main class="main">
        <section class="content">

            <div class="page-header">
                <h1>Create Fee Structure</h1>
                <p>Assign a fee category and amount to a class.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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

            <form action="{{ route($storeRoute) }}" method="POST" class="form-card">
                @csrf

                <h3 class="section-title">Fee Structure Information</h3>

                <div class="info-box">
                    <strong>How it works</strong>
                    <br>
                    Select the academic year first, then choose the term, one of that year's classes
                    and the fee category, and enter the amount students in that class should pay.
                </div>

                <div class="form-grid">

                    {{-- Academic Year --}}
                    <div class="form-group">
                        <label for="academic_year_id">
                            Academic Year <span class="required">*</span>
                        </label>

                        <select name="academic_year_id" id="academic_year_id"
                            class="form-control @error('academic_year_id') is-invalid @enderror" required>
                            <option value="">Select Academic Year</option>

                            @foreach ($academicYears as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                    {{ $academicYear->name ?? ($academicYear->year ?? $academicYear->academic_year) }}
                                </option>
                            @endforeach
                        </select>

                        @error('academic_year_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Term --}}
                    <div class="form-group">
                        <label for="term">
                            Term <span class="required">*</span>
                        </label>

                        <select name="term" id="term" class="form-control @error('term') is-invalid @enderror"
                            required>
                            <option value="">Select Term</option>
                            @foreach (\App\Enums\Term::cases() as $termCase)
                                <option value="{{ $termCase->value }}" @selected(old('term') === $termCase->value)>
                                    {{ $termCase->label() }}
                                </option>
                            @endforeach
                        </select>

                        @error('term')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Class (filled by JavaScript based on the selected academic year) --}}
                    <div class="form-group">
                        <label for="school_class_id">
                            Class <span class="required">*</span>
                        </label>

                        <select name="school_class_id" id="school_class_id"
                            class="form-control @error('school_class_id') is-invalid @enderror" required disabled>
                            <option value="">Select an academic year first</option>
                        </select>

                        <span id="classHint" class="field-hint"></span>

                        @error('school_class_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Fee Category --}}
                    <div class="form-group">
                        <label for="fee_category_id">
                            Fee Category <span class="required">*</span>
                        </label>

                        <select name="fee_category_id" id="fee_category_id"
                            class="form-control @error('fee_category_id') is-invalid @enderror" required>
                            <option value="">Select Fee Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('fee_category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                    @if (!empty($category->category_no))
                                        ({{ $category->category_no }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('fee_category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="form-group">
                        <label for="amount">
                            Amount <span class="required">*</span>
                        </label>

                        <div class="amount-box">
                            <span class="amount-symbol">₦</span>

                            <input type="number" name="amount" id="amount"
                                class="form-control amount-input @error('amount') is-invalid @enderror" min="0.01"
                                step="0.01" value="{{ old('amount') }}" placeholder="50000" required>
                        </div>

                        @error('amount')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">
                            Status <span class="required">*</span>
                        </label>

                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror"
                            required>
                            <option value="Active" @selected(old('status', 'Active') === 'Active')>Active</option>
                            <option value="Inactive" @selected(old('status') === 'Inactive')>Inactive</option>
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Structure ID --}}
                    <div class="form-group">
                        <label for="structure_id">
                            Structure ID <span class="required">*</span>
                        </label>

                        <input type="text" name="structure_id" id="structure_id"
                            class="form-control @error('structure_id') is-invalid @enderror"
                            value="{{ old('structure_id') }}" placeholder="e.g. FS-001" required>

                        @error('structure_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group full">
                        <label for="description">Description</label>

                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                            rows="5" placeholder="Add notes about this fee structure...">{{ old('description') }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="actions">
                    <a href="{{ route($indexRoute) }}" class="btn secondary">Cancel</a>

                    <button type="submit" class="btn primary">Create Fee Structure</button>
                </div>
            </form>

        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                    classHint.textContent = 'Create a class for this academic year before adding a fee structure.';
                    return;
                }

                setPlaceholder('Select Class');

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

            // Changing the academic year resets the class so a class from another year can't stay selected.
            yearSelect.addEventListener('change', function() {
                loadClasses(null);
            });

            // On first load (and after a validation error) restore the previously chosen class.
            loadClasses(previousClassId);
        });
    </script>

@endsection
