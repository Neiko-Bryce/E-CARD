<!-- Create Teacher Modal -->
<div class="modal fade" id="createTeacherModal" tabindex="-1" aria-labelledby="createTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content teacher-modal">
            <form action="{{ route('admin.teachers.store') }}" method="POST" id="createTeacherForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header teacher-modal-header">
                    <h5 class="modal-title" id="createTeacherModalLabel">
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        Add New Teacher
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
                                <label for="teacher_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Full Name

                                </label>
                                <input type="text"
                                       class="form-control teacher-input @error('name') is-invalid @enderror"
                                       id="teacher_name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Enter teacher's full name"
                                       required>
                                @error('name')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="teacher_bdate" class="form-label">
                                    <i class="fas fa-calendar me-2"></i>Birth Date

                                </label>
                                <input type="date"
                                       class="form-control teacher-input @error('bdate') is-invalid @enderror"
                                       id="teacher_bdate"
                                       name="bdate"
                                       value="{{ old('bdate') }}"
                                       required>
                                @error('bdate')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="teacher_phone" class="form-label">
                                    <i class="fas fa-phone me-2"></i>Phone Number
                                </label>
                                <input type="text"
                                       class="form-control teacher-input @error('phone_number') is-invalid @enderror"
                                       id="teacher_phone"
                                       name="phone_number"
                                       value="{{ old('phone_number') }}"
                                       placeholder="Enter phone number">
                                @error('phone_number')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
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
                                <label for="teacher_email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email Address

                                </label>
                                <input type="email"
                                       class="form-control teacher-input @error('email') is-invalid @enderror"
                                       id="teacher_email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="teacher@example.com"
                                       required>
                                @error('email')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="teacher_address" class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Address
                                </label>
                                <textarea class="form-control teacher-input @error('address') is-invalid @enderror"
                                          id="teacher_address"
                                          name="address"
                                          rows="3"
                                          placeholder="Enter complete address">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Account Security Section -->
                    <div class="form-section">
                        <h6 class="section-title">
                            <i class="fas fa-shield-alt me-2"></i>
                            Account Security
                        </h6>

                        <input type="hidden" name="role" value="Teacher">

                        <div class="row g-3">
        <div class="col-12">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">
                        <i class="fas fa-lock me-2"></i>Generate Password
                    </label>
                    <button type="button" class="btn btn-primary-custom w-100" onclick="generateTeacherPassword()">
                        <i class="fas fa-key me-1"></i>Generate
                    </button>
                </div>

                <div class="col-md-8">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Generated Password
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password"
                               class="form-control teacher-input @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Password will appear here after generation"
                               required
                               readonly>
                        <!-- keep confirmation but hidden so server-side receives it -->
                        <input type="hidden" id="password_confirmation" name="password_confirmation">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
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
                        <i class="fas fa-user-plus me-2"></i>Add Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Add error message styling */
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

    /* Your existing CSS remains the same */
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
    // Generate a secure random password and populate both password and hidden confirmation
    function generateTeacherPassword(length = 8) {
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

        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');

        if (passwordInput) {
            passwordInput.value = pwd;
        }
        if (passwordConfirmInput) {
            passwordConfirmInput.value = pwd;
        }

        // Reset the visibility icon to "hidden" state
        const icon = document.getElementById('password-icon');
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
        if (passwordInput) passwordInput.type = 'password';
    }

    // Toggle password visibility for visible inputs (hidden confirmation stays hidden)
    function togglePassword(inputId) {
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

    // Utility to show error messages; if target is hidden, attach to visible password wrapper
    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        let attachTo = field;
        if (!attachTo || attachTo.type === 'hidden') {
            attachTo = document.getElementById('password') || document.getElementById('createTeacherForm');
        }

        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;

        if (field) field.classList.add('is-invalid');
        if (attachTo && attachTo.parentNode) {
            attachTo.parentNode.appendChild(errorDiv);
        }
    }

    // Clear previous errors and invalid states
    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(e => e.remove());
        document.querySelectorAll('.is-invalid').forEach(i => i.classList.remove('is-invalid'));
    }

    // Reset form and related UI when modal closes
    const createModal = document.getElementById('createTeacherModal');
    if (createModal) {
        createModal.addEventListener('hidden.bs.modal', function () {
            const form = document.getElementById('createTeacherForm');
            if (form) form.reset();

            const passwordInput = document.getElementById('password');
            const passwordConfirmInput = document.getElementById('password_confirmation');
            if (passwordInput) {
                passwordInput.type = 'password';
                passwordInput.value = '';
            }
            if (passwordConfirmInput) {
                passwordConfirmInput.value = '';
            }

            const icon = document.getElementById('password-icon');
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }

            clearErrors();
        });
    }

    // Enhanced client-side validation on submit
    const createForm = document.getElementById('createTeacherForm');
    if (createForm) {
        createForm.addEventListener('submit', function (e) {
            clearErrors();
            let isValid = true;

            const password = (document.getElementById('password') || {}).value || '';
            const confirmPassword = (document.getElementById('password_confirmation') || {}).value || '';

            if (password.length < 8) {
                showError('password', 'Password must be at least 8 characters long!');
                isValid = false;
            }

            if (password !== confirmPassword) {
                showError('password_confirmation', 'Passwords do not match!');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }
</script>
