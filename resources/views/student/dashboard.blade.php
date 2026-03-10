<x-app-layout>
    <x-slot name="header">
        PROJECT E-CARD
    </x-slot>

    <style>
        :root {
            --brand-1: #A00028;
            --brand-2: #8B0022;
            --muted: #64748b;
            --card-border: #E2E8F0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Page wrapper (uses clamp for better responsive spacing) */
        .dashboard-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            padding: clamp(1.25rem, 4vw, 2.5rem) 0;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 clamp(1rem, 4vw, 1.5rem);
        }

        /* Student Information Banner */
        .student-info-banner {
            background: linear-gradient(135deg, var(--brand-1) 0%, #7a001f 100%);
            border-radius: 16px;
            padding: clamp(1rem, 3vw, 2rem);
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 32px rgba(160, 0, 40, 0.3);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .student-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: clamp(0.75rem, 2vw, 1.5rem);
        }

        .student-info-item { display:flex; flex-direction:column; gap:0.35rem; }
        .student-info-label {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.9);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .student-info-value {
            font-size: 1.05rem;
            color: white;
            font-weight: 700;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: clamp(0.75rem, 2vw, 1rem);
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: clamp(0.9rem, 2.5vw, 1.75rem);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.12); }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.35rem;
            color:white;
            flex-shrink:0;
            position:relative;
        }
        .stat-icon::after { content:''; position:absolute; inset:0; border-radius:12px; background:inherit; opacity:0.16; filter:blur(10px); z-index:-1; }

        .stat-icon.total { background: linear-gradient(135deg,#3b82f6 0%,#2563eb 100%); }
        .stat-icon.average { background: linear-gradient(135deg,#8b5cf6 0%,#7c3aed 100%); }
        .stat-icon.passing { background: linear-gradient(135deg,#059669 0%,#047857 100%); }
        .stat-icon.failing { background: linear-gradient(135deg,#dc2626 0%,#b91c1c 100%); }

        .stat-content h4 {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.35rem;
        }
        .stat-value { font-size: 1.6rem; font-weight:700; color:#1e293b; line-height:1; }

        /* Section header */
        .section-header {
            background: linear-gradient(135deg, var(--brand-1) 0%, #7a001f 100%);
            border-radius: 12px;
            padding: clamp(0.9rem, 2.5vw, 1.5rem) clamp(1rem,3.5vw,2rem);
            margin-bottom: 1rem;
            box-shadow: 0 4px 16px rgba(160,0,40,0.18);
            position: relative;
            overflow:hidden;
        }
        .section-header h2 { color:white; font-size: clamp(1.1rem, 3vw, 1.5rem); font-weight:700; display:flex; gap:0.6rem; align-items:center; }

        /* Subject list card and responsive table-to-cards */
        .subject-list-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 28px rgba(0,0,0,0.08);
            border: 1px solid var(--card-border);
            margin-bottom: 2rem;
            transition: all 0.25s ease;
        }
        .subject-list-card .card-top {
            display:flex;
            align-items:center;
            gap:1rem;
            padding: clamp(0.9rem,2.5vw,1.25rem) clamp(1rem,3.5vw,1.5rem);
            background: linear-gradient(135deg, var(--brand-1) 0%, #7a001f 100%);
            color:white;
            position:relative;
            overflow:hidden;
        }
        .school-mini { width:48px;height:48px;border-radius:8px;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;font-weight:700; }
        .card-title { font-size:1.15rem;font-weight:700; }

        .table-responsive { width:100%; overflow-x:auto; padding:0.5rem; }

        /* Desktop table */
        .subject-table { width:100%; border-collapse:collapse; min-width:720px; }
        .subject-table thead th {
            text-align:left; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.6px; color:var(--muted);
            padding:0.9rem 1.1rem; background:#fbfdff; border-bottom:1px solid #eef2f7; font-weight:600; white-space:nowrap;
        }
        .subject-table tbody tr { transition:all .15s ease; border-bottom:1px solid #f1f5f9; }
        .subject-table tbody tr:hover { background: rgba(160,0,40,0.03); transform: translateY(-1px); }
        .subject-table tbody td {
            padding:0.9rem 1.1rem; vertical-align:middle; color:#1e293b; font-weight:600; font-size:0.95rem;
        }
        .subject-code-cell { font-family:monospace; color:#7c1d2b; font-weight:700; }
        .teacher-cell { color:#475569; font-weight:500; font-size:0.92rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px; }
        .grade-cell { min-width:140px; }
        .actions-cell { width:160px; text-align:right; }

        .grade-badge {
            display:inline-flex; align-items:center; gap:0.35rem; padding:0.45rem 0.75rem; border-radius:8px; font-size:0.875rem; font-weight:600;
        }
        .grade-badge.passing { background:#d1fae5; color:#059669; border:1px solid #a7f3d0; }
        .grade-badge.failing { background:#fee2e2; color:#dc2626; border:1px solid #fecaca; }

        .btn-subject {
            padding:0.55rem 1rem; border-radius:8px; border:none; font-weight:600; font-size:0.875rem; cursor:pointer; transition:all .18s ease;
            text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem; min-width:140px; justify-content:center;
        }
        .btn-primary { background: linear-gradient(135deg,var(--brand-1) 0%, var(--brand-2) 100%); color:white; }

        /* Responsive table -> stacked cards for small screens */
        @media (max-width: 900px) {
            .subject-table { min-width: 0; }
            .subject-table thead { display: none; }
            .subject-table, .subject-table tbody, .subject-table tr, .subject-table td { display: block; width: 100%; }
            .subject-table tr { margin-bottom: 0.9rem; background: #fff; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.04); padding: 0.75rem; border: 1px solid #f1f5f9; }
            .subject-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.6rem 0.75rem;
                border: none;
                font-weight:600;
                font-size:0.95rem;
            }
            .subject-table td[data-label]::before {
                content: attr(data-label);
                display:block;
                font-size:0.78rem;
                color:var(--muted);
                font-weight:600;
                text-transform:uppercase;
                margin-bottom:0.35rem;
            }
            .subject-table .teacher-cell,
            .subject-table .subject-name-cell { max-width: 60%; white-space: normal; overflow: visible; text-overflow: clip; }
            .subject-table .actions-cell { text-align: right; width: auto; }
            .subject-table td .grade-badge { margin-left: 0; }
        }

        /* Smaller devices tweaks */
        @media (max-width: 480px) {
            .student-info-grid { grid-template-columns: 1fr; gap:0.75rem; }
            .stat-value { font-size:1.25rem; }
            .stat-icon { width:48px;height:48px;font-size:1.2rem; }
            .btn-subject { min-width:120px; padding:0.45rem 0.8rem; font-size:0.85rem; }
            .card-top { padding: 0.75rem 1rem; }
        }

    </style>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">
            <!-- Student Information Banner -->
            <div class="student-info-banner">
                <div class="student-info-grid">
                    <div class="student-info-item">
                        <span class="student-info-label">Student Name</span>
                        <span class="student-info-value">{{ $student->name }}</span>
                    </div>
                    <div class="student-info-item">
                        <span class="student-info-label">LRN Number</span>
                        <span class="student-info-value" style="font-family: monospace;">{{ $student->lrn_number }}</span>
                    </div>
                    <div class="student-info-item">
                        <span class="student-info-label">Grade Level</span>
                        <span class="student-info-value">{{ $student->gradeLevel->name ?? 'Not Assigned' }}</span>
                    </div>
                    <div class="student-info-item">
                        <span class="student-info-label">Section</span>
                        <span class="student-info-value">{{ $student->section->name ?? 'Not Assigned' }}</span>
                    </div>
                    <div class="student-info-item">
                        <span class="student-info-label">School Year</span>
                        <span class="student-info-value">{{ $student->school_year ?? 'Not Assigned' }}</span>
                    </div>
                </div>
            </div>

            <!-- Grade Statistics Section -->
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-icon total">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-content">
                        <h4>Total Grades</h4>
                        <div class="stat-value">{{ $totalGrades }}</div>
                    </div>
                </div>

                <div class="stat-card average">
                    <div class="stat-icon average">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h4>Average Grade</h4>
                        <div class="stat-value">
                            @if($totalGrades > 0)
                                {{ number_format($averageGrade, 2) }}
                            @else
                                --
                            @endif
                        </div>
                    </div>
                </div>

                <div class="stat-card passing">
                    <div class="stat-icon passing">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h4>Passing Grades</h4>
                        <div class="stat-value">{{ $passingGrades }}</div>
                    </div>
                </div>

                <div class="stat-card failing">
                    <div class="stat-icon failing">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h4>Needs Improvement</h4>
                        <div class="stat-value">{{ $failingGrades }}</div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Subjects Section -->
            <div class="section-header">
                <h2>
                    <i class="fas fa-book-open"></i>
                    My Enrolled Subjects
                </h2>
            </div>

            @if($enrolledSubjects->count() > 0)
                <div class="subject-list-card">
                    <div class="card-top">
                        <div class="school-mini">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="card-title">All Subjects Overview</div>
                    </div>

                    <div class="table-responsive">
                        <table class="subject-table" aria-label="Enrolled subjects table">
                            <thead>
                                <tr>
                                    <th>Subject Type</th>
                                    <th>Subject Name</th>
                                    <th>Teacher</th>
                                    <th class="grade-cell">Latest Grade</th>
                                    <th class="actions-cell">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrolledSubjects as $subject)
                                    <tr>
                                        <td class="subject-code-cell" data-label="Subject Type">{{ $subject->subject_type }}</td>
                                        <td class="subject-name-cell" data-label="Subject Name">{{ $subject->subject_name }}</td>
                                        <td class="teacher-cell" data-label="Teacher">
                                            {{ $subject->teachers->pluck('name')->join(', ') ?: 'Not Assigned' }}
                                        </td>
                                        <td class="grade-cell" data-label="Latest Grade">
                                            @if($subject->latestGrade)
                                                <div style="display:flex;flex-direction:column;align-items:flex-end;">
                                                    <span class="grade-badge {{ $subject->latestGrade->grade >= 75 ? 'passing' : 'failing' }}">
                                                        <i class="fas {{ $subject->latestGrade->grade >= 75 ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                                                        {{ number_format($subject->latestGrade->grade, 2) }}
                                                    </span>
                                                    <span style="color: #64748b; font-size: 0.75rem; margin-top: 0.35rem;">
                                                        {{ $subject->latestGrade->period }}
                                                    </span>
                                                </div>
                                            @else
                                                <span style="color: #94a3b8; font-style: italic;">No grades recorded</span>
                                            @endif
                                        </td>
                                        <td class="actions-cell" data-label="Actions">
                                            <a href="{{ route('student.s-grades', ['subject_id' => $subject->id]) }}" class="btn-subject btn-primary">
                                                <i class="fas fa-chart-bar"></i>
                                                <span>View Grades</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="empty-state" style="background:white;border-radius:12px;padding:2.5rem;border:1px solid var(--card-border);box-shadow:0 6px 20px rgba(0,0,0,0.06);">
                    <div style="width:80px;height:80px;margin:0 auto 1rem;background:linear-gradient(135deg,#f1f5f9 0%,#e2e8f0 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.25rem;color:#94a3b8;">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3 style="text-align:center;color:#334155;margin-bottom:0.5rem;">No Enrolled Subjects</h3>
                    <p style="text-align:center;color:var(--muted);">You are not currently enrolled in any subjects.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Small click animation on table rows and subject cards (if any)
            document.querySelectorAll('.subject-table tbody tr, .subject-card').forEach(el => {
                el.addEventListener('click', function(e) {
                    // avoid triggering when clicking buttons/links inside the row
                    if (e.target.closest('a, button')) return;
                    this.style.transform = 'translateY(-2px)';
                    setTimeout(() => this.style.transform = '', 150);
                });
            });
        });
    </script>
</x-app-layout>
