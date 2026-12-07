 @extends('layouts.admin')

 @section('title', 'Create Subject')

 @section('content')

     <style>
         .subject-create {
             color: #1f2937;
             font-family: "Segoe UI", Arial, sans-serif;
         }

         .subject-create *,
         .subject-create *::before,
         .subject-create *::after {
             box-sizing: border-box;
         }

         .subject-create a {
             text-decoration: none;
         }

         .subject-create .content {
             padding: 28px;
         }

         .subject-create .breadcrumb {
             font-size: 13px;
             color: #6b7280;
             margin-bottom: 20px;
         }

         .subject-create .breadcrumb a {
             color: #2563eb;
         }

         .subject-create .page-heading {
             margin-bottom: 25px;
         }

         .subject-create .page-heading h1 {
             font-size: 25px;
             margin: 0;
         }

         .subject-create .page-heading p {
             color: #6b7280;
             margin-top: 5px;
             font-size: 14px;
         }

         .subject-create .card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             margin-bottom: 20px;
             overflow: hidden;
         }

         .subject-create .card-header {
             padding: 18px 22px;
             border-bottom: 1px solid #e5e7eb;
         }

         .subject-create .card-header h3 {
             font-size: 16px;
             margin: 0;
         }

         .subject-create .card-header p {
             color: #6b7280;
             font-size: 12px;
             margin-top: 4px;
             margin-bottom: 0;
         }

         .subject-create .card-body {
             padding: 22px;
         }

         .subject-create .form-grid {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 20px;
         }

         .subject-create .form-group {
             display: flex;
             flex-direction: column;
             min-width: 0;
         }

         .subject-create .form-group.full {
             grid-column: 1 / -1;
         }

         .subject-create label {
             font-size: 13px;
             font-weight: 600;
             margin-bottom: 7px;
         }

         .subject-create .required {
             color: #dc2626;
         }

         .subject-create .input,
         .subject-create select,
         .subject-create textarea {
             width: 100%;
             padding: 11px 12px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             outline: none;
             font-size: 13px;
             background: white;
             color: #1f2937;
         }

         .subject-create textarea {
             resize: vertical;
             min-height: 120px;
         }

         .subject-create .input:focus,
         .subject-create select:focus,
         .subject-create textarea:focus {
             border-color: #2563eb;
             box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
         }

         .subject-create .help {
             font-size: 11px;
             color: #6b7280;
             margin-top: 5px;
         }

         .subject-create .field-error {
             color: #dc2626;
             font-size: 12px;
             margin-top: 5px;
         }

         .subject-create .alert {
             padding: 12px 15px;
             border-radius: 7px;
             font-size: 13px;
             margin-bottom: 20px;
         }

         .subject-create .alert-success {
             background: #ecfdf5;
             color: #047857;
             border: 1px solid #a7f3d0;
         }

         .subject-create .alert-error {
             background: #fef2f2;
             color: #b91c1c;
             border: 1px solid #fecaca;
         }

         .subject-create .form-actions {
             display: flex;
             justify-content: flex-end;
             flex-wrap: wrap;
             gap: 10px;
             margin-top: 5px;
         }

         .subject-create .btn {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             border: none;
             padding: 11px 18px;
             border-radius: 7px;
             cursor: pointer;
             font-size: 13px;
             font-weight: 600;
             text-decoration: none;
         }

         .subject-create .btn-primary {
             background: #2563eb;
             color: white;
         }

         .subject-create .btn-primary:hover {
             background: #1d4ed8;
         }

         .subject-create .btn-secondary {
             background: #e5e7eb;
             color: #374151;
         }

         .subject-create .btn-secondary:hover {
             background: #d1d5db;
         }

         @media (max-width: 768px) {
             .subject-create .content {
                 padding: 18px;
             }

             .subject-create .form-grid {
                 grid-template-columns: 1fr;
             }

             .subject-create .form-group.full {
                 grid-column: auto;
             }

             .subject-create .card-body {
                 padding: 16px;
             }
         }
     </style>

     <div class="subject-create">
         <main class="content">

             <div class="breadcrumb">
                 <a href="{{ route('admin.subjects.index') }}">Subjects</a>
                 &nbsp;/&nbsp;
                 <span>Create Subject</span>
             </div>

             <div class="page-heading">
                 <h1>Create Subject</h1>
                 <p>Add a new subject to the school curriculum.</p>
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
                     <strong>Please correct the following errors:</strong>
                     <ul style="margin: 8px 0 0 20px;">
                         @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                         @endforeach
                     </ul>
                 </div>
             @endif

             <form action="{{ route('admin.subjects.store') }}" method="POST">
                 @csrf

                 <div class="card">
                     <div class="card-header">
                         <h3>Subject Information</h3>
                         <p>Enter the basic information for this subject.</p>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">

                             {{-- Subject name --}}
                             <div class="form-group">
                                 <label for="name">
                                     Subject Name <span class="required">*</span>
                                 </label>

                                 <input type="text" name="name" id="name" class="input"
                                     value="{{ old('name') }}" placeholder="e.g. Mathematics" maxlength="255" required>

                                 @error('name')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Subject code --}}
                             <div class="form-group">
                                 <label for="code">
                                     Subject Code <span class="required">*</span>
                                 </label>

                                 <input type="text" name="code" id="code" class="input"
                                     value="{{ old('code') }}" placeholder="e.g. MATH" maxlength="50"
                                     style="text-transform: uppercase;" required>

                                 <div class="help">
                                     Use a short unique code for the subject.
                                 </div>

                                 @error('code')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Category --}}
                             <div class="form-group">
                                 <label for="category">
                                     Category <span class="required">*</span>
                                 </label>

                                 <input type="text" name="category" id="category" class="input"
                                     value="{{ old('category') }}" placeholder="e.g. Core, Science, Technology"
                                     maxlength="100" required>

                                 <div class="help">
                                     Enter a category for this subject.
                                 </div>

                                 @error('category')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Level --}}
                             <div class="form-group">
                                 <label for="level">
                                     Level <span class="required">*</span>
                                 </label>

                                 <select name="level" id="level" required>
                                     <option value="">Select level</option>

                                     @foreach ($levels as $level)
                                         @php
                                             $levelValue =
                                                 $level instanceof \BackedEnum ? $level->value : (string) $level;
                                         @endphp

                                         <option value="{{ $levelValue }}" @selected(old('level') == $levelValue)>
                                             {{ $level instanceof \BackedEnum
                                                 ? \Illuminate\Support\Str::headline((string) $level->value)
                                                 : \Illuminate\Support\Str::headline($levelValue) }}
                                         </option>
                                     @endforeach
                                 </select>

                                 @error('level')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Type --}}
                             <div class="form-group">
                                 <label for="type">
                                     Subject Type <span class="required">*</span>
                                 </label>

                                 <select name="type" id="type" required>
                                     <option value="">Select type</option>

                                     @foreach ($types as $type)
                                         @php
                                             $typeValue = $type instanceof \BackedEnum ? $type->value : (string) $type;
                                         @endphp

                                         <option value="{{ $typeValue }}" @selected(old('type') == $typeValue)>
                                             {{ $type instanceof \BackedEnum
                                                 ? \Illuminate\Support\Str::headline((string) $type->value)
                                                 : \Illuminate\Support\Str::headline($typeValue) }}
                                         </option>
                                     @endforeach
                                 </select>

                                 @error('type')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Pass mark --}}
                             <div class="form-group">
                                 <label for="pass_mark">
                                     Pass Mark <span class="required">*</span>
                                 </label>

                                 <input type="number" name="pass_mark" id="pass_mark" class="input" min="0"
                                     max="100" step="0.01" value="{{ old('pass_mark', 40) }}" required>

                                 <div class="help">
                                     Enter a pass mark between 0 and 100.
                                 </div>

                                 @error('pass_mark')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Status --}}
                             <div class="form-group">
                                 <label for="status">
                                     Status <span class="required">*</span>
                                 </label>

                                 <select name="status" id="status" required>
                                     <option value="">Select status</option>

                                     @foreach ($statuses as $status)
                                         @php
                                             $statusValue =
                                                 $status instanceof \BackedEnum ? $status->value : (string) $status;
                                         @endphp

                                         <option value="{{ $statusValue }}" @selected(old('status', 'active') == $statusValue)>
                                             {{ $status instanceof \BackedEnum
                                                 ? \Illuminate\Support\Str::headline((string) $status->value)
                                                 : \Illuminate\Support\Str::headline($statusValue) }}
                                         </option>
                                     @endforeach
                                 </select>

                                 @error('status')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             {{-- Description --}}
                             <div class="form-group full">
                                 <label for="description">
                                     Subject Description
                                 </label>

                                 <textarea name="description" id="description" placeholder="Enter a short description of the subject...">{{ old('description') }}</textarea>

                                 @error('description')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                         </div>
                     </div>
                 </div>

                 <div class="form-actions">
                     <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                         Cancel
                     </a>

                     <button type="submit" class="btn btn-primary">
                         Save Subject
                     </button>
                 </div>
             </form>

         </main>
     </div>

 @endsection
