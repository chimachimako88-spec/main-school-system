@extends('layouts.accountants')

@section('title', 'Create Expense Structure')

@section('content')

    <style>
        .expense-structure-create {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            margin: 0 auto;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .expense-structure-create * {
            box-sizing: border-box;
        }

        .expense-structure-create .page-header {
            margin-bottom: 25px;
        }

        .expense-structure-create .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-structure-create .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .expense-structure-create .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .expense-structure-create .card h3 {
            font-size: 17px;
            margin: 0 0 20px;
        }

        .expense-structure-create .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .expense-structure-create .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .expense-structure-create .full {
            grid-column: 1 / -1;
        }

        .expense-structure-create label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .expense-structure-create input,
        .expense-structure-create select,
        .expense-structure-create textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .expense-structure-create textarea {
            min-height: 120px;
            resize: vertical;
        }

        .expense-structure-create input:focus,
        .expense-structure-create select:focus,
        .expense-structure-create textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgb(37 99 235 / 10%);
        }

        .expense-structure-create .readonly {
            background: #f3f4f6;
            color: #6b7280;
        }

        .expense-structure-create .help {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 6px;
        }

        .expense-structure-create .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .expense-structure-create .is-invalid {
            border-color: #dc2626;
        }

        .expense-structure-create .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .expense-structure-create .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .expense-structure-create .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .expense-structure-create .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .expense-structure-create .cancel {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-structure-create .cancel:hover {
            background: #e5e7eb;
        }

        .expense-structure-create .save {
            background: #2563eb;
            color: #fff;
        }

        .expense-structure-create .save:hover {
            background: #1d4ed8;
        }

        @media (max-width: 700px) {
            .expense-structure-create {
                padding: 18px;
            }

            .expense-structure-create .form-grid {
                grid-template-columns: 1fr;
            }

            .expense-structure-create .full {
                grid-column: auto;
            }

            .expense-structure-create .card {
                padding: 18px;
            }

            .expense-structure-create .actions {
                flex-direction: column-reverse;
            }

            .expense-structure-create .actions .btn {
                width: 100%;
            }
        }
    </style>

    <main class="expense-structure-create">

        <div class="page-header">
            <h1>Create Expense Structure</h1>

            <p>
                Define an expense structure, assign its category, and set its budget.
            </p>
        </div>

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

        <form action="{{ route('accountant.expense-structures.store') }}" method="POST">
            @csrf

            <div class="card">
                <h3>Expense Structure Information</h3>

                <div class="form-grid">

                    {{-- Database-generated ID --}}
                    <div class="form-group">
                        <label for="structureId">Structure ID</label>

                        <input type="text" id="structureId" class="readonly" value="Generated automatically" readonly>

                        <span class="help">
                            The database assigns the record ID automatically.
                        </span>
                    </div>

                    {{-- Expense name --}}
                    <div class="form-group">
                        <label for="name">Expense Name *</label>

                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="e.g. Staff Salaries" maxlength="255" required
                            class="{{ $errors->has('name') ? 'is-invalid' : '' }}">

                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expense category --}}
                    <div class="form-group">
                        <label for="expense_category_id">Expense Category *</label>

                        <select id="expense_category_id" name="expense_category_id" required
                            class="{{ $errors->has('expense_category_id') ? 'is-invalid' : '' }}">
                            <option value="">Select Category</option>

                            @forelse ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('expense_category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @empty
                                <option value="" disabled>
                                    No expense categories available
                                </option>
                            @endforelse
                        </select>

                        @error('expense_category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                        <span class="help">
                            Select a category already created in the system.
                        </span>
                    </div>

                    {{-- Budget period --}}
                    <div class="form-group">
                        <label for="period">Budget Period *</label>

                        <select id="period" name="period" required
                            class="{{ $errors->has('period') ? 'is-invalid' : '' }}">
                            <option value="">Select Period</option>

                            @foreach (\App\Enums\ExpenseStructurePeriod::cases() as $period)
                                <option value="{{ $period->value }}" @selected(old('period') === $period->value)>
                                    {{ $period->label() }}
                                </option>
                            @endforeach
                        </select>

                        @error('period')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Budget --}}
                    <div class="form-group">
                        <label for="budget">Budget Amount (₦) *</label>

                        <input type="number" id="budget" name="budget" value="{{ old('budget') }}" min="0"
                            step="0.01" placeholder="0.00" required
                            class="{{ $errors->has('budget') ? 'is-invalid' : '' }}">

                        @error('budget')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">Status *</label>

                        <select id="status" name="status" required
                            class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="active" @selected(old('status', 'active') === 'active')>
                                Active
                            </option>

                            <option value="expired" @selected(old('status') === 'expired')>
                                Expired
                            </option>
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group full">
                        <label for="description">Description</label>

                        <textarea id="description" name="description" placeholder="Describe this expense structure..."
                            class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="actions">
                <a href="{{ route('accountant.expense-structures.index') }}" class="btn cancel">
                    Cancel
                </a>

                <button type="submit" class="btn save">
                    Create Expense Structure
                </button>
            </div>

        </form>

    </main>

@endsection
