<!-- resources/views/admin/modals/create-strand.blade.php -->
<div class="modal fade" id="createStrandModal" tabindex="-1" aria-labelledby="createStrandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content gradelevel-modal">
            <form action="{{ route('admin.strands.store') }}" method="POST" id="createStrandForm">
                @csrf

                <!-- Modal Header -->
                <div class="modal-header gradelevel-modal-header">
                    <h5 class="modal-title" id="createStrandModalLabel">
                        <i class="fas fa-road me-2"></i>
                        Add New Strand
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body gradelevel-modal-body">
                    <div class="form-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Strand Details
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="track_id" class="form-label">
                                    <i class="fas fa-project-diagram me-2"></i>Track
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-control gradelevel-input" id="track_id" name="track_id" required>
                                    <option value="">Select Track</option>
                                    @foreach($tracks ?? [] as $track)
                                        <option value="{{ $track->id }}">{{ $track->name }} ({{ $track->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="strand_name" class="form-label">
                                    <i class="fas fa-font me-2"></i>Strand Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="strand_name" name="name" required
                                       placeholder="e.g., Science, Technology, Engineering, and Mathematics">
                            </div>
                            <div class="col-md-6">
                                <label for="strand_code" class="form-label">
                                    <i class="fas fa-code me-2"></i>Strand Code
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control gradelevel-input" id="strand_code" name="code" required
                                       placeholder="e.g., STEM">
                            </div>
                            <div class="col-md-6">
                                <label for="strand_order" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>Order
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control gradelevel-input" id="strand_order" name="order" required
                                       placeholder="e.g., 1" min="0" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="strand_status" class="form-label">
                                    <i class="fas fa-toggle-on me-2"></i>Status
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="strand_status" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="strand_status">
                                        Active
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="strand_description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control gradelevel-input" id="strand_description" name="description"
                                          placeholder="Optional description of the strand" rows="3"></textarea>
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
                        <i class="fas fa-plus me-2"></i>Create Strand
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .gradelevel-modal-header {
        background: linear-gradient(135deg, #10B981, #059669);
    }
    .section-title {
        border-bottom: 2px solid #10B981;
    }
    .section-title i, .form-label i {
        color: #10B981;
    }
    .gradelevel-input:focus {
        border-color: #10B981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #10B981, #059669);
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #059669, #047857);
    }
    .form-check-input:checked {
        background-color: #10B981;
        border-color: #10B981;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Reset create form on close
        document.getElementById('createStrandModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('createStrandForm').reset();
        });

        // Load tracks dynamically if not passed from controller
        function loadTracks() {
            const trackSelect = document.getElementById('track_id');
            if (trackSelect && trackSelect.options.length <= 1) {
                fetch('/admin/tracks-list')
                    .then(response => response.json())
                    .then(tracks => {
                        trackSelect.innerHTML = '<option value="">Select Track</option>';
                        tracks.forEach(track => {
                            trackSelect.innerHTML += `<option value="${track.id}">${track.name} (${track.code})</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading tracks:', error);
                    });
            }
        }

        // Load tracks when modal is shown
        document.getElementById('createStrandModal').addEventListener('show.bs.modal', function () {
            loadTracks();
        });
    });
</script>
