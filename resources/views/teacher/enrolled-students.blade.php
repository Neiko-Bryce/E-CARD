<x-app-layout>
    <x-slot name="header">
        My Enrolled Students
    </x-slot>

    <style>
        .enrollment-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .enrollment-header {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
            border-bottom: 2px solid #F7FAFC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
        }

        .enrollment-title {
            font-size: clamp(1.5rem, 3vw, 1.875rem);
            font-weight: 700;
            color: #1A202C;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .enrollment-title i {
            color: #A00028;
            font-size: 1.75rem;
        }

        .enrollment-content {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #FFFFFF 0%, #F7FAFC 100%);
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 1.75rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #A00028 0%, #C0003C 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
            border-color: #A00028;
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A00028;
            font-size: 1.75rem;
            margin: 0 auto 1rem;
        }

        .stat-number {
            font-size: 2.25rem;
            font-weight: 700;
            color: #A00028;
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .stat-label {
            color: #718096;
            font-size: 0.95rem;
            font-weight: 600;
        }

        /* Filter Section */
        .filter-section {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 12px;
            padding: 1.75rem;
            margin-bottom: 2rem;
            border: 2px solid #E2E8F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .filter-header i {
            color: #A00028;
            font-size: 1.25rem;
        }

        .filter-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2D3748;
            margin: 0;
        }

        .filter-form {
            display: flex;
            gap: 1rem;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: #2D3748;
            font-size: 0.95rem;
        }

        .form-label i {
            color: #A00028;
            font-size: 0.9rem;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
            cursor: pointer;
            font-weight: 500;
            color: #2D3748;
        }

        .form-select:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1);
        }

        .form-select:hover {
            border-color: #CBD5E0;
        }

        .btn-filter {
            background: #A00028;
            color: white;
            font-weight: 600;
            padding: 0.875rem 1.75rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.2);
        }

        .btn-filter:hover {
            background: #8B0022;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        .btn-filter:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Semester Badge */
        .semester-badge {
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
        }

        /* Subjects Section */
        .subjects-section {
            margin-bottom: 2.5rem;
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #2D3748;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid #A00028;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: #A00028;
            font-size: 1.35rem;
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.25rem;
        }

        .subject-card {
            background: white;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 1.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .subject-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #A00028 0%, #C0003C 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .subject-card:hover {
            border-color: #A00028;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
        }

        .subject-card:hover::before {
            transform: scaleX(1);
        }

        .subject-card.active {
            border-color: #A00028;
            background: linear-gradient(135deg, #FFF5F5 0%, #FEE2E2 100%);
            box-shadow: 0 4px 16px rgba(160, 0, 40, 0.2);
        }

        .subject-card.active::before {
            transform: scaleX(1);
        }

        .subject-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1.25rem;
            gap: 1rem;
        }

        .subject-code {
            font-weight: 700;
            color: #A00028;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
        }

        .student-count {
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
            white-space: nowrap;
        }

        .subject-name {
            color: #2D3748;
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .grade-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            background: #EDF2F7;
            color: #4A5568;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        /* Students Section */
        .students-section {
            background: white;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .students-header {
            padding: 1.75rem 2rem;
            border-bottom: 2px solid #E2E8F0;
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
        }

        .students-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2D3748;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .students-title i {
            color: #A00028;
        }

        .students-title .text-muted {
            color: #718096;
            font-weight: 600;
            font-size: 1rem;
        }

        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            position: relative;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .students-table thead th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.9rem;
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .students-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: all 0.15s ease;
        }

        .students-table tbody tr:hover {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            transform: scale(1.01);
        }

        .students-table tbody tr:last-child {
            border-bottom: none;
        }

        .students-table tbody td {
            padding: 1.25rem 1.5rem;
            color: #2D3748;
            font-size: 0.95rem;
            vertical-align: middle;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .student-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
            flex-shrink: 0;
        }

        .student-details {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .student-name {
            font-weight: 700;
            color: #2D3748;
            font-size: 0.95rem;
        }

        .student-meta {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.25rem;
        }

        .student-meta-badge {
            background: #F7FAFC;
            color: #4A5568;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid #E2E8F0;
        }

        .lrn-badge {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            color: #4A5568;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            border: 1px solid #E2E8F0;
            display: inline-block;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #4A5568;
        }

        .contact-info i {
            color: #A00028;
            font-size: 0.85rem;
        }

        .text-muted {
            color: #A0AEC0;
            font-style: italic;
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }

        .empty-state-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state-icon i {
            font-size: 3.5rem;
            color: #A00028;
        }

        .empty-state h3 {
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
            color: #2D3748;
            font-weight: 700;
        }

        .empty-state p {
            font-size: 1.05rem;
            color: #718096;
            max-width: 500px;
            margin: 0 auto;
        }

        .btn-back {
            background: #A00028;
            color: white;
            font-weight: 600;
            padding: 0.875rem 1.75rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.2);
        }

        .btn-back:hover {
            background: #8B0022;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        .btn-back i {
            transition: transform 0.2s ease;
        }

        .btn-back:hover i {
            transform: translateX(-3px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .students-table,
            .students-table thead,
            .students-table tbody,
            .students-table th,
            .students-table td,
            .students-table tr {
                display: block;
            }

            .students-table {
                min-width: auto;
            }

            .students-table thead {
                display: none;
            }

            .students-table tbody tr {
                margin-bottom: 1.5rem;
                border: 2px solid #E2E8F0;
                border-radius: 12px;
                padding: 1.25rem;
                background: white;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            }

            .students-table tbody tr:hover {
                transform: none;
                background: white;
            }

            .students-table tbody td {
                padding: 0.75rem 0;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
            }

            .students-table tbody td:not(:last-child) {
                border-bottom: 1px solid #F7FAFC;
            }

            .students-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #2D3748;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
                flex-shrink: 0;
                text-align: left;
            }

            .students-table tbody td:first-child {
                padding-top: 0;
                display: block;
                text-align: left;
            }

            .students-table tbody td:first-child::before {
                display: none;
            }

            .students-table tbody td:last-child {
                padding-bottom: 0;
            }

            .student-info {
                flex-direction: row;
                gap: 0.75rem;
                width: 100%;
            }

            .student-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .lrn-badge,
            .grade-badge {
                font-size: 0.75rem;
                padding: 0.3rem 0.7rem;
            }

            .contact-info {
                flex-wrap: wrap;
                justify-content: flex-end;
                text-align: right;
                font-size: 0.85rem;
            }

            .table-wrapper {
                margin: 0;
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .stat-icon {
                width: 48px;
                height: 48px;
                font-size: 1.5rem;
            }

            .stat-number {
                font-size: 1.75rem;
            }

            .stat-label {
                font-size: 0.85rem;
            }

            .filter-section {
                padding: 1.25rem;
            }

            .filter-form {
                flex-direction: column;
            }

            .form-group {
                min-width: 100%;
            }

            .subjects-grid {
                grid-template-columns: 1fr;
            }

            .subject-card {
                padding: 1.25rem;
            }

            .btn-back,
            .btn-filter {
                width: 100%;
                justify-content: center;
            }

            .enrollment-header {
                flex-direction: column;
                align-items: stretch;
                padding: 1.25rem 1rem;
            }

            .enrollment-title {
                font-size: 1.35rem;
                justify-content: center;
            }

            .students-header {
                padding: 1.25rem 1rem;
            }

            .students-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
                font-size: 1.1rem;
            }

            .empty-state {
                padding: 3rem 1.5rem;
            }

            .empty-state h3 {
                font-size: 1.5rem;
            }

            .empty-state p {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .enrollment-title {
                font-size: 1.25rem;
            }

            .enrollment-title i {
                font-size: 1.35rem;
            }

            .section-title {
                font-size: 1.15rem;
            }

            .subject-code {
                font-size: 1.1rem;
            }

            .subject-name {
                font-size: 0.95rem;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="enrollment-container">
                <div class="enrollment-header">
                    <h2 class="enrollment-title">
                        <i class="fas fa-user-graduate"></i>
                        My Enrolled Students
                        <span class="semester-badge">
                            <i class="fas fa-sync-alt"></i>
                            {{ ucfirst($currentSemester) }} Semester
                        </span>
                    </h2>
                    <a href="{{ route('teacher.dashboard') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>

                <div class="enrollment-content">


                    <!-- Filter Section -->
                    <div class="filter-section">
                        <div class="filter-header">
                            <i class="fas fa-filter"></i>
                            <h3>Filter Students</h3>
                        </div>
                        <form method="GET" action="{{ route('teacher.enrolled-students') }}" class="filter-form" id="filterForm">
                            <div class="form-group">
                                <label for="semester" class="form-label">
                                    <i class="fas fa-sync-alt"></i>
                                    Semester
                                </label>
                                <select id="semester" name="semester" class="form-select">
                                    <option value="first" {{ $currentSemester == 'first' ? 'selected' : '' }}>First Semester</option>
                                    <option value="second" {{ $currentSemester == 'second' ? 'selected' : '' }}>Second Semester</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subject_id" class="form-label">
                                    <i class="fas fa-book-open"></i>
                                    Select Subject
                                </label>
                                <select id="subject_id" name="subject_id" class="form-select">
                                    <option value="">All Subjects</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}"
                                            {{ $selectedSubjectId == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->subject_code }} - {{ $subject->subject_name }}
                                            ({{ $subject->students_count }} {{ $subject->students_count == 1 ? 'student' : 'students' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-search"></i>
                                Apply Filter
                            </button>
                        </form>
                    </div>

                    <!-- Subjects List -->
                    <div class="subjects-section">
                        <h3 class="section-title">
                            <i class="fas fa-chalkboard-teacher"></i>
                            My Subjects - {{ ucfirst($currentSemester) }} Semester
                        </h3>

                        @if($subjects->count() > 0)
                            <div class="subjects-grid">
                                @foreach($subjects as $subject)
                                    <div class="subject-card {{ $selectedSubjectId == $subject->id ? 'active' : '' }}"
                                        onclick="window.location='{{ route('teacher.enrolled-students', ['subject_id' => $subject->id, 'semester' => $currentSemester]) }}'">
                                        <div class="subject-header">
                                            <div class="subject-code">{{ $subject->subject_code }}</div>
                                            <div class="student-count">
                                                <i class="fas fa-users"></i>
                                                {{ $subject->students_count }}
                                            </div>
                                        </div>
                                        <div class="subject-name">{{ $subject->subject_name }}</div>
                                        <span class="grade-badge">
                                            <i class="fas fa-graduation-cap"></i>
                                            {{ $subject->gradeLevel->name ?? '' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <h3>No Subjects Assigned</h3>
                                <p>You don't have any assigned subjects for the {{ $currentSemester }} semester yet.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Students List -->
                    @if($selectedSubject)
                        <div class="students-section">
                            <div class="students-header">
                                <h4 class="students-title">
                                    <i class="fas fa-users"></i>
                                    <span>Students in {{ $selectedSubject->subject_code }} - {{ $selectedSubject->subject_name }}</span>
                                    <span class="text-muted">({{ $filteredStudents->count() }} {{ $filteredStudents->count() == 1 ? 'student' : 'students' }})</span>
                                </h4>
                            </div>

                            @if($filteredStudents->count() > 0)
                                <div class="table-wrapper">
                                    <table class="students-table">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>LRN</th>
                                                <th>Grade Level</th>
                                                <th>Section</th>
                                                <th>Sex</th>
                                                <th>School Year</th>
                                                <th>Email</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($filteredStudents as $student)
                                                <tr>
                                                    <td data-label="Student">
                                                        <div class="student-info">
                                                            <div class="student-avatar">
                                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                                            </div>
                                                            <div class="student-details">
                                                                <span class="student-name">{{ $student->name }}</span>
                                                                <div class="student-meta">
                                                                    <span class="student-meta-badge">
                                                                        <i class="fas fa-sync-alt"></i>
                                                                        {{ ucfirst($student->semester) }} Semester
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td data-label="LRN">
                                                        <span class="lrn-badge">{{ $student->lrn_number }}</span>
                                                    </td>
                                                    <td data-label="Grade Level">
                                                        <span class="grade-badge">

                                                            {{ $student->gradeLevel->name ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Section">
                                                        <strong>{{ $student->section->name ?? 'N/A' }}</strong>
                                                    </td>
                                                    <td data-label="Sex">
                                                        <span class="student-meta-badge">
                                                            <i class="fas fa-venus-mars"></i>
                                                            {{ ucfirst($student->sex) }}
                                                        </span>
                                                    </td>
                                                    <td data-label="School Year">
                                                        <span class="student-meta-badge">
                                                            <i class="fas fa-calendar-alt"></i>
                                                            {{ $student->school_year }}
                                                        </span>
                                                    </td>
                                                    <td data-label="Email">
                                                        <div class="contact-info">
                                                            <i class="far fa-envelope"></i>
                                                            {{ $student->email }}
                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <h3>No Students Enrolled</h3>
                                    <p>No students are currently enrolled in this subject for the {{ $currentSemester }} semester.</p>
                                </div>
                            @endif
                        </div>
                    @elseif($selectedSubjectId && !$selectedSubject)
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h3>Subject Not Found</h3>
                            <p>The selected subject is not assigned to you or does not exist for the {{ $currentSemester }} semester.</p>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <h3>Select a Subject</h3>
                            <p>Choose a subject from the filter above to view enrolled students for the {{ $currentSemester }} semester.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-submit form when semester or subject is selected
            const semesterSelect = document.getElementById('semester');
            const subjectSelect = document.getElementById('subject_id');

            if (semesterSelect) {
                semesterSelect.addEventListener('change', function() {
                    this.form.submit();
                });
            }

            if (subjectSelect) {
                subjectSelect.addEventListener('change', function() {
                    if (this.value) {
                        this.form.submit();
                    }
                });
            }

            // Add loading state when filtering
            const filterForm = document.getElementById('filterForm');
            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                        submitBtn.disabled = true;
                    }
                });
            }

            // Add scroll indicator for tables on tablet
            function addScrollIndicator() {
                const wrapper = document.querySelector('.table-wrapper');
                if (!wrapper) return;

                const table = wrapper.querySelector('.students-table');
                if (!table) return;

                // Only add indicator if table is wider than wrapper
                if (table.scrollWidth > wrapper.clientWidth) {
                    wrapper.classList.add('has-scroll');

                    // Add scroll listener to hide indicator
                    wrapper.addEventListener('scroll', function() {
                        if (this.scrollLeft > 10) {
                            this.classList.add('scrolled');
                        } else {
                            this.classList.remove('scrolled');
                        }
                    });
                }
            }

            // Smooth scroll to table when subject card is clicked
            const subjectCards = document.querySelectorAll('.subject-card');
            subjectCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Small delay to allow page navigation
                    setTimeout(() => {
                        const studentsSection = document.querySelector('.students-section');
                        if (studentsSection && window.innerWidth <= 768) {
                            studentsSection.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }, 300);
                });
            });

            // Initialize scroll indicator
            addScrollIndicator();
            window.addEventListener('resize', addScrollIndicator);
        });
    </script>
</x-app-layout>
