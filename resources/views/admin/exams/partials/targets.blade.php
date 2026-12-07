@php
    $selectedClassIds = collect(old('classes', isset($exam) ? $exam->classes->modelKeys() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $subjectSchedules = old('subjects');

    if ($subjectSchedules === null && isset($exam)) {
        $subjectSchedules = $exam->subjects
            ->mapWithKeys(fn ($subject) => [
                $subject->id => [
                    'subject_id' => $subject->id,
                    'exam_date' => $subject->pivot->exam_date
                        ? \Illuminate\Support\Carbon::parse($subject->pivot->exam_date)->format('Y-m-d')
                        : '',
                    'start_time' => substr((string) $subject->pivot->start_time, 0, 5),
                    'end_time' => substr((string) $subject->pivot->end_time, 0, 5),
                    'max_marks' => $subject->pivot->max_marks,
                    'pass_marks' => $subject->pivot->pass_marks,
                ],
            ])
            ->all();
    }

    $subjectSchedules ??= [];
    $subjectOptions = $classes->flatMap(fn ($class) => $class->subjects)->unique('id')->sortBy('name')->values();
@endphp

<style>
    .exam-target-grid,
    .exam-subject-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
    }

    .exam-target-card,
    .exam-subject-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px;
    }

    .exam-target-card label,
    .exam-subject-heading {
        align-items: flex-start;
        display: flex;
        gap: 10px;
    }

    .exam-target-card strong,
    .exam-subject-heading strong {
        display: block;
        font-size: 13px;
    }

    .exam-target-card small,
    .exam-subject-heading small {
        color: #6b7280;
        display: block;
        font-size: 11px;
        margin-top: 4px;
    }

    .exam-subject-card {
        grid-column: 1 / -1;
    }

    .exam-subject-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        margin-top: 14px;
    }

    .exam-target-card input[type="checkbox"],
    .exam-subject-heading input[type="checkbox"] {
        margin-top: 2px;
    }

    .exam-target-empty {
        color: #6b7280;
        font-size: 13px;
        margin: 0;
    }
</style>

