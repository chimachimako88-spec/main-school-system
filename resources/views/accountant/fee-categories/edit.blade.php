@extends('layouts.admin')

@section('title', 'Edit Fee Category')

@section('content')

    <style>
        .fee-category-page {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .fee-category-page * {
            box-sizing: border-box;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin: 0 0 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 28px;
        }

        .section-title {
            font-size: 17px;
            margin: 0 0 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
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
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .form-control[readonly] {
            background: #f3f4f6;
            color: #2563eb;
            cursor: not-allowed;
            font-weight: 600;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .error-message {
            display: block;
            margin-top: 6px;
            color: #dc2626;
            font-size: 12px;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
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

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        @media (max-width: 700px) {
            .fee-category-page {
                padding: 20px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>

    <main class="fee-category-page">

        <div class="page-header">
            <h1>Edit Fee Category</h1>
            <p>Update the fee category information.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.fee-categories.update', $feeCategory) }}" method="POST" class="form-card">
            @csrf
            @method('PUT')

            <h3 class="section-title">Fee Category Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label for="category_no">Category ID</label>

                    <input type="text" id="category_no" class="form-control" value="{{ $feeCategory->category_no }}"
                        readonly>
                </div>

                <div class="form-group">
                    <label for="name">
                        Fee Category Name <span class="required">*</span>
                    </label>

                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $feeCategory->name) }}" maxlength="255" required>

                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="type">
                        Fee Type <span class="required">*</span>
                    </label>

                    <select id="type" name="type" class="form-control @error('type') is-invalid @enderror" required>
                        <option value="">Select Type</option>

                        <option value="Mandatory" @selected(old('type', $feeCategory->type) === 'Mandatory')>
                            Mandatory
                        </option>

                        <option value="Optional" @selected(old('type', $feeCategory->type) === 'Optional')>
                            Optional
                        </option>
                    </select>

                    @error('type')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="frequency">
                        Payment Frequency <span class="required">*</span>
                    </label>

                    <select id="frequency" name="frequency" class="form-control @error('frequency') is-invalid @enderror"
                        required>
                        <option value="">Select Frequency</option>

                        <option value="One-time" @selected(old('frequency', $feeCategory->frequency) === 'One-time')>
                            One-time
                        </option>

                        <option value="Termly" @selected(old('frequency', $feeCategory->frequency) === 'Termly')>
                            Termly
                        </option>

                        <option value="Annually" @selected(old('frequency', $feeCategory->frequency) === 'Annually')>
                            Annually
                        </option>

                        <option value="Monthly" @selected(old('frequency', $feeCategory->frequency) === 'Monthly')>
                            Monthly
                        </option>
                    </select>

                    @error('frequency')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="applicable_to">
                        Applicable To <span class="required">*</span>
                    </label>

                    <select id="applicable_to" name="applicable_to"
                        class="form-control @error('applicable_to') is-invalid @enderror" required>
                        <option value="">Select</option>

                        <option value="All Students" @selected(old('applicable_to', $feeCategory->applicable_to) === 'All Students')>
                            All Students
                        </option>

                        <option value="Primary Students" @selected(old('applicable_to', $feeCategory->applicable_to) === 'Primary Students')>
                            Primary Students
                        </option>

                        <option value="Junior Secondary" @selected(old('applicable_to', $feeCategory->applicable_to) === 'Junior Secondary')>
                            Junior Secondary
                        </option>

                        <option value="Senior Secondary" @selected(old('applicable_to', $feeCategory->applicable_to) === 'Senior Secondary')>
                            Senior Secondary
                        </option>

                        <option value="Transport Users" @selected(old('applicable_to', $feeCategory->applicable_to) === 'Transport Users')>
                            Transport Users
                        </option>
                    </select>

                    @error('applicable_to')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">
                        Status <span class="required">*</span>
                    </label>

                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror"
                        required>
                        <option value="Active" @selected(old('status', $feeCategory->status) === 'Active')>
                            Active
                        </option>

                        <option value="Inactive" @selected(old('status', $feeCategory->status) === 'Inactive')>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>

                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
                        placeholder="Describe what this fee is for...">{{ old('description', $feeCategory->description) }}</textarea>

                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('admin.fee-categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>

        </form>

    </main>

@endsection
