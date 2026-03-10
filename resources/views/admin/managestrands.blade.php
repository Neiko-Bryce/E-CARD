<!-- resources/views/admin/modals/manage-strands.blade.php -->
<div class="modal fade" id="manageStrandsModal" tabindex="-1" aria-labelledby="manageStrandsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content gradelevel-modal">
            <!-- Modal Header -->
            <div class="modal-header gradelevel-modal-header">
                <h5 class="modal-title" id="manageStrandsModalLabel">
                    <i class="fas fa-cogs me-2"></i>
                    Manage Strands - <span id="currentTrackName">[Track Name]</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body gradelevel-modal-body">
                <!-- Add New Strand Form -->
                <div class="form-section mb-4">
                    <h6 class="section-title">
                        <i class="fas fa-plus-circle me-2"></i>
                        Add New Strand to this Track
                    </h6>
                    <form action="{{ route('admin.strands.store') }}" method="POST" id="addStrandForm">
                        @csrf
                        <input type="hidden" name="track_id" id="strand_track_id">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="new_strand_name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Strand Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="new_strand_name" name="name" required
                                       placeholder="e.g., STEM">
                            </div>
                            <div class="col-md-3">
                                <label for="new_strand_code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Strand Code
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="new_strand_code" name="code" required
                                       placeholder="e.g., STEM">
                            </div>
                            <div class="col-md-2">
                                <label for="new_strand_order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control gradelevel-input" id="new_strand_order" name="order" required
                                       placeholder="0" min="0" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on me-2"></i>Status
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="new_strand_status" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="new_strand_status">
                                        Active
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="new_strand_description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="new_strand_description" name="description"
                                          placeholder="Optional description" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fas fa-plus me-2"></i>Add Strand
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Existing Strands -->
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-list me-2"></i>
                        Existing Strands
                    </h6>
                    <div id="strandsListContainer">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading strands...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading strands...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer gradelevel-modal-footer">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .gradelevel-modal-header {
        background: linear-gradient(135deg, #A00028, #A00028);
    }
    .section-title {
        border-bottom: 2px solid #A00028;
    }
    .section-title i, .form-label i {
        color: #A00028;
    }
    .gradelevel-input:focus {
        border-color: #A00028;
        box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1);
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #A00028, #A00028);
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #A00028, #A00028);
    }
    .form-check-input:checked {
        background-color: #A00028;
        border-color: #A00028;
    }

    /* Strands List Styles */
    .strands-list {
        display: grid;
        gap: 0.75rem;
    }
    .strand-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #F8FAFC;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        transition: all 0.2s ease;
    }
    .strand-item:hover {
        border-color: #A00028;
        background: white;
    }
    .strand-info {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex: 1;
    }
    .strand-name {
        font-weight: 600;
        color: #2D3748;
        font-size: 0.95rem;
    }
    .strand-details {
        display: flex;
        gap: 1rem;
        font-size: 0.8rem;
        color: #718096;
    }
    .strand-detail {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .strand-actions {
        display: flex;
        gap: 0.5rem;
    }
    .btn-section-action {
        padding: 0.35rem 0.65rem;
        border-radius: 5px;
        font-size: 0.75rem;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        border: 1.5px solid;
        background: transparent;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Hide edit button by default and only show on strand item hover */
    /* Hide edit button completely */
    .btn-section-edit {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    /* Prevent hover from revealing it */
    .strand-item:hover .btn-section-edit {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }
    .btn-section-delete {
        color: #EF4444;
        border-color: #EF4444;
    }
    .btn-section-delete:hover {
        background: #EF4444;
        color: white;
    }
    .empty-sections {
        text-align: center;
        padding: 2rem;
        color: #718096;
    }
    .empty-sections i {
        font-size: 2rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentTrackId = null;

        // Handle strand form submission - IMPROVED VERSION
        const addStrandForm = document.getElementById('addStrandForm');
        if (addStrandForm) {
            addStrandForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.innerHTML;

                // Show loading state
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                submitButton.disabled = true;

                // Add AJAX header to ensure JSON response
                const headers = {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                };

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: headers
                })
                .then(response => {
                    if (!response.ok) {
                        // If response is not OK, try to parse error
                        return response.json().then(err => {
                            throw new Error(err.message || 'Network response was not ok');
                        }).catch(() => {
                            throw new Error('Network response was not ok');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Reset form
                        this.reset();

                        // Reload strands list
                        const trackId = document.getElementById('strand_track_id').value;
                        if (trackId) {
                            loadStrands(trackId);
                        }

                        // Show success message
                        showAlert(data.message || 'Strand created successfully!', 'success');
                    } else {
                        // Handle validation errors
                        if (data.errors) {
                            const errorMessages = Object.values(data.errors).flat().join(', ');
                            throw new Error(errorMessages);
                        }
                        throw new Error(data.message || 'Failed to create strand');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error creating strand: ' + error.message, 'error');
                })
                .finally(() => {
                    // Restore button state
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                });
            });
        }

        // Manage strands modal
        const manageStrandsModal = document.getElementById('manageStrandsModal');
        if (manageStrandsModal) {
            manageStrandsModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const trackId = button.getAttribute('data-track-id');
                const trackName = button.getAttribute('data-track-name');

                currentTrackId = trackId;

                document.getElementById('currentTrackName').textContent = trackName;
                document.getElementById('strand_track_id').value = trackId;

                // Load strands for this track
                loadStrands(trackId);
            });
        }

        // Function to load strands
        function loadStrands(trackId) {
            const strandsContainer = document.getElementById('strandsListContainer');
            strandsContainer.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading strands...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading strands...</p>
                </div>
            `;

            fetch(`/admin/tracks/${trackId}/strands`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(strands => {
                    renderStrands(strands);
                })
                .catch(error => {
                    console.error('Error loading strands:', error);
                    strandsContainer.innerHTML = `
                        <div class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <p>Error loading strands. Please try again.</p>
                        </div>
                    `;
                });
        }

        // Function to render strands
        function renderStrands(strands) {
            const strandsContainer = document.getElementById('strandsListContainer');

            if (!strands || strands.length === 0) {
                strandsContainer.innerHTML = `
                    <div class="empty-sections">
                        <i class="fas fa-inbox"></i>
                        <h6>No Strands Found</h6>
                        <p>No strands have been created for this track yet.</p>
                    </div>
                `;
                return;
            }

            let strandsHTML = '<div class="strands-list">';
            strands.forEach(strand => {
                strandsHTML += `
                    <div class="strand-item" data-strand-id="${strand.id}">
                        <div class="strand-info">
                            <div>
                                <div class="strand-name">${strand.name}</div>
                                <div class="strand-details">
                                    <span class="section-detail">
                                        <i class="fas fa-code"></i> ${strand.code}
                                    </span>
                                    <span class="section-detail">
                                        <i class="fas fa-sort-numeric-up"></i> Order: ${strand.order}
                                    </span>
                                    <span class="status-badge ${strand.is_active ? 'status-active' : 'status-inactive'}">
                                        ${strand.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </div>
                                ${strand.description ? `
                                <div class="section-description text-sm text-gray-600 mt-1">
                                    <i class="fas fa-align-left"></i> ${strand.description}
                                </div>
                                ` : ''}
                            </div>
                        </div>
                        <div class="strand-actions">
                            <button type="button" class="btn-section-action btn-section-edit d-none"
        onclick="editStrand(${strand.id})">
    <i class="fas fa-edit"></i> Edit
</button>
                            <button type="button" class="btn-section-action btn-section-delete"
                                    onclick="deleteStrand(${strand.id})">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                `;
            });
            strandsHTML += '</div>';
            strandsContainer.innerHTML = strandsHTML;
        }

        // Reset form when modal is closed
        document.getElementById('manageStrandsModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('addStrandForm').reset();
        });

        function showAlert(message, type) {
            // Create a simple toast notification
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
                <strong>${type === 'success' ? 'Success!' : 'Error!'}</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(alertDiv);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 5000);
        }
    });

    // Global functions for strand actions
    function editStrand(strandId) {
        // Implement edit functionality
        alert('Edit strand ' + strandId + ' - This functionality needs to be implemented');
    }

    function deleteStrand(strandId) {
        if (confirm('Are you sure you want to delete this strand? This action cannot be undone.')) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/admin/strands/${strandId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const strandElement = document.querySelector(`[data-strand-id="${strandId}"]`);
                    if (strandElement) {
                        strandElement.remove();
                    }

                    // Show success message
                    const showAlert = (message, type) => {
                        alert(message); // Simple alert for now
                    };
                    showAlert('Strand deleted successfully!', 'success');

                    // If no strands left, show empty state
                    const strandsContainer = document.getElementById('strandsListContainer');
                    const remainingStrands = strandsContainer.querySelectorAll('.strand-item');
                    if (remainingStrands.length === 0) {
                        strandsContainer.innerHTML = `
                            <div class="empty-sections">
                                <i class="fas fa-inbox"></i>
                                <h6>No Strands Found</h6>
                                <p>No strands have been created for this track yet.</p>
                            </div>
                        `;
                    }
                } else {
                    alert('Error deleting strand: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting strand. Please try again.');
            });
        }
    }
</script>
