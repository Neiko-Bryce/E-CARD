<!-- Create Student Modal -->
<div class="modal fade" id="createStudentModal" tabindex="-1" aria-labelledby="createStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content teacher-modal">
            <form action="{{ route('admin.students.store') }}" method="POST" id="createStudentForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header teacher-modal-header">
                    <h5 class="modal-title" id="createStudentModalLabel">
                        <i class="fas fa-user-graduate me-2"></i>
                        Enroll New Student
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body teacher-modal-body">
                    <div class="row">
                        <!-- Left Column - Personal & Academic Info -->
                        <div class="col-lg-6">
                            <!-- Personal Information Section -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fas fa-user-circle me-2"></i>
                                    Personal Information
                                </h6>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="student_lrn" class="form-label">
                                            <i class="fas fa-id-card me-2"></i>LRN Number

                                        </label>
                                        <input type="text"
                                            class="form-control teacher-input"
                                            id="student_lrn"
                                            name="lrn_number"
                                            placeholder="Enter LRN number"
                                            required>
                                        <div class="invalid-feedback">
                                            Please provide a valid LRN number.
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="student_name" class="form-label">
                                            <i class="fas fa-user me-2"></i>Full Name

                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="student_name"
                                               name="name"
                                               placeholder="Enter student's full name"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="student_bdate" class="form-label">
                                            <i class="fas fa-calendar me-2"></i>Birth Date

                                        </label>
                                        <input type="date"
                                               class="form-control teacher-input"
                                               id="student_bdate"
                                               name="bdate"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="student_sex" class="form-label">
                                            <i class="fas fa-venus-mars me-2"></i>Sex

                                        </label>
                                        <select id="student_sex" name="sex" class="form-control teacher-input" required>
                                            <option value="">Select Sex</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="student_grade" class="form-label">
                                            <i class="fas fa-graduation-cap me-2"></i>Grade Level

                                        </label>
                                        <select id="student_grade" name="grade_level_id" class="form-control teacher-input" required>
                                            <option value="">Select Grade Level</option>
                                            @foreach($gradeLevels as $gradeLevel)
                                                <option value="{{ $gradeLevel->id }}">{{ $gradeLevel->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Track and Strand Fields -->
                                    <div class="col-md-6" id="trackField" style="display: none;">
                                        <label for="student_track" class="form-label">
                                            <i class="fas fa-road me-2"></i>Track

                                        </label>
                                        <select id="student_track" name="track_id" class="form-control teacher-input">
                                            <option value="">Select Track</option>
                                            @foreach($tracks as $track)
                                                <option value="{{ $track->id }}">{{ $track->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" id="strandField" style="display: none;">
                                        <label for="student_strand" class="form-label">
                                            <i class="fas fa-link me-2"></i>Strand

                                        </label>
                                        <select id="student_strand" name="strand_id" class="form-control teacher-input">
                                            <option value="">Select Track First</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="student_section" class="form-label">
                                            <i class="fas fa-layer-group me-2"></i>Section

                                        </label>
                                        <select id="student_section" name="section_id" class="form-control teacher-input" required disabled>
                                            <option value="">Select Grade Level First</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="student_school_year" class="form-label">
                                            <i class="fas fa-calendar me-2"></i>School Year

                                        </label>
                                        <input list="schoolYears"
                                               id="student_school_year"
                                               name="school_year"
                                               class="form-control teacher-input"
                                               placeholder="e.g. 2024-2025"
                                               required>
                                        <datalist id="schoolYears">
                                            <option value="2023-2024">
                                            <option value="2024-2025">
                                            <option value="2025-2026">
                                            <option value="2026-2027">
                                        </datalist>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Information Section -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Academic Information
                                </h6>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="student_semester" class="form-label">
                                            <i class="fas fa-clock me-2"></i>Semester

                                        </label>
                                        <select id="student_semester" name="semester" class="form-control teacher-input" required>
                                            <option value="">Select Semester</option>
                                            <option value="first">First Semester</option>
                                            <option value="second">Second Semester</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="fas fa-list-check me-2"></i>Available Subjects
                                        </label>
                                        <div style="max-height: 150px; overflow-y: auto; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; background: white;">
                                            <div id="subjectsPreview" class="text-center text-muted py-3">
                                                <i class="fas fa-graduation-cap me-2"></i>
                                                Select grade level and semester to view available subjects
                                            </div>
                                            <div id="subjectsList" class="row" style="display: none;">
                                                <!-- Subjects will be populated here by JavaScript -->
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            These subjects will be automatically assigned upon enrollment
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Contact & Account Info -->
                        <div class="col-lg-6">
                            <!-- Contact Information Section -->
                            <div class="form-section mb-4">
                                <h6 class="section-title">
                                    <i class="fas fa-address-card me-2"></i>
                                    Contact Information
                                </h6>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="student_email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email Address

                                        </label>
                                        <input type="email"
                                               class="form-control teacher-input"
                                               id="student_email"
                                               name="email"
                                               placeholder="student@example.com"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="student_phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Phone Number
                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="student_phone"
                                               name="phone_number"
                                               placeholder="Enter phone number">
                                    </div>

                                    <div class="col-12">
                                        <label for="student_address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>Address

                                        </label>
                                        <textarea class="form-control teacher-input"
                                                  id="student_address"
                                                  name="address"
                                                  rows="3"
                                                  placeholder="Enter complete address"
                                                  required></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Security Section -->
                            <div class="form-section">
                                <h6 class="section-title">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    Account Security
                                </h6>

                                <input type="hidden" name="role" value="Student">

                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="row align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label">
                                                    <i class="fas fa-lock me-2"></i>Generate Password

                                                </label>
                                                <button type="button" class="btn btn-primary-custom w-100" onclick="generatePassword()">
                                                    <i class="fas fa-key me-1"></i>Generate
                                                </button>
                                            </div>

                                            <div class="col-md-8">
                                                <label for="student_password" class="form-label">
                                                    <i class="fas fa-lock me-2"></i>Generated Password

                                                </label>
                                                <div class="password-input-wrapper">
                                                    <input type="password"
                                                        class="form-control teacher-input"
                                                        id="student_password"
                                                        name="password"
                                                        placeholder="Password will appear here after generation"
                                                        required
                                                        readonly>
                                                    <input type="hidden" id="student_password_confirmation" name="password_confirmation">
                                                    <button type="button" class="password-toggle" onclick="toggleStudentPassword('student_password')">
                                                        <i class="fas fa-eye" id="student_password-icon"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Section -->
                            <div class="form-section">
                                <h6 class="section-title">
                                    <i class="fas fa-eye me-2"></i>
                                    Enrollment Preview
                                </h6>
                                <div id="enrollmentPreview" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                                    <p>Fill out the form to see enrollment preview</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer teacher-modal-footer">
                    <button type="button"
                            class="btn btn-secondary-custom"
                            data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-primary-custom">
                        <i class="fas fa-user-plus me-2"></i>Enroll Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .teacher-modal {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .teacher-modal-header {
        background: linear-gradient(135deg, #A00028, #8B0022);
        color: white;
        border: none;
        padding: 1.75rem 2rem;
    }

    .teacher-modal-header .modal-title {
        font-weight: 600;
        font-size: 1.35rem;
        display: flex;
        align-items: center;
    }

    .teacher-modal-body {
        padding: 2rem;
        background: #FAFBFC;
        max-height: 80vh;
        overflow-y: auto;
    }

    .teacher-modal-body::-webkit-scrollbar {
        width: 8px;
    }

    .teacher-modal-body::-webkit-scrollbar-track {
        background: #F1F1F1;
        border-radius: 10px;
    }

    .teacher-modal-body::-webkit-scrollbar-thumb {
        background: #A00028;
        border-radius: 10px;
    }

    .teacher-modal-body::-webkit-scrollbar-thumb:hover {
        background: #8B0022;
    }

    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        height: fit-content;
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

    .teacher-input {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E2E8F0;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .teacher-input:focus {
        border-color: #A00028;
        box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1);
        outline: none;
    }

    .teacher-input::placeholder {
        color: #A0AEC0;
    }

    .password-input-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #718096;
        cursor: pointer;
        padding: 0.5rem;
        transition: color 0.2s ease;
    }

    .password-toggle:hover {
        color: #A00028;
    }

    .subject-preview-item {
        background: #F7FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .teacher-modal-footer {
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

    .btn-add-user {
        background: #A00028;
        color: white;
        border: none;
        padding: 0.7rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-add-user:hover {
        background: #8B0022;
        transform: translateY(-1px);
    }

    /* Track & Strand specific styles */
    .track-strand-info {
        background: #F0F9FF;
        border-left: 4px solid #A00028;
        padding: 0.75rem;
        margin: 0.5rem 0;
        border-radius: 4px;
        font-size: 0.9rem;
    }

    @media (max-width: 1200px) {
        .modal-dialog {
            margin: 1rem;
        }

        .teacher-modal-body {
            padding: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .modal-dialog {
            margin: 0.5rem;
        }

        .teacher-modal-body {
            padding: 1rem;
        }

        .form-section {
            padding: 1.25rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Store all data for filtering
    const allSections = [
        @foreach($sections as $section)
        {
            id: '{{ $section->id }}',
            grade_level_id: '{{ $section->grade_level_id }}',
            name: '{{ $section->name }}',
            code: '{{ $section->code }}',
            text: '{{ $section->name }} ({{ $section->code }})'
        },
        @endforeach
    ];

    const allSubjects = [
        @foreach($subjects as $subject)
        {
            id: '{{ $subject->id }}',
            grade_level_id: '{{ $subject->grade_level_id }}',
            semester: '{{ $subject->semester }}',
            track_id: '{{ $subject->track_id }}',
            strand_id: '{{ $subject->strand_id }}',
            subject_code: '{{ $subject->subject_code }}',
            subject_name: '{{ $subject->subject_name }}',
            grade_level_name: '{{ $subject->gradeLevel->name ?? '' }}',
            track_name: '{{ $subject->track->name ?? '' }}',
            strand_name: '{{ $subject->strand->name ?? '' }}'
        },
        @endforeach
    ];

    const allTracks = [
        @foreach($tracks as $track)
        {
            id: '{{ $track->id }}',
            name: '{{ $track->name }}'
        },
        @endforeach
    ];

    const allStrands = [
        @foreach($strands as $strand)
        {
            id: '{{ $strand->id }}',
            track_id: '{{ $strand->track_id }}',
            name: '{{ $strand->name }}',
            code: '{{ $strand->code }}'
        },
        @endforeach
    ];

    // Track and Strand Functions
    function showHideTrackStrandFields(gradeLevelId) {
        const trackField = document.getElementById('trackField');
        const strandField = document.getElementById('strandField');
        const gradeLevelSelect = document.getElementById('student_grade');
        const gradeLevelName = gradeLevelSelect.options[gradeLevelSelect.selectedIndex].text;

        const isSeniorHigh = gradeLevelName.includes('11') || gradeLevelName.includes('12');

        if (isSeniorHigh) {
            trackField.style.display = 'block';
            strandField.style.display = 'block';
            document.getElementById('student_track').setAttribute('required', 'required');
            document.getElementById('student_strand').setAttribute('required', 'required');
        } else {
            trackField.style.display = 'none';
            strandField.style.display = 'none';
            document.getElementById('student_track').removeAttribute('required');
            document.getElementById('student_strand').removeAttribute('required');
            document.getElementById('student_track').value = '';
            document.getElementById('student_strand').innerHTML = '<option value="">Select Track First</option>';
        }
    }

    function hideTrackStrandFields() {
        const trackField = document.getElementById('trackField');
        const strandField = document.getElementById('strandField');
        trackField.style.display = 'none';
        strandField.style.display = 'none';
        document.getElementById('student_track').removeAttribute('required');
        document.getElementById('student_strand').removeAttribute('required');
    }

    function filterStrands(trackId) {
        const strandSelect = document.getElementById('student_strand');
        strandSelect.innerHTML = '';

        if (trackId) {
            let hasStrands = false;
            allStrands.forEach(strand => {
                if (strand.track_id == trackId) {
                    const option = document.createElement('option');
                    option.value = strand.id;
                    option.text = `${strand.name} (${strand.code})`;
                    strandSelect.appendChild(option);
                    hasStrands = true;
                }
            });

            if (!hasStrands) {
                const placeholder = document.createElement('option');
                placeholder.text = 'No strands available for this track';
                placeholder.disabled = true;
                placeholder.value = '';
                strandSelect.appendChild(placeholder);
            }
        } else {
            const placeholder = document.createElement('option');
            placeholder.text = 'Select Track First';
            placeholder.disabled = true;
            placeholder.value = '';
            strandSelect.appendChild(placeholder);
        }
    }

    // Enhanced filterSubjects function to handle track and strand filtering
    function filterSubjects(gradeLevelId) {
        const semesterSelect = document.getElementById('student_semester');
        const selectedSemester = semesterSelect ? semesterSelect.value : '';
        const trackSelect = document.getElementById('student_track');
        const selectedTrack = trackSelect ? trackSelect.value : '';
        const strandSelect = document.getElementById('student_strand');
        const selectedStrand = strandSelect ? strandSelect.value : '';

        const subjectsPreview = document.getElementById('subjectsPreview');
        const subjectsList = document.getElementById('subjectsList');

        subjectsPreview.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading subjects...';
        subjectsPreview.style.display = 'block';
        subjectsList.style.display = 'none';

        let hasSubjects = false;
        const filteredSubjects = [];

        if (gradeLevelId && selectedSemester) {
            // Check if this is senior high (Grade 11-12)
            const gradeLevelSelect = document.getElementById('student_grade');
            const gradeLevelName = gradeLevelSelect.options[gradeLevelSelect.selectedIndex].text;
            const isSeniorHigh = gradeLevelName.includes('11') || gradeLevelName.includes('12');

            allSubjects.forEach(subject => {
                // Check if subject matches grade level and semester
                if (subject.grade_level_id == gradeLevelId && subject.semester === selectedSemester) {

                    if (isSeniorHigh) {
                        // For senior high, filter by track and strand
                        const subjectMatchesTrack = !subject.track_id || subject.track_id == selectedTrack;
                        const subjectMatchesStrand = !subject.strand_id || subject.strand_id == selectedStrand;

                        if (subjectMatchesTrack && subjectMatchesStrand) {
                            filteredSubjects.push(subject);
                            hasSubjects = true;
                        }
                    } else {
                        // For junior high (Grade 7-10), no track/strand filtering needed
                        filteredSubjects.push(subject);
                        hasSubjects = true;
                    }
                }
            });
        }

        if (hasSubjects) {
            displaySubjects(filteredSubjects);
        } else {
            let message = '<i class="fas fa-book me-2"></i>';

            if (!gradeLevelId) {
                message += 'Please select a grade level';
            } else if (!selectedSemester) {
                message += 'Please select a semester';
            } else {
                const gradeLevelSelect = document.getElementById('student_grade');
                const gradeLevelName = gradeLevelSelect.options[gradeLevelSelect.selectedIndex].text;
                const isSeniorHigh = gradeLevelName.includes('11') || gradeLevelName.includes('12');

                if (isSeniorHigh && (!selectedTrack || !selectedStrand)) {
                    message += 'Please select track and strand to view subjects';
                } else {
                    message += `No subjects available for this selection`;
                }
            }

            subjectsPreview.innerHTML = message;
            subjectsList.style.display = 'none';
        }
    }

    function displaySubjects(subjects) {
        const subjectsPreview = document.getElementById('subjectsPreview');
        const subjectsList = document.getElementById('subjectsList');
        subjectsPreview.style.display = 'none';
        subjectsList.style.display = 'block';
        subjectsList.innerHTML = '';

        subjects.forEach(subject => {
            let specializationInfo = '';
            if (subject.track_name || subject.strand_name) {
                specializationInfo = `
                    <div class="text-info mt-1" style="font-size: 0.7rem;">
                        <i class="fas fa-tag me-1"></i>
                        ${subject.track_name ? subject.track_name : ''}${subject.track_name && subject.strand_name ? ' - ' : ''}${subject.strand_name ? subject.strand_name : ''}
                    </div>
                `;
            }

            const subjectCol = document.createElement('div');
            subjectCol.className = 'col-md-12 mb-2';
            subjectCol.innerHTML = `
                <div class="subject-preview-item">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size: 0.85rem;">${subject.subject_name}</div>
                            <div class="text-muted" style="font-size: 0.8rem;">${subject.subject_code}</div>
                            ${specializationInfo}
                        </div>
                        <span class="badge bg-primary ms-2" style="font-size: 0.7rem;">${subject.grade_level_name}</span>
                    </div>
                </div>
            `;
            subjectsList.appendChild(subjectCol);
        });
    }

    function filterSections(gradeLevelId) {
        const sectionSelect = document.getElementById('student_section');
        sectionSelect.innerHTML = '';

        let hasOption = false;
        if (gradeLevelId) {
            allSections.forEach(section => {
                if (section.grade_level_id == gradeLevelId) {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.text = section.text;
                    sectionSelect.appendChild(option);
                    hasOption = true;
                }
            });
        }

        if (!hasOption) {
            const placeholder = document.createElement('option');
            placeholder.text = gradeLevelId ? 'No sections available' : 'Select Grade Level First';
            placeholder.disabled = true;
            placeholder.value = '';
            sectionSelect.appendChild(placeholder);
            sectionSelect.disabled = true;
        } else {
            sectionSelect.disabled = false;
        }
    }

    function resetSections() {
        const sectionSelect = document.getElementById('student_section');
        sectionSelect.innerHTML = '<option value="">Select Grade Level First</option>';
        sectionSelect.disabled = true;
    }

    function resetSubjectsPreview() {
        const subjectsPreview = document.getElementById('subjectsPreview');
        const subjectsList = document.getElementById('subjectsList');
        subjectsPreview.innerHTML = '<i class="fas fa-graduation-cap me-2"></i>Select grade level and semester to view available subjects';
        subjectsPreview.style.display = 'block';
        subjectsList.style.display = 'none';
        subjectsList.innerHTML = '';
    }

    // Enrollment Preview Function
    function updateEnrollmentPreview() {
        const preview = document.getElementById('enrollmentPreview');
        const name = document.getElementById('student_name').value;
        const lrn = document.getElementById('student_lrn').value;
        const grade = document.getElementById('student_grade');
        const gradeText = grade.options[grade.selectedIndex].text;
        const section = document.getElementById('student_section');
        const sectionText = section.options[section.selectedIndex].text;
        const track = document.getElementById('student_track');
        const trackText = track.options[track.selectedIndex].text;
        const strand = document.getElementById('student_strand');
        const strandText = strand.options[strand.selectedIndex].text;
        const semester = document.getElementById('student_semester');
        const semesterText = semester.options[semester.selectedIndex].text;

        if (!name && !lrn) {
            preview.innerHTML = `
                <i class="fas fa-info-circle fa-2x mb-3 text-muted"></i>
                <p class="text-muted">Fill out the form to see enrollment preview</p>
            `;
            return;
        }

        let previewHTML = `
            <div class="text-start">
                <h6 class="mb-3" style="color: #A00028;">Enrollment Summary</h6>
                <div class="mb-2">
                    <strong>Student:</strong> ${name || 'Not specified'}
                </div>
                <div class="mb-2">
                    <strong>LRN:</strong> ${lrn || 'Not specified'}
                </div>
                <div class="mb-2">
                    <strong>Grade Level:</strong> ${gradeText || 'Not selected'}
                </div>
        `;

        if (trackText && trackText !== 'Select Track' && strandText && strandText !== 'Select Track First') {
            previewHTML += `
                <div class="mb-2">
                    <strong>Track & Strand:</strong> ${trackText} - ${strandText}
                </div>
            `;
        }

        previewHTML += `
                <div class="mb-2">
                    <strong>Section:</strong> ${sectionText || 'Not selected'}
                </div>
                <div class="mb-2">
                    <strong>Semester:</strong> ${semesterText || 'Not selected'}
                </div>
            </div>
        `;

        preview.innerHTML = previewHTML;
    }

    function resetEnrollmentPreview() {
        const preview = document.getElementById('enrollmentPreview');
        preview.innerHTML = `
            <i class="fas fa-info-circle fa-2x mb-3 text-muted"></i>
            <p class="text-muted">Fill out the form to see enrollment preview</p>
        `;
    }

    // Fixed Password Generation Function
    function generatePassword() {
        const length = 8;
        const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        let password = "";


        password += getRandomChar("ABCDEFGHIJKLMNOPQRSTUVWXYZ"); // uppercase
        password += getRandomChar("0123456789"); // number


        // Fill the rest randomly
        for (let i = password.length; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }

        // Shuffle the password
        password = password.split('').sort(() => Math.random() - 0.5).join('');

        document.getElementById('student_password').value = password;
        document.getElementById('student_password_confirmation').value = password;

        // Show success message
        showNotification('Password generated successfully!', 'success');
    }

    function getRandomChar(characters) {
        return characters.charAt(Math.floor(Math.random() * characters.length));
    }

    function toggleStudentPassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId + '-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Event Listeners
    document.getElementById('student_grade').addEventListener('change', function() {
        const selectedGrade = this.value;
        if (selectedGrade) {
            filterSections(selectedGrade);
            filterSubjects(selectedGrade);
            showHideTrackStrandFields(selectedGrade);
            updateEnrollmentPreview();
        } else {
            resetSections();
            resetSubjectsPreview();
            hideTrackStrandFields();
            resetEnrollmentPreview();
        }
    });

    document.getElementById('student_track').addEventListener('change', function() {
        const trackId = this.value;
        filterStrands(trackId);
        filterSubjects(document.getElementById('student_grade').value);
        updateEnrollmentPreview();
    });

    document.getElementById('student_strand').addEventListener('change', function() {
        filterSubjects(document.getElementById('student_grade').value);
        updateEnrollmentPreview();
    });

    document.getElementById('student_semester').addEventListener('change', function() {
        const gradeLevelId = document.getElementById('student_grade').value;
        if (gradeLevelId) {
            filterSubjects(gradeLevelId);
        }
        updateEnrollmentPreview();
    });

    document.getElementById('student_section').addEventListener('change', updateEnrollmentPreview);

    // Add input event listeners for real-time preview
    ['student_name', 'student_lrn', 'student_email'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateEnrollmentPreview);
    });

    // Set default school year
    (function() {
        const now = new Date();
        const y = now.getFullYear();
        const m = now.getMonth() + 1;
        const startYear = (m >= 6) ? y : y - 1;
        const defaultYear = `${startYear}-${startYear + 1}`;
        const el = document.getElementById('student_school_year');
        if (el && !el.value) el.value = defaultYear;
    })();

    // Form submission handler

// SIMPLER FORM SUBMISSION - Use this if fetch doesn't work
document.getElementById('createStudentForm').addEventListener('submit', function(e) {
    // Basic validation
    const requiredFields = [
        'student_lrn', 'student_name', 'student_bdate', 'student_sex',
        'student_grade', 'student_section', 'student_school_year',
        'student_semester', 'student_email', 'student_address', 'student_password'
    ];

    let isValid = true;

    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!isValid) {
        e.preventDefault();
        showNotification('Please fill in all required fields', 'error');
        return;
    }

    // Show loading state
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enrolling...';
    submitButton.disabled = true;

    // Allow form to submit normally
    // The server will handle the response and redirect
});

    function showNotification(message, type) {
        // Create a simple notification
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Add to page
        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    // Initialize
    resetSections();
    resetSubjectsPreview();
    hideTrackStrandFields();
    generatePassword(); // Auto-generate password on load

    // Reset form when modal closes
    document.getElementById('createStudentModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('createStudentForm').reset();
        resetSections();
        resetSubjectsPreview();
        hideTrackStrandFields();
        resetEnrollmentPreview();
        generatePassword(); // Regenerate password on reset
    });

    // Make functions globally available
    window.toggleStudentPassword = toggleStudentPassword;
    window.generatePassword = generatePassword;
});


</script>
