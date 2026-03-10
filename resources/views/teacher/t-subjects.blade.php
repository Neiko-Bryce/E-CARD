<x-app-layout>
    <x-slot name="header">
        My Assigned Subjects
    </x-slot>

    <style>
        /* Your existing CSS remains the same */
        .assignment-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }
        .assignment-header {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
            border-bottom: 2px solid #F7FAFC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
        }
        .assignment-title {
            font-size: clamp(1.5rem, 3vw, 1.875rem);
            font-weight: 700;
            color: #1A202C;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .assignment-title i {
            color: #A00028;
            font-size: 1.75rem;
        }
        .assignment-content {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
        }
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.75rem;
        }
        .subject-card {
            background: white;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: 1.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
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
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
            border-color: #A00028;
        }
        .subject-card:hover::before {
            transform: scaleX(1);
        }
        .subject-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        .subject-code {
            font-weight: 700;
            color: #A00028;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }
        .subject-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A00028;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .subject-name {
            color: #2D3748;
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            line-height: 1.5;
            min-height: 3rem;
        }
        .subject-description {
            color: #718096;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .subject-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #EDF2F7;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .grade-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }
        .grade-7 { background: #FEE2E2; color: #991B1B; }
        .grade-8 { background: #DBEAFE; color: #1E40AF; }
        .grade-9 { background: #D1FAE5; color: #065F46; }
        .grade-10 { background: #FEF3C7; color: #92400E; }
        .grade-11 { background: #E0E7FF; color: #3730A3; }
        .grade-12 { background: #FCE7F3; color: #9D174D; }
        .assignment-date {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            color: #718096;
        }
        .assignment-date i {
            color: #A0AEC0;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }
        .empty-state-icon {
            width: 120px;
            height: 120px;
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
        .alert-error {
            background: #FEF2F2;
            border-left: 4px solid #DC2626;
            color: #991B1B;
            padding: 1.25rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.1);
        }
        .alert-error i {
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stats-bar {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 10px;
            flex-wrap: wrap;
        }
        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A00028;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .stat-content {
            display: flex;
            flex-direction: column;
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2D3748;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 0.25rem;
        }

        /* Semester Filter Styles */
        .semester-filter {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #E2E8F0;
        }
        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.75rem 1.5rem;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            background: white;
            color: #4A5568;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .filter-btn:hover {
            border-color: #A00028;
            color: #A00028;
            transform: translateY(-1px);
        }
        .filter-btn.active {
            background: #A00028;
            color: white;
            border-color: #A00028;
        }
        .filter-btn i {
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .assignment-header {
                flex-direction: column;
                align-items: stretch;
            }
            .subjects-grid {
                grid-template-columns: 1fr;
            }
            .btn-back {
                width: 100%;
                justify-content: center;
            }
            .stats-bar {
                flex-direction: column;
                gap: 1rem;
            }
            .filter-buttons {
                flex-direction: column;
            }
            .filter-btn {
                justify-content: center;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="assignment-container">
                <div class="assignment-header">
                    <h2 class="assignment-title">
                        <i class="fas fa-chalkboard-teacher"></i>
                        My Assigned Subjects
                    </h2>
                    <a href="{{ route('teacher.dashboard') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>

                <div class="assignment-content">
                    {{-- Display error message if any --}}
                    @if(session('error'))
                        <div class="alert-error">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    {{-- Semester Filter --}}
                    <div class="semester-filter">
                        <label class="form-label" style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #2D3748;">
                            <i class="fas fa-filter me-2"></i>Filter by Semester
                        </label>
                        <div class="filter-buttons">
                            <a href="{{ route('teacher.t-subjects', ['semester' => 'first']) }}"
                               class="filter-btn {{ $currentSemester === 'first' ? 'active' : '' }}">
                                <i class="fas fa-calendar-alt"></i>
                                First Semester
                                <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.7rem;">
                                    {{ $firstSemesterCount ?? 0 }}
                                </span>
                            </a>
                            <a href="{{ route('teacher.t-subjects', ['semester' => 'second']) }}"
                               class="filter-btn {{ $currentSemester === 'second' ? 'active' : '' }}">
                                <i class="fas fa-calendar-alt"></i>
                                Second Semester
                                <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.7rem;">
                                    {{ $secondSemesterCount ?? 0 }}
                                </span>
                            </a>
                        </div>
                    </div>

                    @if($subjects && $subjects->count() > 0)
                        {{-- Stats Bar --}}
                        <div class="stats-bar">
                            <div class="stat-item">
                                <div class="stat-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-value">{{ $subjects->count() }}</span>
                                    <span class="stat-label">Current Semester</span>
                                </div>
                            </div>

                            <div class="stat-item">
                                <div class="stat-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-value">{{ $totalSubjects ?? 0 }}</span>
                                    <span class="stat-label">Total All Semesters</span>
                                </div>
                            </div>

                            <div class="stat-item">
                                <div class="stat-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div class="stat-content">
                                    <span class="stat-value">{{ ucfirst($currentSemester) }}</span>
                                    <span class="stat-label">Active Semester</span>
                                </div>
                            </div>
                        </div>

                        <div class="subjects-grid">
                            @foreach($subjects as $subject)
                                <div class="subject-card">
                                    <div class="subject-header">
                                        <div>
                                            <div class="subject-code">{{ $subject->subject_code }}</div>
                                            {{-- Display semester badge --}}
                                            <span class="grade-badge grade-{{ $subject->semester === 'first' ? '7' : '8' }}" style="font-size: 0.7rem;">
                                                {{ $subject->semester === 'first' ? '1st Semester' : '2nd Semester' }}
                                            </span>
                                        </div>
                                        <div class="subject-icon">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    </div>

                                    <div class="subject-name">{{ $subject->subject_name }}</div>

                                    @if($subject->description)
                                        <p class="subject-description">{{ $subject->subject_description ?? $subject->description }}</p>
                                    @endif

                                    <div class="subject-meta">
                                        @php
                                            $gradeLevel = '';
                                            if (is_object($subject->gradeLevel) && isset($subject->gradeLevel->name)) {
                                                $gradeLevel = $subject->gradeLevel->name;
                                            } elseif (is_string($subject->gradeLevel)) {
                                                $gradeLevel = $subject->gradeLevel;
                                            } elseif (isset($subject->grade_level)) {
                                                $gradeLevel = $subject->grade_level;
                                            }

                                            $gradeClass = 'grade-7';
                                            if ($gradeLevel) {
                                                $gradeNumber = preg_replace('/[^0-9]/', '', $gradeLevel);
                                                if ($gradeNumber) {
                                                    $gradeClass = 'grade-' . $gradeNumber;
                                                }
                                            }
                                        @endphp

                                        @if($gradeLevel)
                                            <span class="grade-badge {{ $gradeClass }}">
                                                <i class="fas fa-graduation-cap"></i>
                                                {{ $gradeLevel }}
                                            </span>
                                        @else
                                            <span class="grade-badge grade-7">
                                                <i class="fas fa-graduation-cap"></i>
                                                Grade Not Set
                                            </span>
                                        @endif

                                        @if(isset($subject->pivot) && $subject->pivot->created_at)
                                            <span class="assignment-date">
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $subject->pivot->created_at->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="assignment-date">
                                                <i class="far fa-calendar-alt"></i>
                                                Assigned
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h3>No Subjects Assigned</h3>
                            <p>
                                @if($currentSemester === 'first')
                                    You have no assigned subjects for the First Semester.
                                @else
                                    You have no assigned subjects for the Second Semester.
                                @endif
                                @if(($firstSemesterCount ?? 0) + ($secondSemesterCount ?? 0) > 0)
                                    <br><small>You have subjects in other semesters. Use the filter above to switch semesters.</small>
                                @else
                                    Please contact the administrator to get started with your teaching assignments.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
