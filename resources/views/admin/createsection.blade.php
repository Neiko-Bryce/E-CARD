    <!-- Add Section Modal -->
    <div class="modal fade" id="createSectionModal" tabindex="-1" aria-labelledby="createSectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content gradelevel-modal">
                <form action="{{ route('admin.sections.store') }}" method="POST" id="createSectionForm">
                    @csrf
                    <input type="hidden" name="grade_level_id" id="grade_level_id">

                    <!-- Modal Header -->
                    <div class="modal-header gradelevel-modal-header">
                        <h5 class="modal-title" id="createSectionModalLabel">
                            <i class="fas fa-layer-group me-2"></i>
                            Add New Section
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body gradelevel-modal-body">
    <!-- Existing Sections -->
    <div class="form-section mb-4">
        <h6 class="section-title">
            <i class="fas fa-list me-2"></i>
            Existing Sections for <span id="currentGradeLevelName" class="text-primary">[Grade Level]</span>
        </h6>
        <div id="sectionsListContainer">
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading sections...</span>
                </div>
                <p class="mt-2 text-muted">Loading sections...</p>
            </div>
        </div>
    </div>

    <!-- Add New Section Form -->
    <div class="form-section">
        <h6 class="section-title">
            <i class="fas fa-plus-circle me-2"></i>
            Add New Section
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="section_name" class="form-label">
                    <i class="fas fa-font me-2"></i>Section Name
                    <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control gradelevel-input" id="section_name" name="name" required placeholder="e.g., Section A">
            </div>
            <div class="col-md-6">
                <label for="section_code" class="form-label">
                    <i class="fas fa-code me-2"></i>Section Code
                    <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control gradelevel-input" id="section_code" name="code" required placeholder="e.g., SEC-A">
            </div>

            <!-- Track and Strand Selection (Only for Grades 11-12) -->
            <div class="col-md-6" id="trackField" style="display: none;">
                <label for="track_id" class="form-label">
                    <i class="fas fa-road me-2"></i>Track
                    <span class="text-danger">*</span>
                </label>
                <select class="form-control gradelevel-input" id="track_id" name="track_id">
                    <option value="">Select Track</option>
                    @foreach($tracks as $track)
                        <option value="{{ $track->id }}">{{ $track->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6" id="strandField" style="display: none;">
                <label for="strand_id" class="form-label">
                    <i class="fas fa-link me-2"></i>Strand
                    <span class="text-danger">*</span>
                </label>
                <select class="form-control gradelevel-input" id="strand_id" name="strand_id">
                    <option value="">Select Strand</option>
                    <!-- Strands will be loaded dynamically based on track selection -->
                </select>
            </div>

            <div class="col-md-6">
                <label for="room_number" class="form-label">
                    <i class="fas fa-door-open me-2"></i>Room Number
                </label>
                <input type="text" class="form-control gradelevel-input" id="room_number" name="room_number" placeholder="e.g., Room 101">
            </div>
            <div class="col-md-6">
                <label for="capacity" class="form-label">
                    <i class="fas fa-users me-2"></i>Capacity
                    <span class="text-danger">*</span>
                </label>
                <input type="number" class="form-control gradelevel-input" id="capacity" name="capacity" required placeholder="e.g., 40" min="1">
            </div>
            <div class="col-12">
                <label for="section_description" class="form-label">
                    <i class="fas fa-align-left me-2"></i>Description
                </label>
                <textarea class="form-control gradelevel-input" id="section_description" name="description" placeholder="Optional description" rows="2"></textarea>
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
                            <i class="fas fa-plus me-2"></i>Add Section
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .track-strand-info {
            background: #F0F9FF;
            border-left: 4px solid #A00028;
            padding: 0.75rem;
            margin: 0.5rem 0;
            border-radius: 4px;
        }

        .track-strand-info .label {
            font-weight: 600;
            color: #2D3748;
        }

        .track-strand-info .value {
            color: #4A5568;
        }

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
            max-height: 70vh;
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
            margin-bottom: 1.5rem;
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

        /* Sections List Styles */
        .sections-list {
            display: grid;
            gap: 0.75rem;
        }
        .section-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #F8FAFC;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            transition: all 0.2s ease;
        }
        .section-item:hover {
            border-color: #A00028;
            background: white;
        }
        .section-info {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex: 1;
        }
        .section-name {
            font-weight: 600;
            color: #2D3748;
            font-size: 0.95rem;
        }
        .section-details {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
            color: #718096;
        }
        .section-detail {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .section-actions {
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
        .status-badge {
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .status-active {
            background: #D1FAE5;
            color: #065F46;
        }
        .status-inactive {
            background: #FEE2E2;
            color: #991B1B;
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
            .section-item {
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem;
            }
            .section-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            .section-actions {
                width: 100%;
                justify-content: space-between;
            }
        }

        .track-strand-display {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .track-badge {
            background: #A00028;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .strand-badge {
            background: #4A5568;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
    let currentGradeLevelId = null;
    let currentGradeLevelName = null;
    let currentIsSeniorHigh = false;

    // Handle section modal opening
    const sectionButtons = document.querySelectorAll('.btn-sections');
    sectionButtons.forEach(button => {
        button.addEventListener('click', function() {
            currentGradeLevelId = this.getAttribute('data-gradelevel-id');
            currentGradeLevelName = this.getAttribute('data-gradelevel-name');

            // Check if this is Grade 11 or 12
            currentIsSeniorHigh = currentGradeLevelName.includes('11') || currentGradeLevelName.includes('12');

            // Set the grade level ID in the hidden input
            document.getElementById('grade_level_id').value = currentGradeLevelId;

            // Update modal title and current grade level name
            const modalTitle = document.getElementById('createSectionModalLabel');
            const currentGradeLevelSpan = document.getElementById('currentGradeLevelName');

            modalTitle.innerHTML = `<i class="fas fa-layer-group me-2"></i>Manage Sections - ${currentGradeLevelName}`;
            currentGradeLevelSpan.textContent = currentGradeLevelName;

            // Show/hide track and strand fields based on grade level
            const trackField = document.getElementById('trackField');
            const strandField = document.getElementById('strandField');

            if (currentIsSeniorHigh) {
                trackField.style.display = 'block';
                strandField.style.display = 'block';
                // Make required for senior high
                document.getElementById('track_id').setAttribute('required', 'required');
                document.getElementById('strand_id').setAttribute('required', 'required');
            } else {
                trackField.style.display = 'none';
                strandField.style.display = 'none';
                // Remove required and clear values for junior high
                document.getElementById('track_id').removeAttribute('required');
                document.getElementById('strand_id').removeAttribute('required');
                document.getElementById('track_id').value = '';
                document.getElementById('strand_id').innerHTML = '<option value="">Select Strand</option>';
            }

            // Load sections for this grade level
            loadSections(currentGradeLevelId);
        });
    });

    // Load strands when track is selected
    document.getElementById('track_id').addEventListener('change', function() {
        const trackId = this.value;
        const strandSelect = document.getElementById('strand_id');

        if (trackId) {
            // Show loading in strand dropdown
            strandSelect.innerHTML = '<option value="">Loading strands...</option>';

            fetch(`/admin/tracks/${trackId}/strands`)
                .then(response => response.json())
                .then(strands => {
                    strandSelect.innerHTML = '<option value="">Select Strand</option>';
                    strands.forEach(strand => {
                        strandSelect.innerHTML += `<option value="${strand.id}">${strand.name} (${strand.code})</option>`;
                    });
                })
                .catch(error => {
                    console.error('Error loading strands:', error);
                    strandSelect.innerHTML = '<option value="">Error loading strands</option>';
                });
        } else {
            strandSelect.innerHTML = '<option value="">Select Strand</option>';
        }
    });

    // Function to load sections
    function loadSections(gradeLevelId) {
        const sectionsContainer = document.getElementById('sectionsListContainer');

        // Show loading
        sectionsContainer.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading sections...</span>
                </div>
                <p class="mt-2 text-muted">Loading sections...</p>
            </div>
        `;

        fetch(`/admin/sections/${gradeLevelId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(sections => {
            renderSections(sections);
        })
        .catch(error => {
            console.error('Error loading sections:', error);
            sectionsContainer.innerHTML = `
                <div class="text-center py-4 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <p>Error loading sections. Please try again.</p>
                </div>
            `;
        });
    }

    // Function to render sections
    // Function to render sections
function renderSections(sections) {
    const sectionsContainer = document.getElementById('sectionsListContainer');

    // DEBUG: Check what data we're receiving
    console.log('Sections data:', sections);

    if (!sections || sections.length === 0) {
        sectionsContainer.innerHTML = `
            <div class="empty-sections">
                <i class="fas fa-inbox"></i>
                <h6>No Sections Found</h6>
                <p>No sections have been created for this grade level yet.</p>
            </div>
        `;
        return;
    }

    let sectionsHTML = '<div class="sections-list">';

    sections.forEach(section => {
        // Check if this section has track and strand (for senior high)
        const hasTrackStrand = section.track && section.strand;

        // DEBUG: Check individual section
        console.log('Section:', section.name, 'Track:', section.track, 'Strand:', section.strand);

        sectionsHTML += `
            <div class="section-item" data-section-id="${section.id}">
                <div class="section-info">
                    <div>
                        <div class="section-name">${section.name}</div>
                        <div class="section-details">
                            <span class="section-detail">
                                <i class="fas fa-code"></i> ${section.code}
                            </span>
                            ${section.room_number ? `
                            <span class="section-detail">
                                <i class="fas fa-door-open"></i> ${section.room_number}
                            </span>
                            ` : ''}
                            <span class="section-detail">
                                <i class="fas fa-users"></i> Capacity: ${section.capacity}
                            </span>
                            <span class="status-badge ${section.is_active ? 'status-active' : 'status-inactive'}">
                                ${section.is_active ? 'Active' : 'Inactive'}
                            </span>
                        </div>
                        ${hasTrackStrand ? `
                        <div class="track-strand-display">
                            <span class="track-badge">${section.track.name}</span>
                            <span class="strand-badge">${section.strand.name} (${section.strand.code})</span>
                        </div>
                        ` : ''}
                        ${section.description ? `
                        <div class="section-description text-sm text-gray-600 mt-1">
                            <i class="fas fa-align-left"></i> ${section.description}
                        </div>
                        ` : ''}
                    </div>
                </div>
                <div class="section-actions">
                    <button type="button" class="btn-section-action btn-section-delete"
                            onclick="deleteSection(${section.id})">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        `;
    });

    sectionsHTML += '</div>';
    sectionsContainer.innerHTML = sectionsHTML;
}
        // Handle section form submission - FIXED VERSION
// Handle section form submission
            const sectionForm = document.getElementById('createSectionForm');
            if (sectionForm) {
                sectionForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const submitButton = this.querySelector('button[type="submit"]');

                    // Show loading
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                    submitButton.disabled = true;

                    // Remove track/strand for junior high
                    if (!currentIsSeniorHigh) {
                        formData.delete('track_id');
                        formData.delete('strand_id');
                    }

                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Reset form and reload sections
                            this.reset();
                            loadSections(currentGradeLevelId);
                            showAlert('Section created successfully!', 'success');

                            // Close modal after delay
                            setTimeout(() => {
                                bootstrap.Modal.getInstance(document.getElementById('createSectionModal')).hide();
                            }, 1500);
                        } else {
                            throw new Error(data.message || 'Failed to create section');
                        }
                    })
                    .catch(error => {
                        showAlert('Error: ' + error.message, 'error');
                    })
                    .finally(() => {
                        // Restore button
                        submitButton.innerHTML = '<i class="fas fa-plus me-2"></i>Add Section';
                        submitButton.disabled = false;
                    });
                });
            }

        });

    // Global functions for section actions
    function deleteSection(sectionId) {
        if (confirm('Are you sure you want to delete this section? This action cannot be undone.')) {
            fetch(`/admin/sections/${sectionId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const sectionElement = document.querySelector(`[data-section-id="${sectionId}"]`);
                    if (sectionElement) {
                        sectionElement.remove();
                    }
                    alert('Section deleted successfully!');

                    const sectionsContainer = document.getElementById('sectionsListContainer');
                    const remainingSections = sectionsContainer.querySelectorAll('.section-item');
                    if (remainingSections.length === 0) {
                        sectionsContainer.innerHTML = `
                            <div class="empty-sections">
                                <i class="fas fa-inbox"></i>
                                <h6>No Sections Found</h6>
                                <p>No sections have been created for this grade level yet.</p>
                            </div>
                        `;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting section. Please try again.');
            });
        }
    }
</script>
