@extends('layouts.accountants')

@section('title', 'Edit Expense')

@section('content')

    <style>
        .expense-edit {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .expense-edit *,
        .expense-edit *::before,
        .expense-edit *::after {
            box-sizing: border-box;
        }

        .expense-edit .page-header {
            margin-bottom: 25px;
        }

        .expense-edit .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-edit .page-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .expense-edit .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .expense-edit .section-title {
            font-size: 16px;
            margin: 0 0 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .expense-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .expense-edit .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .expense-edit .full {
            grid-column: 1 / -1;
        }

        .expense-edit label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .expense-edit label .required {
            color: #dc2626;
        }

        .expense-edit input,
        .expense-edit select,
        .expense-edit textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fff;
            color: #111827;
            font-family: inherit;
        }

        .expense-edit input:focus,
        .expense-edit select:focus,
        .expense-edit textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .expense-edit .readonly {
            background: #f9fafb;
            color: #6b7280;
        }

        .expense-edit textarea {
            min-height: 120px;
            resize: vertical;
        }

        .expense-edit .help {
            color: #6b7280;
            font-size: 11px;
            margin-top: 5px;
        }

        .expense-edit .field-error {
            color: #b91c1c;
            font-size: 12px;
            margin-top: 6px;
        }

        .expense-edit .is-invalid {
            border-color: #dc2626;
        }

        .expense-edit .alert {
            padding: 13px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .expense-edit .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .expense-edit .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .expense-edit .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .expense-edit .right-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .expense-edit .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
        }

        .expense-edit .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .expense-edit .btn-primary:hover {
            background: #1d4ed8;
        }

        .expense-edit .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-edit .btn-light:hover {
            background: #e5e7eb;
        }

        .expense-edit .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .expense-edit .btn-danger:hover {
            background: #fecaca;
        }

        @media (max-width: 750px) {
            .expense-edit {
                padding: 20px 15px;
            }

            .expense-edit .form-card {
                padding: 20px;
            }

            .expense-edit .form-grid {
                grid-template-columns: 1fr;
            }

            .expense-edit .full {
                grid-column: auto;
            }

            .expense-edit .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .expense-edit .right-actions {
                justify-content: flex-end;
            }
        }

        @media (max-width: 420px) {
            .expense-edit .right-actions {
                flex-direction: column-reverse;
            }

            .expense-edit .right-actions .btn,
            .expense-edit .form-actions>form .btn {
                width: 100%;
            }
        }
    </style>

    <main class="expense-edit">

        <div class="page-header">
            <h1>Edit Expense</h1>
            <p>Update the selected expense record.</p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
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

        <div class="form-card">

            <h3 class="section-title">Expense Information</h3>

            <form action="{{ route('accountant.expenses.update', $expense) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    {{-- Expense ID --}}
                    <div class="form-group">
                        <label for="expense_id">Expense ID</label>

                        <input type="text" id="expense_id" class="readonly" value="{{ $expense->getKey() }}" readonly>

                        <span class="help">
                            This is the database record ID.
                        </span>
                    </div>

                    {{-- Expense number --}}
                    <div class="form-group">
                        <label for="expense_no">
                            Expense Number <span class="required">*</span>
                        </label>

                        <input type="text" id="expense_no" name="expense_no"
                            value="{{ old('expense_no', $expense->expense_no) }}" maxlength="100" required
                            class="@error('expense_no') is-invalid @enderror">

                        @error('expense_no')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expense title --}}
                    <div class="form-group">
                        <label for="title">
                            Expense Title <span class="required">*</span>
                        </label>

                        <input type="text" id="title" name="title" value="{{ old('title', $expense->title) }}"
                            maxlength="255" required class="@error('title') is-invalid @enderror">

                        @error('title')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label for="expense_category_id">
                            Expense Category <span class="required">*</span>
                        </label>

                        <select id="expense_category_id" name="expense_category_id" required
                            class="@error('expense_category_id') is-invalid @enderror">
                            <option value="">Select category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('expense_category_id', $expense->expense_category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('expense_category_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="form-group">
                        <label for="amount">
                            Amount (₦) <span class="required">*</span>
                        </label>

                        <input type="number" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}"
                            min="0.01" step="0.01" required class="@error('amount') is-invalid @enderror">

                        @error('amount')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expense date --}}
                    <div class="form-group">
                        <label for="expense_date">
                            Expense Date <span class="required">*</span>
                        </label>

                        <input type="date" id="expense_date" name="expense_date"
                            value="{{ old(
                                'expense_date',
                                $expense->expense_date?->format('Y-m-d') ?? substr((string) $expense->expense_date, 0, 10),
                            ) }}"
                            required class="@error('expense_date') is-invalid @enderror">

                        @error('expense_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Vendor --}}
                    <div class="form-group">
                        <label for="vendor">
                            Vendor / Payee <span class="required">*</span>
                        </label>

                        <input type="text" id="vendor" name="vendor" value="{{ old('vendor', $expense->vendor) }}"
                            maxlength="255" required class="@error('vendor') is-invalid @enderror">

                        @error('vendor')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Payment method --}}
                    <div class="form-group">
                        <label for="payment_method">
                            Payment Method <span class="required">*</span>
                        </label>

                        @php
                            $paymentMethod = old('payment_method', $expense->payment_method);

                            if ($paymentMethod instanceof \BackedEnum) {
                                $paymentMethod = $paymentMethod->value;
                            }
                        @endphp

                        <select id="payment_method" name="payment_method" required
                            class="@error('payment_method') is-invalid @enderror">
                            <option value="">Select payment method</option>

                            @foreach (\App\Enums\paymentMethod::cases() as $method)
                                <option value="{{ $method->value }}" @selected($paymentMethod === $method->value)>
                                    {{ $method->label() }}
                                </option>
                            @endforeach
                        </select>

                        @error('payment_method')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">
                            Payment Status <span class="required">*</span>
                        </label>

                        @php
                            $expenseStatus = old('status', $expense->status);

                            if ($expenseStatus instanceof \BackedEnum) {
                                $expenseStatus = $expenseStatus->value;
                            }
                        @endphp

                        <select id="status" name="status" required class="@error('status') is-invalid @enderror">
                            <option value="">Select payment status</option>

                            @foreach (\App\Enums\ExpenseStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected($expenseStatus === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Reference --}}
                    <div class="form-group">
                        <label for="reference">Reference Number</label>

                        <input type="text" id="reference" name="reference"
                            value="{{ old('reference', $expense->reference) }}" maxlength="255"
                            class="@error('reference') is-invalid @enderror">

                        @error('reference')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group full">
                        <label for="description">Description</label>

                        <textarea id="description" name="description" class="@error('description') is-invalid @enderror">{{ old('description', $expense->description) }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <div>
                        <button type="submit" form="delete-expense-form" class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to permanently delete this expense?')">
                            Delete Expense
                        </button>
                    </div>

                    <div class="right-actions">
                        <a href="{{ route('accountant.expenses.index') }}" class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>

                </div>

            </form>

            {{-- Separate DELETE form; do not nest forms --}}
            <form id="delete-expense-form" action="{{ route('accountant.expenses.destroy', $expense) }}" method="POST"
                style="display: none;">
                @csrf
                @method('DELETE')
            </form>

        </div>

    </main>

@endsection
