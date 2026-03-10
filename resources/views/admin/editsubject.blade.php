<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content subject-modal">
            <form action="" method="POST" id="editSubjectForm">
                @csrf
                @method('PUT')

                <!-- Modal Header -->
                <div class="modal-header subject-modal-header">
                    <h5 class="modal-title" id="editSubjectModalLabel">
                        <i class="fas fa-edit me-2"></i>
                        Edit Subject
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
                                    <label for="edit_subject_type" class="form-label">
                                        <i class="fas fa-tag me-2"></i>Subject Type

                                    </label>
                                    <select id="edit_subject_type" name="subject_type" class="form-control subject-input" required>
                                        <option value="">Select Subject Type</option>
                                        <option value="core">Core Subject</option>
                                        <option value="applied">Applied Track</option>
                                        <option value="specialized">Specialized Subject</option>
                                    </select>
                                    @error('subject_type')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="edit_subject_code" class="form-label">
                                        <i class="fas fa-code me-2"></i>Subject Code

                                    </label>
                                    <input type="text"
                                           class="form-control subject-input"
                                           id="edit_subject_code"
                                           name="subject_code"
                                           placeholder="e.g., MATH-101"
                                           required>
                                    @error('subject_code')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-5">
                                    <label for="edit_subject_name" class="form-label">
                                        <i class="fas fa-book me-2"></i>Subject Name

                                    </label>
                                    <input type="text"
                                           class="form-control subject-input"
                                           id="edit_subject_name"
                                           name="subject_name"
                                           placeholder="e.g., Mathematics"
                                           required>
                                    @error('subject_name')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Second Row: Grade Level, Semester -->
                                <div class="col-md-6">
                                    <label for="edit_grade_level_id" class="form-label">
                                        <i class="fas fa-graduation-cap me-2"></i>Grade Level

                                    </label>
                                    <select id="edit_grade_level_id" name="grade_level_id" class="form-control subject-input" required>
                                        <option value="">Select Grade Level</option>
                                        @foreach($gradeLevels as $gradeLevel)
                                            <option value="{{ $gradeLevel->id }}">
                                                {{ $gradeLevel->name }} ({{ $gradeLevel->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('grade_level_id')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="edit_semester" class="form-label">
                                        <i class="fas fa-calendar-alt me-2"></i>Semester

                                    </label>
                                    <select id="edit_semester" name="semester" class="form-control subject-input" required>
                                        <option value="">Select Semester</option>
                                        <option value="first">First Semester</option>
                                        <option value="second">Second Semester</option>
                                    </select>
                                    @error('semester')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Track and Strand Fields (Only for Grade 11-12) -->
                                <div class="col-md-6" id="edit_trackField" style="display: none;">
                                    <label for="edit_track_id" class="form-label">
                                        <i class="fas fa-road me-2"></i>Track
                                        <span class="text-muted">(Optional for core subjects)</span>
                                    </label>
                                    <select id="edit_track_id" name="track_id" class="form-control subject-input">
                                        <option value="">Select Track (Optional)</option>
                                        <option value="">-- Common to All Tracks --</option>
                                        @foreach($tracks as $track)
                                            <option value="{{ $track->id }}">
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

                                <div class="col-md-6" id="edit_strandField" style="display: none;">
                                    <label for="edit_strand_id" class="form-label">
                                        <i class="fas fa-link me-2"></i>Strand
                                        <span class="text-muted">(Optional)</span>
                                    </label>
                                    <select id="edit_strand_id" name="strand_id" class="form-control subject-input">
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
                                <div class="col-12" id="edit_subjectTypeInfo" style="display: none;">
                                    <div class="alert alert-info py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-info-circle me-2 fs-5"></i>
                                            <span id="edit_subjectTypeText" class="fw-medium"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sections Multi-select -->
                                <div class="col-12">
                                    <label for="edit_sections" class="form-label">
                                        <i class="fas fa-layer-group me-2"></i>Assign to Sections
                                        <span class="text-muted">(Hold Ctrl/Cmd to select multiple sections)</span>
                                    </label>
                                    <select id="edit_sections" name="sections[]" class="form-control subject-input" multiple style="min-height: 120px;">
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
                                    <label for="edit_description" class="form-label">
                                        <i class="fas fa-align-left me-2"></i>Description
                                        <span class="text-muted">(Optional)</span>
                                    </label>
                                    <textarea id="edit_description"
                                              name="description"
                                              class="form-control subject-input"
                                              rows="4"
                                              placeholder="Enter detailed subject description, learning objectives, or other relevant information..."></textarea>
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
                        <i class="fas fa-save me-2"></i>Update Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Use the same styles as create subject modal */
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

    /* Custom Scrollbar */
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

    /* Form Sections */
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

    /* Form Labels */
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

    /* Form Inputs */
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

    /* Modal Footer */
    .subject-modal-footer {
        border-top: 1px solid #E2E8F0;
        padding: 1.5rem 2rem;
        background: white;
        gap: 0.75rem;
    }

    /* Buttons */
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

    /* Required Field Indicator */
    .text-danger {
        color: #E53E3E !important;
    }

    /* Error Message Styling */
    .error-message {
        color: #E53E3E;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        font-weight: 500;
    }

    /* Responsive Design */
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
    const editModal = document.getElementById('editSubjectModal');
    const editForm = document.getElementById('editSubjectForm');
    let currentSubjectId = null;

    // Store all sections for filtering
    const allSections = [
        @foreach($sections as $section)
        {
            id: '{{ $section->id }}',
            grade_level_id: '{{ $section->grade_level_id }}',
            text: '{{ $section->gradeLevel->name }} - {{ $section->name }} ({{ $section->code }})'
        },
        @endforeach
    ];

    // Function to filter sections based on grade level
    function filterSections(gradeLevelId, selectedSections = []) {
        const sectionsSelect = document.getElementById('edit_sections');
        sectionsSelect.innerHTML = '';

        if (gradeLevelId) {
            const filteredSections = allSections.filter(section =>
                section.grade_level_id == gradeLevelId
            );

            if (filteredSections.length > 0) {
                filteredSections.forEach(section => {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.text = section.text;

                    // Check if this section should be selected
                    if (selectedSections.includes(section.id.toString()) ||
                        selectedSections.includes(parseInt(section.id))) {
                        option.selected = true;
                    }
                    sectionsSelect.appendChild(option);
                });
            } else {
                const placeholder = document.createElement('option');
                placeholder.text = 'No sections available for this grade level';
                placeholder.disabled = true;
                sectionsSelect.appendChild(placeholder);
            }
        } else {
            const placeholder = document.createElement('option');
            placeholder.text = 'Please select a grade level first';
            placeholder.disabled = true;
            sectionsSelect.appendChild(placeholder);
        }
    }

    // Event listener for edit modal show
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        // Extract subject data from button attributes
        currentSubjectId = button.getAttribute('data-subject-id');
        const subjectCode = button.getAttribute('data-subject-code');
        const subjectName = button.getAttribute('data-subject-name');
        const subjectType = button.getAttribute('data-subject-type');
        const gradeLevelId = button.getAttribute('data-grade-level-id');
        const semester = button.getAttribute('data-semester');
        const description = button.getAttribute('data-description');
        const sections = JSON.parse(button.getAttribute('data-sections') || '[]');

        console.log('Loading subject data:', {
            subjectCode,
            subjectName,
            gradeLevelId,
            semester,
            description,
            sections
        });

        // Populate form fields
        document.getElementById('edit_subject_name').value = subjectName || '';
        document.getElementById('edit_subject_code').value = subjectCode || '';
        document.getElementById('edit_subject_type').value = subjectType || '';
        document.getElementById('edit_grade_level_id').value = gradeLevelId || '';
        document.getElementById('edit_semester').value = semester || '';
        document.getElementById('edit_description').value = description || '';

        // Update form action with the correct subject ID
        if (currentSubjectId) {
            editForm.action = `/admin/subjects/${currentSubjectId}`;
        }

        // Filter and populate sections based on selected grade level
        filterSections(gradeLevelId, sections);

        // Clear any previous error messages
        const errorMessages = document.querySelectorAll('#editSubjectModal .error-message');
        errorMessages.forEach(error => error.remove());

        // Remove error styling
        const inputs = document.querySelectorAll('#editSubjectModal .subject-input');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });
    });

    // Event listener for grade level change
    document.getElementById('edit_grade_level_id').addEventListener('change', function() {
        const selectedGradeLevelId = this.value;
        // When grade level changes, clear sections selection
        filterSections(selectedGradeLevelId, []);
    });

    // Reset form when modal is hidden
    editModal.addEventListener('hidden.bs.modal', function () {
        editForm.reset();
        currentSubjectId = null;

        // Clear error messages
        const errorMessages = document.querySelectorAll('#editSubjectModal .error-message');
        errorMessages.forEach(error => error.remove());

        // Remove error styling
        const inputs = document.querySelectorAll('#editSubjectModal .subject-input');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });

        // Clear sections select
        const sectionsSelect = document.getElementById('edit_sections');
        sectionsSelect.innerHTML = '<option value="">Please select a grade level first</option>';
    });

    // Form validation
    editForm.addEventListener('submit', function(e) {
        const subjectCode = document.getElementById('edit_subject_code').value.trim();
        const subjectName = document.getElementById('edit_subject_name').value.trim();
        const gradeLevel = document.getElementById('edit_grade_level_id').value;
        const semester = document.getElementById('edit_semester').value;

        // Clear previous error messages
        const errorMessages = document.querySelectorAll('#editSubjectModal .error-message');
        errorMessages.forEach(error => error.remove());

        // Remove error styling
        const inputs = document.querySelectorAll('#editSubjectModal .subject-input');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });

        let isValid = true;

        if (!subjectCode) {
            showError('edit_subject_code', 'Subject code is required');
            isValid = false;
        }

        if (!subjectName) {
            showError('edit_subject_name', 'Subject name is required');
            isValid = false;
        }

        if (!track) {
            showError('edit_subject_track', 'Track is required');
            isValid = false;
        }

        if (!gradeLevel) {
            showError('edit_grade_level_id', 'Please select a grade level');
            isValid = false;
        }

        if (!subjectType) {
            showError('edit_subject_type', 'Please select a subject type');
            isValid = false;
        }

        if (!semester) {
            showError('edit_semester', 'Please select a semester');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        } else {
            // Show loading state
            const submitButton = editForm.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
            submitButton.disabled = true;

            // Re-enable after 3 seconds if still on page (safety measure)
            setTimeout(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }, 3000);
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
