 @extends('layouts.admin')

 @section('title', 'Fee Details')

 @section('content')

     @php
         use Illuminate\Support\Str;
         use Illuminate\Support\Carbon;
         use Illuminate\Support\Facades\Route;

         $student = $fee->student;
         $schoolClass = $fee->schoolClass;
         $academicYear = $fee->academicYear;

         // Student information
         $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

         $studentName = $studentName !== '' ? $studentName : 'Student not available';

         // Financial information
         $subtotal = (float) ($fee->subtotal ?? 0);
         $discount = (float) ($fee->discount ?? 0);
         $totalAmount = (float) ($fee->total_amount ?? $subtotal - $discount);
         $amountPaid = (float) ($fee->amount_paid ?? 0);
         $balance = (float) ($fee->balance ?? max(0, $totalAmount - $amountPaid));

         // Safely convert backed enums into their string values
         $statusValue =
             $fee->status instanceof \BackedEnum ? $fee->status->value : (string) ($fee->status ?? 'pending');

         $termValue = $fee->term instanceof \BackedEnum ? $fee->term->value : (string) ($fee->term ?? '');

         $statusLabel = Str::headline($statusValue);
         $termLabel = Str::headline($termValue);

         $statusClass = match (Str::lower($statusValue)) {
             'paid' => 'paid',
             'partially_paid', 'partial' => 'partially-paid',
             'overdue' => 'overdue',
             'pending' => 'pending',
             default => 'unknown',
         };

         $academicYearName =
             $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? 'Not assigned'));

         $className = $schoolClass?->class_name ?? ($schoolClass?->name ?? 'Not assigned');

         $feeReference = 'FEE-' . str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT);

         $formatNaira = fn($value) => '₦' . number_format((float) $value, 2);

         $dueDate = $fee->due_date ? Carbon::parse($fee->due_date) : null;
     @endphp

     <style>
         .fee-show {
             width: 100%;
             min-width: 0;
             color: #1f2937;
             font-family: Arial, sans-serif;
         }

         .fee-show *,
         .fee-show *::before,
         .fee-show *::after {
             box-sizing: border-box;
         }

         .fee-show .content {
             padding: 28px;
         }

         .fee-show .page-header {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 18px;
             margin-bottom: 22px;
             flex-wrap: wrap;
         }

         .fee-show .page-header h1 {
             margin: 0 0 6px;
             color: #111827;
             font-size: 25px;
             font-weight: 700;
         }

         .fee-show .page-header p {
             margin: 0;
             color: #6b7280;
             font-size: 13px;
         }

         .fee-show .actions {
             display: flex;
             gap: 9px;
             flex-wrap: wrap;
             align-items: center;
         }

         .fee-show .btn {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 8px;
             min-height: 40px;
             padding: 10px 15px;
             border: 1px solid transparent;
             border-radius: 7px;
             cursor: pointer;
             font-family: inherit;
             font-size: 12px;
             font-weight: 600;
             text-decoration: none;
             white-space: nowrap;
             transition: .2s;
         }

         .fee-show .btn-primary {
             background: #2563eb;
             color: #fff;
         }

         .fee-show .btn-primary:hover {
             background: #1d4ed8;
         }

         .fee-show .btn-secondary {
             background: #fff;
             border-color: #d1d5db;
             color: #374151;
         }

         .fee-show .btn-secondary:hover {
             background: #f3f4f6;
         }

         .fee-show .btn-danger {
             background: #fee2e2;
             color: #991b1b;
         }

         .fee-show .btn-danger:hover {
             background: #fecaca;
         }

         .fee-show .alert {
             padding: 13px 16px;
             margin-bottom: 18px;
             border-radius: 7px;
             font-size: 13px;
         }

         .fee-show .alert-success {
             background: #dcfce7;
             border: 1px solid #bbf7d0;
             color: #166534;
         }

         .fee-show .alert-error {
             background: #fee2e2;
             border: 1px solid #fecaca;
             color: #991b1b;
         }

         .fee-show .fee-document {
             width: 100%;
             max-width: 1000px;
             margin: 0 auto;
             overflow: hidden;
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
         }

         .fee-show .fee-header {
             display: flex;
             justify-content: space-between;
             align-items: flex-start;
             gap: 20px;
             padding: 30px;
             border-bottom: 1px solid #e5e7eb;
         }

         .fee-show .school h2 {
             margin: 0 0 8px;
             color: #111827;
             font-size: 22px;
             font-weight: 700;
         }

         .fee-show .school p {
             margin: 0;
             color: #6b7280;
             font-size: 12px;
             line-height: 1.8;
         }

         .fee-show .fee-title {
             text-align: right;
         }

         .fee-show .fee-title h2 {
             margin: 0 0 9px;
             color: #2563eb;
             font-size: 26px;
             font-weight: 800;
             letter-spacing: 1px;
         }

         .fee-show .fee-number {
             color: #6b7280;
             font-size: 12px;
             line-height: 1.8;
         }

         .fee-show .fee-number strong {
             color: #111827;
         }

         .fee-show .fee-info {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 25px;
             padding: 25px 30px;
             background: #f9fafb;
         }

         .fee-show .info-box {
             min-width: 0;
         }

         .fee-show .info-box h4 {
             margin: 0 0 10px;
             color: #6b7280;
             font-size: 10px;
             font-weight: 700;
             letter-spacing: .7px;
             text-transform: uppercase;
         }

         .fee-show .info-box>strong {
             display: block;
             margin-bottom: 7px;
             color: #111827;
             font-size: 15px;
         }

         .fee-show .info-box p {
             margin: 0;
             color: #6b7280;
             font-size: 12px;
             line-height: 1.9;
             overflow-wrap: anywhere;
         }

         .fee-show .status {
             display: inline-flex;
             align-items: center;
             padding: 6px 12px;
             margin-top: 12px;
             border-radius: 20px;
             background: #fef3c7;
             color: #92400e;
             font-size: 10px;
             font-weight: 700;
             text-transform: capitalize;
         }

         .fee-show .status.paid {
             background: #dcfce7;
             color: #166534;
         }

         .fee-show .status.partially-paid {
             background: #dbeafe;
             color: #1d4ed8;
         }

         .fee-show .status.overdue {
             background: #fee2e2;
             color: #991b1b;
         }

         .fee-show .status.pending {
             background: #fef3c7;
             color: #92400e;
         }

         .fee-show .status.unknown {
             background: #f3f4f6;
             color: #374151;
         }

         .fee-show .items {
             padding: 25px 30px;
         }

         .fee-show .items h3 {
             margin: 0 0 16px;
             color: #111827;
             font-size: 15px;
             font-weight: 700;
         }

         .fee-show .table-wrapper {
             width: 100%;
             overflow-x: auto;
         }

         .fee-show .items table {
             width: 100%;
             min-width: 520px;
             border-collapse: collapse;
         }

         .fee-show .items th,
         .fee-show .items td {
             padding: 13px;
             border-bottom: 1px solid #e5e7eb;
             text-align: left;
             font-size: 12px;
         }

         .fee-show .items th {
             background: #f9fafb;
             color: #6b7280;
             font-size: 10px;
             font-weight: 700;
             letter-spacing: .4px;
             text-transform: uppercase;
         }

         .fee-show .items td {
             color: #374151;
         }

         .fee-show .items td:last-child,
         .fee-show .items th:last-child {
             text-align: right;
         }

         .fee-show .totals {
             display: flex;
             justify-content: flex-end;
             padding: 0 30px 30px;
         }

         .fee-show .total-box {
             width: 360px;
             max-width: 100%;
         }

         .fee-show .total-row {
             display: flex;
             justify-content: space-between;
             gap: 15px;
             padding: 11px 0;
             border-bottom: 1px solid #e5e7eb;
             font-size: 12px;
         }

         .fee-show .total-row span {
             color: #6b7280;
         }

         .fee-show .total-row strong {
             color: #111827;
             text-align: right;
             overflow-wrap: anywhere;
         }

         .fee-show .total-row.discount strong {
             color: #059669;
         }

         .fee-show .total-row.final {
             padding-top: 16px;
             font-size: 16px;
             font-weight: 700;
         }

         .fee-show .total-row.balance {
             border-bottom: none;
             color: #dc2626;
             font-size: 14px;
             font-weight: 700;
         }

         .fee-show .total-row.balance span,
         .fee-show .total-row.balance strong {
             color: #dc2626;
         }

         .fee-show .notes {
             padding: 22px 30px;
             background: #f9fafb;
             border-top: 1px solid #e5e7eb;
         }

         .fee-show .notes h4 {
             margin: 0 0 8px;
             color: #111827;
             font-size: 12px;
             font-weight: 700;
         }

         .fee-show .notes p {
             margin: 0;
             color: #6b7280;
             font-size: 12px;
             line-height: 1.8;
             overflow-wrap: anywhere;
         }

         .fee-show .footer {
             padding: 22px;
             color: #9ca3af;
             font-size: 10px;
             line-height: 1.8;
             text-align: center;
         }

         .fee-show .bottom-actions {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 12px;
             max-width: 1000px;
             margin: 18px auto 0;
             flex-wrap: wrap;
         }

         .fee-show .bottom-actions form {
             margin: 0;
         }

         @media (max-width: 800px) {
             .fee-show .content {
                 padding: 18px;
             }

             .fee-show .page-header {
                 align-items: flex-start;
                 flex-direction: column;
             }

             .fee-show .fee-header {
                 flex-direction: column;
             }

             .fee-show .fee-title {
                 text-align: left;
             }
         }

         @media (max-width: 600px) {
             .fee-show .content {
                 padding: 12px;
             }

             .fee-show .fee-info {
                 grid-template-columns: 1fr;
                 gap: 20px;
             }

             .fee-show .fee-header,
             .fee-show .fee-info,
             .fee-show .items,
             .fee-show .notes {
                 padding-left: 17px;
                 padding-right: 17px;
             }

             .fee-show .totals {
                 padding: 0 17px 24px;
             }

             .fee-show .bottom-actions {
                 align-items: stretch;
                 flex-direction: column;
             }

             .fee-show .bottom-actions>*,
             .fee-show .bottom-actions .actions,
             .fee-show .bottom-actions .btn {
                 width: 100%;
             }

             .fee-show .bottom-actions .actions {
                 flex-direction: column;
             }
         }

         @media print {
             @page {
                 size: A4;
                 margin: 15mm;
             }

             body {
                 background: #fff !important;
             }

             .fee-show .no-print,
             .sidebar,
             .topbar,
             aside,
             nav {
                 display: none !important;
             }

             .fee-show .content {
                 padding: 0 !important;
             }

             .fee-show .fee-document {
                 max-width: none;
                 border: none;
                 border-radius: 0;
                 box-shadow: none;
             }

             .fee-show .fee-header {
                 padding-top: 0;
             }

             .fee-show .items tr,
             .fee-show .total-row,
             .fee-show .fee-info {
                 break-inside: avoid;
             }

             .fee-show .fee-info,
             .fee-show .notes,
             .fee-show .items th {
                 print-color-adjust: exact;
                 -webkit-print-color-adjust: exact;
             }
         }
     </style>

     <div class="fee-show">
         <main class="content">

             {{-- Page heading --}}
             <div class="page-header no-print">
                 <div>
                     <h1>Fee Details</h1>
                     <p>View complete information about this student fee record.</p>
                 </div>

                 <div class="actions">
                     <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                         <i class="fas fa-arrow-left"></i>
                         Back
                     </a>

                     <a href="{{ route('admin.fees.edit', $fee) }}" class="btn btn-secondary">
                         <i class="fas fa-edit"></i>
                         Edit Fee
                     </a>

                     <button type="button" class="btn btn-primary" onclick="window.print()">
                         <i class="fas fa-print"></i>
                         Print
                     </button>
                 </div>
             </div>

             {{-- Feedback messages --}}
             @if (session('success'))
                 <div class="alert alert-success no-print">
                     <i class="fas fa-check-circle"></i>
                     {{ session('success') }}
                 </div>
             @endif

             @if (session('error'))
                 <div class="alert alert-error no-print">
                     <i class="fas fa-exclamation-circle"></i>
                     {{ session('error') }}
                 </div>
             @endif

             {{-- Printable fee document --}}
             <section class="fee-document">

                 <div class="fee-header">
                     <div class="school">
                         <h2>BANG HS</h2>
                         <p>
                             School Management System<br>
                             Student Fee Statement<br>
                             Generated: {{ now()->format('d M Y, h:i A') }}
                         </p>
                     </div>

                     <div class="fee-title">
                         <h2>FEE RECORD</h2>

                         <div class="fee-number">
                             Reference:
                             <strong>{{ $feeReference }}</strong>
                         </div>

                         <div class="fee-number">
                             Record ID:
                             <strong>{{ $fee->id }}</strong>
                         </div>
                     </div>
                 </div>

                 {{-- Student and fee information --}}
                 <div class="fee-info">

                     <div class="info-box">
                         <h4>Student Information</h4>

                         <strong>{{ $studentName }}</strong>

                         <p>
                             Admission Number:
                             {{ $student?->admission_no ?? ($student?->admission_id ?? 'Not available') }}
                             <br>

                             Class:
                             {{ $className }}
                             <br>

                             Academic Year:
                             {{ $academicYearName }}
                         </p>
                     </div>

                     <div class="info-box">
                         <h4>Fee Information</h4>

                         <strong>{{ $termLabel ?: 'Fee Record' }}</strong>

                         <p>
                             Fee Reference: {{ $feeReference }}
                             <br>

                             Due Date:
                             {{ $dueDate?->format('d F Y') ?? 'Not specified' }}
                             <br>

                             Created:
                             {{ $fee->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                         </p>

                         <span class="status {{ $statusClass }}">
                             {{ $statusLabel }}
                         </span>
                     </div>

                 </div>

                 {{-- Fee breakdown --}}
                 <div class="items">
                     <h3>Fee Breakdown</h3>

                     <div class="table-wrapper">
                         <table>
                             <thead>
                                 <tr>
                                     <th>#</th>
                                     <th>Description</th>
                                     <th>Quantity</th>
                                     <th>Unit Amount</th>
                                     <th>Total</th>
                                 </tr>
                             </thead>

                             <tbody>
                                 <tr>
                                     <td>1</td>
                                     <td>
                                         <strong>{{ $fee->description ?? 'School Fee' }}</strong>
                                     </td>
                                     <td>1</td>
                                     <td>{{ $formatNaira($subtotal) }}</td>
                                     <td>{{ $formatNaira($subtotal) }}</td>
                                 </tr>
                             </tbody>
                         </table>
                     </div>
                 </div>

                 {{-- Financial summary --}}
                 <div class="totals">
                     <div class="total-box">

                         <div class="total-row">
                             <span>Subtotal</span>
                             <strong>{{ $formatNaira($subtotal) }}</strong>
                         </div>

                         <div class="total-row discount">
                             <span>Discount</span>
                             <strong>- {{ $formatNaira($discount) }}</strong>
                         </div>

                         <div class="total-row final">
                             <span>Total Fee</span>
                             <strong>{{ $formatNaira($totalAmount) }}</strong>
                         </div>

                         <div class="total-row">
                             <span>Amount Paid</span>
                             <strong>{{ $formatNaira($amountPaid) }}</strong>
                         </div>

                         <div class="total-row balance">
                             <span>Outstanding Balance</span>
                             <strong>{{ $formatNaira($balance) }}</strong>
                         </div>

                     </div>
                 </div>

                 {{-- Notes --}}
                 <div class="notes">
                     <h4>Additional Notes</h4>

                     <p>
                         @if (filled($fee->notes))
                             {{ $fee->notes }}
                         @else
                             No additional notes have been provided for this fee record.
                         @endif
                     </p>
                 </div>

                 <div class="footer">
                     This fee statement was generated by BANG HS School Management System.
                     <br>
                     Fee Reference: {{ $feeReference }}
                 </div>

             </section>

             {{-- Bottom actions --}}
             <div class="bottom-actions no-print">

                 <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                     <i class="fas fa-arrow-left"></i>
                     Back to Fees
                 </a>

                 <div class="actions">

                     <a href="{{ route('admin.fees.edit', $fee) }}" class="btn btn-primary">
                         <i class="fas fa-edit"></i>
                         Edit Fee
                     </a>

                     <form action="{{ route('admin.fees.destroy', $fee) }}" method="POST"
                         onsubmit="return confirm('Are you sure you want to delete this fee?');">

                         @csrf
                         @method('DELETE')

                         <button type="submit" class="btn btn-danger">
                             <i class="fas fa-trash"></i>
                             Delete Fee
                         </button>
                     </form>

                 </div>
             </div>

         </main>
     </div>

 @endsection
