<x-app-layout>
    <x-slot name="header">
        My Subjects
    </x-slot>

    <style>
        .subjects-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .subjects-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .subjects-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .subjects-content {
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
        }

        /* Student Info Card */
        .student-info-card {
            background: linear-gradient(135deg, #A00028, #8B0022);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(160, 0, 40, 0.3);
        }

        .student-info-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .student-main-info h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .student-details {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .student-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .student-detail i {
            font-size: 1.1rem;
        }

        .subjects-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .count-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }

        .count-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Subjects Grid */
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .subject-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .subject-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #A00028;
        }

        .subject-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #A00028, #8B0022);
        }

        .subject-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .subject-code {
            font-weight: 700;
            color: #A00028;
            font-size: 1.1rem;
        }

        .grade-badge {
            background: #E2E8F0;
            color: #4A5568;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .subject-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2D3748;
            margin-bottom: 0.75rem;
        }

        .subject-description {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        /* Teachers Section */
        .teachers-section {
            border-top: 1px solid #E2E8F0;
            padding-top: 1rem;
        }

        .teachers-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4A5568;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .teacher-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .teacher-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background: #F7FAFC;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }

        .teacher-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A00028, #8B0022);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .teacher-info {
            flex: 1;
        }

        .teacher-name {
            font-weight: 600;
            color: #2D3748;
            font-size: 0.95rem;
        }

        .teacher-id {
            color: #718096;
            font-size: 0.8rem;
            margin-top: 0.1rem;
        }

        .no-teachers {
            text-align: center;
            color: #A0AEC0;
            font-style: italic;
            padding: 1rem;
            background: #F7FAFC;
            border-radius: 6px;
            border: 1px dashed #E2E8F0;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #718096;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #2D3748;
        }

        .empty-state p {
            font-size: 1rem;
        }

        .btn-back {
            background: #A00028;
            color: white;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .btn-back:hover {
            background: #8B0022;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .subjects-header {
                flex-direction: column;
                align-items: stretch;
            }

            .student-info-content {
                flex-direction: column;
                text-align: center;
            }

            .student-details {
                justify-content: center;
            }

            .subjects-grid {
                grid-template-columns: 1fr;
            }

            .btn-back {
                width: 100%;
                justify-content: center;
            }

            .subject-header {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }
        }


    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="subjects-container">
                <div class="subjects-header">
                    <h2 class="subjects-title">My Subjects</h2>
                    <a href="{{ route('student.dashboard') }}" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <div class="subjects-content">
                    <!-- Student Information Card -->
                    <div class="student-info-card">
                        <div class="student-info-content">
                            <div class="student-main-info">
                                <h3>{{ $student->name }}</h3>
                                <div class="student-details">
                                    <div class="student-detail">
                                        <i class="fas fa-id-card"></i>
                                        <span>LRN: {{ $student->lrn_number }}</span>
                                    </div>
                                    <div class="student-detail">
                                        <i class="fas fa-graduation-cap"></i>
                                        <span>{{ $student->gradeLevel->name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="student-detail">
                                        <i class="fas fa-layer-group"></i>
                                        <span>Section: {{ $student->section->name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="subjects-count">
                                <span class="count-number">{{ $subjects->count() }}</span>
                                <span class="count-label">Enrolled Subjects</span>
                            </div>
                        </div>
                    </div>

                    <!-- Subjects List -->
                    @if($subjects->count() > 0)
                        <div class="subjects-grid">
                            @foreach($subjects as $subject)
                                <div class="subject-card">
                                    <div class="subject-header">
                                        <div class="subject-code">{{ $subject->subject_type }}</div>

                                    </div>

                                    <div class="subject-name">{{ $subject->subject_name }}</div>

                                    @if($subject->description)
                                        <div class="subject-description">
                                            {{ $subject->description }}
                                        </div>
                                    @endif

                                    <!-- Teachers Section -->
                                    <div class="teachers-section">
                                        <div class="teachers-title">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                            Teacher{{ $subject->teachers->count() !== 1 ? 's' : '' }}
                                        </div>

                                        @if($subject->teachers->count() > 0)
                                            <div class="teacher-list">
                                                @foreach($subject->teachers as $teacher)
                                                    <div class="teacher-item">
                                                        <div class="teacher-avatar">
                                                            {{ substr($teacher->name, 0, 1) }}
                                                        </div>
                                                        <div class="teacher-info">
                                                            <div class="teacher-name">{{ $teacher->name }}</div>
                                                            <div class="teacher-id">{{ $teacher->teacher_id }}</div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="no-teachers">
                                                <i class="fas fa-user-slash me-2"></i>
                                                No teacher assigned yet
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <h3>No Subjects Enrolled</h3>
                            <p>You are not currently enrolled in any subjects. Please contact your administrator.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive features
        document.addEventListener('DOMContentLoaded', function() {
            // Add click animation to subject cards
            const subjectCards = document.querySelectorAll('.subject-card');
            subjectCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'translateY(-2px)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

        });
    </script>
</x-app-layout>
