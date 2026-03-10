<!-- resources/views/admin/modals/create-track.blade.php -->
<div class="modal fade" id="createTrackModal" tabindex="-1" aria-labelledby="createTrackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content gradelevel-modal">
            <form action="{{ route('admin.tracks.store') }}" method="POST" id="createTrackForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header gradelevel-modal-header">
                    <h5 class="modal-title" id="createTrackModalLabel">
                        <i class="fas fa-project-diagram me-2"></i>
                        Add New Track
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body gradelevel-modal-body">
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Track Details
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Track Name

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="name" name="name" required
                                       placeholder="e.g., Academic Track">
                            </div>
                            <div class="col-md-6">
                                <label for="code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Track Code

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="code" name="code" required
                                       placeholder="e.g., ACAD">
                            </div>
                            <div class="col-md-6">
                                <label for="order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order

                                </label>
                                <input type="number" class="form-control gradelevel-input" id="order" name="order" required
                                       placeholder="e.g., 1" min="0" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="is_active" class="form-label">
                                    <i class="fas fa-toggle-on me-2"></i>Status
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="description" name="description"
                                          placeholder="Optional description of the track" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer gradelevel-modal-footer">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Create Track
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .gradelevel-modal {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }
    .gradelevel-modal-header {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
        border: none;
        padding: 1.75rem 2rem;
    }
    .gradelevel-modal-header .modal-title {
        font-weight: 600;
        font-size: 1.35rem;
        display: flex;
        align-items: center;
    }
    .gradelevel-modal-body {
        padding: 2rem;
        background: #FAFBFC;
        max-height: 60vh;
        overflow-y: auto;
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
        border-bottom: 2px solid #8B5CF6;
        display: flex;
        align-items: center;
    }
    .section-title i {
        color: #8B5CF6;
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
        color: #8B5CF6;
        font-size: 0.9rem;
    }
    .gradelevel-input {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E2E8F0;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    .gradelevel-input:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        outline: none;
    }
    .gradelevel-modal-footer {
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
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        border: none;
        color: white;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #7C3AED, #6D28D9);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
    }
    .form-check-input:checked {
        background-color: #8B5CF6;
        border-color: #8B5CF6;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Reset create form on close
        document.getElementById('createTrackModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('createTrackForm').reset();
        });
    });
</script>
