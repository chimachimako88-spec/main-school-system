 @extends('layouts.accountants')

 @section('title', 'Expenses')

 @section('content')

     <style>
         .expenses-page {
             padding: 30px;
             background: #f5f7fb;
             color: #111827;
             min-height: 100vh;
             font-family: Arial, Helvetica, sans-serif;
         }

         .expenses-page *,
         .expenses-page *::before,
         .expenses-page *::after {
             box-sizing: border-box;
         }

         .expenses-page .page-header {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 16px;
             margin-bottom: 25px;
         }

         .expenses-page .page-header h1 {
             font-size: 25px;
             margin: 0 0 7px;
         }

         .expenses-page .page-header p {
             color: #6b7280;
             font-size: 13px;
             margin: 0;
         }

         .expenses-page .btn {
             border: none;
             padding: 11px 16px;
             border-radius: 7px;
             cursor: pointer;
             text-decoration: none;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 7px;
             font-size: 13px;
             font-weight: 600;
             white-space: nowrap;
         }

         .expenses-page .btn-primary {
             background: #2563eb;
             color: white;
         }

         .expenses-page .btn-primary:hover {
             background: #1d4ed8;
         }

         .expenses-page .btn-light {
             background: #f3f4f6;
             color: #374151;
         }

         .expenses-page .stats {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 18px;
             margin-bottom: 25px;
         }

         .expenses-page .stat-card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             padding: 20px;
             min-width: 0;
         }

         .expenses-page .stat-top {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 10px;
         }

         .expenses-page .stat-title {
             color: #6b7280;
             font-size: 12px;
         }

         .expenses-page .stat-icon {
             width: 38px;
             height: 38px;
             background: #eff6ff;
             color: #2563eb;
             border-radius: 8px;
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 18px;
         }

         .expenses-page .stat-value {
             font-size: 22px;
             font-weight: 700;
             margin-top: 13px;
             overflow-wrap: anywhere;
         }

         .expenses-page .filter-card,
         .expenses-page .table-card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             margin-bottom: 20px;
         }

         .expenses-page .filter-card {
             padding: 18px;
         }

         .expenses-page .filters {
             display: grid;
             grid-template-columns: 2fr 1.3fr 1fr 1fr auto;
             gap: 12px;
         }

         .expenses-page .form-control {
             width: 100%;
             min-width: 0;
             padding: 11px 12px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             outline: none;
             background: white;
             color: #111827;
             font-size: 13px;
         }

         .expenses-page .form-control:focus {
             border-color: #2563eb;
             box-shadow: 0 0 0 2px #dbeafe;
         }

         .expenses-page .table-header {
             padding: 18px 20px;
             border-bottom: 1px solid #e5e7eb;
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 12px;
         }

         .expenses-page .table-header h3 {
             font-size: 16px;
             margin: 0;
         }

         .expenses-page .table-header span {
             color: #6b7280;
             font-size: 12px;
         }

         .expenses-page .table-wrapper {
             overflow-x: auto;
         }

         .expenses-page table {
             width: 100%;
             min-width: 1000px;
             border-collapse: collapse;
         }

         .expenses-page th {
             background: #f9fafb;
             color: #6b7280;
             font-size: 11px;
             text-align: left;
             padding: 14px 18px;
             border-bottom: 1px solid #e5e7eb;
             white-space: nowrap;
         }

         .expenses-page td {
             padding: 15px 18px;
             border-bottom: 1px solid #f0f0f0;
             font-size: 13px;
             vertical-align: middle;
         }

         .expenses-page tbody tr:hover {
             background: #fafafa;
         }

         .expenses-page .expense-name {
             font-weight: 600;
             color: #111827;
         }

         .expenses-page .expense-id {
             color: #6b7280;
             font-size: 11px;
             margin-top: 4px;
         }

         .expenses-page .amount {
             font-weight: 700;
             white-space: nowrap;
         }

         .expenses-page .badge {
             padding: 5px 9px;
             border-radius: 20px;
             font-size: 11px;
             font-weight: 600;
             display: inline-block;
             white-space: nowrap;
         }

         .expenses-page .badge-paid {
             background: #dcfce7;
             color: #15803d;
         }

         .expenses-page .badge-pending {
             background: #fef3c7;
             color: #b45309;
         }

         .expenses-page .badge-cancelled {
             background: #fee2e2;
             color: #b91c1c;
         }

         .expenses-page .badge-default {
             background: #f3f4f6;
             color: #374151;
         }

         .expenses-page .actions {
             display: flex;
             gap: 6px;
             align-items: center;
         }

         .expenses-page .action-btn {
             background: white;
             border: 1px solid #e5e7eb;
             padding: 7px 9px;
             border-radius: 6px;
             text-decoration: none;
             color: #374151;
             font-size: 12px;
             cursor: pointer;
         }

         .expenses-page .action-btn:hover {
             background: #f3f4f6;
         }

         .expenses-page .delete-btn {
             color: #dc2626;
         }

         .expenses-page .inline-form {
             display: inline;
             margin: 0;
         }

         .expenses-page .empty {
             text-align: center;
             padding: 40px 20px;
             color: #6b7280;
             font-size: 13px;
         }

         .expenses-page .alert {
             padding: 13px 16px;
             margin-bottom: 20px;
             border-radius: 8px;
             font-size: 13px;
         }

         .expenses-page .alert-success {
             color: #166534;
             background: #dcfce7;
             border: 1px solid #bbf7d0;
         }

         .expenses-page .alert-error {
             color: #991b1b;
             background: #fee2e2;
             border: 1px solid #fecaca;
         }

         .expenses-page .pagination {
             padding: 18px 20px;
             border-top: 1px solid #e5e7eb;
         }

         .expenses-page .pagination nav p {
             font-size: 12px;
             color: #6b7280;
         }

         @media (max-width: 1100px) {
             .expenses-page .stats {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .expenses-page .filters {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }
         }

         @media (max-width: 750px) {
             .expenses-page {
                 padding: 20px 15px;
             }

             .expenses-page .page-header {
                 align-items: flex-start;
                 flex-direction: column;
             }

             .expenses-page .stats {
                 grid-template-columns: 1fr;
             }

             .expenses-page .filters {
                 grid-template-columns: 1fr;
             }

             .expenses-page .table-header {
                 align-items: flex-start;
                 flex-direction: column;
             }
         }
     </style>

     <main class="expenses-page">

         <div class="page-header">
             <div>
                 <h1>Expenses</h1>
                 <p>Manage and track all school expenses.</p>
             </div>

             <a href="{{ route('accountant.expenses.create') }}" class="btn btn-primary">
                 + Record Expense
             </a>
         </div>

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
                 <strong>Please check the following:</strong>
                 <ul style="margin: 8px 0 0 20px;">
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         {{-- Statistics --}}
         {{-- These figures are calculated from the records loaded by the controller. --}}
         <div class="stats">

             <div class="stat-card">
                 <div class="stat-top">
                     <span class="stat-title">Total Expenses</span>
                     <div class="stat-icon">₦</div>
                 </div>
                 <div class="stat-value">
                     ₦{{ number_format((float) $expenses->getCollection()->sum('amount'), 2) }}
                 </div>
             </div>

             <div class="stat-card">
                 <div class="stat-top">
                     <span class="stat-title">Paid Expenses</span>
                     <div class="stat-icon">✓</div>
                 </div>
                 <div class="stat-value">
                     ₦{{ number_format((float) $expenses->getCollection()->where('status', 'Paid')->sum('amount'), 2) }}
                 </div>
             </div>

             <div class="stat-card">
                 <div class="stat-top">
                     <span class="stat-title">Pending Expenses</span>
                     <div class="stat-icon">!</div>
                 </div>
                 <div class="stat-value">
                     ₦{{ number_format((float) $expenses->getCollection()->where('status', 'Pending')->sum('amount'), 2) }}
                 </div>
             </div>

             <div class="stat-card">
                 <div class="stat-top">
                     <span class="stat-title">Records on This Page</span>
                     <div class="stat-icon">▤</div>
                 </div>
                 <div class="stat-value">
                     {{ $expenses->count() }}
                 </div>
             </div>

         </div>

         {{-- Filters --}}
         <div class="filter-card">
             <form action="{{ route('accountant.expenses.index') }}" method="GET" class="filters">

                 <input type="search" name="search" class="form-control"
                     placeholder="Search expense, number, reference or vendor..." value="{{ request('search') }}">

                 <select name="expense_category_id" class="form-control">
                     <option value="">All Categories</option>

                     @foreach ($categories as $category)
                         <option value="{{ $category->id }}" @selected((string) request('expense_category_id') === (string) $category->id)>
                             {{ $category->name }}
                         </option>
                     @endforeach
                 </select>

                 <select name="status" class="form-control">
                     <option value="">All Statuses</option>
                     <option value="Paid" @selected(request('status') === 'Paid')>Paid</option>
                     <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
                     <option value="Cancelled" @selected(request('status') === 'Cancelled')>Cancelled</option>
                 </select>

                 <input type="date" name="date_from" class="form-control" title="From date" aria-label="From date"
                     value="{{ request('date_from') }}">

                 <button type="submit" class="btn btn-primary">Filter</button>

                 <input type="date" name="date_to" class="form-control" title="To date" aria-label="To date"
                     value="{{ request('date_to') }}">

                 <a href="{{ route('accountant.expenses.index') }}" class="btn btn-light">
                     Reset
                 </a>
             </form>
         </div>

         {{-- Expense Records --}}
         <div class="table-card">

             <div class="table-header">
                 <h3>Expense Records</h3>
                 <span>
                     {{ $expenses->total() }}
                     {{ $expenses->total() === 1 ? 'record' : 'records' }}
                 </span>
             </div>

             <div class="table-wrapper">
                 <table>
                     <thead>
                         <tr>
                             <th>Expense</th>
                             <th>Category</th>
                             <th>Date</th>
                             <th>Vendor</th>
                             <th>Payment Method</th>
                             <th>Amount</th>
                             <th>Status</th>
                             <th>Actions</th>
                         </tr>
                     </thead>

                     <tbody>
                         @forelse ($expenses as $expense)
                             @php
                                 $status =
                                     $expense->status instanceof \BackedEnum
                                         ? $expense->status->value
                                         : (string) $expense->status;

                                 $statusClass = match (strtolower($status)) {
                                     'paid' => 'badge-paid',
                                     'pending' => 'badge-pending',
                                     'cancelled' => 'badge-cancelled',
                                     default => 'badge-default',
                                 };

                                 $expenseDate = $expense->expense_date;
                                 $paymentMethod = $expense->payment_method;

                                 if ($paymentMethod instanceof \BackedEnum) {
                                     $paymentMethod = $paymentMethod->value;
                                 }
                             @endphp

                             <tr>
                                 <td>
                                     <div class="expense-name">
                                         {{ $expense->title }}
                                     </div>
                                     <div class="expense-id">
                                         {{ $expense->expense_no ?: 'EXP-' . $expense->id }}
                                     </div>
                                 </td>

                                 <td>
                                     {{ $expense->category?->name ?? 'Uncategorized' }}
                                 </td>

                                 <td>
                                     @if ($expenseDate)
                                         {{ \Illuminate\Support\Carbon::parse($expenseDate)->format('d M Y') }}
                                     @else
                                         —
                                     @endif
                                 </td>

                                 <td>{{ $expense->vendor ?: '—' }}</td>

                                 <td>{{ $paymentMethod ?: '—' }}</td>

                                 <td class="amount">
                                     ₦{{ number_format((float) $expense->amount, 2) }}
                                 </td>

                                 <td>
                                     <span class="badge {{ $statusClass }}">
                                         {{ ucfirst($status) }}
                                     </span>
                                 </td>

                                 <td>
                                     <div class="actions">
                                         <a href="{{ route('accountant.expenses.show', $expense) }}" class="action-btn">
                                             View
                                         </a>

                                         <a href="{{ route('accountant.expenses.edit', $expense) }}" class="action-btn">
                                             Edit
                                         </a>

                                         <form action="{{ route('accountant.expenses.destroy', $expense) }}" method="POST"
                                             class="inline-form"
                                             onsubmit="return confirm('Are you sure you want to delete this expense?');">
                                             @csrf
                                             @method('DELETE')

                                             <button type="submit" class="action-btn delete-btn">
                                                 Delete
                                             </button>
                                         </form>
                                     </div>
                                 </td>
                             </tr>
                         @empty
                             <tr>
                                 <td colspan="8" class="empty">
                                     No expense records found. Record an expense or change your filters.
                                 </td>
                             </tr>
                         @endforelse
                     </tbody>
                 </table>
             </div>

             @if ($expenses->hasPages())
                 <div class="pagination">
                     {{ $expenses->links() }}
                 </div>
             @endif

         </div>

     </main>

 @endsection
