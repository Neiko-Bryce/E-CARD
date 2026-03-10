<x-app-layout>
    <x-slot name="header">
        Assign Advisers to Sections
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

        .sections-grid {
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

        .section-checkbox {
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

        .section-checkbox:hover {
            border-color: #A00028;
            background: #FDF2F2;
        }

        .section-checkbox.assigned {
            background: #F7FAFC;
            border-color: #CBD5E0;
            cursor: not-allowed;
        }

        .section-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #A00028;
        }

        .section-checkbox.assigned input[type="checkbox"] {
            accent-color: #CBD5E0;
            cursor: not-allowed;
        }

        .section-info {
            flex: 1;
        }

        .section-name {
            font-weight: 600;
            color: #2D3748;
            font-size: 0.9rem;
        }

        .section-checkbox.assigned .section-name {
            color: #A0AEC0;
        }

        .section-details {
            color: #718096;
            font-size: 0.85rem;
        }

        .section-checkbox.assigned .section-details {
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

        /* Assigned Sections List */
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

        .sections-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .section-tag {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #F7FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .section-tag .section-code {
            font-weight: 600;
            color: #2D3748;
        }

        .section-tag .grade-level {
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

            .sections-grid {
                grid-template-columns: 1fr;
            }

            .teacher-header {
                flex-direction: column;
                gap: 1rem;
            }

            .sections-list {
                flex-direction: column;
            }

            .section-tag {
                justify-content: space-between;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="assignment-container">
                <div class="assignment-header">
                    <h2 class="assignment-title">Assign Advisers to Sections</h2>
                    <a href="{{ route('admin.gradelevel') }}" class="btn-assign" style="text-decoration:none; display:inline-block;">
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
                            <div class="stat-number">{{ $totalSections }}</div>
                            <div class="stat-label">Total Sections</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $sectionsWithAdviser }}</div>
                            <div class="stat-label">Assigned Sections</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $sectionsWithoutAdviser }}</div>
                            <div class="stat-label">Unassigned Sections</div>
                        </div>
                    </div>

                    <!-- Assignment Form -->
                    <div class="assignment-form">
                        <form action="{{ route('admin.advisers.assign.store') }}" method="POST" id="assignForm">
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
                                            @if($teacher->advised_sections_count > 0)
                                                - {{ $teacher->advised_sections_count }} section(s)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Section -->
                            <div class="filter-section">
                                <label class="form-label">
                                    <i class="fas fa-filter me-2"></i>Filter Sections by Grade Level
                                </label>
                                <div class="filter-buttons">
                                    <button type="button" class="filter-btn active" onclick="filterSections('all')">All</button>
                                    @foreach($gradeLevels as $gradeLevel)
                                        <button type="button" class="filter-btn" onclick="filterSections('{{ $gradeLevel->name }}')">
                                            {{ $gradeLevel->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-layer-group me-2"></i>Select Sections to Assign
                                <small class="text-muted">(Already assigned sections are disabled)</small>
                            </label>
                            <div class="sections-grid" id="sectionsContainer">
                                @foreach($gradeLevels as $gradeLevel)
                                    @foreach($gradeLevel->sections as $section)
                                        @php
                                            $isAssigned = $section->has_adviser;
                                            $assignedAdviser = $isAssigned && $section->adviser ? $section->adviser->name : null;
                                            $isSeniorHigh = str_contains($gradeLevel->name, '11') || str_contains($gradeLevel->name, '12');
                                        @endphp
                                        <label class="section-checkbox {{ $isAssigned ? 'assigned' : '' }}"
                                            data-grade="{{ $gradeLevel->name }}"
                                            data-assigned="{{ $isAssigned ? 'true' : 'false' }}">
                                            <input type="checkbox"
                                                name="section_ids[]"
                                                value="{{ $section->id }}"
                                                class="section-checkbox-input"
                                                {{ $isAssigned ? 'disabled' : '' }}>
                                            <div class="section-info">
                                                <div class="section-name">{{ $section->name }}</div>
                                                <div class="section-details">{{ $section->code }}</div>

                                                <!-- Track and Strand for Senior High -->
                                                @if($isSeniorHigh && $section->track && $section->strand)
                                                    <div class="track-strand-info">
                                                        <span class="track-badge">{{ $section->track->name ?? substr($section->track->name, 0, 3) }}</span>
                                                        <span class="strand-badge">{{ $section->strand->code }}</span>
                                                    </div>
                                                @endif

                                                <span class="grade-badge grade-{{ str_replace(' ', '', strtolower($gradeLevel->name)) }}">
                                                    {{ $gradeLevel->name }}
                                                </span>
                                                @if($isAssigned && $assignedAdviser)
                                                    <div class="assigned-teacher">
                                                        <i class="fas fa-user me-1"></i>Assigned to: {{ $assignedAdviser }}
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
                                @endforeach
                            </div>
                            <div class="mt-2 text-sm text-gray-600" id="selectionInfo">
                                Select a teacher and choose sections to assign
                            </div>
                        </div>

                        <style>
                        .track-strand-info {
                            display: flex;
                            gap: 4px;
                            margin: 4px 0;
                        }

                        .track-badge {
                            background: #A00028;
                            color: white;
                            padding: 2px 6px;
                            border-radius: 4px;
                            font-size: 0.65rem;
                            font-weight: 600;
                        }

                        .strand-badge {
                            background: #4A5568;
                            color: white;
                            padding: 2px 6px;
                            border-radius: 4px;
                            font-size: 0.65rem;
                            font-weight: 600;
                        }
                        </style>

                            <button type="submit" class="btn-assign" id="assignButton" disabled>
                                <i class="fas fa-user-tie me-2"></i>Assign Selected Sections
                            </button>
                        </form>
                    </div>

                    <!-- Currently Assigned Advisers -->
                    <div class="assigned-list">
                        <h3 class="assigned-title">
                            <i class="fas fa-list-check me-2"></i>Assigned Sections to Advisers
                        </h3>

                        @forelse($teachers as $teacher)
                            @if($teacher->advisedSections->count() > 0)
                                <div class="teacher-card">
                                    <div class="teacher-header">
                                        <div class="teacher-info">
                                            <h4>{{ $teacher->name }}</h4>
                                            <div class="teacher-id">{{ $teacher->teacher_id }}</div>
                                        </div>
                                        <div class="teacher-email">{{ $teacher->email }}</div>
                                    </div>

                                    <div class="sections-list">
                                        @foreach($teacher->advisedSections as $section)
                                            <div class="section-tag">
                                                <span class="section-code">{{ $section->code }}</span>
                                                <span class="section-name">{{ $section->name }}</span>
                                                <span class="grade-badge grade-{{ str_replace(' ', '', strtolower($section->gradeLevel->name)) }}">
                                                    {{ $section->gradeLevel->name }}
                                                </span>
                                                <form action="{{ route('admin.advisers.remove', $section->id) }}"
                                                      method="POST"
                                                      style="display: inline;"
                                                      onsubmit="return confirm('Remove {{ $section->name }} from {{ $teacher->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-remove" title="Remove Section">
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

                        @if($teachers->count() > 0 && $teachers->pluck('advisedSections')->flatten()->count() === 0)
                            <div class="empty-state">
                                <i class="fas fa-user-tie"></i>
                                <h3>No Assignments Yet</h3>
                                <p>No sections have been assigned to advisers yet. Use the form above to make assignments.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentFilter = 'all';

        // Filter sections by grade level
        function filterSections(gradeLevel) {
            currentFilter = gradeLevel;

            // Update filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter sections
            const sections = document.querySelectorAll('.section-checkbox');
            sections.forEach(section => {
                if (gradeLevel === 'all' || section.getAttribute('data-grade') === gradeLevel) {
                    section.style.display = 'flex';
                } else {
                    section.style.display = 'none';
                }
            });
        }

        // Update selection information
        function updateSelectionInfo() {
            const teacherSelect = document.getElementById('teacher_id');
            const selectedTeacher = teacherSelect.options[teacherSelect.selectedIndex]?.text || '';
            const checkedSections = document.querySelectorAll('input[name="section_ids[]"]:checked:not(:disabled)');

            const infoElement = document.getElementById('selectionInfo');

            if (!teacherSelect.value) {
                infoElement.textContent = 'Please select a teacher first';
                infoElement.style.color = '#EF4444';
            } else if (checkedSections.length === 0) {
                infoElement.textContent = `Selected teacher: ${selectedTeacher}. Choose sections to assign.`;
                infoElement.style.color = '#4A5568';
            } else {
                infoElement.textContent = `Ready to assign ${checkedSections.length} section(s) to ${selectedTeacher}`;
                infoElement.style.color = '#059669';
            }
        }

        // Update assign button state
        function updateAssignButton() {
            const teacherSelected = document.getElementById('teacher_id').value;
            const checkedSections = document.querySelectorAll('input[name="section_ids[]"]:checked:not(:disabled)');
            const assignButton = document.getElementById('assignButton');

            if (teacherSelected && checkedSections.length > 0) {
                assignButton.disabled = false;
                assignButton.innerHTML = `<i class="fas fa-user-tie me-2"></i>Assign ${checkedSections.length} Section(s)`;
            } else {
                assignButton.disabled = true;
                assignButton.innerHTML = `<i class="fas fa-user-tie me-2"></i>Assign Selected Sections`;
            }

            updateSelectionInfo();
        }

        // Form validation
        document.getElementById('assignForm').addEventListener('submit', function(e) {
            const teacherId = document.getElementById('teacher_id').value;
            const checkedSections = document.querySelectorAll('input[name="section_ids[]"]:checked:not(:disabled)');

            if (!teacherId) {
                e.preventDefault();
                alert('Please select a teacher.');
                return false;
            }

            if (checkedSections.length === 0) {
                e.preventDefault();
                alert('Please select at least one available section.');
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
            const sectionCheckboxes = document.querySelectorAll('input[name="section_ids[]"]');

            // Update button state when teacher or sections change
            teacherSelect.addEventListener('change', updateAssignButton);

            sectionCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateAssignButton);
            });

            updateAssignButton();
        });
    </script>
</x-app-layout>
