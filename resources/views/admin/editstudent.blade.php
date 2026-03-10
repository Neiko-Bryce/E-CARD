<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content teacher-modal">
            <form id="editStudentForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_student_id" name="id">

                <!-- Modal Header -->
                <div class="modal-header teacher-modal-header">
                    <h5 class="modal-title" id="editStudentModalLabel">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit Student Information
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
                                        <label for="edit_student_lrn" class="form-label">
                                            <i class="fas fa-id-card me-2"></i>LRN Number

                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="edit_student_lrn"
                                               name="lrn_number"
                                               placeholder="Enter LRN"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_student_name" class="form-label">
                                            <i class="fas fa-user me-2"></i>Full Name

                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="edit_student_name"
                                               name="name"
                                               placeholder="Enter student's full name"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="edit_student_bdate" class="form-label">
                                            <i class="fas fa-calendar me-2"></i>Birth Date

                                        </label>
                                        <input type="date"
                                               class="form-control teacher-input"
                                               id="edit_student_bdate"
                                               name="bdate"
                                               required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="edit_student_sex" class="form-label">
                                            <i class="fas fa-venus-mars me-2"></i>Sex

                                        </label>
                                        <select class="form-control teacher-input" id="edit_student_sex" name="sex" required>
                                            <option value="">Select Sex</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="edit_student_grade" class="form-label">
                                            <i class="fas fa-graduation-cap me-2"></i>Grade Level

                                        </label>
                                        <select id="edit_student_grade" name="grade_level_id" class="form-control teacher-input" required>
                                            <option value="">Select Grade Level</option>
                                            @foreach($gradeLevels as $gradeLevel)
                                                <option value="{{ $gradeLevel->id }}">{{ $gradeLevel->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Track and Strand Fields -->
                                    <div class="col-md-6" id="edit_trackField" style="display: none;">
                                        <label for="edit_student_track" class="form-label">
                                            <i class="fas fa-road me-2"></i>Track

                                        </label>
                                        <select id="edit_student_track" name="track_id" class="form-control teacher-input">
                                            <option value="">Select Track</option>
                                            @foreach($tracks as $track)
                                                <option value="{{ $track->id }}">{{ $track->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" id="edit_strandField" style="display: none;">
                                        <label for="edit_student_strand" class="form-label">
                                            <i class="fas fa-link me-2"></i>Strand

                                        </label>
                                        <select id="edit_student_strand" name="strand_id" class="form-control teacher-input">
                                            <option value="">Select Track First</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_student_section" class="form-label">
                                            <i class="fas fa-layer-group me-2"></i>Section

                                        </label>
                                        <select id="edit_student_section" name="section_id" class="form-control teacher-input" required>
                                            <option value="">Select Grade Level First</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_student_school_year" class="form-label">
                                            <i class="fas fa-calendar-alt me-2"></i>School Year

                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="edit_student_school_year"
                                               name="school_year"
                                               placeholder="e.g., 2024-2025"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_student_semester" class="form-label">
                                            <i class="fas fa-sync-alt me-2"></i>Semester

                                        </label>
                                        <select class="form-control teacher-input" id="edit_student_semester" name="semester" required>
                                            <option value="">Select Semester</option>
                                            <option value="first">First Semester</option>
                                            <option value="second">Second Semester</option>
                                        </select>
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
                                    <div class="col-12">
                                        <label class="form-label">
                                            <i class="fas fa-list-check me-2"></i>Available Subjects
                                        </label>
                                        <div style="max-height: 200px; overflow-y: auto; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; background: white;">
                                            <div id="editSubjectsPreview" class="text-center text-muted py-3">
                                                <i class="fas fa-graduation-cap me-2"></i>
                                                Select grade level and semester to view available subjects
                                            </div>
                                            <div id="editSubjectsList" class="row" style="display: none;">
                                                <!-- Subjects will be populated here by JavaScript -->
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            These subjects will be automatically assigned upon update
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
                                        <label for="edit_student_email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="email"
                                               class="form-control teacher-input"
                                               id="edit_student_email"
                                               name="email"
                                               placeholder="student@example.com"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="edit_student_phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Phone Number
                                        </label>
                                        <input type="text"
                                               class="form-control teacher-input"
                                               id="edit_student_phone"
                                               name="phone_number"
                                               placeholder="+63 XXX XXX XXXX">
                                    </div>

                                    <div class="col-12">
                                        <label for="edit_student_address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>Address

                                        </label>
                                        <textarea class="form-control teacher-input"
                                                  id="edit_student_address"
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
                                    Change Password (Optional)
                                </h6>

                                <div class="alert alert-info mb-3" style="background: #E0F2FE; border: 1px solid #BAE6FD; color: #0C4A6E;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Leave password fields empty if you don't want to change the password.
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="row align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label">
                                                    <i class="fas fa-lock me-2"></i>Generate New Password
                                                </label>
                                                <button type="button" class="btn btn-primary-custom w-100" onclick="generateEditPassword()">
                                                    <i class="fas fa-key me-1"></i>Generate
                                                </button>
                                            </div>

                                            <div class="col-md-8">
                                                <label for="edit_student_password" class="form-label">
                                                    <i class="fas fa-lock me-2"></i>Generated Password
                                                </label>
                                                <div class="password-input-wrapper">
                                                    <input type="password"
                                                           class="form-control teacher-input"
                                                           id="edit_student_password"
                                                           name="password"
                                                           placeholder="Password will appear here after generation">
                                                    <button type="button" class="password-toggle" onclick="toggleEditPassword('edit_student_password')">
                                                        <i class="fas fa-eye" id="edit_student_password-icon"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 d-none" id="edit_password_confirmation_wrapper" aria-hidden="true">
                                        <label for="edit_student_password_confirmation" class="form-label">
                                            <i class="fas fa-lock me-2"></i>Confirm New Password
                                        </label>
                                        <div class="password-input-wrapper">
                                            <input type="password"
                                                   class="form-control teacher-input"
                                                   id="edit_student_password_confirmation"
                                                   name="password_confirmation"
                                                   placeholder="Re-enter generated password">
                                            <button type="button" class="password-toggle" onclick="toggleEditPassword('edit_student_password_confirmation')">
                                                <i class="fas fa-eye" id="edit_student_password_confirmation-icon"></i>
                                            </button>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Minimum 8 characters with uppercase, lowercase, number, and special character
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Section -->
                            <div class="form-section">
                                <h6 class="section-title">
                                    <i class="fas fa-eye me-2"></i>
                                    Update Preview
                                </h6>
                                <div id="editEnrollmentPreview" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                                    <p>Changes will be reflected here</p>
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
                        <i class="fas fa-save me-2"></i>Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Store all data for filtering
    const allSectionsForEdit = @json($sections);
    const allSubjectsForEdit = [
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

    const allTracksForEdit = [
        @foreach($tracks as $track)
        {
            id: '{{ $track->id }}',
            name: '{{ $track->name }}'
        },
        @endforeach
    ];

    const allStrandsForEdit = [
        @foreach($strands as $strand)
        {
            id: '{{ $strand->id }}',
            track_id: '{{ $strand->track_id }}',
            name: '{{ $strand->name }}',
            code: '{{ $strand->code }}'
        },
        @endforeach
    ];

    // Event Listeners Management
    let editEventListenersBound = false;

    function bindEditEventListeners() {
        if (editEventListenersBound) return;

        const editGradeSelect = document.getElementById('edit_student_grade');
        const editTrackSelect = document.getElementById('edit_student_track');
        const editStrandSelect = document.getElementById('edit_student_strand');
        const editSemesterSelect = document.getElementById('edit_student_semester');

        if (editGradeSelect) {
            editGradeSelect.addEventListener('change', function() {
                const selectedGrade = this.value;
                if (selectedGrade) {
                    loadEditSections(selectedGrade);
                    showHideEditTrackStrandFields(selectedGrade);
                    // Small delay to ensure sections are loaded before filtering subjects
                    setTimeout(() => {
                        filterEditSubjects(selectedGrade);
                    }, 150);
                } else {
                    document.getElementById('edit_student_section').innerHTML = '<option value="">Select Grade Level First</option>';
                    document.getElementById('editSubjectsList').innerHTML = '';
                    document.getElementById('editSubjectsPreview').innerHTML = '<i class="fas fa-graduation-cap me-2"></i>Select grade level and semester to view available subjects';
                    document.getElementById('editSubjectsPreview').style.display = 'block';
                }
            });
        }

        if (editTrackSelect) {
            editTrackSelect.addEventListener('change', function() {
                const trackId = this.value;
                filterEditStrands(trackId);
                const gradeLevelId = document.getElementById('edit_student_grade').value;
                if (gradeLevelId) {
                    // Wait for strands to be populated
                    setTimeout(() => {
                        filterEditSubjects(gradeLevelId);
                    }, 200);
                }
            });
        }

        if (editStrandSelect) {
            editStrandSelect.addEventListener('change', function() {
                const gradeLevelId = document.getElementById('edit_student_grade').value;
                if (gradeLevelId) {
                    filterEditSubjects(gradeLevelId);
                }
            });
        }

        if (editSemesterSelect) {
            editSemesterSelect.addEventListener('change', function() {
                const gradeLevelId = document.getElementById('edit_student_grade').value;
                if (gradeLevelId) {
                    filterEditSubjects(gradeLevelId);
                }
            });
        }

        editEventListenersBound = true;
    }

    // Properly reset the edit modal
    function resetEditModal() {
        // Reset form
        document.getElementById('editStudentForm').reset();

        // Reset track and strand fields
        document.getElementById('edit_trackField').style.display = 'none';
        document.getElementById('edit_strandField').style.display = 'none';

        // Reset track dropdown
        const trackSelect = document.getElementById('edit_student_track');
        trackSelect.innerHTML = '<option value="">Select Track</option>';
        @foreach($tracks as $track)
            trackSelect.innerHTML += '<option value="{{ $track->id }}">{{ $track->name }}</option>';
        @endforeach

        // Reset strand dropdown
        document.getElementById('edit_student_strand').innerHTML = '<option value="">Select Track First</option>';

        // Reset sections dropdown
        document.getElementById('edit_student_section').innerHTML = '<option value="">Select Grade Level First</option>';

        // Reset subjects display
        document.getElementById('editSubjectsList').innerHTML = '';
        document.getElementById('editSubjectsPreview').innerHTML = '<i class="fas fa-graduation-cap me-2"></i>Select grade level and semester to view available subjects';
        document.getElementById('editSubjectsPreview').style.display = 'block';

        // Reset password fields
        document.getElementById('edit_student_password').value = '';
        document.getElementById('edit_student_password_confirmation').value = '';
        document.getElementById('edit_student_password').type = 'password';
        document.getElementById('edit_student_password_confirmation').type = 'password';
        document.getElementById('edit_student_password-icon').className = 'fas fa-eye';
        document.getElementById('edit_student_password_confirmation-icon').className = 'fas fa-eye';
    }

    // Track and Strand Functions for Edit Form
    function showHideEditTrackStrandFields(gradeLevelId) {
        const trackField = document.getElementById('edit_trackField');
        const strandField = document.getElementById('edit_strandField');
        const gradeLevelSelect = document.getElementById('edit_student_grade');

        if (!gradeLevelSelect || !gradeLevelId) {
            trackField.style.display = 'none';
            strandField.style.display = 'none';
            return;
        }

        const selectedOption = gradeLevelSelect.options[gradeLevelSelect.selectedIndex];
        const gradeLevelName = selectedOption ? selectedOption.text : '';

        const isSeniorHigh = gradeLevelName.includes('11') || gradeLevelName.includes('12');

        if (isSeniorHigh) {
            trackField.style.display = 'block';
            strandField.style.display = 'block';
            document.getElementById('edit_student_track').setAttribute('required', 'required');
            document.getElementById('edit_student_strand').setAttribute('required', 'required');
        } else {
            trackField.style.display = 'none';
            strandField.style.display = 'none';
            document.getElementById('edit_student_track').removeAttribute('required');
            document.getElementById('edit_student_strand').removeAttribute('required');
            document.getElementById('edit_student_track').value = '';

            // Reset strand dropdown
            const strandSelect = document.getElementById('edit_student_strand');
            strandSelect.innerHTML = '<option value="">Select Track First</option>';
        }
    }

    function filterEditStrands(trackId) {
        const strandSelect = document.getElementById('edit_student_strand');
        strandSelect.innerHTML = '';

        if (trackId) {
            let hasStrands = false;
            allStrandsForEdit.forEach(strand => {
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

    // Enhanced filterSubjects function for edit form
    function filterEditSubjects(gradeLevelId) {
        const semesterSelect = document.getElementById('edit_student_semester');
        const selectedSemester = semesterSelect ? semesterSelect.value : '';
        const trackSelect = document.getElementById('edit_student_track');
        const selectedTrack = trackSelect ? trackSelect.value : '';
        const strandSelect = document.getElementById('edit_student_strand');
        const selectedStrand = strandSelect ? strandSelect.value : '';

        const subjectsPreview = document.getElementById('editSubjectsPreview');
        const subjectsList = document.getElementById('editSubjectsList');

        subjectsPreview.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading subjects...';
        subjectsPreview.style.display = 'block';
        subjectsList.style.display = 'none';

        let hasSubjects = false;
        const filteredSubjects = [];

        if (gradeLevelId && selectedSemester) {
            // Check if this is senior high (Grade 11-12)
            const gradeLevelSelect = document.getElementById('edit_student_grade');
            const gradeLevelName = gradeLevelSelect.options[gradeLevelSelect.selectedIndex].text;
            const isSeniorHigh = gradeLevelName.includes('11') || gradeLevelName.includes('12');

            allSubjectsForEdit.forEach(subject => {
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
            displayEditSubjects(filteredSubjects);
        } else {
            let message = '<i class="fas fa-book me-2"></i>';

            if (!gradeLevelId) {
                message += 'Please select a grade level';
            } else if (!selectedSemester) {
                message += 'Please select a semester';
            } else {
                const gradeLevelSelect = document.getElementById('edit_student_grade');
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

    function displayEditSubjects(subjects) {
        const subjectsPreview = document.getElementById('editSubjectsPreview');
        const subjectsList = document.getElementById('editSubjectsList');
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
                            <div class="fw-semibold" style="font-size: 0.85rem;">${subject.subject_code}</div>
                            <div class="text-muted" style="font-size: 0.8rem;">${subject.subject_name}</div>
                            ${specializationInfo}
                        </div>
                        <span class="badge bg-primary ms-2" style="font-size: 0.7rem;">${subject.grade_level_name}</span>
                    </div>
                </div>
            `;
            subjectsList.appendChild(subjectCol);
        });
    }

    // Load sections for editing
    function loadEditSections(gradeLevelId, selectedSectionId = null) {
        const sectionSelect = document.getElementById('edit_student_section');
        sectionSelect.innerHTML = '';

        let hasOption = false;

        if (gradeLevelId) {
            allSectionsForEdit.forEach(section => {
                if (section.grade_level_id == gradeLevelId) {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.text = `${section.name} (${section.code})`;
                    if (section.id == selectedSectionId) {
                        option.selected = true;
                    }
                    sectionSelect.appendChild(option);
                    hasOption = true;
                }
            });
        }

        if (!hasOption) {
            const placeholder = document.createElement('option');
            placeholder.text = gradeLevelId ? 'No sections available for this grade level' : 'Please select a grade level first';
            placeholder.disabled = true;
            placeholder.value = '';
            sectionSelect.appendChild(placeholder);
        }
    }

    // Toggle password visibility for edit form
    function toggleEditPassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId + '-icon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Generate password for edit form
    function generateEditPassword() {
        const length = 8;
        const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        let password = "";

        // Ensure at least one of each required character type
        password += getRandomChar("ABCDEFGHIJKLMNOPQRSTUVWXYZ"); // uppercase
        password += getRandomChar("0123456789"); // number

        // Fill the rest randomly
        for (let i = password.length; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }

        // Shuffle the password
        password = password.split('').sort(() => Math.random() - 0.5).join('');

        document.getElementById('edit_student_password').value = password;
        document.getElementById('edit_student_password_confirmation').value = password;

        // Show success message
        showEditNotification('Password generated successfully!', 'success');
    }

    function getRandomChar(characters) {
        return characters.charAt(Math.floor(Math.random() * characters.length));
    }

    function showEditNotification(message, type) {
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

    // Open edit modal and populate data
    function openEditStudentModal(studentId) {
        console.log('Opening edit modal for student:', studentId);

        // Ensure event listeners are bound
        bindEditEventListeners();

        // First, reset the modal completely
        resetEditModal();

        // Fetch student data via AJAX
        fetch(`/admin/students/${studentId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Student data received:', data);

                // Populate basic form fields
                document.getElementById('edit_student_id').value = data.id;
                document.getElementById('edit_student_lrn').value = data.lrn_number;
                document.getElementById('edit_student_name').value = data.name;

                // Format bdate
                if (data.bdate) {
                    const bdate = new Date(data.bdate);
                    const yyyy = bdate.getFullYear();
                    const mm = String(bdate.getMonth() + 1).padStart(2, '0');
                    const dd = String(bdate.getDate()).padStart(2, '0');
                    document.getElementById('edit_student_bdate').value = `${yyyy}-${mm}-${dd}`;
                }

                // Populate other fields
                document.getElementById('edit_student_sex').value = data.sex || '';
                document.getElementById('edit_student_school_year').value = data.school_year || '';
                document.getElementById('edit_student_semester').value = data.semester || '';
                document.getElementById('edit_student_email').value = data.email;
                document.getElementById('edit_student_phone').value = data.phone_number || '';
                document.getElementById('edit_student_address').value = data.address;

                // Set form action
                document.getElementById('editStudentForm').action = `/admin/students/${studentId}`;

                // Set grade level first - this will trigger other dependencies
                document.getElementById('edit_student_grade').value = data.grade_level_id;

                // Load sections after grade level is set
                setTimeout(() => {
                    loadEditSections(data.grade_level_id, data.section_id);

                    // Show/hide track/strand fields
                    showHideEditTrackStrandFields(data.grade_level_id);

                    // Handle track and strand with proper sequencing
                    if (data.track_id) {
                        setTimeout(() => {
                            document.getElementById('edit_student_track').value = data.track_id;
                            filterEditStrands(data.track_id);

                            // Set strand after strands are populated
                            setTimeout(() => {
                                if (data.strand_id) {
                                    document.getElementById('edit_student_strand').value = data.strand_id;
                                }

                                // Finally load subjects after all data is set
                                setTimeout(() => {
                                    filterEditSubjects(data.grade_level_id);
                                }, 100);
                            }, 200);
                        }, 100);
                    } else {
                        // Load subjects directly if no track/strand
                        setTimeout(() => {
                            filterEditSubjects(data.grade_level_id);
                        }, 200);
                    }
                }, 100);

                // Show modal
                const editModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
                editModal.show();
            })
            .catch(error => {
                console.error('Error fetching student data:', error);
                alert('Error loading student data. Please try again.');
            });
    }

    // Initialize event listeners when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        bindEditEventListeners();

        // Reset edit form when modal is closed
        document.getElementById('editStudentModal').addEventListener('hidden.bs.modal', function () {
            resetEditModal();
        });

        // Form validation for edit form
        document.getElementById('editStudentForm').addEventListener('submit', function(e) {
            const password = document.getElementById('edit_student_password').value;
            const confirmPassword = document.getElementById('edit_student_password_confirmation').value;

            // Only validate password if it's filled
            if (password || confirmPassword) {
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }

                if (password.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long!');
                    return false;
                }
            }
        });
    });
</script>
