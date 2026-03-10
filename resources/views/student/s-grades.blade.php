<x-app-layout>
    <x-slot name="header">
        My Academic Grades
    </x-slot>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .grades-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            padding: 2.5rem 0;
        }

        .grades-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .page-header {
            background: linear-gradient(135deg, #A00028 0%, #7a001f 100%);
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(160, 0, 40, 0.25);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .page-header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .page-title-section h1 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            font-weight: 400;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: white;
            flex-shrink: 0;
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .stat-icon.average {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .stat-icon.passing {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }

        .stat-icon.failing {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }

        .stat-content h3 {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
            padding: 1.75rem 2rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-header-icon {
            width: 32px;
            height: 32px;
            background: #A00028;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .card-body {
            padding: 2rem;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-select {
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #334155;
            background: white;
            transition: all 0.2s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .btn {
            padding: 0.875rem 1.75rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            text-decoration: none;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #A00028 0%, #8b0022 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(160, 0, 40, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #475569;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .subject-group {
            margin-bottom: 2rem;
        }

        .subject-header {
            background: linear-gradient(135deg, #A00028 0%, #7a001f 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
            margin-bottom: 0;
        }

        .subject-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .subject-meta {
            display: flex;
            gap: 1.5rem;
            font-size: 0.9rem;
            opacity: 0.95;
        }

        .subject-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .grades-table-wrapper {
            overflow-x: auto;
            border: 2px solid #e2e8f0;
            border-top: none;
            border-radius: 0 0 12px 12px;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .grades-table thead {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
        }

        .grades-table th {
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        .grades-table td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 0.95rem;
        }

        .grades-table tbody tr {
            transition: all 0.2s ease;
        }

        .grades-table tbody tr:hover {
            background: #fafbfc;
            box-shadow: inset 4px 0 0 #A00028;
        }

        .grade-badge {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            text-align: center;
            min-width: 100px;
        }

        .grade-passing {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #6ee7b7;
        }

        .grade-failing {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #fca5a5;
        }

        .letter-grade {
            display: inline-block;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #1e293b;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e2e8f0;
        }

        .remarks-text {
            color: #64748b;
            font-style: italic;
            font-size: 0.9rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #64748b;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #94a3b8;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #334155;
            margin-bottom: 0.75rem;
        }

        .empty-state p {
            font-size: 1rem;
            color: #64748b;
        }

        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #6ee7b7;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #fca5a5;
        }

        .student-info-banner {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #e2e8f0;
        }

        .student-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .student-info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .student-info-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .student-info-value {
            font-size: 1.1rem;
            color: #1e293b;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }

            .page-title-section h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .grades-table {
                font-size: 0.875rem;
            }

            .grades-table th,
            .grades-table td {
                padding: 0.875rem 0.5rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }

            .stat-value {
                font-size: 1.5rem;
            }
        }
    </style>

    <div class="grades-wrapper">
        <div class="grades-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <div class="page-title-section">
                        <h1>My Academic Grades</h1>
                        <p class="page-subtitle">View your performance across all subjects and grading periods</p>
                    </div>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>
            </div>



            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Filter Card -->
<div class="card">
    <div class="card-header">
        <h3>
            <span class="card-header-icon">
                <i class="fas fa-filter"></i>
            </span>
            Filter Grades
        </h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('student.s-grades') }}">
            <div class="filter-grid">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-book"></i> Subject
                    </label>
                    <select name="subject_id" class="form-select">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ $selectedSubjectId == $subject->id ? 'selected' : '' }}>
                                {{ $subject->subject_type }} - {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt"></i> Grading Period
                    </label>
                    <select name="period" class="form-select">
                        @foreach($gradingPeriods as $period)
                            <option value="{{ $period }}"
                                {{ $selectedPeriod == $period ? 'selected' : '' }}>
                                {{ $period }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="justify-content: flex-end;">
                    <label class="form-label" style="opacity: 0;">Action</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

            <!-- Grades Display -->
            @if($selectedSubjectId)
    @if($grades->count() > 0)
        <!-- Single Subject View -->
        <div class="subject-group">
            <div class="subject-header">
                <h2 class="subject-title">
                    {{ $selectedSubject->subject_code }} - {{ $selectedSubject->subject_name }}
                </h2>
                <div class="subject-meta">
                    <div class="subject-meta-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>{{ $selectedSubject->teachers->pluck('name')->join(', ') }}</span>
                    </div>
                </div>
            </div>
            <div class="grades-table-wrapper">
                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Grading Period</th>
                            <th>Numerical Grade</th>
                            <th>Letter Grade</th>
                            <th>Status</th>
                            <th>Date Graded</th>
                            <th>Teacher</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $grade)
                            <tr>
                                <td style="font-weight: 600;">{{ $grade->period }}</td>
                                <td>
                                    <span class="grade-badge {{ $grade->is_passing ? 'grade-passing' : 'grade-failing' }}">
                                        {{ number_format($grade->grade, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="letter-grade">{{ $grade->letter_grade }}</span>
                                </td>
                                <td>
                                    @if($grade->is_passing)
                                        <span style="color: #059669; font-weight: 600;">
                                            <i class="fas fa-check-circle"></i> Passing
                                        </span>
                                    @else
                                        <span style="color: #dc2626; font-weight: 600;">
                                            <i class="fas fa-times-circle"></i> Needs Improvement
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $grade->grading_date->format('M d, Y') }}</td>
                                <td>{{ $grade->teacher->name ?? 'N/A' }}</td>
                                <td class="remarks-text">{{ $grade->remarks ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3>No Grades for Selected Subject</h3>
                    <p>There are no grades recorded for the selected subject and period.</p>
                </div>
            </div>
        </div>
    @endif
@else
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Select a Subject</h3>
                <p>Please choose a subject from the filter above to view its grades.</p>
            </div>
        </div>
    </div>
@endif
        </div>
    </div>

    <script>
        // Smooth scroll animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .card, .subject-group');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });

        // Print functionality (optional)
        function printGrades() {
            window.print();
        }
    </script>
</x-app-layout>


