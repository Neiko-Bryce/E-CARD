<!-- Create Subject Modal -->
<div class="modal fade" id="createSubjectModal" tabindex="-1" aria-labelledby="createSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content subject-modal">
            <form action="{{ route('admin.subjects.store') }}" method="POST" id="createSubjectForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header subject-modal-header">
                    <h5 class="modal-title" id="createSubjectModalLabel">
                        <i class="fas fa-book me-2"></i>
                        Add New Subject
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body subject-modal-body">
                    <div class="container-fluid">
                        <!-- Subject Information Section -->
                        <div class="form-section mb-4">
                            <h6 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>
                                Subject Information
                            </h6>

                            <div class="row g-3">
                                <!-- First Row: Subject Type, Code, Name -->
                                <div class="col-md-2">
                                    <label for="subject_type" class="form-label">
                                        <i class="fas fa-tag me-2"></i>Subject Type

                                    </label>
                                    <select id="subject_type" name="subject_type" class="form-control subject-input" required>
                                        <option value="">Select Subject Type</option>
                                        <option value="core" {{ old('subject_type') == 'core' ? 'selected' : '' }}>Core Subject</option>
                                        <option value="applied" {{ old('subject_type') == 'applied' ? 'selected' : '' }}>Applied Subject</option>
                                        <option value="specialized" {{ old('subject_type') == 'specialized' ? 'selected' : '' }}>Specialized Subject</option>
                                    </select>
                                    @error('subject_type')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="subject_code" class="form-label">
                                        <i class="fas fa-code me-2"></i>Subject Code

                                    </label>
                                    <input type="text"
                                           class="form-control subject-input"
                                           id="subject_code"
                                           name="subject_code"
                                           value="{{ old('subject_code') }}"
                                           placeholder="MATH-101"
                                           required>
                                    @error('subject_code')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="subject_name" class="form-label">
                                        <i class="fas fa-book me-2"></i>Subject Name

                                    </label>
                                    <input type="text"
                                           class="form-control subject-input"
                                           id="subject_name"
                                           name="subject_name"
                                           value="{{ old('subject_name') }}"
                                           placeholder="Mathematics"
                                           required>
                                    @error('subject_name')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Second Row: Grade Level, Semester -->
                                <div class="col-md-6">
                                    <label for="grade_level_id" class="form-label">
                                        <i class="fas fa-graduation-cap me-2"></i>Grade Level

                                    </label>
                                    <select id="grade_level_id" name="grade_level_id" class="form-control subject-input" required>
                                        <option value="">Select Grade Level</option>
                                        @foreach($gradeLevels as $gradeLevel)
                                            <option value="{{ $gradeLevel->id }}" {{ old('grade_level_id') == $gradeLevel->id ? 'selected' : '' }}>
                                                {{ $gradeLevel->name }} ({{ $gradeLevel->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('grade_level_id')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="semester" class="form-label">
                                        <i class="fas fa-calendar-alt me-2"></i>Semester

                                    </label>
                                    <select id="semester" name="semester" class="form-control subject-input" required>
                                        <option value="">Select Semester</option>
                                        <option value="first" {{ old('semester') == 'first' ? 'selected' : '' }}>First Semester</option>
                                        <option value="second" {{ old('semester') == 'second' ? 'selected' : '' }}>Second Semester</option>
                                    </select>
                                    @error('semester')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Track and Strand Fields (Only for Grade 11-12) -->
                                <div class="col-md-6" id="trackField" style="display: none;">
                                    <label for="track_id" class="form-label">
                                        <i class="fas fa-road me-2"></i>Track
                                        <span class="text-muted">(Optional for core subjects)</span>
                                    </label>
                                    <select id="track_id" name="track_id" class="form-control subject-input">
                                        <option value="">Select Track (Optional)</option>
                                        <option value="">-- Common to All Tracks --</option>
                                        @foreach($tracks as $track)
                                            <option value="{{ $track->id }}" {{ old('track_id') == $track->id ? 'selected' : '' }}>
                                                {{ $track->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('track_id')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Leave blank for core subjects common to all tracks
                                    </small>
                                </div>

                                <div class="col-md-6" id="strandField" style="display: none;">
                                    <label for="strand_id" class="form-label">
                                        <i class="fas fa-link me-2"></i>Strand
                                        <span class="text-muted">(Optional)</span>
                                    </label>
                                    <select id="strand_id" name="strand_id" class="form-control subject-input">
                                        <option value="">Select Strand (Optional)</option>
                                    </select>
                                    @error('strand_id')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Select only for strand-specific subjects
                                    </small>
                                </div>

                                <!-- Subject Type Indicator -->
                                <div class="col-12" id="subjectTypeInfo" style="display: none;">
                                    <div class="alert alert-info py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-info-circle me-2 fs-5"></i>
                                            <span id="subjectTypeText" class="fw-medium"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sections Multi-select -->
                                <div class="col-12">
                                    <label for="sections" class="form-label">
                                        <i class="fas fa-layer-group me-2"></i>Assign to Sections
                                        <span class="text-muted">(Hold Ctrl/Cmd to select multiple sections)</span>
                                    </label>
                                    <select id="sections" name="sections[]" class="form-control subject-input" multiple style="min-height: 120px;">
                                        <!-- Options will be dynamically populated based on grade level selection -->
                                    </select>
                                    @error('sections')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Select the sections that will offer this subject. You can select multiple sections.
                                    </small>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-align-left me-2"></i>Description
                                        <span class="text-muted">(Optional)</span>
                                    </label>
                                    <textarea id="description"
                                              name="description"
                                              class="form-control subject-input"
                                              rows="4"
                                              placeholder="Enter detailed subject description, learning objectives, or other relevant information...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Maximum 500 characters
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer subject-modal-footer">
                    <button type="button"
                            class="btn btn-secondary-custom btn-lg"
                            data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-primary-custom btn-lg">
                        <i class="fas fa-plus me-2"></i>Create Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Your existing CSS styles remain the same */
    .subject-modal {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .subject-modal-header {
        background: linear-gradient(135deg, #A00028, #8B0022);
        color: white;
        border: none;
        padding: 1.75rem 2rem;
    }

    .subject-modal-header .modal-title {
        font-weight: 600;
        font-size: 1.35rem;
        display: flex;
        align-items: center;
    }

    .subject-modal-body {
        padding: 2rem;
        background: #FAFBFC;
        max-height: 70vh;
        overflow-y: auto;
    }

    .subject-modal-body::-webkit-scrollbar {
        width: 8px;
    }

    .subject-modal-body::-webkit-scrollbar-track {
        background: #F1F1F1;
        border-radius: 10px;
    }

    .subject-modal-body::-webkit-scrollbar-thumb {
        background: #A00028;
        border-radius: 10px;
    }

    .subject-modal-body::-webkit-scrollbar-thumb:hover {
        background: #8B0022;
    }

    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        color: #2D3748;
        font-weight: 600;
        font-size: 1.05rem;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #A00028;
        display: flex;
        align-items: center;
    }

    .section-title i {
        color: #A00028;
    }

    .form-label {
        font-weight: 500;
        color: #2D3748;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
    }

    .form-label i {
        color: #A00028;
        font-size: 0.9rem;
    }

    .subject-input {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E2E8F0;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .subject-input:focus {
        border-color: #A00028;
        box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1);
        outline: none;
    }

    .subject-input::placeholder {
        color: #A0AEC0;
    }

    .subject-modal-footer {
        border-top: 1px solid #E2E8F0;
        padding: 1.5rem 2rem;
        background: white;
        gap: 0.75rem;
    }

    .btn-secondary-custom {
        padding: 0.7rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        border: 1.5px solid #CBD5E0;
        background: white;
        color: #4A5568;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .btn-secondary-custom:hover {
        background: #F7FAFC;
        border-color: #A0AEC0;
        color: #2D3748;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .btn-primary-custom {
        padding: 0.7rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        background: linear-gradient(135deg, #A00028, #8B0022);
        border: none;
        color: white;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #8B0022, #750019);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(160, 0, 40, 0.3);
    }

    .text-muted {
        font-size: 0.85rem;
    }

    .alert-info {
        background-color: #F0F9FF;
        border: 1px solid #A00028;
        border-left: 4px solid #A00028;
    }

    @media (max-width: 768px) {
        .subject-modal-body {
            padding: 1.5rem;
            max-height: 60vh;
        }

        .form-section {
            padding: 1.25rem;
        }

        .section-title {
            font-size: 1rem;
        }

        .modal-dialog {
            margin: 0.5rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const gradeLevelSelect = document.getElementById('grade_level_id');
    const sectionsSelect = document.getElementById('sections');
    const trackField = document.getElementById('trackField');
    const strandField = document.getElementById('strandField');
    const trackSelect = document.getElementById('track_id');
    const strandSelect = document.getElementById('strand_id');
    const subjectTypeInfo = document.getElementById('subjectTypeInfo');
    const subjectTypeText = document.getElementById('subjectTypeText');

    // Store all sections in JS for filtering
    const allSections = [
        @foreach($sections as $section)
            {
                id: '{{ $section->id }}',
                grade_level_id: '{{ $section->grade_level_id }}',
                text: '{{ $section->gradeLevel->name }} - {{ $section->name }} ({{ $section->code }})',
                selected: {{ in_array($section->id, old('sections', [])) ? 'true' : 'false' }}
            },
        @endforeach
    ];

    // Store all strands for filtering
    const allStrands = [
        @foreach($strands as $strand)
            {
                id: '{{ $strand->id }}',
                track_id: '{{ $strand->track_id }}',
                name: '{{ $strand->name }}',
                code: '{{ $strand->code }}',
                text: '{{ $strand->name }} ({{ $strand->code }})'
            },
        @endforeach
    ];

    // Store grade levels for senior high detection
    const gradeLevels = [
        @foreach($gradeLevels as $gradeLevel)
            {
                id: '{{ $gradeLevel->id }}',
                name: '{{ $gradeLevel->name }}',
                code: '{{ $gradeLevel->code }}'
            },
        @endforeach
    ];

    function filterSections() {
        const selectedGradeLevel = gradeLevelSelect.value;
        sectionsSelect.innerHTML = '';
        let hasOption = false;

        if (selectedGradeLevel) {
            allSections.forEach(section => {
                if (section.grade_level_id === selectedGradeLevel) {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.text = section.text;
                    if (section.selected) option.selected = true;
                    sectionsSelect.appendChild(option);
                    hasOption = true;
                }
            });
        }

        // If no sections for grade, show a placeholder
        if (!hasOption) {
            const placeholder = document.createElement('option');
            placeholder.text = selectedGradeLevel ? 'No sections available for this grade level' : 'Please select a grade level first';
            placeholder.disabled = true;
            sectionsSelect.appendChild(placeholder);
        }
    }

    function showHideTrackStrandFields(gradeLevelId) {
        const selectedGrade = gradeLevels.find(grade => grade.id == gradeLevelId);
        const isSeniorHigh = selectedGrade && (selectedGrade.name.includes('11') || selectedGrade.name.includes('12'));

        if (isSeniorHigh) {
            trackField.style.display = 'block';
            strandField.style.display = 'block';
            subjectTypeInfo.style.display = 'block';
            updateSubjectTypeInfo();
        } else {
            trackField.style.display = 'none';
            strandField.style.display = 'none';
            subjectTypeInfo.style.display = 'none';
            trackSelect.value = '';
            strandSelect.innerHTML = '<option value="">Select Track First</option>';
        }
    }

    function filterStrands(trackId) {
        strandSelect.innerHTML = '<option value="">Select Strand (Optional)</option>';

        if (trackId) {
            let hasStrands = false;
            allStrands.forEach(strand => {
                if (strand.track_id == trackId) {
                    const option = document.createElement('option');
                    option.value = strand.id;
                    option.text = strand.text;
                    strandSelect.appendChild(option);
                    hasStrands = true;
                }
            });

            if (!hasStrands) {
                const placeholder = document.createElement('option');
                placeholder.text = 'No strands available for this track';
                placeholder.disabled = true;
                strandSelect.appendChild(placeholder);
            }
        }
        updateSubjectTypeInfo();
    }

    function updateSubjectTypeInfo() {
        const selectedGrade = gradeLevels.find(grade => grade.id == gradeLevelSelect.value);
        const trackId = trackSelect.value;
        const strandId = strandSelect.value;

        if (!selectedGrade) {
            subjectTypeInfo.style.display = 'none';
            return;
        }

        const isSeniorHigh = selectedGrade.name.includes('11') || selectedGrade.name.includes('12');

        if (!isSeniorHigh) {
            subjectTypeInfo.style.display = 'none';
            return;
        }

        let typeText = '';

        if (!trackId && !strandId) {
            typeText = 'This will be a <strong>Core Subject</strong> - available to all Grade ' + selectedGrade.name + ' students regardless of track.';
        } else if (trackId && !strandId) {
            const trackName = trackSelect.options[trackSelect.selectedIndex].text;
            typeText = 'This will be a <strong>Track-Specific Subject</strong> - available to all ' + trackName + ' students in Grade ' + selectedGrade.name + '.';
        } else if (trackId && strandId) {
            const trackName = trackSelect.options[trackSelect.selectedIndex].text;
            const strandName = strandSelect.options[strandSelect.selectedIndex].text;
            typeText = 'This will be a <strong>Strand-Specific Subject</strong> - available only to ' + strandName + ' students in ' + trackName + ', Grade ' + selectedGrade.name + '.';
        }

        subjectTypeText.innerHTML = typeText;
        subjectTypeInfo.style.display = 'block';
    }

    // Event Listeners
    gradeLevelSelect.addEventListener('change', function() {
        // Unselect all on grade change
        allSections.forEach(section => section.selected = false);
        filterSections();
        showHideTrackStrandFields(this.value);
    });

    trackSelect.addEventListener('change', function() {
        filterStrands(this.value);
    });

    strandSelect.addEventListener('change', function() {
        updateSubjectTypeInfo();
    });

    // Also update when track selection changes to empty
    trackSelect.addEventListener('change', function() {
        if (!this.value) {
            strandSelect.innerHTML = '<option value="">Select Strand (Optional)</option>';
        }
        updateSubjectTypeInfo();
    });

    // Initial setup
    filterSections();
    showHideTrackStrandFields(gradeLevelSelect.value);

    // If there's an old track value, populate strands
    @if(old('track_id'))
        filterStrands('{{ old('track_id') }}');
        strandSelect.value = '{{ old('strand_id') }}';
    @endif

    // Reset form when modal is closed
    document.getElementById('createSubjectModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('createSubjectForm').reset();

        // Clear any existing error messages
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.remove());

        // Remove error styling from inputs
        const inputs = document.querySelectorAll('.subject-input');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });

        // Reset track and strand fields
        trackField.style.display = 'none';
        strandField.style.display = 'none';
        subjectTypeInfo.style.display = 'none';
        trackSelect.value = '';
        strandSelect.innerHTML = '<option value="">Select Track First</option>';

        // Reset sections
        filterSections();
    });

    // Form validation
    document.getElementById('createSubjectForm').addEventListener('submit', function(e) {
        const subjectCode = document.getElementById('subject_code').value.trim();
        const subjectName = document.getElementById('subject_name').value.trim();
        const gradeLevel = document.getElementById('grade_level_id').value;
        const semester = document.getElementById('semester').value;
        const trackId = document.getElementById('track_id').value;
        const strandId = document.getElementById('strand_id').value;

        // Clear previous error messages
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.remove());

        let isValid = true;

        if (!subjectCode) {
            showError('subject_code', 'Subject code is required');
            isValid = false;
        }

        if (!subjectName) {
            showError('subject_name', 'Subject name is required');
            isValid = false;
        }

        if (!gradeLevel) {
            showError('grade_level_id', 'Please select a grade level');
            isValid = false;
        }

        if (!semester) {
            showError('semester', 'Please select a semester');
            isValid = false;
        }

        // Validate strand selection (if track is selected but strand is not)
        const selectedGrade = gradeLevels.find(grade => grade.id == gradeLevel);
        const isSeniorHigh = selectedGrade && (selectedGrade.name.includes('11') || selectedGrade.name.includes('12'));

        if (isSeniorHigh && trackId && !strandId) {
            // This is allowed - track-specific but not strand-specific
        }

        if (isSeniorHigh && !trackId && strandId) {
            showError('track_id', 'Please select a track first before selecting a strand');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;

        field.classList.add('is-invalid');
        field.parentNode.appendChild(errorDiv);
    }
});
</script>
