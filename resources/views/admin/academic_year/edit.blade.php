@extends('layouts.admin')

@section('title', 'Edit Academic Year')


<style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    .main {
        width: 100%;
        min-width: 0;
    }

    .content {
        padding: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 25px;
        margin-bottom: 5px;
    }

    .page-header p {
        color: #6b7280;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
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

    .full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background: #fff;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
    }

    .readonly {
        background: #f3f4f6 !important;
        color: #6b7280;
    }

    .checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 42px;
    }

    .checkbox input {
        width: auto;
        accent-color: #2563eb;
    }

    .error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #e5e7eb;
        margin-top: 28px;
        padding-top: 20px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        padding: 11px 18px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .cancel {
        background: #f3f4f6;
        color: #374151;
    }

    .save {
        background: #2563eb;
        color: white;
    }

    .save:hover {
        background: #1d4ed8;
    }

    @media (max-width: 700px) {
        .content {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }

        .card {
            padding: 18px;
        }
    }
</style>


@section('content')
    <main class="main">
        <section class="content">

            <div class="page-header">
                <h1>Edit Academic Year</h1>
                <p>Update academic year information.</p>
            </div>

            @if (session('status'))
                <div class="alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    Please correct the errors below before saving.
                </div>
            @endif

            <div class="card">
                <form id="editAcademicYearForm" action="{{ route('admin.academic-years.update', $academicYear) }}"
                    method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="id">Academic Year ID</label>

                            <input type="text" id="id" class="readonly" value="{{ $academicYear->id }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="name">Academic Year</label>

                            <input type="text" id="name" name="name"
                                value="{{ old('name', $academicYear->name) }}" placeholder="e.g. 2026/2027" required>

                            @error('name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="start_date">Start Date</label>

                            <input type="date" id="start_date" name="start_date"
                                value="{{ old('start_date', $academicYear->start_date?->format('Y-m-d')) }}" required>

                            @error('start_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="end_date">End Date</label>

                            <input type="date" id="end_date" name="end_date"
                                value="{{ old('end_date', $academicYear->end_date?->format('Y-m-d')) }}" required>

                            @error('end_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Current Academic Year</label>

                            <div class="checkbox">
                                <input type="checkbox" id="is_current" name="is_current" value="1"
                                    {{ old('is_current', $academicYear->is_current) ? 'checked' : '' }}>

                                <label for="is_current" style="margin: 0;">
                                    Set as current academic year
                                </label>
                            </div>

                            @error('is_current')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="actions">
                        <a href="{{ route('admin.academic-years.show', $academicYear) }}" class="btn cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn save">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </section>
    </main>
@endsection

@push('scripts')
    <script>
        document
            .getElementById('editAcademicYearForm')
            .addEventListener('submit', function(event) {
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;

                if (startDate && endDate && endDate <= startDate) {
                    event.preventDefault();
                    alert('End date must be after the start date.');
                }
            });
    </script>
@endpush
