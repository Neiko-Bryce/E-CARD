<x-app-layout>
    <x-slot name="header">
        Assign Subjects to Teachers
    </x-slot>

    <style>
        .assignment-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .assignment-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .assignment-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .assignment-content {
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
        }

        /* Form Styling */
        .assignment-form {
            background: #F7FAFC;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2D3748;
            font-size: 0.95rem;
        }

        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.5px solid #E2E8F0;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
        }

        .form-select:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
            max-height: 400px;
            overflow-y: auto;
            padding: 1rem;
            background: white;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
        }

        .subject-checkbox {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
            position: relative;
        }

        .subject-checkbox:hover {
            border-color: #A00028;
            background: #FDF2F2;
        }

        .subject-checkbox.assigned {
            background: #F7FAFC;
            border-color: #CBD5E0;
            cursor: not-allowed;
        }

        .subject-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #A00028;
        }

        .subject-checkbox.assigned input[type="checkbox"] {
            accent-color: #CBD5E0;
            cursor: not-allowed;
        }

        .subject-info {
            flex: 1;
        }

        .subject-code {
            font-weight: 600;
            color: #2D3748;
            font-size: 0.9rem;
        }

        .subject-checkbox.assigned .subject-code {
            color: #A0AEC0;
        }

        .subject-name {
            color: #718096;
            font-size: 0.85rem;
        }

        .subject-checkbox.assigned .subject-name {
            color: #CBD5E0;
        }

        .grade-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.25rem;
        }

        .grade-7 { background: #FEE2E2; color: #991B1B; }
        .grade-8 { background: #DBEAFE; color: #1E40AF; }
        .grade-9 { background: #D1FAE5; color: #065F46; }
        .grade-10 { background: #FEF3C7; color: #92400E; }
        .grade-11 { background: #E0E7FF; color: #3730A3; }
        .grade-12 { background: #FCE7F3; color: #9D174D; }

        .assigned-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #EF4444;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .assigned-teacher {
            font-size: 0.75rem;
            color: #EF4444;
            font-weight: 500;
            margin-top: 0.25rem;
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

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #E2E8F0;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1rem;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background: white;
            color: #4A5568;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.85rem;
        }

        .filter-btn:hover {
            border-color: #A00028;
            color: #A00028;
        }

        .filter-btn.active {
            background: #A00028;
            color: white;
            border-color: #A00028;
        }

        /* Assigned Subjects List */
        .assigned-list {
            margin-top: 2rem;
        }

        .assigned-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2D3748;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #A00028;
        }

        .teacher-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .teacher-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .teacher-info h4 {
            margin: 0;
            color: #2D3748;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .teacher-id {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .subjects-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .subject-tag {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #F7FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .subject-tag .subject-code {
            font-weight: 600;
            color: #2D3748;
        }

        .subject-tag .subject-name {
            color: #718096;
        }

        .btn-remove {
            background: none;
            border: none;
            color: #EF4444;
            cursor: pointer;
            padding: 0.2rem;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .btn-remove:hover {
            background: #FEE2E2;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #718096;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: #2D3748;
        }

        .empty-state p {
            font-size: 0.95rem;
        }

        /* Statistics */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #A00028;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .assignment-header {
                flex-direction: column;
                align-items: stretch;
            }

            .subjects-grid {
                grid-template-columns: 1fr;
            }

            .teacher-header {
                flex-direction: column;
                gap: 1rem;
            }

            .subjects-list {
                flex-direction: column;
            }

            .subject-tag {
                justify-content: space-between;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .semester-filter {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #E2E8F0;
        }

        .semester-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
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

        .subject-checkbox .semester-info {
            font-size: 0.75rem;
            color: #718096;
            margin-top: 0.2rem;
        }

        .subject-tag .semester-badge {
            margin-left: 0.5rem;
            font-size: 0.7rem;
        }

        /* Your existing CSS remains unchanged below this point */
        .assignment-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .assignment-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .assignment-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .assignment-content {
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="assignment-container">
                <div class="assignment-header">
                    <h2 class="assignment-title">Assign Subjects to Teachers</h2>
                    <a href="{{ route('admin.teachers') }}" class="btn-assign" style="text-decoration:none; display:inline-block;">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>

                <div class="assignment-content">
                    <!-- Statistics -->
                    <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $totalTeachers }}</div>
                        <div class="stat-label">Total Teachers</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $totalSubjects }}</div>
                        <div class="stat-label">Total Subjects</div>
                        <div style="font-size: 0.8rem; color: #718096; margin-top: 0.25rem;">
                            {{ $firstSemesterSubjects }} 1st Sem • {{ $secondSemesterSubjects }} 2nd Sem
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $totalAssignments }}</div>
                        <div class="stat-label">Assigned Subjects</div>
                        <div style="font-size: 0.8rem; color: #718096; margin-top: 0.25rem;">
                            {{ $firstSemesterAssignments }} 1st Sem • {{ $secondSemesterAssignments }} 2nd Sem
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $unassignedSubjects }}</div>
                        <div class="stat-label">Unassigned Subjects</div>
                        <div style="font-size: 0.8rem; color: #718096; margin-top: 0.25rem;">
                            {{ $unassignedFirstSemester }} 1st Sem • {{ $unassignedSecondSemester }} 2nd Sem
                        </div>
                    </div>
                </div>

                    <!-- Assignment Form -->
                    <div class="assignment-form">
                        <form action="{{ route('admin.teachers.assign.store') }}" method="POST" id="assignForm">
                            @csrf

                            <div class="form-group">
                                <label for="teacher_id" class="form-label">
                                    <i class="fas fa-chalkboard-teacher me-2"></i>Select Teacher
                                </label>
                                <select id="teacher_id" name="teacher_id" class="form-select" required>
                                    <option value="">Choose a teacher...</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">
                                            {{ $teacher->name }} ({{ $teacher->teacher_id }})
                                            @if($teacher->subjects_count > 0)
                                                - {{ $teacher->subjects_count }} subjects
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Semester Filter -->
                            <div class="semester-filter">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt me-2"></i>Filter by Semester
                                </label>
                                <div class="filter-buttons">
                                    <button type="button" class="filter-btn active" onclick="filterBySemester('all')">All Semesters</button>
                                    <button type="button" class="filter-btn" onclick="filterBySemester('first')">First Semester</button>
                                    <button type="button" class="filter-btn" onclick="filterBySemester('second')">Second Semester</button>
                                </div>
                            </div>

                            <!-- Grade Level Filter -->
                            <div class="filter-section">
                                <label class="form-label">
                                    <i class="fas fa-filter me-2"></i>Filter Subjects by Grade Level
                                </label>
                                <div class="filter-buttons">
                                    <button type="button" class="filter-btn active" onclick="filterSubjects('all')">All Grades</button>
                                    @foreach($gradeLevels as $gradeLevel)
                                        <button type="button" class="filter-btn" onclick="filterSubjects('{{ $gradeLevel->name }}')">
                                            {{ $gradeLevel->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-book me-2"></i>Select Subjects to Assign
                                    <small class="text-muted">(Already assigned subjects are disabled)</small>
                                </label>
                                <div class="subjects-grid" id="subjectsContainer">
                                    @foreach($subjects as $subject)
                                        @php
                                            $isAssigned = $subject->teachers_count > 0;
                                            $assignedTeacher = $isAssigned ? $subject->teachers->first()->name : null;
                                            $semesterClass = $subject->semester === 'first' ? 'semester-first' : 'semester-second';
                                            $semesterText = $subject->semester === 'first' ? '1st Sem' : '2nd Sem';
                                        @endphp
                                        <label class="subject-checkbox {{ $isAssigned ? 'assigned' : '' }}"
                                               data-grade="{{ $subject->gradeLevel->name ?? $subject->grade_level }}"
                                               data-semester="{{ $subject->semester }}"
                                               data-assigned="{{ $isAssigned ? 'true' : 'false' }}">
                                            <input type="checkbox"
                                                   name="subject_ids[]"
                                                   value="{{ $subject->id }}"
                                                   class="subject-checkbox-input"
                                                   {{ $isAssigned ? 'disabled' : '' }}>
                                            <div class="subject-info">
                                                <div class="subject-code">{{ $subject->subject_code }}</div>
                                                <div class="subject-name">{{ $subject->subject_name }}</div>
                                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem;">
                                                    <span class="grade-badge grade-{{ str_replace(' ', '', strtolower($subject->gradeLevel->name ?? $subject->grade_level)) }}">
                                                        {{ $subject->gradeLevel->name ?? $subject->grade_level }}
                                                    </span>
                                                    <span class="semester-badge {{ $semesterClass }}">
                                                        {{ $semesterText }}
                                                    </span>
                                                </div>
                                                @if($isAssigned && $assignedTeacher)
                                                    <div class="assigned-teacher">
                                                        <i class="fas fa-user me-1"></i>Assigned to: {{ $assignedTeacher }}
                                                    </div>
                                                @endif
                                            </div>
                                            @if($isAssigned)
                                                <span class="assigned-badge" title="Already assigned">
                                                    <i class="fas fa-lock"></i>
                                                </span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-2 text-sm text-gray-600" id="selectionInfo">
                                    Select a teacher and choose subjects to assign
                                </div>
                            </div>

                            <button type="submit" class="btn-assign" id="assignButton" disabled>
                                <i class="fas fa-link me-2"></i>Assign Selected Subjects
                            </button>
                        </form>
                    </div>

                    <!-- Currently Assigned Subjects -->
                    <div class="assigned-list">
                        <h3 class="assigned-title">
                            <i class="fas fa-list-check me-2"></i>Assigned Subjects to Teachers
                        </h3>

                        @forelse($teachers as $teacher)
                            @if($teacher->subjects->count() > 0)
                                <div class="teacher-card">
                                    <div class="teacher-header">
                                        <div class="teacher-info">
                                            <h4>{{ $teacher->name }}</h4>
                                            <div class="teacher-id">{{ $teacher->teacher_id }}</div>
                                        </div>
                                        <div class="teacher-email">{{ $teacher->email }}</div>
                                    </div>

                                    <div class="subjects-list">
                                        @foreach($teacher->subjects as $subject)
                                            @php
                                                $semesterClass = $subject->semester === 'first' ? 'semester-first' : 'semester-second';
                                                $semesterText = $subject->semester === 'first' ? '1st' : '2nd';
                                            @endphp
                                            <div class="subject-tag">
                                                <span class="subject-code">{{ $subject->subject_code }}</span>
                                                <span class="subject-name">{{ $subject->subject_name }}</span>
                                                <span class="grade-badge grade-{{ str_replace(' ', '', strtolower($subject->gradeLevel->name ?? $subject->grade_level)) }}">
                                                    {{ $subject->gradeLevel->name ?? $subject->grade_level }}
                                                </span>
                                                <span class="semester-badge {{ $semesterClass }}">
                                                    {{ $semesterText }} Sem
                                                </span>
                                                <form action="{{ route('admin.teachers.subjects.remove', ['teacher' => $teacher->id, 'subject' => $subject->id]) }}"
                                                      method="POST"
                                                      style="display: inline;"
                                                      onsubmit="return confirm('Remove {{ $subject->subject_name }} from {{ $teacher->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-remove" title="Remove Subject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <h3>No Teachers Found</h3>
                                <p>There are no teachers in the system yet.</p>
                            </div>
                        @endforelse

                        @if($teachers->count() > 0 && $teachers->pluck('subjects')->flatten()->count() === 0)
                            <div class="empty-state">
                                <i class="fas fa-book"></i>
                                <h3>No Assignments Yet</h3>
                                <p>No subjects have been assigned to teachers yet. Use the form above to make assignments.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentFilter = 'all';
        let currentSemesterFilter = 'all';

        // Filter subjects by grade level
        function filterSubjects(gradeLevel) {
            currentFilter = gradeLevel;

            // Update filter buttons
            document.querySelectorAll('.filter-section .filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            applyFilters();
        }

        // Filter subjects by semester
        function filterBySemester(semester) {
            currentSemesterFilter = semester;

            // Update filter buttons
            document.querySelectorAll('.semester-filter .filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            applyFilters();
        }

        // Apply both grade level and semester filters
        function applyFilters() {
            const subjects = document.querySelectorAll('.subject-checkbox');
            subjects.forEach(subject => {
                const grade = subject.getAttribute('data-grade');
                const semester = subject.getAttribute('data-semester');

                const gradeMatch = currentFilter === 'all' || grade === currentFilter;
                const semesterMatch = currentSemesterFilter === 'all' || semester === currentSemesterFilter;

                if (gradeMatch && semesterMatch) {
                    subject.style.display = 'flex';
                } else {
                    subject.style.display = 'none';
                }
            });
        }

        // Update selection information
        function updateSelectionInfo() {
            const teacherSelect = document.getElementById('teacher_id');
            const selectedTeacher = teacherSelect.options[teacherSelect.selectedIndex]?.text || '';
            const checkedSubjects = document.querySelectorAll('input[name="subject_ids[]"]:checked:not(:disabled)');

            const infoElement = document.getElementById('selectionInfo');

            if (!teacherSelect.value) {
                infoElement.textContent = 'Please select a teacher first';
                infoElement.style.color = '#EF4444';
            } else if (checkedSubjects.length === 0) {
                infoElement.textContent = `Selected teacher: ${selectedTeacher}. Choose subjects to assign.`;
                infoElement.style.color = '#4A5568';
            } else {
                infoElement.textContent = `Ready to assign ${checkedSubjects.length} subject(s) to ${selectedTeacher}`;
                infoElement.style.color = '#059669';
            }
        }

        // Update assign button state
        function updateAssignButton() {
            const teacherSelected = document.getElementById('teacher_id').value;
            const checkedSubjects = document.querySelectorAll('input[name="subject_ids[]"]:checked:not(:disabled)');
            const assignButton = document.getElementById('assignButton');

            if (teacherSelected && checkedSubjects.length > 0) {
                assignButton.disabled = false;
                assignButton.innerHTML = `<i class="fas fa-link me-2"></i>Assign ${checkedSubjects.length} Subject(s)`;
            } else {
                assignButton.disabled = true;
                assignButton.innerHTML = `<i class="fas fa-link me-2"></i>Assign Selected Subjects`;
            }

            updateSelectionInfo();
        }

        // Form validation
        document.getElementById('assignForm').addEventListener('submit', function(e) {
            const teacherId = document.getElementById('teacher_id').value;
            const checkedSubjects = document.querySelectorAll('input[name="subject_ids[]"]:checked:not(:disabled)');

            if (!teacherId) {
                e.preventDefault();
                alert('Please select a teacher.');
                return false;
            }

            if (checkedSubjects.length === 0) {
                e.preventDefault();
                alert('Please select at least one available subject.');
                return false;
            }

            // Show loading state
            const assignButton = document.getElementById('assignButton');
            const originalText = assignButton.innerHTML;
            assignButton.disabled = true;
            assignButton.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>Assigning...`;

            // Re-enable button after 3 seconds if still on page (fallback)
            setTimeout(() => {
                if (assignButton.disabled) {
                    assignButton.disabled = false;
                    assignButton.innerHTML = originalText;
                }
            }, 3000);
        });

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const teacherSelect = document.getElementById('teacher_id');
            const subjectCheckboxes = document.querySelectorAll('input[name="subject_ids[]"]');

            // Update button state when teacher or subjects change
            teacherSelect.addEventListener('change', updateAssignButton);

            subjectCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateAssignButton);
            });

            updateAssignButton();
        });
    </script>
</x-app-layout>
