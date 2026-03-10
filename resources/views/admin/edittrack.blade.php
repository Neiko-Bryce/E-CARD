<!-- resources/views/admin/modals/edit-track.blade.php -->
<div class="modal fade" id="editTrackModal" tabindex="-1" aria-labelledby="editTrackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content gradelevel-modal">
            <form method="POST" id="editTrackForm">
                @csrf
                @method('PUT')

                <!-- Modal Header -->
                <div class="modal-header gradelevel-modal-header">
                    <h5 class="modal-title" id="editTrackModalLabel">
                        <i class="fas fa-edit me-2"></i>
                        Edit Track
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
                                <label for="edit_track_name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Track Name

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="edit_track_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_track_code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Track Code

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="edit_track_code" name="code" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_track_order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order

                                </label>
                                <input type="number" class="form-control gradelevel-input" id="edit_track_order" name="order" required min="0">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_track_status" class="form-label">
                                    <i class="fas fa-toggle-on me-2"></i>Status
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="edit_track_status" name="is_active" value="1">
                                    <label class="form-check-label" for="edit_track_status">
                                        Active
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="edit_track_description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="edit_track_description" name="description" rows="3"></textarea>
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
                        <i class="fas fa-save me-2"></i>Update Track
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Same styles as create-track modal */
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
    .gradelevel-modal-body {
        padding: 2rem;
        background: #FAFBFC;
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
    }
    .gradelevel-input:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
    }
    .form-check-input:checked {
        background-color: #8B5CF6;
        border-color: #8B5CF6;
    }
</style>
