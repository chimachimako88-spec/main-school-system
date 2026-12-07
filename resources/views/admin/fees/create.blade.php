 @extends('layouts.admin')

 @section('title', 'Create Fee')

 @section('content')

     <style>
         .fee-page {
             width: 100%;
             min-width: 0;
             padding: 26px;
             color: #1f2937;
         }

         .fee-header {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 16px;
             margin-bottom: 24px;
             flex-wrap: wrap;
         }

         .fee-header h1 {
             margin: 0 0 6px;
             font-size: 25px;
             font-weight: 700;
             color: #111827;
         }

         .fee-header p {
             margin: 0;
             color: #6b7280;
             font-size: 13px;
         }

         .fee-back {
             display: inline-flex;
             align-items: center;
             gap: 8px;
             padding: 10px 15px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             color: #374151;
             background: #fff;
             text-decoration: none;
             font-size: 13px;
             font-weight: 600;
             transition: .2s;
         }

         .fee-back:hover {
             background: #f3f4f6;
             color: #111827;
         }

         .fee-alert {
             padding: 14px 17px;
             margin-bottom: 20px;
             border-radius: 8px;
             font-size: 13px;
         }

         .fee-alert-error {
             color: #991b1b;
             background: #fee2e2;
             border: 1px solid #fecaca;
         }

         .fee-alert-error ul {
             margin: 8px 0 0 20px;
         }

         .fee-layout {
             display: grid;
             grid-template-columns: minmax(0, 1fr) 320px;
             gap: 22px;
             align-items: start;
         }

         .fee-card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             margin-bottom: 20px;
             overflow: hidden;
             box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
         }

         .fee-card-header {
             padding: 17px 20px;
             border-bottom: 1px solid #e5e7eb;
         }

         .fee-card-header h3 {
             margin: 0;
             color: #111827;
             font-size: 15px;
             font-weight: 700;
         }

         .fee-card-header p {
             margin: 5px 0 0;
             color: #6b7280;
             font-size: 12px;
         }

         .fee-card-body {
             padding: 21px;
         }

         .fee-grid {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 19px;
         }

         .fee-field {
             display: flex;
             flex-direction: column;
             gap: 7px;
             min-width: 0;
         }

         .fee-field.full {
             grid-column: 1 / -1;
         }

         .fee-field label {
             color: #374151;
             font-size: 12px;
             font-weight: 600;
         }

         .fee-required {
             color: #dc2626;
         }

         .fee-field input,
         .fee-field select,
         .fee-field textarea {
             width: 100%;
             min-height: 43px;
             padding: 10px 12px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             outline: none;
             background: #fff;
             color: #1f2937;
             font-family: inherit;
             font-size: 13px;
             transition: border-color .2s, box-shadow .2s;
         }

         .fee-field input:focus,
         .fee-field select:focus,
         .fee-field textarea:focus {
             border-color: #2563eb;
             box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
         }

         .fee-field input.is-invalid,
         .fee-field select.is-invalid {
             border-color: #dc2626;
         }

         .fee-error {
             color: #dc2626;
             font-size: 11px;
         }

         .fee-help {
             color: #6b7280;
             font-size: 11px;
             line-height: 1.5;
         }

         .fee-summary {
             padding: 20px;
         }

         .fee-summary-total {
             padding: 18px;
             margin-bottom: 17px;
             border-radius: 9px;
             background: #eff6ff;
             text-align: center;
         }

         .fee-summary-total span {
             display: block;
             color: #1d4ed8;
             font-size: 12px;
             font-weight: 600;
         }

         .fee-summary-total strong {
             display: block;
             margin-top: 7px;
             color: #1e40af;
             font-size: 25px;
             font-weight: 800;
             overflow-wrap: anywhere;
         }

         .fee-summary-row {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 12px;
             padding: 12px 0;
             border-bottom: 1px solid #edf0f4;
             font-size: 12px;
         }

         .fee-summary-row span {
             color: #6b7280;
         }

         .fee-summary-row strong {
             color: #111827;
             text-align: right;
             overflow-wrap: anywhere;
         }

         .fee-summary-row.balance strong {
             color: #dc2626;
         }

         .fee-status-preview {
             margin-top: 17px;
             padding: 12px;
             border-radius: 7px;
             background: #f9fafb;
             text-align: center;
             color: #6b7280;
             font-size: 12px;
         }

         .fee-status-preview strong {
             color: #2563eb;
             margin-left: 4px;
         }

         .fee-actions {
             display: flex;
             justify-content: flex-end;
             align-items: center;
             gap: 10px;
             flex-wrap: wrap;
             margin-top: 5px;
         }

         .fee-btn {
             display: inline-flex;
             justify-content: center;
             align-items: center;
             gap: 8px;
             min-height: 42px;
             padding: 10px 17px;
             border: 0;
             border-radius: 7px;
             cursor: pointer;
             text-decoration: none;
             font-family: inherit;
             font-size: 12px;
             font-weight: 700;
             transition: .2s;
         }

         .fee-btn-primary {
             background: #2563eb;
             color: #fff;
         }

         .fee-btn-primary:hover {
             background: #1d4ed8;
         }

         .fee-btn-secondary {
             background: #e5e7eb;
             color: #374151;
         }

         .fee-btn-secondary:hover {
             background: #d1d5db;
         }

         @media (max-width: 950px) {
             .fee-layout {
                 grid-template-columns: minmax(0, 1fr);
             }
         }

         @media (max-width: 600px) {
             .fee-page {
                 padding: 16px;
             }

             .fee-grid {
                 grid-template-columns: minmax(0, 1fr);
             }

             .fee-field.full {
                 grid-column: auto;
             }

             .fee-card-body {
                 padding: 16px;
             }

             .fee-actions {
                 flex-direction: column-reverse;
                 align-items: stretch;
             }

             .fee-btn {
                 width: 100%;
             }
         }
     </style>

     <main class="fee-page">

         <div class="fee-header">
             <div>
                 <h1>Create Fee</h1>
                 <p>Create a new student fee record and specify its payment details.</p>
             </div>

             <a href="{{ route('admin.fees.index') }}" class="fee-back">
                 <i class="fas fa-arrow-left"></i>
                 Back to Fees
             </a>
         </div>

         @if ($errors->any())
             <div class="fee-alert fee-alert-error">
                 <strong>Please correct the following errors:</strong>
                 <ul>
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         <form action="{{ route('admin.fees.store') }}" method="POST">
             @csrf

             <div class="fee-layout">

                 <div>

                     <div class="fee-card">
                         <div class="fee-card-header">
                             <h3>Student & Academic Information</h3>
                             <p>Select the student, class and academic period for this fee.</p>
                         </div>

                         <div class="fee-card-body">
                             <div class="fee-grid">

                                 <div class="fee-field">
                                     <label for="student_id">
                                         Student <span class="fee-required">*</span>
                                     </label>

                                     <select name="student_id" id="student_id"
                                         class="@error('student_id') is-invalid @enderror" required>
                                         <option value="">Select student</option>

                                         @foreach ($students as $student)
                                             <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>
                                                 {{ $student->first_name }} {{ $student->last_name }}
                                                 @if ($student->admission_no)
                                                     — {{ $student->admission_no }}
                                                 @endif
                                             </option>
                                         @endforeach
                                     </select>

                                     @error('student_id')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div class="fee-field">
                                     <label for="school_class_id">
                                         Class <span class="fee-required">*</span>
                                     </label>

                                     <select name="school_class_id" id="school_class_id"
                                         class="@error('school_class_id') is-invalid @enderror" required>
                                         <option value="">Select class</option>

                                         @foreach ($classes as $class)
                                             <option value="{{ $class->id }}" @selected((string) old('school_class_id') === (string) $class->id)>
                                                 {{ $class->name ?? ($class->class_name ?? 'Class #' . $class->id) }}
                                             </option>
                                         @endforeach
                                     </select>

                                     @error('school_class_id')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div class="fee-field">
                                     <label for="academic_year_id">
                                         Academic Year <span class="fee-required">*</span>
                                     </label>

                                     <select name="academic_year_id" id="academic_year_id"
                                         class="@error('academic_year_id') is-invalid @enderror" required>
                                         <option value="">Select academic year</option>

                                         @foreach ($academicYears as $academicYear)
                                             <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                                 {{ $academicYear->name ??
                                                     ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                             </option>
                                         @endforeach
                                     </select>

                                     @error('academic_year_id')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div class="fee-field">
                                     <label for="term">
                                         Term <span class="fee-required">*</span>
                                     </label>

                                     <select name="term" id="term" required>
    <option value="">Select term</option>
    <option value="first_term" @selected(old('term') === 'first_term')>First Term</option>
    <option value="second_term" @selected(old('term') === 'second_term')>Second Term</option>
    <option value="third_term" @selected(old('term') === 'third_term')>Third Term</option>
</select>
                                     @error('term')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                             </div>
                         </div>
                     </div>

                     <div class="fee-card">
                         <div class="fee-card-header">
                             <h3>Fee Details</h3>
                             <p>Enter the fee amount, payment received and due date.</p>
                         </div>

                         <div class="fee-card-body">
                             <div class="fee-grid">

                                 <div class="fee-field">
                                     <label for="subtotal">
                                         Fee Amount (₦) <span class="fee-required">*</span>
                                     </label>

                                     <input type="number" name="subtotal" id="subtotal" min="0.01" step="0.01"
                                         value="{{ old('subtotal') }}" placeholder="e.g. 150000"
                                         class="@error('subtotal') is-invalid @enderror" required>

                                     @error('subtotal')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div class="fee-field">
                                     <label for="amount_paid">Amount Paid (₦)</label>

                                     <input type="number" name="amount_paid" id="amount_paid" min="0" step="0.01"
                                         value="{{ old('amount_paid', '0') }}" placeholder="e.g. 50000"
                                         class="@error('amount_paid') is-invalid @enderror">

                                     @error('amount_paid')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror

                                     <span class="fee-help">
                                         Enter zero if the student has not made a payment.
                                     </span>
                                 </div>

                                 <div class="fee-field">
                                     <label for="due_date">
                                         Due Date <span class="fee-required">*</span>
                                     </label>

                                     <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}"
                                         class="@error('due_date') is-invalid @enderror" required>

                                     @error('due_date')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                                 <div class="fee-field">
                                     <label for="status">
                                         Fee Status <span class="fee-required">*</span>
                                     </label>

                                     <select name="status" id="status" class="@error('status') is-invalid @enderror"
                                         required>
                                         @foreach (['Pending', 'Partially Paid', 'Paid', 'Overdue'] as $status)
                                             <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>
                                                 {{ $status }}
                                             </option>
                                         @endforeach
                                     </select>

                                     @error('status')
                                         <span class="fee-error">{{ $message }}</span>
                                     @enderror
                                 </div>

                             </div>
                         </div>
                     </div>

                 </div>

                 <aside>
                     <div class="fee-card">
                         <div class="fee-card-header">
                             <h3>Fee Summary</h3>
                             <p>Live preview of the fee payment information.</p>
                         </div>

                         <div class="fee-summary">

                             <div class="fee-summary-total">
                                 <span>Outstanding Balance</span>
                                 <strong id="summaryBalance">₦0.00</strong>
                             </div>

                             <div class="fee-summary-row">
                                 <span>Fee Amount</span>
                                 <strong id="summaryAmount">₦0.00</strong>
                             </div>

                             <div class="fee-summary-row">
                                 <span>Amount Paid</span>
                                 <strong id="summaryPaid">₦0.00</strong>
                             </div>

                             <div class="fee-summary-row balance">
                                 <span>Balance Due</span>
                                 <strong id="summaryBalanceRow">₦0.00</strong>
                             </div>

                             <div class="fee-status-preview">
                                 Current Status:
                                 <strong id="summaryStatus">Pending</strong>
                             </div>

                             <p class="fee-help" style="margin-top: 15px;">
                                 This is a live preview. The controller should validate
                                 the submitted amounts and determine the final fee status.
                             </p>

                         </div>
                     </div>
                 </aside>

             </div>

             <div class="fee-actions">
                 <a href="{{ route('admin.fees.index') }}" class="fee-btn fee-btn-secondary">
                     Cancel
                 </a>

                 <button type="submit" class="fee-btn fee-btn-primary">
                     <i class="fas fa-save"></i>
                     Save Fee
                 </button>
             </div>

         </form>

     </main>

     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const amountInput = document.getElementById('amount');
             const paidInput = document.getElementById('amount_paid');
             const statusInput = document.getElementById('status');

             const summaryAmount = document.getElementById('summaryAmount');
             const summaryPaid = document.getElementById('summaryPaid');
             const summaryBalance = document.getElementById('summaryBalance');
             const summaryBalanceRow = document.getElementById('summaryBalanceRow');
             const summaryStatus = document.getElementById('summaryStatus');

             const formatter = new Intl.NumberFormat('en-NG', {
                 style: 'currency',
                 currency: 'NGN',
                 minimumFractionDigits: 2,
                 maximumFractionDigits: 2
             });

             function money(value) {
                 return formatter.format(value);
             }

             function updateSummary() {
                 const amount = Math.max(0, Number(amountInput.value) || 0);
                 const paid = Math.max(0, Number(paidInput.value) || 0);
                 const balance = Math.max(0, amount - paid);

                 summaryAmount.textContent = money(amount);
                 summaryPaid.textContent = money(paid);
                 summaryBalance.textContent = money(balance);
                 summaryBalanceRow.textContent = money(balance);

                 let suggestedStatus = 'Pending';

                 if (amount > 0 && paid >= amount) {
                     suggestedStatus = 'Paid';
                 } else if (paid > 0) {
                     suggestedStatus = 'Partially Paid';
                 }

                 if (statusInput.dataset.manuallyChanged !== 'true') {
                     statusInput.value = suggestedStatus;
                 }

                 summaryStatus.textContent = statusInput.value;
             }

             statusInput.addEventListener('change', function() {
                 statusInput.dataset.manuallyChanged = 'true';
                 summaryStatus.textContent = statusInput.value;
             });

             amountInput.addEventListener('input', function() {
                 statusInput.dataset.manuallyChanged = 'false';
                 updateSummary();
             });

             paidInput.addEventListener('input', function() {
                 statusInput.dataset.manuallyChanged = 'false';
                 updateSummary();
             });

             // Preserve an explicitly selected status after validation redirects.
             if (statusInput.value !== 'Pending' && statusInput.value !== '') {
                 statusInput.dataset.manuallyChanged = 'true';
             }

             updateSummary();
         });
     </script>

 @endsection
