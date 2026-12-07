@extends('layouts.admin')

@section('title', 'Create Academic Year')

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
        margin-bottom: 6px;
    }

    .page-header p {
        color: #6b7280;
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group>label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    input[type="text"],
    input[type="date"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background: #fff;
    }

    input:focus {
        border-color: #2563eb;
    }

    .help {
        color: #9ca3af;
        font-size: 11px;
        margin-top: 6px;
    }

    .checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 4px;
    }

    .checkbox input {
        width: 16px;
        height: 16px;
        accent-color: #2563eb;
    }

    .checkbox label {
        font-size: 14px;
        cursor: pointer;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
        border-top: 1px solid #e5e7eb;
        padding-top: 20px;
    }

    .btn {
        padding: 11px 18px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        display: inline-block;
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

    .error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    .alert {
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .alert ul {
        margin: 8px 0 0 20px;
    }

    @media(max-width: 700px) {
        .content {
            padding: 18px;
        }

        .card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>



@section('content')
    <main class="main">
        <section class="content">

            <div class="page-header">
                <h1>Create Academic Year</h1>
                <p>Create a new academic session for your school.</p>
            </div>

            {{-- Success Message --}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <form action="{{ route('admin.academic-years.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        {{-- Academic Year Name --}}
                        <div class="form-group">
                            <label for="name">Academic Year</label>

                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="e.g. 2027/2028" required maxlength="255" pattern="[0-9]{4}/[0-9]{4}"
                                title="Enter the academic year in YYYY/YYYY format.">

                            <span class="help">
                                Example: 2027/2028
                            </span>

                            @error('name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Start Date --}}
                        <div class="form-group">
                            <label for="start_date">Start Date</label>

                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                                required>

                            @error('start_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- End Date --}}
                        <div class="form-group">
                            <label for="end_date">End Date</label>

                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required>

                            @error('end_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Current Academic Year --}}
                        <div class="form-group full">
                            <label>Current Academic Year</label>

                            <div class="checkbox">
                                <input type="checkbox" id="is_current" name="is_current" value="1"
                                    @checked(old('is_current'))>

                                <label for="is_current">
                                    Set this as the current academic year
                                </label>
                            </div>

                            <span class="help">
                                Setting this year as current should automatically
                                make the previous current year inactive as current.
                            </span>

                            @error('is_current')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="actions">
                        <a href="{{ route('admin.academic-years.index') }}" class="btn cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn save">
                            Create Academic Year
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            startDate.addEventListener('change', function() {
                endDate.min = startDate.value;

                if (endDate.value && endDate.value <= startDate.value) {
                    endDate.value = '';
                }
            });

            endDate.addEventListener('change', function() {
                if (startDate.value && endDate.value <= startDate.value) {
                    alert('End date must be after the start date.');
                    endDate.value = '';
                }
            });
        });
    </script>
@endsection
