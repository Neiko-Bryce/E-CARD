<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #A00028, #8B0022); color: white; border-radius: 12px 12px 0 0; border: none; padding: 1.5rem 2rem;">
                    <h5 class="modal-title" id="editUserModalLabel" style="font-weight: 600; font-size: 1.25rem;">
                        <i class="fas fa-user-edit" style="margin-right: 0.5rem;"></i>
                        Edit User
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 2rem;">
                    <div class="mb-3">
                        <label for="name" class="form-label" style="font-weight: 500; color: #2D3748; margin-bottom: 0.5rem;">
                            <i class="fas fa-user" style="margin-right: 0.5rem; color: #A00028;"></i>Name
                        </label>
                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               style="border-radius: 6px; padding: 0.65rem 1rem; border: 1.5px solid #E2E8F0; transition: all 0.2s ease;"
                               onfocus="this.style.borderColor='#A00028'; this.style.boxShadow='0 0 0 3px rgba(160,0,40,0.1)'"
                               onblur="this.style.borderColor='#E2E8F0'; this.style.boxShadow='none'">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label" style="font-weight: 500; color: #2D3748; margin-bottom: 0.5rem;">
                            <i class="fas fa-envelope" style="margin-right: 0.5rem; color: #A00028;"></i>Email Address
                        </label>
                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               style="border-radius: 6px; padding: 0.65rem 1rem; border: 1.5px solid #E2E8F0; transition: all 0.2s ease;"
                               onfocus="this.style.borderColor='#A00028'; this.style.boxShadow='0 0 0 3px rgba(160,0,40,0.1)'"
                               onblur="this.style.borderColor='#E2E8F0'; this.style.boxShadow='none'">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label" style="font-weight: 500; color: #2D3748; margin-bottom: 0.5rem;">
                            <i class="fas fa-lock" style="margin-right: 0.5rem; color: #A00028;"></i>Password
                        </label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Leave blank to keep current password"
                               style="border-radius: 6px; padding: 0.65rem 1rem; border: 1.5px solid #E2E8F0; transition: all 0.2s ease;"
                               onfocus="this.style.borderColor='#A00028'; this.style.boxShadow='0 0 0 3px rgba(160,0,40,0.1)'"
                               onblur="this.style.borderColor='#E2E8F0'; this.style.boxShadow='none'">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label" style="font-weight: 500; color: #2D3748; margin-bottom: 0.5rem;">
                            <i class="fas fa-lock" style="margin-right: 0.5rem; color: #A00028;"></i>Confirm Password
                        </label>
                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Leave blank to keep current password"
                               style="border-radius: 6px; padding: 0.65rem 1rem; border: 1.5px solid #E2E8F0; transition: all 0.2s ease;"
                               onfocus="this.style.borderColor='#A00028'; this.style.boxShadow='0 0 0 3px rgba(160,0,40,0.1)'"
                               onblur="this.style.borderColor='#E2E8F0'; this.style.boxShadow='none'">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label" style="font-weight: 500; color: #2D3748; margin-bottom: 0.5rem;">
                            <i class="fas fa-user-tag" style="margin-right: 0.5rem; color: #A00028;"></i>Role
                        </label>
                        <select
                            class="form-control"
                            id="role"
                            name="role"
                            required
                            style="border-radius: 6px; padding: 0.65rem 1rem; border: 1.5px solid #E2E8F0; transition: all 0.2s ease;"
                            onfocus="this.style.borderColor='#A00028'; this.style.boxShadow='0 0 0 3px rgba(160,0,40,0.1)'"
                            onblur="this.style.borderColor='#E2E8F0'; this.style.boxShadow='none'">
                            <option value="" disabled>Select Role</option>
                            <option value="Administrator" {{ old('role', $user->role) == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                            <option value="Teacher" {{ old('role', $user->role) == 'Teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="Student" {{ old('role', $user->role) == 'Student' ? 'selected' : '' }}>Student</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #E2E8F0; padding: 1.25rem 2rem; background: #F7FAFC; border-radius: 0 0 12px 12px;">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                            style="padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 500; border: 1.5px solid #718096; background: white; color: #718096; transition: all 0.2s ease;"
                            onmouseover="this.style.background='#718096'; this.style.color='white';"
                            onmouseout="this.style.background='white'; this.style.color='#718096';">
                        <i class="fas fa-times" style="margin-right: 0.5rem;"></i>Close
                    </button>
                    <button type="submit"
                            class="btn btn-primary"
                            style="padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 500; background: #A00028; border: none; transition: all 0.2s ease;"
                            onmouseover="this.style.background='#8B0022';"
                            onmouseout="this.style.background='#A00028';">
                        <i class="fas fa-check" style="margin-right: 0.5rem;"></i>Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5);
    }
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out;
    }
</style>
