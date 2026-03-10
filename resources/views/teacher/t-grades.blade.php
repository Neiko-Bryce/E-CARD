<x-app-layout>
    <x-slot name="header">
        Grade Management System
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
            padding: clamp(1rem, 3vw, 2.5rem) 0;
        }

        .grades-container {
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

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-select, .form-input {
            padding: clamp(0.75rem, 2vw, 0.875rem) clamp(0.875rem, 2vw, 1rem);
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: clamp(0.9rem, 2vw, 0.95rem);
            color: #334155;
            background: white;
            transition: all 0.2s ease;
            width: 100%;
        }

        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .form-select:hover, .form-input:hover {
            border-color: #cbd5e1;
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

        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.4);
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

        .subject-info-banner {
            background: linear-gradient(135deg, #A00028 0%, #7a001f 100%);
            color: white;
            border-radius: clamp(10px, 2vw, 12px);
            padding: clamp(1.5rem, 3vw, 2rem);
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
            box-shadow: 0 6px 24px rgba(160, 0, 40, 0.2);
            position: relative;
            overflow: hidden;
        }

        .subject-info-banner::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: min(200px, 40vw);
            height: min(200px, 40vw);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .subject-info-content {
            position: relative;
            z-index: 1;
        }

        .subject-info-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 700;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .subject-info-meta {
            display: flex;
            gap: clamp(1rem, 3vw, 2rem);
            font-size: clamp(0.875rem, 2vw, 0.95rem);
            opacity: 0.95;
            flex-wrap: wrap;
        }

        .subject-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .grades-table-wrapper {
            overflow-x: auto;
            border-radius: clamp(10px, 2vw, 12px);
            border: 2px solid #e2e8f0;
            -webkit-overflow-scrolling: touch;
            position: relative;
        }

        .grades-table-wrapper.has-scroll::after {
            content: '← Swipe to see more →';
            position: sticky;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(160, 0, 40, 0.1), transparent);
            padding: 0.75rem;
            text-align: center;
            font-size: 0.85rem;
            color: #A00028;
            font-weight: 600;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .grades-table-wrapper.has-scroll.scrolled::after {
            opacity: 0;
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

        .grades-table tbody tr {
            transition: all 0.2s ease;
        }

        .grades-table tbody tr:hover {
            background: #fafbfc;
            box-shadow: inset 4px 0 0 #A00028;
        }

        .student-name {
            font-weight: 600;
            color: #1e293b;
            font-size: clamp(0.875rem, 2vw, 0.95rem);
        }

        .grade-input {
            width: min(100px, 20vw);
            padding: clamp(0.5rem, 1.5vw, 0.625rem);
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            text-align: center;
            font-weight: 600;
            color: #334155;
            transition: all 0.2s ease;
            font-size: clamp(0.875rem, 2vw, 0.95rem);
        }

        .grade-input:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .grade-badge {
            display: inline-block;
            padding: clamp(0.375rem, 1.5vw, 0.5rem) clamp(0.75rem, 2vw, 1rem);
            border-radius: 6px;
            font-weight: 700;
            font-size: clamp(0.75rem, 1.5vw, 0.875rem);
            text-align: center;
            min-width: min(100px, 20vw);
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

        .remarks-input {
            width: 100%;
            padding: clamp(0.5rem, 1.5vw, 0.625rem);
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: clamp(0.75rem, 1.5vw, 0.875rem);
            color: #475569;
            min-width: 120px;
        }

        .action-bar {
            display: flex;
            gap: clamp(0.75rem, 2vw, 1rem);
            padding: clamp(1.25rem, 3vw, 1.5rem) 0;
            flex-wrap: wrap;
        }

        .alert {
            padding: clamp(1rem, 2vw, 1.25rem) clamp(1.25rem, 2vw, 1.5rem);
            border-radius: clamp(8px, 2vw, 10px);
            margin-bottom: clamp(1rem, 2vw, 1.5rem);
            display: flex;
            align-items: center;
            gap: clamp(0.75rem, 2vw, 1rem);
            font-weight: 500;
            font-size: clamp(0.875rem, 2vw, 1rem);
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

        /* Mobile-specific table styles */
        @media (max-width: 768px) {
            .page-header-content {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .subject-info-meta {
                flex-direction: column;
                gap: 0.75rem;
            }

            .action-bar {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            /* Transform table to card layout on mobile */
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
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
                position: relative;
            }

            .grades-table tbody tr:hover {
                background: white;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .grades-table tbody td {
                padding: 0.75rem 0;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                gap: 1rem;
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
                color: #94a3b8;
                font-size: 0.875rem;
                margin-bottom: 0.5rem;
            }

            .grades-table tbody td:first-child::before {
                display: none;
            }

            .grades-table tbody td:last-child {
                padding-bottom: 0;
            }

            .student-name {
                font-size: 1rem;
                margin-bottom: 0.25rem;
            }

            .grade-input {
                width: 100%;
                max-width: 120px;
                margin-left: auto;
            }

            .remarks-input {
                min-width: auto;
            }

            .grade-badge {
                min-width: auto;
                width: fit-content;
            }

            .table-wrapper {
                margin: 0;
                padding: 1rem;
                border: none;
            }

            .table-wrapper.has-scroll::after {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .grades-table tbody td {
                flex-direction: column;
                align-items: stretch;
                gap: 0.5rem;
                text-align: left;
            }

            .grades-table tbody td::before {
                font-size: 0.7rem;
            }

            .grade-input {
                max-width: none;
                margin-left: 0;
            }

            .card-body {
                padding: 1.25rem;
            }

            .card-header {
                padding: 1.25rem 1.5rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .grades-table {
                font-size: 0.9rem;
            }

            .grades-table th,
            .grades-table td {
                padding: 1rem 0.875rem;
            }

            .table-wrapper.has-scroll::after {
                display: block;
            }
        }

        @media (min-width: 769px) {
            .table-wrapper.has-scroll::after {
                display: none;
            }
        }

        .semester-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .semester-first {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .semester-second {
            background: #FCE7F3;
            color: #9D174D;
        }

        .subject-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
        }

        .subject-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .student-count {
            background: #F1F5F9;
            color: #475569;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Your existing CSS below... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .grades-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            padding: clamp(1rem, 3vw, 2.5rem) 0;
        }
    </style>

    <div class="grades-wrapper">
        <div class="grades-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-content">
                    <div class="page-title-section">
                        <h1>Grade Management System</h1>
                        <p class="page-subtitle">Manage and track student grades across all semesters and grading periods</p>
                    </div>
                    <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle" style="font-size: clamp(1.25rem, 3vw, 1.5rem);"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle" style="font-size: clamp(1.25rem, 3vw, 1.5rem);"></i>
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
                        Filter Options
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher.t-grades') }}">
                        <!-- Semester Filter -->
                        <div style="margin-bottom: 1.5rem;">

                            <input type="hidden" name="semester" id="semesterInput" value="{{ $currentSemester }}">
                        </div>

                        <div class="filter-grid">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-book"></i> Subject
                                </label>
                                <select name="subject_id" class="form-select" required onchange="this.form.submit()">
                                    <option value="">Select a subject...</option>
                                    @foreach($allSubjects as $subject)
                                        @php
                                            $semesterClass = $subject->semester === 'first' ? 'semester-first' : 'semester-second';
                                            $semesterText = $subject->semester === 'first' ? '1st Sem' : '2nd Sem';
                                            // Count students for this subject using the subject's own semester
                                            $studentCount = $subject->students()->where('semester', $subject->semester)->count();
                                        @endphp
                                        <option value="{{ $subject->id }}"
                                            {{ $selectedSubjectId == $subject->id ? 'selected' : '' }}
                                            data-semester="{{ $subject->semester }}"
                                            data-student-count="{{ $studentCount }}">
                                            {{ $subject->subject_code }} - {{ $subject->subject_name }} ({{ $semesterText }}) — {{ $studentCount }} students
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
    <label class="form-label">
        <i class="fas fa-calendar-alt"></i> Grading Period
        @if($selectedSubject)
            <span class="badge
                @if(($selectedSubject->semester === 'first' && in_array($selectedPeriod, ['Third Quarter', 'Fourth Quarter'])) ||
                    ($selectedSubject->semester === 'second' && in_array($selectedPeriod, ['First Quarter', 'Second Quarter']))
                ) bg-danger
                @else bg-success
                @endif"
                style="font-size: 0.7rem; margin-left: 0.5rem;">
                @if($selectedSubject->semester === 'first')
                    1st Sem
                @else
                    2nd Sem
                @endif
            </span>
        @endif
    </label>
    <select name="period" class="form-select" required onchange="this.form.submit()">
        @foreach($gradingPeriods as $period)
            @php
                $disabled = false;
                $title = '';
                if ($selectedSubject) {
                    if ($selectedSubject->semester === 'first' && in_array($period, ['Third Quarter', 'Fourth Quarter'])) {
                        $disabled = true;
                        $title = 'Not available for 1st semester subjects';
                    } elseif ($selectedSubject->semester === 'second' && in_array($period, ['First Quarter', 'Second Quarter'])) {
                        $disabled = true;
                        $title = 'Not available for 2nd semester subjects';
                    }
                }
            @endphp
            <option value="{{ $period }}"
                {{ $selectedPeriod == $period ? 'selected' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                title="{{ $title }}">
                {{ $period }}
                @if($disabled)
                    ❌
                @endif
            </option>
        @endforeach
    </select>
    @if($selectedSubject)
        <small class="form-text text-muted">
            <i class="fas fa-info-circle"></i>
            @if($selectedSubject->semester === 'first')
                1st Semester: Only 1st & 2nd Quarter available
            @else
                2nd Semester: Only 3rd & 4th Quarter available
            @endif
        </small>
    @endif
</div>

                            <div class="form-group" style="justify-content: flex-end;">
                                <label class="form-label" style="opacity: 0;">Action</label>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-sync-alt"></i> Refresh Data
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($selectedSubject)
                <!-- Subject Info Banner -->
                <div class="subject-info-banner">
                    <div class="subject-info-content">
                        <h2 class="subject-info-title">
                            {{ $selectedSubject->subject_code }} - {{ $selectedSubject->subject_name }}
                            <span class="semester-badge {{ $selectedSubject->semester === 'first' ? 'semester-first' : 'semester-second' }}" style="font-size: 0.8rem;">
                                {{ $selectedSubject->semester === 'first' ? '1st Semester' : '2nd Semester' }}
                            </span>
                        </h2>
                        <div class="subject-info-meta">
                            <div class="subject-info-item">
                                <i class="fas fa-calendar-check"></i>
                                <span>{{ $selectedPeriod }}</span>
                            </div>
                            <div class="subject-info-item">
                                <i class="fas fa-users"></i>
                                <span>{{ $students->count() }} Students Enrolled</span>
                            </div>
                            <div class="subject-info-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span>{{ $selectedSubject->gradeLevel->name ?? 'All Grades' }}</span>
                            </div>
                            <div class="subject-info-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ ucfirst($currentSemester) }} Semester View</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grades Table -->
                @if($students->count() > 0)
                    <div class="card">
        <div class="card-header">
            <h3>
                <span class="card-header-icon">
                    <i class="fas fa-chart-line"></i>
                </span>
                Student Grades - {{ $selectedSubject->semester === 'first' ? '1st' : '2nd' }} Semester
                <small style="font-size: 0.875rem; color: #64748b; margin-left: 1rem;">
                    ({{ $students->count() }} students)
                </small>
            </h3>
        </div>
                        <div class="card-body" style="padding: 0;">
                            <form action="{{ route('teacher.grades.store') }}" method="POST" id="gradesForm">
                                @csrf
                                <input type="hidden" name="subject_id" value="{{ $selectedSubject->id }}">
                                <input type="hidden" name="period" value="{{ $selectedPeriod }}">
                                <input type="hidden" name="semester" value="{{ $currentSemester }}">

                                <div class="grades-table-wrapper" id="gradesTableWrapper">
                                    <table class="grades-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student Name</th>
                                                <th>LRN</th>
                                                <th>Grade Level</th>
                                                <th>Section</th>
                                                <th>Grade Input</th>
                                                <th>Current Status</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($students as $index => $student)
                                                @php
                                                    $existingGrade = $student->grades->first();
                                                    // Calculate letter grade
                                                    $letterGrade = 'N/A';
                                                    $gradeValue = $existingGrade->grade ?? null;
                                                    if ($gradeValue !== null) {
                                                        if ($gradeValue >= 90) $letterGrade = 'Outstanding';
                                                        elseif ($gradeValue >= 85) $letterGrade = 'Very Satisfactory';
                                                        elseif ($gradeValue >= 80) $letterGrade = 'Satisfactory';
                                                        elseif ($gradeValue >= 75) $letterGrade = 'Fairly Satisfactory';
                                                        else $letterGrade = 'Did Not Meet Expectations';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td data-label="#">{{ $index + 1 }}</td>
                                                    <td data-label="Student Name" class="student-name">{{ $student->name }}</td>
                                                    <td data-label="LRN" style="font-family: monospace;">{{ $student->lrn_number ?? 'N/A' }}</td>
                                                    <td data-label="Grade Level">{{ $student->gradeLevel->name ?? 'N/A' }}</td>
                                                    <td data-label="Section">{{ $student->section->name ?? 'N/A' }}</td>
                                                    <td data-label="Grade Input">
                                                        <input type="number"
                                                               name="grades[{{ $student->id }}][grade]"
                                                               class="grade-input"
                                                               value="{{ $gradeValue !== null ? number_format($gradeValue, 2) : '' }}"
                                                               min="0" max="100" step="0.01"
                                                               placeholder="0-100"
                                                               oninput="updateGradeStatus(this)">
                                                        <input type="hidden"
                                                               name="grades[{{ $student->id }}][student_id]"
                                                               value="{{ $student->id }}">
                                                    </td>
                                                    <td data-label="Current Status">
                                                        @if($gradeValue !== null)
                                                            <span class="grade-badge {{ $gradeValue >= 75 ? 'grade-passing' : 'grade-failing' }}">
                                                                {{ number_format($gradeValue, 2) }} - {{ $letterGrade }}
                                                            </span>
                                                        @else
                                                            <span class="grade-badge grade-pending">
                                                                Not Graded
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td data-label="Remarks">
                                                        <input type="text"
                                                               name="grades[{{ $student->id }}][remarks]"
                                                               class="remarks-input"
                                                               value="{{ $existingGrade->remarks ?? '' }}"
                                                               placeholder="Add remarks...">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="action-bar" style="padding: clamp(1.5rem, 3vw, 2rem);">
                                    <button type="submit" class="btn btn-success" id="submitBtn">
                                        <i class="fas fa-save"></i> Save Grades
                                    </button>

                                    <button type="button" onclick="fillPassingGrades()" class="btn btn-primary">
                                        <i class="fas fa-check"></i> Fill Passing (75)
                                    </button>
                                    <!-- Generate Report Button with different color -->
                                    <a href="{{ route('teacher.grades.report', ['subject_id' => $selectedSubject->id, 'period' => $selectedPeriod]) }}"
                                        class="btn btn-primary"
                                        target="_blank" rel="noopener noreferrer"
                                        title="Generate PDF report for selected subject and period"
                                        style="min-width: 180px; justify-content: center;">
                                         <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                         <span style="margin-left: 0.5rem;">Print Grades Report</span>
                                    </a>
                                    <div style="flex: 1;"></div>
                                    <span style="font-size: 0.875rem; color: #64748b;">
                                        <i class="fas fa-info-circle"></i>
                                        {{ $selectedSubject->semester === 'first' ? '1st' : '2nd' }} Semester • {{ $selectedPeriod }}
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>No Students Enrolled</h3>
                <p>
                    There are no students currently enrolled in
                    <strong>{{ $selectedSubject->subject_name }}</strong>
                    for the <strong>{{ $selectedSubject->semester === 'first' ? '1st' : '2nd' }} Semester</strong>.
                </p>
                @if($selectedSubject->semester !== $currentSemester)
                    <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #dc2626;">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> You're currently viewing the
                        <strong>{{ $currentSemester === 'first' ? '1st' : '2nd' }} Semester</strong>
                        but this subject belongs to the
                        <strong>{{ $selectedSubject->semester === 'first' ? '1st' : '2nd' }} Semester</strong>.
                        Students are shown based on the subject's actual semester.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endif
            @else
                <div class="card">
                    <div class="card-body">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h3>Get Started with Grade Management</h3>
                            <p>Select a subject and grading period from the filters above to begin managing student grades.</p>
                            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                                <div style="text-align: center;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #1E40AF;">{{ $firstSemesterCount }}</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">1st Semester Subjects</div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #9D174D;">{{ $secondSemesterCount }}</div>
                                    <div style="font-size: 0.875rem; color: #64748b;">2nd Semester Subjects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function setSemester(semester) {
            document.getElementById('semesterInput').value = semester;
            document.querySelector('form').submit();
        }

        function clearAllGrades() {
            if (confirm('⚠️ Are you sure you want to clear ALL grades for this subject and period?\n\nThis will permanently delete all saved grades from the database.')) {
                // Show loading state
                const clearBtn = event.target;
                const originalText = clearBtn.innerHTML;
                clearBtn.disabled = true;
                clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Clearing...';

                // Make AJAX call to clear grades from database
                fetch('{{ route("teacher.grades.clear") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        subject_id: '{{ $selectedSubject->id ?? "" }}',
                        period: '{{ $selectedPeriod }}'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear form inputs on success
                        const inputs = document.querySelectorAll('input[type="number"]');
                        inputs.forEach(input => {
                            input.value = '';
                            updateGradeStatus(input);
                        });

                        const remarks = document.querySelectorAll('.remarks-input');
                        remarks.forEach(input => input.value = '');

                        // Update current status badges to show "Not Graded"
                        document.querySelectorAll('.grade-badge').forEach(badge => {
                            badge.className = 'grade-badge grade-pending';
                            badge.innerHTML = 'Not Graded';
                        });

                        showTemporaryMessage(`Success! ${data.deleted_count} grades cleared from database.`, 'success');

                        // Optional: Reload the page to reflect changes
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        throw new Error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showTemporaryMessage('Error clearing grades: ' + error.message, 'error');
                })
                .finally(() => {
                    // Re-enable button
                    clearBtn.disabled = false;
                    clearBtn.innerHTML = '<i class="fas fa-eraser"></i> Clear All';
                });
            }
        }

        function fillPassingGrades() {
            if (confirm('Fill all empty grade inputs with 75 (passing grade)?')) {
                const inputs = document.querySelectorAll('input[type="number"]');
                inputs.forEach(input => {
                    if (!input.value) {
                        input.value = '75.00';
                        updateGradeStatus(input);
                    }
                });
            }
        }

        function updateGradeStatus(input) {
            const value = parseFloat(input.value);
            if (!isNaN(value)) {
                if (value >= 75) {
                    input.style.borderColor = '#059669';
                    input.style.color = '#065f46';
                    input.style.backgroundColor = '#f0fdf4';
                } else if (value > 0) {
                    input.style.borderColor = '#dc2626';
                    input.style.color = '#991b1b';
                    input.style.backgroundColor = '#fef2f2';
                }
            } else {
                input.style.borderColor = '#e2e8f0';
                input.style.color = '#334155';
                input.style.backgroundColor = 'white';
            }
        }

        // Form submission handling
        document.getElementById('gradesForm')?.addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;

            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

            // Validate at least one grade is entered
            const gradeInputs = document.querySelectorAll('.grade-input');
            let hasGrades = false;
            gradeInputs.forEach(input => {
                if (input.value.trim() !== '') {
                    hasGrades = true;
                }
            });

            if (!hasGrades) {
                e.preventDefault();
                alert('Please enter at least one grade before submitting.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return false;
            }

            // Re-enable after 5 seconds if still processing (fallback)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            }, 5000);
        });

        // Initialize grade status on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.grade-input').forEach(input => {
                updateGradeStatus(input);
            });
        });


        // Add this to your existing JavaScript
function validateGradeInput(input, semester) {
    const value = parseFloat(input.value);
    const period = '{{ $selectedPeriod }}';

    // Clear validation styles first
    input.style.borderColor = '#e2e8f0';
    input.style.backgroundColor = 'white';
    input.title = '';

    if (!isNaN(value)) {
        // Validate grade range
        if (value < 0 || value > 100) {
            input.style.borderColor = '#dc2626';
            input.style.backgroundColor = '#fef2f2';
            input.title = 'Grade must be between 0 and 100';
            return false;
        }

        // Validate semester restrictions
        if (semester === 'first') {
            if (period === 'Third Quarter' || period === 'Fourth Quarter') {
                input.style.borderColor = '#dc2626';
                input.style.backgroundColor = '#fef2f2';
                input.title = '1st semester subjects cannot have 3rd or 4th quarter grades';
                input.value = ''; // Clear the invalid input
                return false;
            }
        } else if (semester === 'second') {
            if (period === 'First Quarter' || period === 'Second Quarter') {
                input.style.borderColor = '#dc2626';
                input.style.backgroundColor = '#fef2f2';
                input.title = '2nd semester subjects cannot have 1st or 2nd quarter grades';
                input.value = ''; // Clear the invalid input
                return false;
            }
        }

        // Valid grade - apply color coding
        if (value >= 75) {
            input.style.borderColor = '#059669';
            input.style.backgroundColor = '#f0fdf4';
        } else {
            input.style.borderColor = '#dc2626';
            input.style.backgroundColor = '#fef2f2';
        }
    }

    return true;
}

// Update the updateGradeStatus function to include semester validation
function updateGradeStatus(input) {
    const semester = '{{ $selectedSubject->semester ?? '' }}';
    validateGradeInput(input, semester);
}

// Enhanced clear all function that also clears current status
function clearAllGrades() {
    if (confirm('⚠️ Are you sure you want to clear all grade inputs?\n\nThis will remove all unsaved data from the form fields.')) {
        // Clear all grade inputs
        const gradeInputs = document.querySelectorAll('.grade-input');
        gradeInputs.forEach(input => {
            if (!input.disabled) {
                input.value = '';
                updateGradeStatus(input);
            }
        });

        // Clear all remarks inputs
        const remarksInputs = document.querySelectorAll('.remarks-input');
        remarksInputs.forEach(input => {
            input.value = '';
        });

        // Show success message
        showTemporaryMessage('All grades and remarks cleared successfully!', 'success');
    }
}

// Function to show temporary messages
    function showTemporaryMessage(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'error'}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease;
        `;

        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 3000);
    }

    // Disable grade inputs based on semester and period
    function setupGradeInputRestrictions() {
        const semester = '{{ $selectedSubject->semester ?? '' }}';
        const period = '{{ $selectedPeriod }}';
        const gradeInputs = document.querySelectorAll('.grade-input');

        if (semester && period) {
            gradeInputs.forEach(input => {
                if (semester === 'first' && (period === 'Third Quarter' || period === 'Fourth Quarter')) {
                    input.disabled = true;
                    input.placeholder = 'Not available for 1st sem';
                    input.title = '1st semester subjects cannot have 3rd or 4th quarter grades';
                    input.style.backgroundColor = '#f8fafc';
                    input.style.color = '#94a3b8';
                    input.style.cursor = 'not-allowed';
                } else if (semester === 'second' && (period === 'First Quarter' || period === 'Second Quarter')) {
                    input.disabled = true;
                    input.placeholder = 'Not available for 2nd sem';
                    input.title = '2nd semester subjects cannot have 1st or 2nd quarter grades';
                    input.style.backgroundColor = '#f8fafc';
                    input.style.color = '#94a3b8';
                    input.style.cursor = 'not-allowed';
                }
            });
        }
    }

    // Update form submission to validate semester restrictions
    document.getElementById('gradesForm')?.addEventListener('submit', function(e) {
        const semester = '{{ $selectedSubject->semester ?? '' }}';
        const period = '{{ $selectedPeriod }}';

        // Check semester restrictions
        if (semester && period) {
            if ((semester === 'first' && (period === 'Third Quarter' || period === 'Fourth Quarter')) ||
                (semester === 'second' && (period === 'First Quarter' || period === 'Second Quarter'))) {
                e.preventDefault();
                alert(`❌ Invalid combination!\n\n${semester === 'first' ? '1st' : '2nd'} semester subjects cannot have ${period.toLowerCase()} grades.`);
                return false;
            }
        }

        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        // Validate at least one grade is entered
        const gradeInputs = document.querySelectorAll('.grade-input');
        let hasValidGrades = false;
        gradeInputs.forEach(input => {
            if (input.value.trim() !== '' && !input.disabled) {
                hasValidGrades = true;
            }
        });

        if (!hasValidGrades) {
            e.preventDefault();
            alert('Please enter at least one grade before submitting.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            return false;
        }

        // Re-enable after 5 seconds if still processing (fallback)
        setTimeout(() => {
            if (submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }, 5000);
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        setupGradeInputRestrictions();
        document.querySelectorAll('.grade-input').forEach(input => {
            updateGradeStatus(input);
        });
    });
    </script>
</x-app-layout>
