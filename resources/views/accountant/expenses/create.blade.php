@extends('layouts.accountants')

@section('title', 'Record New Expense')

@section('content')

    <style>
        .expense-create {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .expense-create *,
        .expense-create *::before,
        .expense-create *::after {
            box-sizing: border-box;
        }

        .expense-create .page-header {
            margin-bottom: 25px;
        }

        .expense-create .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-create .page-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .expense-create .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .expense-create .section-title {
            font-size: 16px;
            margin: 0 0 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .expense-create .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .expense-create .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .expense-create .full {
            grid-column: 1 / -1;
        }

        .expense-create label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .expense-create label .required {
            color: #dc2626;
        }

        .expense-create input,
        .expense-create select,
        .expense-create textarea {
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

        .expense-create input:focus,
        .expense-create select:focus,
        .expense-create textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .expense-create textarea {
            min-height: 120px;
            resize: vertical;
        }

        .expense-create .help {
            color: #6b7280;
            font-size: 11px;
            margin-top: 5px;
        }

        .expense-create .field-error {
            color: #b91c1c;
            font-size: 12px;
            margin-top: 6px;
        }

        .expense-create .is-invalid {
            border-color: #dc2626;
        }

        .expense-create .alert {
            padding: 13px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .expense-create .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .expense-create .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .expense-create .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .expense-create .btn {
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

        .expense-create .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .expense-create .btn-primary:hover {
            background: #1d4ed8;
        }

        .expense-create .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-create .btn-light:hover {
            background: #e5e7eb;
        }

        @media (max-width: 750px) {
            .expense-create {
                padding: 20px 15px;
            }

            .expense-create .form-card {
                padding: 20px;
            }

            .expense-create .form-grid {
                grid-template-columns: 1fr;
            }

            .expense-create .full {
                grid-column: auto;
            }
        }

        @media (max-width: 420px) {
            .expense-create .form-actions {
                flex-direction: column-reverse;
            }

            .expense-create .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <main class="expense-create">

        <div class="page-header">
            <h1>Record New Expense</h1>
            <p>Enter the details of the school expense.</p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation summary --}}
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

            <form action="{{ route('accountant.expenses.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    {{-- Expense title --}}
                    <div class="form-group">
                        <label for="title">
                            Expense Title <span class="required">*</span>
                        </label>

                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                            placeholder="e.g. Electricity Bill" maxlength="255" required
                            class="@error('title') is-invalid @enderror">

                        @error('title')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expense category --}}
                    <div class="form-group">
                        <label for="expense_category_id">
                            Expense Category <span class="required">*</span>
                        </label>

                        <select id="expense_category_id" name="expense_category_id" required
                            class="@error('expense_category_id') is-invalid @enderror">
                            <option value="">Select category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('expense_category_id') === (string) $category->id)>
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

                        <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="0.01"
                            step="0.01" placeholder="0.00" required class="@error('amount') is-invalid @enderror">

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
                            value="{{ old('expense_date', now()->toDateString()) }}" required
                            class="@error('expense_date') is-invalid @enderror">

                        @error('expense_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Vendor --}}
                    <div class="form-group">
                        <label for="vendor">
                            Vendor / Payee <span class="required">*</span>
                        </label>

                        <input type="text" id="vendor" name="vendor" value="{{ old('vendor') }}"
                            placeholder="Enter vendor or payee" maxlength="255" required
                            class="@error('vendor') is-invalid @enderror">

                        @error('vendor')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Payment method --}}
                    <div class="form-group">
                        <label for="payment_method">
                            Payment Method <span class="required">*</span>
                        </label>

                        <select id="payment_method" name="payment_method" required
                            class="@error('payment_method') is-invalid @enderror">
                            <option value="">Select payment method</option>

                            @foreach (\App\Enums\paymentMethod::cases() as $method)
                                <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>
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

                        <select id="status" name="status" required class="@error('status') is-invalid @enderror">
                            <option value="">Select payment status</option>

                            @foreach (\App\Enums\ExpenseStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected(old('status', 'pending') === $status->value)>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expense number --}}
                    <div class="form-group">
                        <label for="expense_no">
                            Expense Number <span class="required">*</span>
                        </label>

                        <input type="text" id="expense_no" name="expense_no" value="{{ old('expense_no') }}"
                            placeholder="Enter a unique expense number" maxlength="100" required
                            class="@error('expense_no') is-invalid @enderror">

                        <span class="help">
                            Enter a unique identifier, for example EXP-2026-001.
                        </span>

                        @error('expense_no')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Reference --}}
                    <div class="form-group">
                        <label for="reference">Reference Number</label>

                        <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                            placeholder="Receipt or transaction reference" maxlength="255"
                            class="@error('reference') is-invalid @enderror">

                        @error('reference')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group full">
                        <label for="description">Description</label>

                        <textarea id="description" name="description" placeholder="Provide additional information about this expense..."
                            class="@error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('accountant.expenses.index') }}" class="btn btn-light">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Record Expense
                    </button>
                </div>

            </form>
        </div>

    </main>

@endsection