<section class="card">
    <div class="card-header">
        <h3>Assign Classes</h3>
        <p>Choose the classes that will take this examination.</p>
    </div>
    <div class="card-body">
        @error('classes')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror

        @if ($classes->isEmpty())
            <p class="exam-target-empty">No classes are available for this account.</p>
        @else
            <div class="exam-target-grid" id="examClassOptions">
                @foreach ($classes as $class)
                    @php
                        $yearName =
                            $class->academicYear?->name ??
                            ($class->academicYear?->academic_year ?? 'Academic Year #' . $class->academic_year_id);
                    @endphp
                    <div class="exam-target-card" data-exam-class-option
                        data-academic-year-id="{{ $class->academic_year_id }}">
                        <label for="exam-class-{{ $class->id }}">
                            <input id="exam-class-{{ $class->id }}" type="checkbox" name="classes[]"
                                value="{{ $class->id }}" @checked(in_array($class->id, $selectedClassIds, true))>
                            <span>
                                <strong>{{ $class->class_name }}{{ $class->section ? ' · ' . $class->section : '' }}</strong>
                                <small>{{ $yearName }}</small>
                            </span>
                        </label>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h3>Subject Schedule</h3>
        <p>Choose subjects and set the date, time, and marks for each paper.</p>
    </div>
    <div class="card-body">
        @error('subjects')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror

        @if ($subjectOptions->isEmpty())
            <p class="exam-target-empty">Select a class with assigned subjects to configure its examination schedule.</p>
        @else
            <div class="exam-subject-grid" id="examSubjectOptions">
                @foreach ($subjectOptions as $subject)
                    @php
                        $subjectId = (int) $subject->id;
                        $schedule = $subjectSchedules[$subjectId] ?? $subjectSchedules[(string) $subjectId] ?? [];
                        $isSelected = isset($schedule['subject_id']);
                        $subjectClassIds = $classes
                            ->filter(fn ($class) => $class->subjects->contains('id', $subjectId))
                            ->modelKeys();
                    @endphp
                    <article class="exam-subject-card" data-exam-subject-option
                        data-class-ids='@json($subjectClassIds)'>
                        <div class="exam-subject-heading">
                            <input id="exam-subject-{{ $subjectId }}" type="checkbox"
                                name="subjects[{{ $subjectId }}][subject_id]" value="{{ $subjectId }}"
                                @checked($isSelected)>
                            <label for="exam-subject-{{ $subjectId }}">
                                <strong>{{ $subject->name }}</strong>
                                <small>{{ $subject->code ?: 'Subject #' . $subjectId }}</small>
                            </label>
                        </div>

                        <div class="exam-subject-grid">
                            <div class="form-group">
                                <label for="subject-date-{{ $subjectId }}">Exam date</label>
                                <input id="subject-date-{{ $subjectId }}" type="date"
                                    name="subjects[{{ $subjectId }}][exam_date]"
                                    value="{{ $schedule['exam_date'] ?? '' }}" data-schedule-input
                                    @disabled(!$isSelected) @required($isSelected)>
                                @error("subjects.$subjectId.exam_date")
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="subject-start-{{ $subjectId }}">Start time</label>
                                <input id="subject-start-{{ $subjectId }}" type="time"
                                    name="subjects[{{ $subjectId }}][start_time]"
                                    value="{{ $schedule['start_time'] ?? '' }}" data-schedule-input
                                    @disabled(!$isSelected) @required($isSelected)>
                                @error("subjects.$subjectId.start_time")
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="subject-end-{{ $subjectId }}">End time</label>
                                <input id="subject-end-{{ $subjectId }}" type="time"
                                    name="subjects[{{ $subjectId }}][end_time]"
                                    value="{{ $schedule['end_time'] ?? '' }}" data-schedule-input
                                    @disabled(!$isSelected) @required($isSelected)>
                                @error("subjects.$subjectId.end_time")
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="subject-max-marks-{{ $subjectId }}">Maximum marks</label>
                                <input id="subject-max-marks-{{ $subjectId }}" type="number" min="1" max="1000"
                                    name="subjects[{{ $subjectId }}][max_marks]"
                                    value="{{ $schedule['max_marks'] ?? 100 }}" data-schedule-input
                                    @disabled(!$isSelected) @required($isSelected)>
                                @error("subjects.$subjectId.max_marks")
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="subject-pass-marks-{{ $subjectId }}">Pass marks (optional)</label>
                                <input id="subject-pass-marks-{{ $subjectId }}" type="number" min="0" max="1000"
                                    name="subjects[{{ $subjectId }}][pass_marks]"
                                    value="{{ $schedule['pass_marks'] ?? '' }}" data-schedule-input
                                    @disabled(!$isSelected)>
                                @error("subjects.$subjectId.pass_marks")
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="exam-target-empty" id="examNoAvailableSubjects" hidden></p>
        @endif
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h3>Instructions</h3>
        <p>Share any important instructions with students, teachers, and parents.</p>
    </div>
    <div class="card-body">
        <div class="form-group">
            <label for="instructions">Exam instructions</label>
            <textarea id="instructions" name="instructions" rows="4" maxlength="5000">{{ old('instructions', isset($exam) ? $exam->instructions : '') }}</textarea>
            @error('instructions')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const yearSelect = document.getElementById('academic_year_id');
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const classOptions = Array.from(document.querySelectorAll('[data-exam-class-option]'));
        const subjectOptions = Array.from(document.querySelectorAll('[data-exam-subject-option]'));
        const noSubjectsMessage = document.getElementById('examNoAvailableSubjects');

        function updateExamTargets() {
            const yearId = yearSelect.value;
            const examStart = startDate.value;
            const examEnd = endDate.value;

            classOptions.forEach(function(option) {
                const isInYear = !yearId || option.dataset.academicYearId === yearId;
                const checkbox = option.querySelector('input[type="checkbox"]');
                option.hidden = !isInYear;
                checkbox.disabled = !isInYear;

                if (!isInYear) {
                    checkbox.checked = false;
                }
            });

            const selectedClassIds = classOptions
                .map(option => option.querySelector('input[type="checkbox"]'))
                .filter(checkbox => checkbox.checked && !checkbox.disabled)
                .map(checkbox => Number(checkbox.value));
            let availableSubjectCount = 0;

            subjectOptions.forEach(function(option) {
                const checkbox = option.querySelector('input[type="checkbox"]');
                const assignedClassIds = JSON.parse(option.dataset.classIds);
                const available = selectedClassIds.length > 0
                    && selectedClassIds.every(classId => assignedClassIds.includes(classId));

                if (available) {
                    availableSubjectCount++;
                }

                option.hidden = !available;
                checkbox.disabled = !available;

                if (!available) {
                    checkbox.checked = false;
                }

                option.querySelectorAll('[data-schedule-input]').forEach(function(input) {
                    input.disabled = !available || !checkbox.checked;
                    const isRequired = input.name.endsWith('[exam_date]')
                        || input.name.endsWith('[start_time]')
                        || input.name.endsWith('[end_time]')
                        || input.name.endsWith('[max_marks]');
                    input.required = available && checkbox.checked && isRequired;

                    if (input.name.endsWith('[exam_date]')) {
                        input.min = examStart;
                        input.max = examEnd;
                    }
                });
            });

            if (noSubjectsMessage) {
                noSubjectsMessage.hidden = availableSubjectCount > 0;
                noSubjectsMessage.textContent = selectedClassIds.length > 0
                    ? 'The selected classes do not share any assigned subjects.'
                    : 'Select at least one class to show its assigned subjects.';
            }
        }

        document.querySelectorAll('#examClassOptions input[type="checkbox"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', updateExamTargets);
        });

        document.querySelectorAll('#examSubjectOptions input[type="checkbox"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', updateExamTargets);
        });

        [yearSelect, startDate, endDate].forEach(function(input) {
            input.addEventListener('change', updateExamTargets);
        });

        updateExamTargets();
    });
</script>
