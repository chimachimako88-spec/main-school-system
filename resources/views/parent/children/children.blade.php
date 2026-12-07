@extends('layouts.parent')

@section('title', 'My Children')

@section('content')

    @php
        use Illuminate\Support\Facades\Route;

        $children = collect($children ?? []);
        $classes = collect($classes ?? []);

        $activeCount = $children->filter(fn($c) => strtolower($c['status']) === 'active')->count();

        $showRoute = Route::has('parent.children.show') ? 'parent.children.show' : null;

        $fullName = function ($student) {
            $name = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));

            return $name !== '' ? $name : 'Student';
        };

        // Age from date of birth, without Carbon
        $ageOf = function ($student) {
            $time = $student->date_of_birth ? strtotime((string) $student->date_of_birth) : false;

            return $time ? (int) floor((time() - $time) / 31557600) : null;
        };
    @endphp

    <style>
        .children-page {
            padding: 30px;
            color: #1f2937;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .children-page * {
            box-sizing: border-box;
        }

        .children-page a {
            text-decoration: none;
            color: inherit;
        }

        .children-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .children-page .page-header h1 {
            font-size: 27px;
            margin: 0 0 6px;
        }

        .children-page .page-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .children-page .btn {
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            background: #2563eb;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .children-page .btn:hover {
            background: #1d4ed8;
        }

        .children-page .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .children-page .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .children-page .stat-card h4 {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
            margin: 0 0 8px;
        }

        .children-page .stat-card h2 {
            font-size: 25px;
            margin: 0;
        }

        .children-page .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .children-page .filter-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 22px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .children-page .filter-box input,
        .children-page .filter-box select {
            height: 42px;
            border: 1px solid #dbe0e7;
            border-radius: 8px;
            padding: 0 12px;
            outline: none;
            background: #fff;
            font-size: 13px;
        }

        .children-page .filter-box input {
            flex: 1;
        }

        .children-page .filter-box select {
            min-width: 180px;
        }

        .children-page .filter-box input:focus,
        .children-page .filter-box select:focus {
            border-color: #2563eb;
        }

        .children-page .children-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .children-page .child-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            transition: .2s;
            display: flex;
            flex-direction: column;
        }

        .children-page .child-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
        }

        .children-page .child-top {
            background: linear-gradient(135deg, #eff6ff, #f8fafc);
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .children-page .child-photo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .1);
        }

        .children-page .child-initial {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .1);
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 30px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .children-page .child-top h3 {
            font-size: 17px;
            margin: 12px 0 0;
        }

        .children-page .child-top p {
            color: #6b7280;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .children-page .child-body {
            padding: 20px;
            flex: 1;
        }

        .children-page .child-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .children-page .info-item span {
            display: block;
            color: #9ca3af;
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .children-page .info-item strong {
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .children-page .performance {
            margin-top: 20px;
        }

        .children-page .performance-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .children-page .performance-header span {
            font-size: 12px;
            color: #6b7280;
        }

        .children-page .performance-header strong {
            font-size: 12px;
            color: #2563eb;
        }

        .children-page .progress {
            height: 7px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .children-page .progress div {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .children-page .child-footer {
            padding: 15px 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .children-page .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            background: #dcfce7;
            color: #15803d;
        }

        .children-page .status.inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .children-page .view-btn {
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .children-page .view-btn:hover {
            text-decoration: underline;
        }

        .children-page .empty {
            display: none;
            background: #fff;
            border: 1px solid #e5e7eb;
            padding: 50px;
            text-align: center;
            border-radius: 12px;
            color: #6b7280;
        }

        .children-page .empty.show {
            display: block;
        }

        .children-page .empty.static {
            display: block;
        }

        .children-page .empty h3 {
            margin: 10px 0 5px;
            color: #374151;
        }

        @media (max-width: 1100px) {
            .children-page .children-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .children-page {
                padding: 15px;
            }

            .children-page .stats {
                grid-template-columns: 1fr;
            }

            .children-page .filter-box {
                flex-direction: column;
                align-items: stretch;
            }

            .children-page .filter-box select {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .children-page .children-grid {
                grid-template-columns: 1fr;
            }

            .children-page .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <main class="children-page">

        <div class="page-header">
            <div>
                <h1>My Children</h1>
                <p>View the academic information of your children.</p>
            </div>

            <button type="button" class="btn" onclick="window.location.reload()">↻ Refresh</button>
        </div>

        {{-- STATISTICS --}}
        <section class="stats">
            <div class="stat-card">
                <div>
                    <h4>Total Children</h4>
                    <h2>{{ $children->count() }}</h2>
                </div>
                <div class="stat-icon">👨‍👧</div>
            </div>

            <div class="stat-card">
                <div>
                    <h4>Active Students</h4>
                    <h2>{{ $activeCount }}</h2>
                </div>
                <div class="stat-icon">🎓</div>
            </div>

            <div class="stat-card">
                <div>
                    <h4>Average Attendance</h4>
                    <h2>{{ number_format((float) ($averageAttendance ?? 0), 1) }}%</h2>
                </div>
                <div class="stat-icon">📅</div>
            </div>
        </section>

        @if ($children->isEmpty())
            <div class="empty static">
                <div style="font-size:45px;">👨‍👧</div>
                <h3>No children linked to your account</h3>
                <p>Please contact the school office to link your children to your parent profile.</p>
            </div>
        @else
            {{-- FILTER --}}
            <section class="filter-box">
                <input type="search" id="childSearch" placeholder="Search child by name or admission number...">

                <select id="classFilter" aria-label="Filter by class">
                    <option value="all">All Classes</option>
                    @foreach ($classes as $className)
                        <option value="{{ strtolower($className) }}">{{ $className }}</option>
                    @endforeach
                </select>
            </section>

            {{-- CHILDREN --}}
            <section class="children-grid" id="childrenGrid">

                @foreach ($children as $row)
                    @php
                        $student = $row['student'];
                        $name = $fullName($student);
                        $className = $student->schoolClass->name ?? 'Class not assigned';
                        $admission = $student->admission_no ?? 'N/A';
                        $age = $ageOf($student);
                        $isActive = strtolower($row['status']) === 'active';
                        $average = max(0, min(100, (float) $row['average']));
                        $attend = max(0, min(100, (float) $row['attendance']));
                    @endphp

                    <article class="child-card" data-search="{{ strtolower($name . ' ' . $admission) }}"
                        data-class="{{ strtolower($className) }}">

                        <div class="child-top">
                            @if ($student->photo)
                                <img src="{{ asset('storage/' . $student->photo) }}" class="child-photo"
                                    alt="{{ $name }}">
                            @else
                                <div class="child-initial">{{ strtoupper(substr($name, 0, 1)) }}</div>
                            @endif

                            <h3>{{ $name }}</h3>
                            <p>{{ $className }} • {{ $admission }}</p>
                        </div>

                        <div class="child-body">
                            <div class="child-info">
                                <div class="info-item"><span>Gender</span><strong>{{ $row['gender'] }}</strong></div>
                                <div class="info-item">
                                    <span>Age</span><strong>{{ $age !== null ? $age . ' Years' : '—' }}</strong></div>
                                <div class="info-item"><span>Admission No.</span><strong>{{ $admission }}</strong></div>
                                <div class="info-item"><span>Status</span><strong>{{ $row['status'] }}</strong></div>
                            </div>

                            <div class="performance">
                                <div class="performance-header">
                                    <span>Academic Performance</span>
                                    <strong>{{ $average > 0 ? number_format($average, 1) . '%' : 'No results' }}</strong>
                                </div>
                                <div class="progress">
                                    <div style="width: {{ $average }}%"></div>
                                </div>
                            </div>

                            <div class="performance">
                                <div class="performance-header">
                                    <span>Attendance</span>
                                    <strong>{{ $attend > 0 ? number_format($attend, 1) . '%' : 'No records' }}</strong>
                                </div>
                                <div class="progress">
                                    <div style="width: {{ $attend }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="child-footer">
                            <span class="status {{ $isActive ? '' : 'inactive' }}">{{ $row['status'] }}</span>

                            @if ($showRoute)
                                <a href="{{ route($showRoute, $student->id) }}" class="view-btn">View Details →</a>
                            @endif
                        </div>
                    </article>
                @endforeach

            </section>

            <div class="empty" id="emptyMessage">
                <div style="font-size:45px;">🔍</div>
                <h3>No children found</h3>
                <p>Try changing your search or class filter.</p>
            </div>

        @endif

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('childSearch');
            const classFilter = document.getElementById('classFilter');
            const cards = document.querySelectorAll('.child-card');
            const emptyMessage = document.getElementById('emptyMessage');

            if (!search || !classFilter) {
                return;
            }

            function filterChildren() {
                const term = search.value.toLowerCase().trim();
                const cls = classFilter.value;
                let visible = 0;

                cards.forEach(function(card) {
                    const show = card.dataset.search.includes(term) &&
                        (cls === 'all' || card.dataset.class === cls);

                    card.style.display = show ? '' : 'none';

                    if (show) {
                        visible++;
                    }
                });

                emptyMessage.classList.toggle('show', visible === 0);
            }

            search.addEventListener('input', filterChildren);
            classFilter.addEventListener('change', filterChildren);
        });
    </script>

@endsection
