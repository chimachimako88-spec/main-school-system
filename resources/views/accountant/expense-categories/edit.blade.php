@extends('layouts.accountants')

@section('title', 'Edit Expense Category')

@section('content')

    <style>
        .expense-category-page {
            padding: 30px;
            max-width: 1100px;
            margin: 0 auto;
            color: #1f2937;
        }

        .expense-category-page * {
            box-sizing: border-box;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin: 0 0 7px;
            color: #111827;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 17px;
            margin: 0 0 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .required {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
            font-family: inherit;
        }

        .form-group textarea {
            min-height: 125px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .readonly {
            background: #f3f4f6 !important;
            color: #6b7280 !important;
        }

        .help {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.5;
        }

        .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .is-invalid {
            border-color: #dc2626 !important;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #374151;
            border-color: #e5e7eb;
        }

        .btn-save {
            background: #2563eb;
            color: #fff;
        }

        .btn-save:hover {
            background: #1d4ed8;
        }

        @media (max-width: 800px) {
            .expense-category-page {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }

        @media (max-width: 480px) {
            .expense-category-page {
                padding: 14px;
            }

            .card {
                padding: 18px;
            }

            .actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>

    @php
        $currentStatus = old('status', $expenseCategory->status);
        $currentStatus = $currentStatus instanceof \BackedEnum ? $currentStatus->value : (string) $currentStatus;
    @endphp

    <main class="expense-category-page">

        <div class="page-header">
            <h1>Edit Expense Category</h1>
            <p>Update the information for this expense category.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('accountant.expense-categories.update', $expenseCategory) }}" method="POST">
            @csrf
            @method('PUT')

            <section class="card">

                <h3>Expense Category Information</h3>

                <div class="form-grid">

                    {{-- Category ID --}}
                    <div class="form-group">
                        <label for="category_id">Category ID</label>

                        <input type="text" id="category_id" class="readonly" value="{{ $expenseCategory->id }}" readonly>

                        <span class="help">
                            Category ID cannot be changed.
                        </span>
                    </div>

                    {{-- Category Name --}}
                    <div class="form-group">
                        <label for="name">
                            Category Name <span class="required">*</span>
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name', $expenseCategory->name) }}" placeholder="e.g. Staff Salaries"
                            minlength="2" maxlength="255" required autocomplete="off"
                            class="@error('name') is-invalid @enderror" @error('name') aria-invalid="true" @enderror>

                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">
                            Status <span class="required">*</span>
                        </label>

                        <select id="status" name="status" required class="@error('status') is-invalid @enderror">
                            <option value="active" {{ strtolower($currentStatus) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ strtolower($currentStatus) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                        <span class="help">
                            Inactive categories can be retained for historical records.
                        </span>
                    </div>

                    {{-- Description --}}
                    <div class="form-group full">
                        <label for="description">Description</label>

                        <textarea id="description" name="description" placeholder="Describe this expense category..." maxlength="2000"
                            class="@error('description') is-invalid @enderror">{{ old('description', $expenseCategory->description) }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </section>

            <div class="actions">
                <a href="{{ route('accountant.expense-categories.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-save">
                    Update Expense Category
                </button>
            </div>

        </form>

    </main>

@endsection
