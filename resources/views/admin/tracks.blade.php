<!-- resources/views/admin/tracks.blade.php -->
<x-app-layout>
    <x-slot name="header">
        Track & Strand Management
    </x-slot>

    <style>
        .tracks-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .tracks-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .tracks-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-track {
            background: #A00028;
            color: white;
            font-weight: 500;
            padding: clamp(0.5rem, 2vw, 0.6rem) clamp(1rem, 3vw, 1.25rem);
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s ease;
            border: none;
            cursor: pointer;
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            white-space: nowrap;
        }

        .btn-add-track:hover {
            background: #8B0022;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem) clamp(1.5rem, 3vw, 2rem);
        }

        .tracks-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .tracks-table thead th {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            text-align: left;
            font-weight: 600;
            font-size: clamp(0.8rem, 2vw, 0.875rem);
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
        }

        .tracks-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: background 0.15s ease;
        }

        .tracks-table tbody tr:hover {
            background: #F7FAFC;
        }

        .tracks-table tbody td {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            color: #2D3748;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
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

        .actions-cell {
            display: flex;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: clamp(0.35rem, 1.5vw, 0.45rem) clamp(0.5rem, 2vw, 0.65rem);
            border-radius: 5px;
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1.5px solid;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .btn-edit {
            color: #F59E0B;
            border-color: #F59E0B;
        }

        .btn-edit:hover {
            background: #F59E0B;
            color: white;
        }

        .btn-delete {
            color: #EF4444;
            border-color: #EF4444;
        }

        .btn-delete:hover {
            background: #EF4444;
            color: white;
        }

        .btn-toggle {
            color: #10B981;
            border-color: #10B981;
        }

        .btn-toggle:hover {
            background: #10B981;
            color: white;
        }

        .btn-strands {
            color: #EF4444;
            border-color: #EF4444;
        }

        .btn-strands:hover {
            background: #EF4444;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: clamp(2rem, 5vw, 3rem) clamp(1rem, 3vw, 2rem);
            color: #718096;
        }

        .empty-state i {
            font-size: clamp(2rem, 5vw, 3rem);
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: clamp(1rem, 3vw, 1.25rem);
            margin-bottom: 0.5rem;
            color: #2D3748;
        }

        .empty-state p {
            font-size: clamp(0.85rem, 2vw, 0.95rem);
        }

        /* Strands Styles */
        .strands-container {
            margin-top: 1rem;
            background: #F8FAFC;
            border-radius: 8px;
            padding: 1rem;
            border: 1px solid #E2E8F0;
        }

        .strands-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .strands-title {
            font-size: 1rem;
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-strand {
            background: #8B5CF6;
            color: white;
            font-weight: 500;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s ease;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .btn-add-strand:hover {
            background: #7C3AED;
        }

        .strands-list {
            display: grid;
            gap: 0.5rem;
        }

        .strand-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
        }

        .strand-info {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .strand-name {
            font-weight: 500;
            color: #2D3748;
        }

        .strand-details {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
            color: #718096;
        }

        .strand-actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Mobile Card Layout */
        @media (max-width: 768px) {
            .tracks-header {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-add-track {
                width: 100%;
                text-align: center;
            }

            .tracks-table {
                display: none;
            }

            .mobile-cards {
                display: block;
            }

            .track-card {
                background: white;
                border: 1px solid #E2E8F0;
                border-radius: 8px;
                padding: 1.25rem;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }

            .track-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1rem;
                gap: 1rem;
            }

            .track-icon {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 1.2rem;
                flex-shrink: 0;
            }

            .track-main-info {
                flex: 1;
            }

            .track-card-name {
                font-weight: 600;
                color: #2D3748;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .track-card-code {
                font-size: 0.85rem;
                color: #718096;
            }

            .track-card-info {
                display: grid;
                gap: 0.75rem;
                margin-bottom: 1rem;
                padding-top: 1rem;
                border-top: 1px solid #F7FAFC;
            }

            .info-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .info-label {
                font-size: 0.85rem;
                color: #718096;
                font-weight: 500;
            }

            .info-value {
                font-size: 0.9rem;
                color: #2D3748;
                font-weight: 500;
            }

            .track-card-actions {
                display: grid;
                gap: 0.5rem;
                padding-top: 1rem;
                border-top: 1px solid #E2E8F0;
            }

            .track-card-actions .btn-action {
                width: 100%;
                justify-content: center;
            }
        }

        @media (min-width: 769px) {
            .mobile-cards {
                display: none;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="tracks-container">
                <div class="tracks-header">
                    <h2 class="tracks-title">Tracks & Strands</h2>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <button type="button" class="btn-add-track" data-bs-toggle="modal" data-bs-target="#createTrackModal">
                            + Add Track
                        </button>

                    </div>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="tracks-table">
                        <thead>
                            <tr>
                                <th>Track</th>
                                <th>Code</th>
                                <th>Strands</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tracks as $track)
                                <tr>
                                    <td>
                                        <strong>{{ $track->name }}</strong>
                                    </td>
                                    <td>{{ $track->code }}</td>
                                    <td>
                                        @if($track->strands->count() > 0)
                                            <div class="strand-list">
                                                @foreach($track->strands->take(3) as $strand)
                                                    <span class="status-badge status-active">
                                                        {{ $strand->code }}
                                                    </span>
                                                @endforeach
                                                @if($track->strands->count() > 3)
                                                    <span class="text-sm text-gray-500">+{{ $track->strands->count() - 3 }} more</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-500">No strands</span>
                                        @endif
                                    </td>
                                    <td>{{ $track->order }}</td>
                                    <td>
                                        <span class="status-badge {{ $track->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $track->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $track->description ?: '-' }}</td>
                                    <td>
                                        <div class="actions-cell">
                                            <button type="button" class="btn-action btn-strands"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#manageStrandsModal"
                                                    data-track-id="{{ $track->id }}"
                                                    data-track-name="{{ $track->name }}">
                                                Strands
                                            </button>
                                            <form action="{{ route('admin.tracks.toggleStatus', $track->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-action btn-toggle">
                                                    {{ $track->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <button type="button" class="btn-action btn-edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editTrackModal"
                                                    data-id="{{ $track->id }}"
                                                    data-name="{{ $track->name }}"
                                                    data-code="{{ $track->code }}"
                                                    data-order="{{ $track->order }}"
                                                    data-description="{{ $track->description }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.tracks.destroy', $track->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this track? All associated strands will also be deleted.');"
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fas fa-project-diagram"></i>
                                            <h3>No Tracks Found</h3>
                                            <p>There are no tracks in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards">
                        @forelse($tracks as $track)
                            <div class="track-card">
                                <div class="track-card-header">
                                    <div class="track-icon">
                                        {{ substr($track->name, 0, 1) }}
                                    </div>
                                    <div class="track-main-info">
                                        <div class="track-card-name">{{ $track->name }}</div>
                                        <div class="track-card-code">{{ $track->code }}</div>
                                    </div>
                                </div>

                                <div class="track-card-info">
                                    <div class="info-row">
                                        <span class="info-label">Strands:</span>
                                        <span class="info-value">
                                            @if($track->strands->count() > 0)
                                                {{ $track->strands->count() }} strand(s)
                                            @else
                                                No strands
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Order:</span>
                                        <span class="info-value">{{ $track->order }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="status-badge {{ $track->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $track->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="track-card-actions">
                                    <button type="button" class="btn-action btn-strands"
                                            data-bs-toggle="modal"
                                            data-bs-target="#manageStrandsModal"
                                            data-track-id="{{ $track->id }}"
                                            data-track-name="{{ $track->name }}">
                                        Manage Strands
                                    </button>
                                    <form action="{{ route('admin.tracks.toggleStatus', $track->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-action btn-toggle">
                                            {{ $track->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <button type="button" class="btn-action btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editTrackModal"
                                            data-id="{{ $track->id }}"
                                            data-name="{{ $track->name }}"
                                            data-code="{{ $track->code }}"
                                            data-order="{{ $track->order }}"
                                            data-description="{{ $track->description }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.tracks.destroy', $track->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this track? All associated strands will also be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-project-diagram"></i>
                                <h3>No Tracks Found</h3>
                                <p>There are no tracks in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Modals -->
    @include('admin.createtrack')
    @include('admin.edittrack')

    @include('admin.managestrands')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Edit track modal population
            const editTrackModal = document.getElementById('editTrackModal');
            if (editTrackModal) {
                editTrackModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const id = button.getAttribute('data-id');
                    const name = button.getAttribute('data-name');
                    const code = button.getAttribute('data-code');
                    const order = button.getAttribute('data-order');
                    const description = button.getAttribute('data-description');

                    const form = document.getElementById('editTrackForm');
                    form.action = `/admin/tracks/${id}`;
                    document.getElementById('edit_track_name').value = name;
                    document.getElementById('edit_track_code').value = code;
                    document.getElementById('edit_track_order').value = order;
                    document.getElementById('edit_track_description').value = description || '';
                });
            }

            // Manage strands modal
            const manageStrandsModal = document.getElementById('manageStrandsModal');
            if (manageStrandsModal) {
                manageStrandsModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const trackId = button.getAttribute('data-track-id');
                    const trackName = button.getAttribute('data-track-name');

                    document.getElementById('currentTrackName').textContent = trackName;
                    document.getElementById('strand_track_id').value = trackId;

                    // Load strands for this track
                    loadStrands(trackId);
                });
            }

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
                    .then(response => response.json())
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

            function renderStrands(strands) {
                const strandsContainer = document.getElementById('strandsListContainer');

                if (strands.length === 0) {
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
                                <button type="button" class="btn-section-action btn-section-edit"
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
        });

        function editStrand(strandId) {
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
                        alert('Strand deleted successfully!');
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
</x-app-layout>
