<!-- Edit Teacher Modal -->
<div class="modal fade" id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content teacher-modal">
            <form id="editTeacherForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_teacher_id" name="id">

                <!-- Modal Header -->
                <div class="modal-header teacher-modal-header">
                    <h5 class="modal-title" id="editTeacherModalLabel">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit Teacher Information
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body teacher-modal-body">

                    <!-- Personal Information Section -->
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-user-circle me-2"></i>
                            Personal Information
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="edit_teacher_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Full Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control teacher-input"
                                       id="edit_teacher_name"
                                       name="name"
                                       placeholder="Enter teacher's full name"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_teacher_bdate" class="form-label">
                                    <i class="fas fa-calendar me-2"></i>Birth Date
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control teacher-input"
                                       id="edit_teacher_bdate"
                                       name="bdate"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_teacher_phone" class="form-label">
                                    <i class="fas fa-phone me-2"></i>Phone Number
                                </label>
                                <input type="text"
                                       class="form-control teacher-input"
                                       id="edit_teacher_phone"
                                       name="phone_number"
                                       placeholder="+63 XXX XXX XXXX">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-address-card me-2"></i>
                            Contact Information
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="edit_teacher_email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email Address
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       class="form-control teacher-input"
                                       id="edit_teacher_email"
                                       name="email"
                                       placeholder="teacher@example.com"
                                       required>
                            </div>

                            <div class="col-md-12">
                                <label for="edit_teacher_address" class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Address
                                </label>
                                <textarea class="form-control teacher-input"
                                          id="edit_teacher_address"
                                          name="address"
                                          rows="3"
                                          placeholder="Enter complete address"></textarea>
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

                        <!-- Password Generation Row -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-lock me-2"></i>Generate Password
                                </label>
                                <button type="button" class="btn btn-primary-custom w-100" onclick="generateEditTeacherPassword()">
                                    <i class="fas fa-key me-1"></i>Generate
                                </button>
                            </div>

                            <div class="col-md-8">
                                <label for="edit_teacher_generated_password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Generated Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password"
                                           class="form-control teacher-input"
                                           id="edit_teacher_generated_password"
                                           placeholder="Password will appear here after generation"
                                           readonly>
                                    <button type="button" class="password-toggle" onclick="toggleEditTeacherPassword('edit_teacher_generated_password')">
                                        <i class="fas fa-eye" id="edit_teacher_generated_password-icon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 d-none" id="edit-password-section">
                            <div class="col-md-6">
                                <label for="edit_teacher_password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>New Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password"
                                           class="form-control teacher-input"
                                           id="edit_teacher_password"
                                           name="password"
                                           placeholder="Enter new password">
                                    <button type="button" class="password-toggle" onclick="toggleEditTeacherPassword('edit_teacher_password')">
                                        <i class="fas fa-eye" id="edit_teacher_password-icon"></i>
                                    </button>
                                </div>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Minimum 8 characters
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_teacher_password_confirmation" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Confirm New Password
                                </label>
                                <div class="password-input-wrapper">
                                    <input type="password"
                                           class="form-control teacher-input"
                                           id="edit_teacher_password_confirmation"
                                           name="password_confirmation"
                                           placeholder="Re-enter new password">
                                    <button type="button" class="password-toggle" onclick="toggleEditTeacherPassword('edit_teacher_password_confirmation')">
                                        <i class="fas fa-eye" id="edit_teacher_password_confirmation-icon"></i>
                                    </button>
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
                        <i class="fas fa-save me-2"></i>Update Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Error message styling */
    .error-message {
        color: #E53E3E;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        font-weight: 500;
    }

    .is-invalid {
        border-color: #E53E3E !important;
    }

    .is-invalid:focus {
        border-color: #E53E3E !important;
        box-shadow: 0 0 0 4px rgba(229, 62, 62, 0.1) !important;
    }

    /* Modal styling */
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
        max-height: 70vh;
        overflow-y: auto;
    }

    /* Custom Scrollbar */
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

    /* Password Toggle */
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

    .password-toggle:focus {
        outline: none;
    }

    /* Modal Footer */
    .teacher-modal-footer {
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

    /* Modal Animations */
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out, opacity 0.3s ease-out;
    }

    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.6);
    }

    /* Required Field Indicator */
    .text-danger {
        color: #E53E3E !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .teacher-modal-body {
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
    // Generate password for edit teacher form
    function generateEditTeacherPassword(length = 8) {
        const upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const digits = '0123456789';

        // Ensure password contains at least one uppercase and one digit
        let pwd = '';
        pwd += upper[Math.floor(Math.random() * upper.length)];
        pwd += digits[Math.floor(Math.random() * digits.length)];

        const all = upper + digits;
        for (let i = pwd.length; i < length; i++) {
            pwd += all[Math.floor(Math.random() * all.length)];
        }

        // Shuffle characters
        pwd = pwd.split('').sort(() => 0.5 - Math.random()).join('');

        // Set the generated password in both the display field and actual password fields
        const generatedField = document.getElementById('edit_teacher_generated_password');
        const passwordField = document.getElementById('edit_teacher_password');
        const confirmField = document.getElementById('edit_teacher_password_confirmation');

        if (generatedField) {
            generatedField.value = pwd;
        }
        if (passwordField) {
            passwordField.value = pwd;
        }
        if (confirmField) {
            confirmField.value = pwd;
        }

        // Reset visibility icons to "hidden" state
        const icons = ['edit_teacher_generated_password', 'edit_teacher_password', 'edit_teacher_password_confirmation'];
        icons.forEach(fieldId => {
            const icon = document.getElementById(fieldId + '-icon');
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
            const field = document.getElementById(fieldId);
            if (field) field.type = 'password';
        });
    }

    // Toggle password visibility for edit teacher form
    function toggleEditTeacherPassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId + '-icon');

        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }

    // Open edit modal and populate data
    function openEditTeacherModal(teacherId) {
        // Fetch teacher data via AJAX
        fetch(`/admin/teachers/${teacherId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Teacher data:', data); // For debugging

                // Populate form fields
                document.getElementById('edit_teacher_id').value = data.id;
                document.getElementById('edit_teacher_name').value = data.name;

                // Format bdate as YYYY-MM-DD for input[type="date"]
                if (data.bdate) {
                    const bdate = new Date(data.bdate);
                    const yyyy = bdate.getFullYear();
                    const mm = String(bdate.getMonth() + 1).padStart(2, '0');
                    const dd = String(bdate.getDate()).padStart(2, '0');
                    document.getElementById('edit_teacher_bdate').value = `${yyyy}-${mm}-${dd}`;
                } else {
                    document.getElementById('edit_teacher_bdate').value = '';
                }

                document.getElementById('edit_teacher_phone').value = data.phone_number || '';
                document.getElementById('edit_teacher_email').value = data.email;
                document.getElementById('edit_teacher_address').value = data.address || '';

                // Clear password fields
                document.getElementById('edit_teacher_generated_password').value = '';
                document.getElementById('edit_teacher_password').value = '';
                document.getElementById('edit_teacher_password_confirmation').value = '';

                // Set form action
                document.getElementById('editTeacherForm').action = `/admin/teachers/${teacherId}`;

                // Show modal
                const editModal = new bootstrap.Modal(document.getElementById('editTeacherModal'));
                editModal.show();
            })
            .catch(error => {
                console.error('Error fetching teacher data:', error);
                alert('Error loading teacher data. Please try again.');
            });
    }

    // Reset edit form when modal is closed
    document.getElementById('editTeacherModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('editTeacherForm').reset();

        // Reset password visibility
        const passwordFields = [
            'edit_teacher_generated_password',
            'edit_teacher_password',
            'edit_teacher_password_confirmation'
        ];

        passwordFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            if (field) field.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Clear error messages and styling
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.remove());

        const invalidInputs = document.querySelectorAll('.is-invalid');
        invalidInputs.forEach(input => input.classList.remove('is-invalid'));
    });

    // Form validation for edit teacher form
    document.getElementById('editTeacherForm').addEventListener('submit', function(e) {
        const password = document.getElementById('edit_teacher_password').value;
        const confirmPassword = document.getElementById('edit_teacher_password_confirmation').value;

        // Clear previous error messages
        const errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(error => error.remove());

        const invalidInputs = document.querySelectorAll('.is-invalid');
        invalidInputs.forEach(input => input.classList.remove('is-invalid'));

        let isValid = true;

        // Only validate password if it's filled
        if (password || confirmPassword) {
            if (password.length < 8) {
                showEditTeacherError('edit_teacher_password', 'Password must be at least 8 characters long!');
                isValid = false;
            }

            if (password !== confirmPassword) {
                showEditTeacherError('edit_teacher_password_confirmation', 'Passwords do not match!');
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    function showEditTeacherError(fieldId, message) {
        const field = document.getElementById(fieldId);
        if (!field) return;

        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;

        field.classList.add('is-invalid');
        field.parentNode.appendChild(errorDiv);
    }
</script>
