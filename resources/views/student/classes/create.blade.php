@extends('layouts.admin')

@section('title', 'Create Class')

@section('content')
    <main class="class-create">
        <style>
            .class-create {
                max-width: 1100px;
                margin: 0 auto;
                padding: 30px;
                color: #1f2937;
            }

            .class-create .page-header {
                margin-bottom: 24px;
            }

            .class-create .page-header h1 {
                margin: 0 0 6px;
                font-size: 27px;
            }

            .class-create .page-header p,
            .class-create .help {
                color: #6b7280;
                font-size: 13px;
            }

            .class-create .form-card {
                padding: 24px;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                background: #fff;
            }

            .class-create .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .class-create .form-group {
                display: flex;
                min-width: 0;
                flex-direction: column;
                gap: 7px;
            }

            .class-create .form-group.full {
                grid-column: 1 / -1;
            }

            .class-create label {
                font-size: 13px;
                font-weight: 600;
            }

            .class-create input,
            .class-create select,
            .class-create textarea {
                width: 100%;
                padding: 11px 12px;
                border: 1px solid #d1d5db;
                border-radius: 6px;
                background: #fff;
                color: #1f2937;
                font: inherit;
            }

            .class-create textarea {
                min-height: 110px;
                resize: vertical;
            }

            .class-create .field-error,
            .class-create .alert-error {
                color: #b91c1c;
                font-size: 13px;
            }

            .class-create .alert-error {
                margin-bottom: 18px;
                padding: 12px 16px;
                border: 1px solid #fecaca;
                border-radius: 6px;
                background: #fef2f2;
            }

            .class-create .form-actions {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                margin-top: 24px;
            }

            .class-create .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 10px 16px;
                border: 1px solid transparent;
                border-radius: 6px;
                font-size: 14px;
                text-decoration: none;
                cursor: pointer;
            }

            .class-create .btn-primary {
                background: #2563eb;
                color: #fff;
            }

            .class-create .btn-secondary {
                border-color: #d1d5db;
                background: #fff;
                color: #374151;
            }

            @media (max-width: 700px) {
                .class-create {
                    padding: 20px 15px;
                }

                .class-create .form-grid {
                    grid-template-columns: 1fr;
                }

                .class-create .form-group.full {
                    grid-column: auto;
                }
            }
        </style>

        <header class="page-header">
            <h1>Create School Class</h1>
            <p>Enter the class details and assign its academic year.</p>
        </header>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-card" action="{{ route('admin.classes.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="class_name">Class name</label>
                    <select id="class_name" name="class_name" required>
                        <option value="">Select a class</option>
                        @foreach ($classNames as $className)
                            <option value="{{ $className }}" @selected(old('class_name') === $className)>
                                {{ $className }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="code">Class code</label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}" required maxlength="50">
                    @error('code')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="level">Level</label>
                    <input id="level" name="level" type="text" value="{{ old('level') }}" required maxlength="50">
                    @error('level')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="section">Section</label>
                    <input id="section" name="section" type="text" value="{{ old('section') }}" maxlength="50">
                    @error('section')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="room">Room</label>
                    <input id="room" name="room" type="text" value="{{ old('room') }}" maxlength="100">
                    @error('room')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capacity">Capacity</label>
                    <input id="capacity" name="capacity" type="number" min="1" max="1000"
                        value="{{ old('capacity') }}" required>
                    @error('capacity')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="academic_year_id">Academic year</label>
                    <select id="academic_year_id" name="academic_year_id" required>
                        <option value="">Select an academic year</option>
                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                {{ $academicYear->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="teacher_id">Class teacher</label>
                    <select id="teacher_id" name="teacher_id">
                        <option value="">No teacher assigned</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>
                                {{ trim($teacher->first_name . ' ' . $teacher->last_name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="2000">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('admin.classes.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Create class</button>
            </div>
        </form>
    </main>
@endsection
