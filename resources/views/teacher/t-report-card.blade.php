<x-app-layout>
    <x-slot name="header">
        Student Report Card
    </x-slot>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .report-card-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            padding: clamp(1rem, 3vw, 2.5rem) 0;
        }

        .report-card-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 clamp(1rem, 3vw, 1.5rem);
        }

        .page-header {
            background: linear-gradient(135deg, #A00028 0%, #7a001f 100%);
            border-radius: clamp(12px, 2vw, 16px);
            padding: clamp(1.5rem, 4vw, 2.5rem);
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
            box-shadow: 0 8px 32px rgba(160, 0, 40, 0.25);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: min(300px, 50vw);
            height: min(300px, 50vw);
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
            gap: clamp(1rem, 2vw, 1.5rem);
        }

        .page-title-section h1 {
            color: white;
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: clamp(0.875rem, 2vw, 1rem);
            font-weight: 400;
            line-height: 1.4;
        }

        .card {
            background: white;
            border-radius: clamp(10px, 2vw, 12px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
        }

        .card-header {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
            padding: clamp(1.25rem, 3vw, 1.75rem) clamp(1.5rem, 3vw, 2rem);
            border-bottom: 2px solid #e2e8f0;
        }

        .card-header h3 {
            font-size: clamp(1.125rem, 3vw, 1.25rem);
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .card-header-icon {
            width: clamp(28px, 3vw, 32px);
            height: clamp(28px, 3vw, 32px);
            background: #A00028;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: clamp(0.875rem, 2vw, 1rem);
            flex-shrink: 0;
        }

        .card-body {
            padding: clamp(1.5rem, 3vw, 2rem);
        }

        /* Student Info Section */
        .student-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: clamp(0.9rem, 2vw, 1rem);
            font-weight: 600;
            color: #1e293b;
            padding: 0.75rem;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        /* Grades Table */
        .grades-table-wrapper {
            overflow-x: auto;
            border-radius: clamp(10px, 2vw, 12px);
            border: 2px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 800px;
        }

        .grades-table thead {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
        }

        .grades-table th {
            padding: clamp(1rem, 2vw, 1.25rem) clamp(0.75rem, 1.5vw, 1rem);
            text-align: left;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            font-size: clamp(0.75rem, 1.5vw, 0.8rem);
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }

        .grades-table td {
            padding: clamp(1rem, 2vw, 1.25rem) clamp(0.75rem, 1.5vw, 1rem);
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: clamp(0.875rem, 2vw, 0.95rem);
            vertical-align: middle;
        }

        .grades-table tbody tr:hover {
            background: #fafbfc;
        }

        .subject-name {
            font-weight: 600;
            color: #1e293b;
        }

        .subject-code {
            color: #64748b;
            font-size: 0.875rem;
        }

        .grade-value {
            font-weight: 700;
            text-align: center;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: inline-block;
            min-width: 80px;
        }

        .grade-passing {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .grade-failing {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .grade-pending {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        /* Core Values Section */
        .core-values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: 2rem;
        }

        .core-value-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: clamp(1.25rem, 2vw, 1.5rem);
            transition: all 0.3s ease;
        }

        .core-value-card:hover {
            border-color: #A00028;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
        }

        .core-value-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .core-value-title {
            font-size: clamp(1rem, 2vw, 1.125rem);
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .core-value-icon {
            width: clamp(32px, 3vw, 40px);
            height: clamp(32px, 3vw, 40px);
            background: linear-gradient(135deg, #A00028 0%, #8b0022 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: clamp(0.875rem, 2vw, 1rem);
        }

        .behavior-statement {
            font-size: clamp(0.875rem, 2vw, 0.95rem);
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 1.25rem;
            font-style: italic;
        }

        .rating-options {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .rating-option {
            flex: 1;
            min-width: 120px;
        }

        .rating-input {
            display: none;
        }

        .rating-label {
            display: block;
            padding: 0.75rem 1rem;
            text-align: center;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: clamp(0.8rem, 1.5vw, 0.875rem);
            font-weight: 600;
        }

        .rating-input:checked + .rating-label {
            background: linear-gradient(135deg, #A00028 0%, #8b0022 100%);
            color: white;
            border-color: #A00028;
        }

        .rating-label:hover {
            border-color: #A00028;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: clamp(0.75rem, 2vw, 1rem);
            padding: clamp(1.25rem, 3vw, 1.5rem) 0;
            flex-wrap: wrap;
        }

        .btn {
            padding: clamp(0.75rem, 2vw, 0.875rem) clamp(1.5rem, 3vw, 1.75rem);
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: clamp(0.9rem, 2vw, 0.95rem);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: clamp(0.5rem, 1.5vw, 0.625rem);
            text-decoration: none;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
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

        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.4);
        }

        /* Summary Section */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: 2rem;
        }

        .summary-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: clamp(1.25rem, 2vw, 1.5rem);
            text-align: center;
        }

        .summary-label {
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .summary-value {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: #A00028;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header-content {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .student-info-grid {
                grid-template-columns: 1fr;
            }

            .core-values-grid {
                grid-template-columns: 1fr;
            }

            .rating-options {
                flex-direction: column;
            }

            .rating-option {
                min-width: auto;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            /* Mobile table styles */
            .grades-table,
            .grades-table thead,
            .grades-table tbody,
            .grades-table th,
            .grades-table td,
            .grades-table tr {
                display: block;
            }

            .grades-table {
                min-width: auto;
            }

            .grades-table thead {
                display: none;
            }

            .grades-table tbody tr {
                margin-bottom: 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 10px;
                padding: 1.25rem;
                background: white;
            }

            .grades-table tbody td {
                padding: 0.75rem 0;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
            }

            .grades-table tbody td:not(:last-child) {
                border-bottom: 1px solid #f1f5f9;
            }

            .grades-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #334155;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
                flex-shrink: 0;
                text-align: left;
            }

            .grades-table tbody td:first-child {
                padding-top: 0;
                display: block;
                text-align: left;
                font-weight: 600;
            }

            .grades-table tbody td:first-child::before {
                display: none;
            }
        }

        .empty-state {
            text-align: center;
            padding: clamp(2.5rem, 6vw, 4rem) clamp(1.5rem, 3vw, 2rem);
            color: #64748b;
        }

        .empty-state-icon {
            width: clamp(60px, 10vw, 80px);
            height: clamp(60px, 10vw, 80px);
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            color: #94a3b8;
        }

        .empty-state h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            color: #334155;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .empty-state p {
            font-size: clamp(0.875rem, 2vw, 1rem);
            color: #64748b;
            line-height: 1.5;
        }

        .btn-assign {
            background: #A00028;
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: background 0.2s ease;
            font-size: 0.95rem;
        }

        .btn-assign:hover {
            background: #8B0022;
        }

        .btn-assign:disabled {
            background: #CBD5E0;
            cursor: not-allowed;
        }
    </style>

    <div class="report-card-wrapper">
        <div class="report-card-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <div class="page-title-section">
                        <h1>Student Report Card</h1>
                        <p class="page-subtitle">Comprehensive academic performance and behavioral assessment</p>
                    </div>
                    <a href="{{ route('teacher.t-advisory') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Advisory
                    </a>
                </div>
            </div>

            @if($student)
                <!-- Student Information -->
                <div class="card">
                    <div class="card-header">
                        <h3>
                            <span class="card-header-icon">
                                <i class="fas fa-user-graduate"></i>
                            </span>
                            Student Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="student-info-grid">
                            <div class="info-item">
                                <span class="info-label">Full Name</span>
                                <span class="info-value">{{ $student->name }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">LRN Number</span>
                                <span class="info-value" style="font-family: monospace;">{{ $student->lrn_number }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Grade Level</span>
                                <span class="info-value">{{ $student->gradeLevel->name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Section</span>
                                <span class="info-value">{{ $student->section->name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">School Year</span>
                                <span class="info-value">{{ date('Y') }}-{{ date('Y') + 1 }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Adviser</span>
                                <span class="info-value">{{ auth()->user()->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Performance Summary -->
                <div class="card">
    <div class="card-header">
        <h3>
            <span class="card-header-icon">
                <i class="fas fa-chart-line"></i>
            </span>
            Academic Performance Summary
        </h3>
    </div>
    <div class="card-body">
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Total Subjects</div>
                <div class="summary-value">{{ $subjects->count() }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Average Grade</div>
                <div class="summary-value">
                    @if($averageGrade)
                        {{ number_format($averageGrade, 2) }}
                    @else
                        N/A
                    @endif
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Status</div>
                <div class="summary-value" style="font-size: 1.25rem;">
                    @if($averageGrade && $averageGrade >= 75)
                        <span style="color: #059669;">PASSED</span>
                    @elseif($averageGrade)
                        <span style="color: #dc2626;">FAILED</span>
                    @else
                        N/A
                    @endif
                </div>
            </div>
        </div>

        @php
            // Separate subjects by semester
            $firstSemesterSubjects = $subjects->where('semester', 'first');
            $secondSemesterSubjects = $subjects->where('semester', 'second');
        @endphp

        @if($subjects->count() > 0)
            <!-- FIRST SEMESTER TABLE -->
            @if($firstSemesterSubjects->count() > 0)
                <div class="semester-section" style="margin-bottom: 2.5rem;">
                    <div class="semester-header" style="background: linear-gradient(135deg, #A00028 0%, #A00028 100%); color: white; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <h4 style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-calendar-alt"></i>
                            FIRST SEMESTER SUBJECTS
                            <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem;">
                                {{ $firstSemesterSubjects->count() }} subjects
                            </span>
                        </h4>
                    </div>

                    <div class="grades-table-wrapper">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>Subjects</th>
                                    <th>First Quarter</th>
                                    <th>Second Quarter</th>
                                    <th>Final Grade</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($firstSemesterSubjects as $subject)
                                    @php
                                        $grades = $subjectGrades[$subject->id] ?? [];
                                        // Calculate final grade for 1st semester (average of Q1 and Q2)
                                        $q1 = $grades['First Quarter'] ?? null;
                                        $q2 = $grades['Second Quarter'] ?? null;
                                        $finalGrade = null;
                                        if ($q1 !== null && $q2 !== null) {
                                            $finalGrade = ($q1 + $q2) / 2;
                                        } elseif ($q1 !== null) {
                                            $finalGrade = $q1;
                                        } elseif ($q2 !== null) {
                                            $finalGrade = $q2;
                                        }
                                    @endphp
                                    <tr>
                                        <td data-label="Subject">
                                            <div class="subject-name">{{ $subject->subject_name }}</div>

                                            <div class="subject-teacher" style="margin-top:0.5rem; color:#475569; font-size:0.9rem; font-weight:600;">
                                                <span style="display:block; font-size:0.75rem; color:#64748b; text-transform:uppercase; letter-spacing:0.4px; margin-bottom:0.25rem;">
                                                    Subject Instructor:
                                                </span>
                                                <span style="display:inline-block; background: linear-gradient(135deg,#fff1f2,#fff7ed); color:#7a001f; padding:0.25rem 0.6rem; border-radius:8px; font-weight:800; box-shadow:0 4px 10px rgba(160,0,40,0.08);">
                                                    {{ optional($subject->teacher)->name ?? optional($subject->teachers->first())->name ?? 'Unassigned' }}
                                                </span>
                                            </div>

                                            <small class="semester-badge semester-first" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">
                                                1st Semester
                                            </small>
                                        </td>
                                        <td data-label="First Quarter">
                                            @if(isset($grades['First Quarter']))
                                                <span class="grade-value {{ $grades['First Quarter'] >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($grades['First Quarter'], 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Second Quarter">
                                            @if(isset($grades['Second Quarter']))
                                                <span class="grade-value {{ $grades['Second Quarter'] >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($grades['Second Quarter'], 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Final Grade">
                                            @if($finalGrade !== null)
                                                <span class="grade-value {{ $finalGrade >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($finalGrade, 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Remarks">
                                            @if($finalGrade !== null)
                                                {{ $finalGrade >= 75 ? 'PASSED' : 'FAILED' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- SECOND SEMESTER TABLE -->
            @if($secondSemesterSubjects->count() > 0)
                <div class="semester-section">
                    <div class="semester-header" style="background: linear-gradient(135deg, #9D174D 0%, #831843 100%); color: white; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <h4 style="margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-calendar-alt"></i>
                            SECOND SEMESTER SUBJECTS
                            <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem;">
                                {{ $secondSemesterSubjects->count() }} subjects
                            </span>
                        </h4>
                    </div>

                    <div class="grades-table-wrapper">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>Subjects</th>
                                    <th>Third Quarter</th>
                                    <th>Fourth Quarter</th>
                                    <th>Final Grade</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($secondSemesterSubjects as $subject)
                                    @php
                                        $grades = $subjectGrades[$subject->id] ?? [];
                                        // Calculate final grade for 2nd semester (average of Q3 and Q4)
                                        $q3 = $grades['Third Quarter'] ?? null;
                                        $q4 = $grades['Fourth Quarter'] ?? null;
                                        $finalGrade = null;
                                        if ($q3 !== null && $q4 !== null) {
                                            $finalGrade = ($q3 + $q4) / 2;
                                        } elseif ($q3 !== null) {
                                            $finalGrade = $q3;
                                        } elseif ($q4 !== null) {
                                            $finalGrade = $q4;
                                        }
                                    @endphp
                                    <tr>
                                        <td data-label="Subject">
                                            <div class="subject-name">{{ $subject->subject_name }}</div>
                                            <div class="subject-code">{{ $subject->subject_code }}</div>
                                            <small class="semester-badge semester-second" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">
                                                2nd Semester
                                            </small>
                                        </td>
                                        <td data-label="Third Quarter">
                                            @if(isset($grades['Third Quarter']))
                                                <span class="grade-value {{ $grades['Third Quarter'] >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($grades['Third Quarter'], 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Fourth Quarter">
                                            @if(isset($grades['Fourth Quarter']))
                                                <span class="grade-value {{ $grades['Fourth Quarter'] >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($grades['Fourth Quarter'], 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Final Grade">
                                            @if($finalGrade !== null)
                                                <span class="grade-value {{ $finalGrade >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                    {{ number_format($finalGrade, 2) }}
                                                </span>
                                            @else
                                                <span class="grade-value grade-pending">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Remarks">
                                            @if($finalGrade !== null)
                                                {{ $finalGrade >= 75 ? 'PASSED' : 'FAILED' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- SEMESTER SUMMARY STATS -->
            <div class="semester-summary-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                <div style="text-align: center;">
                    <div style="font-size: 2rem; font-weight: bold; color: #991b1b;">{{ $firstSemesterSubjects->count() }}</div>
                    <div style="font-size: 0.875rem; color: #64748b;">1st Semester Subjects</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2rem; font-weight: bold; color: #9D174D;">{{ $secondSemesterSubjects->count() }}</div>
                    <div style="font-size: 0.875rem; color: #64748b;">2nd Semester Subjects</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2rem; font-weight: bold; color: #059669;">
                        @php
                            $gradedSubjects = $subjects->filter(function($subject) use ($subjectGrades) {
                                $grades = $subjectGrades[$subject->id] ?? [];
                                return !empty(array_filter($grades));
                            })->count();
                        @endphp
                        {{ $gradedSubjects }}
                    </div>
                    <div style="font-size: 0.875rem; color: #64748b;">Graded Subjects</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2rem; font-weight: bold; color: #A00028;">
                        {{ $subjects->count() - $gradedSubjects }}
                    </div>
                    <div style="font-size: 0.875rem; color: #64748b;">Pending Grades</div>
                </div>
            </div>

        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>No Subjects Enrolled</h3>
                <p>This student is not currently enrolled in any subjects.</p>
            </div>
        @endif
    </div>
</div>

                <!-- Core Values Assessment -->
                <div class="card">
                    <div class="card-header">
                        <h3>
                            <span class="card-header-icon">
                                <i class="fas fa-star"></i>
                            </span>
                            Core Values Assessment
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('teacher.core-values.store') }}" method="POST" id="coreValuesForm">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">

                            <div class="core-values-grid">
                                @foreach($coreValues as $coreValue)
                                    <div class="core-value-card">
                                        <div class="core-value-header">
                                            <div class="core-value-icon">
                                                <i class="fas fa-heart"></i>
                                            </div>
                                            <h4 class="core-value-title">{{ $coreValue->core_value }}</h4>
                                        </div>

                                        <p class="behavior-statement">{{ $coreValue->behavior_statement }}</p>

                                        <div class="rating-options">
                                            @foreach(['AD' => 'Always Observed', 'SO' => 'Sometimes Observed', 'RO' => 'Rarely Observed', 'NO' => 'Not Observed'] as $value => $label)
                                                <div class="rating-option">
                                                    <input type="radio"
                                                           id="core_value_{{ $coreValue->id }}_{{ $value }}"
                                                           name="core_values[{{ $coreValue->id }}]"
                                                           value="{{ $value }}"
                                                           class="rating-input"
                                                           {{ isset($studentCoreValues[$coreValue->id]) && $studentCoreValues[$coreValue->id] == $value ? 'checked' : '' }}>
                                                    <label for="core_value_{{ $coreValue->id }}_{{ $value }}" class="rating-label">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Adviser's Comments -->
                            <div class="form-section" style="margin-top: 2rem;">
                                <h4 style="margin-bottom: 1rem; color: #1e293b;">
                                    <i class="fas fa-comment me-2"></i>Adviser's Comments
                                </h4>
                                <textarea name="adviser_comments"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Enter your comments and recommendations for this student..."
                                          style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; resize: vertical;">{{ $studentReport->adviser_comments ?? '' }}</textarea>
                            </div>

                            <div class="action-buttons">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Save Core Values Assessment
                                </button>
                                <a href="{{ route('teacher.t-advisory') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-user-slash"></i>
                            </div>
                            <h3>Student Not Found</h3>
                            <p>The requested student record could not be found.</p>
                            <a href="{{ route('teacher.t-advisory') }}" class="btn-assign" style="text-decoration:none; display:inline-block;">
                                <i class="fas fa-arrow-left me-2"></i>Back to Advisory
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add visual feedback for grade values
            document.querySelectorAll('.grade-value').forEach(grade => {
                const value = parseFloat(grade.textContent);
                if (!isNaN(value)) {
                    if (value >= 90) {
                        grade.style.background = 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)';
                        grade.style.color = '#065f46';
                    } else if (value >= 85) {
                        grade.style.background = 'linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%)';
                        grade.style.color = '#1e40af';
                    } else if (value >= 80) {
                        grade.style.background = 'linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)';
                        grade.style.color = '#92400e';
                    } else if (value >= 75) {
                        grade.style.background = 'linear-gradient(135deg, #fed7aa 0%, #fdba74 100%)';
                        grade.style.color = '#9a3412';
                    }
                }
            });

            // Form submission handling
            document.getElementById('coreValuesForm').addEventListener('submit', function(e) {
                e.preventDefault();

                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                submitBtn.disabled = true;

                // Submit form
                this.submit();
            });

            // Auto-save functionality
            let autoSaveTimeout;
            document.querySelectorAll('.rating-input').forEach(input => {
                input.addEventListener('change', function() {
                    clearTimeout(autoSaveTimeout);
                    autoSaveTimeout = setTimeout(() => {
                        // Optional: Implement auto-save here
                        console.log('Rating changed:', this.name, this.value);
                    }, 1000);
                });
            });
        });
    </script>
</x-app-layout>
