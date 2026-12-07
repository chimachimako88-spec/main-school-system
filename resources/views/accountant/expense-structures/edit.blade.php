@extends('layouts.accountants')

@section('title', 'Edit Expense Structure')

@section('content')

    <style>
        .expense-structure-edit {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            margin: 0 auto;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .expense-structure-edit * {
            box-sizing: border-box;
        }

        .expense-structure-edit .page-header {
            margin-bottom: 25px;
        }

        .expense-structure-edit .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-structure-edit .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .expense-structure-edit .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .expense-structure-edit .card h3 {
            font-size: 17px;
            margin: 0 0 20px;
        }

        .expense-structure-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .expense-structure-edit .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .expense-structure-edit .full {
            grid-column: 1 / -1;
        }

        .expense-structure-edit label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .expense-structure-edit input,
        .expense-structure-edit select,
        .expense-structure-edit textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .expense-structure-edit textarea {
            min-height: 120px;
            resize: vertical;
        }

        .expense-structure-edit input:focus,
        .expense-structure-edit select:focus,
        .expense-structure-edit textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgb(37 99 235 / 10%);
        }

        .expense-structure-edit .readonly {
            background: #f3f4f6;
            color: #6b7280;
        }

        .expense-structure-edit .help {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 6px;
        }

        .expense-structure-edit .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .expense-structure-edit .is-invalid {
            border-color: #dc2626;
        }

        .expense-structure-edit .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .expense-structure-edit .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .expense-structure-edit .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .expense-structure-edit .btn {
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

        .expense-structure-edit .cancel {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-structure-edit .cancel:hover {
            background: #e5e7eb;
        }

        .expense-structure-edit .save {
            background: #2563eb;
            color: #fff;
        }

        .expense-structure-edit .save:hover {
            background: #1d4ed8;
        }

        @media (max-width: 700px) {
            .expense-structure-edit {
                padding: 18px;
            }

            .expense-structure-edit .form-grid {
                grid-template-columns: 1fr;
            }

            .expense-structure-edit .full {
                grid-column: auto;
            }

            .expense-structure-edit .card {
                padding: 18px;
            }

            .expense-structure-edit .actions {
                flex-direction: column-reverse;
            }

            .expense-structure-edit .actions .btn {
                width: 100%;
            }
        }
    </style>

    <main class="expense-structure-edit">

        <div class="page-header">
            <h1>Edit Expense Structure</h1>

            <p>
                Update the expense structure information.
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

        <form action="{{ route('accountant.expense-structures.update', $expenseStructure) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <h3>Expense Structure Information</h3>

                <div class="form-grid">

                    {{-- Structure ID --}}
                    <div class="form-group">
                        <label for="structureId">Structure ID</label>

                        <input type="text" id="structureId" class="readonly" value="{{ $expenseStructure->id }}"
                            readonly>

                        <span class="help">
                            This ID is generated by the database and cannot be changed.
                        </span>
                    </div>

                    {{-- Expense name --}}
                    <div class="form-group">
                        <label for="name">Expense Name *</label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name', $expenseStructure->name) }}" placeholder="e.g. Staff Salaries"
                            maxlength="255" required class="{{ $errors->has('name') ? 'is-invalid' : '' }}">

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

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('expense_category_id', $expenseStructure->expense_category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('expense_category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Budget period --}}
                    <div class="form-group">
                        <label for="period">Budget Period *</label>

                        <select id="period" name="period" required
                            class="{{ $errors->has('period') ? 'is-invalid' : '' }}">
                            <option value="">Select Period</option>
                            @foreach (\App\Enums\ExpenseStructurePeriod::cases() as $period)
                                <option value="{{ $period->value }}" @selected(old('period', $expenseStructure->period instanceof \BackedEnum ? $expenseStructure->period->value : $expenseStructure->period) === $period->value)>
                                    {{ $period->label() }}
                                </option>
                            @endforeach

                        </select>

                        @error('period')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Budget amount --}}
                    <div class="form-group">
                        <label for="budget">Budget Amount (₦) *</label>

                        <input type="number" id="budget" name="budget"
                            value="{{ old('budget', $expenseStructure->budget) }}" min="0" step="0.01"
                            placeholder="0.00" required class="{{ $errors->has('budget') ? 'is-invalid' : '' }}">

                        @error('budget')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">Status *</label>

                        @php
                            $currentStatus =
                                $expenseStructure->status instanceof \BackedEnum
                                    ? $expenseStructure->status->value
                                    : $expenseStructure->status;
                        @endphp

                        <select id="status" name="status" required
                            class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="active" @selected(old('status', $currentStatus) === 'active')>
                                Active
                            </option>

                            <option value="expired" @selected(old('status', $currentStatus) === 'expired')>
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
                            class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $expenseStructure->description) }}</textarea>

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
                    Save Changes
                </button>
            </div>

        </form>

    </main>

@endsection
