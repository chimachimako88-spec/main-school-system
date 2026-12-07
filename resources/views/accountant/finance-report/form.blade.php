{{-- Shared by create and edit. Needs: $action, $academicYears, $reportTypes, optional $report, optional $method --}}
@php
    $report = $report ?? null;
    $date = fn($value) => $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d') : '';
    $currentStatus = $report
        ? ($report->status instanceof \BackedEnum
            ? $report->status->value
            : (string) $report->status)
        : 'draft';
@endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="notice">
        <i class="fa-solid fa-calculator"></i>
        <span>Income, expenses, invoice count, outstanding fees and net balance are worked out for you from completed
            payments, paid expenses and invoices in the chosen period. Saving again recalculates them.</span>
    </div>

    <section class="card">
        <div class="card-head"><i class="fa-solid fa-file-lines"></i>
            <h3>Report details</h3>
        </div>

        <div class="card-body">
            <div class="form-grid">

                <div class="full">
                    <label for="title">Report title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" maxlength="255" required
                        value="{{ old('title', $report->title ?? '') }}"
                        placeholder="e.g. First Term 2026 Finance Report">
                    @error('title')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="report_type">Report type <span class="req">*</span></label>
                    <select id="report_type" name="report_type" required>
                        <option value="">Select type</option>
                        @foreach ($reportTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('report_type', $report->report_type ?? '') === (string) $value)>{{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('report_type')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="academic_year_id">Academic year</label>
                    <select id="academic_year_id" name="academic_year_id">
                        <option value="">All academic years</option>
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" @selected((string) old('academic_year_id', $report->academic_year_id ?? '') === (string) $year->id)>
                                {{ $year->name ?? ($year->title ?? ($year->year ?? 'Year #' . $year->id)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    <p class="help">Limits invoice figures to this year. Payments and expenses are counted by date.
                    </p>
                </div>

                <div>
                    <label for="start_date">Start date <span class="req">*</span></label>
                    <input type="date" id="start_date" name="start_date" required
                        value="{{ old('start_date', $date($report->start_date ?? null)) }}">
                    @error('start_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="end_date">End date <span class="req">*</span></label>
                    <input type="date" id="end_date" name="end_date" required
                        value="{{ old('end_date', $date($report->end_date ?? null)) }}">
                    @error('end_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="full">
                    <div class="presets no-print" aria-label="Quick periods">
                        <button type="button" data-preset="month">This month</button>
                        <button type="button" data-preset="quarter">This quarter</button>
                        <button type="button" data-preset="year">This year</button>
                        <button type="button" data-preset="last-month">Last month</button>
                    </div>
                </div>

                <div>
                    <label for="status">Status <span class="req">*</span></label>
                    <select id="status" name="status" required>
                        <option value="draft" @selected(old('status', $currentStatus) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $currentStatus) === 'published')>Published</option>
                    </select>
                    @error('status')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="currency">Currency <span class="req">*</span></label>
                    <select id="currency" name="currency" required>
                        <option value="NGN" @selected(old('currency', $report->currency ?? 'NGN') === 'NGN')>Naira (₦)</option>
                        <option value="USD" @selected(old('currency', $report->currency ?? 'NGN') === 'USD')>US Dollar ($)</option>
                    </select>
                    @error('currency')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="full">
                    <label for="summary">Summary</label>
                    <textarea id="summary" name="summary" maxlength="5000" placeholder="Short overview of the period...">{{ old('summary', $report->summary ?? '') }}</textarea>
                    @error('summary')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="full">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" maxlength="5000" placeholder="Internal notes (optional)...">{{ old('notes', $report->notes ?? '') }}</textarea>
                    @error('notes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>
    </section>

    <div class="fr-head" style="margin-bottom:0">
        <span></span>
        <div class="actions">
            <a href="{{ $cancelUrl }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var start = document.getElementById('start_date');
        var end = document.getElementById('end_date');

        // Local date as YYYY-MM-DD (avoids the one-day shift of toISOString)
        var fmt = function(d) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d
                .getDate()).padStart(2, '0');
        };

        document.querySelectorAll('[data-preset]').forEach(function(button) {
            button.addEventListener('click', function() {
                var now = new Date(),
                    y = now.getFullYear(),
                    m = now.getMonth(),
                    from, to;

                switch (button.dataset.preset) {
                    case 'month':
                        from = new Date(y, m, 1);
                        to = new Date(y, m + 1, 0);
                        break;
                    case 'last-month':
                        from = new Date(y, m - 1, 1);
                        to = new Date(y, m, 0);
                        break;
                    case 'quarter':
                        var q = Math.floor(m / 3) * 3;
                        from = new Date(y, q, 1);
                        to = new Date(y, q + 3, 0);
                        break;
                    case 'year':
                        from = new Date(y, 0, 1);
                        to = new Date(y, 11, 31);
                        break;
                }

                start.value = fmt(from);
                end.value = fmt(to);
            });
        });
    });
</script>
