<!-- Create Grade Level Modal -->
<div class="modal fade" id="createGradeLevelModal" tabindex="-1" aria-labelledby="createGradeLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content gradelevel-modal">
            <form action="{{ route('admin.gradelevel.store') }}" method="POST" id="createGradeLevelForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header gradelevel-modal-header">
                    <h5 class="modal-title" id="createGradeLevelModalLabel">
                        <i class="fas fa-layer-group me-2"></i>
                        Add New Grade Level
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body gradelevel-modal-body">
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Grade Level Details
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Grade Level Name

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="name" name="name" required placeholder="e.g., Grade 7">
                            </div>
                            <div class="col-md-6">
                                <label for="code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Grade Code

                                </label>
                                <input type="text" class="form-control gradelevel-input" id="code" name="code" required placeholder="e.g., G7">
                            </div>
                            <div class="col-md-6">
                                <label for="order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order

                                </label>
                                <input type="number" class="form-control gradelevel-input" id="order" name="order" required placeholder="e.g., 1" min="1">
                            </div>
                            <div class="col-md-6">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="description" name="description" placeholder="Optional description" rows="1"></textarea>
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
                        <i class="fas fa-plus me-2"></i>Create Grade Level
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Grade Level Modal -->
<div class="modal fade" id="editGradeLevelModal" tabindex="-1" aria-labelledby="editGradeLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content gradelevel-modal">
            <form method="POST" id="editGradeLevelForm">
                @csrf
                @method('PUT')
                <div class="modal-header gradelevel-modal-header">
                    <h5 class="modal-title" id="editGradeLevelModalLabel">
                        <i class="fas fa-edit me-2"></i>
                        Edit Grade Level
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body gradelevel-modal-body">
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Grade Level Details
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Grade Level Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="edit_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Grade Code
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="edit_code" name="code" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control gradelevel-input" id="edit_order" name="order" required min="1">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="edit_description" name="description" rows="1"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer gradelevel-modal-footer">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-2"></i>Update Grade Level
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
        background: linear-gradient(135deg, #A00028, #8B0022);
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
    .gradelevel-modal-body::-webkit-scrollbar {
        width: 8px;
    }
    .gradelevel-modal-body::-webkit-scrollbar-track {
        background: #F1F1F1;
        border-radius: 10px;
    }
    .gradelevel-modal-body::-webkit-scrollbar-thumb {
        background: #A00028;
        border-radius: 10px;
    }
    .gradelevel-modal-body::-webkit-scrollbar-thumb:hover {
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
    .gradelevel-input {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E2E8F0;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    .gradelevel-input:focus {
        border-color: #A00028;
        box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1);
        outline: none;
    }
    .gradelevel-input::placeholder {
        color: #A0AEC0;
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
    .modal.fade .modal-dialog {
        transition: transform 0.3s ease-out, opacity 0.3s ease-out;
    }
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.6);
    }
    .text-danger {
        color: #E53E3E !important;
    }
    @media (max-width: 768px) {
        .gradelevel-modal-body {
            padding: 1.5rem;
            max-height: 50vh;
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
    document.addEventListener('DOMContentLoaded', function() {
        // Edit modal population
        const editModal = document.getElementById('editGradeLevelModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const code = button.getAttribute('data-code');
            const order = button.getAttribute('data-order');
            const description = button.getAttribute('data-description');
            const form = document.getElementById('editGradeLevelForm');
            form.action = `/admin/gradelevels/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_code').value = code;
            document.getElementById('edit_order').value = order;
            document.getElementById('edit_description').value = description || '';
        });

        // Reset create form on close
        document.getElementById('createGradeLevelModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('createGradeLevelForm').reset();
        });

        // Reset edit form on close
        document.getElementById('editGradeLevelModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('editGradeLevelForm').reset();
        });
    });
</script>
