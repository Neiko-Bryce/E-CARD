<x-app-layout>
    <x-slot name="header">
        Grade Level Management
    </x-slot>

    <style>
        /* Your existing CSS styles remain the same */
        .gradelevels-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .gradelevels-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .gradelevels-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-gradelevel {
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

        .btn-add-gradelevel:hover {
            background: #8B0022;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem) clamp(1.5rem, 3vw, 2rem);
        }

        .gradelevels-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .gradelevels-table thead th {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            text-align: left;
            font-weight: 600;
            font-size: clamp(0.8rem, 2vw, 0.875rem);
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
        }

        .gradelevels-table thead th:first-child {
            width: 60px;
            text-align: center;
        }

        .gradelevels-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: background 0.15s ease;
        }

        .gradelevels-table tbody tr:hover {
            background: #F7FAFC;
        }

        .gradelevels-table tbody td {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            color: #2D3748;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .gradelevels-table tbody td:first-child {
            text-align: center;
            color: #718096;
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

        .btn-sections {
            color: #A00028;
            border-color: #A00028;
        }

        .btn-sections:hover {
            background: #A00028;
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

        /* Sections Styles */
        .sections-container {
            margin-top: 1rem;
            background: #F8FAFC;
            border-radius: 8px;
            padding: 1rem;
            border: 1px solid #E2E8F0;
        }

        .sections-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .sections-title {
            font-size: 1rem;
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-section {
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

        .btn-add-section:hover {
            background: #7C3AED;
        }

        .sections-list {
            display: grid;
            gap: 0.5rem;
        }

        .section-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
        }

        .section-info {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .section-name {
            font-weight: 500;
            color: #2D3748;
        }

        .section-details {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
            color: #718096;
        }

        .section-actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Mobile Card Layout */
        @media (max-width: 1024px) {
            .table-wrapper {
                padding: 1rem;
            }

            .gradelevels-table {
                min-width: 700px;
            }

            .actions-cell {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-action {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .gradelevels-header {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-add-gradelevel {
                width: 100%;
                text-align: center;
            }

            .gradelevels-table {
                display: none;
            }

            /* Mobile Card View */
            .mobile-cards {
                display: block;
            }

            .gradelevel-card {
                background: white;
                border: 1px solid #E2E8F0;
                border-radius: 8px;
                padding: 1.25rem;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                transition: all 0.2s ease;
            }

            .gradelevel-card:hover {
                border-color: #A00028;
                box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
            }

            .gradelevel-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1rem;
                gap: 1rem;
            }

            .gradelevel-icon {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 1.2rem;
                flex-shrink: 0;
            }

            .gradelevel-main-info {
                flex: 1;
            }

            .gradelevel-card-name {
                font-weight: 600;
                color: #2D3748;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .gradelevel-card-code {
                font-size: 0.85rem;
                color: #718096;
                word-break: break-word;
            }

            .gradelevel-card-number {
                background: #F7FAFC;
                color: #718096;
                padding: 0.25rem 0.75rem;
                border-radius: 6px;
                font-size: 0.85rem;
                font-weight: 600;
                flex-shrink: 0;
            }

            .gradelevel-card-info {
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

            .gradelevel-card-actions {
                display: grid;
                gap: 0.5rem;
                padding-top: 1rem;
                border-top: 1px solid #E2E8F0;
            }

            .gradelevel-card-actions .btn-action {
                width: 100%;
                justify-content: center;
            }

            .gradelevel-card-actions form {
                width: 100%;
            }

            /* Mobile sections */
            .sections-container {
                margin-top: 1rem;
                padding: 0.75rem;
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

            .section-actions .btn-action {
                flex: 1;
            }
        }

        @media (min-width: 769px) {
            .mobile-cards {
                display: none;
            }
        }

        /* Small mobile devices */
        @media (max-width: 480px) {
            .gradelevels-header {
                padding: 1rem;
            }

            .table-wrapper {
                padding: 0.75rem;
            }

            .gradelevel-card {
                padding: 1rem;
            }

            .gradelevel-card-name {
                font-size: 1rem;
            }

            .gradelevel-icon {
                width: 45px;
                height: 45px;
                font-size: 1.1rem;
            }
        }

        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .gradelevels-table {
                min-width: 100%;
            }

            .actions-cell {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .btn-action {
                width: auto;
                flex: 1;
                min-width: 80px;
            }
        }

        /* Print styles */
        @media print {
            .btn-add-gradelevel,
            .btn-action,
            .actions-cell {
                display: none !important;
            }
        }

        .btn-add-user {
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

        .btn-add-user:hover {
            background: #8B0022;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="gradelevels-container">
                <div class="gradelevels-header">
                    <h2 class="gradelevels-title">Grade Levels</h2>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <button type="button" class="btn-add-user" data-bs-toggle="modal" data-bs-target="#createGradeLevelModal">
                            + Add Grade Level
                        </button>
                        <a href="{{ route('admin.assignadviser') }}" class="btn-add-user" style="background: #8B0022;">
                            <i class="fas fa-link me-2"></i>Assign Advisers
                        </a>
                    </div>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="gradelevels-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Grade Level</th>
                                <th>Code</th>

                                <th>Status</th>
                                <th>Description</th>
                                <th>Advisers</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gradeLevels as $index => $gradeLevel)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $gradeLevel->name }}</strong>
                                        @if($gradeLevel->sections->count() > 0)
                                            <div class="text-sm text-gray-500 mt-1">
                                                {{ $gradeLevel->sections->count() }} section(s)
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $gradeLevel->code }}</td>

                                    <td>
                                        <span class="status-badge {{ $gradeLevel->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $gradeLevel->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $gradeLevel->description ?: '-' }}</td>
                                    <td>
                                        @php
                                            // Get all sections with advisers for this grade level
                                            $sectionsWithAdvisers = $gradeLevel->sections->filter(function($section) {
                                                return $section->has_adviser && $section->adviser;
                                            });
                                        @endphp

                                        @if($sectionsWithAdvisers->count() > 0)
                                            <div class="subject-list">
                                                @foreach($sectionsWithAdvisers as $section)
                                                    <span class="subject-badge" title="{{ $section->name }} - {{ $section->adviser->name }}">
                                                        {{ $section->code }}: {{ $section->adviser->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="no-subjects">No advisers assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button type="button" class="btn-action btn-sections"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#createSectionModal"
                                                    data-gradelevel-id="{{ $gradeLevel->id }}"
                                                    data-gradelevel-name="{{ $gradeLevel->name }}">
                                                Sections
                                            </button>
                                            <form action="{{ route('admin.gradelevel.toggleStatus', $gradeLevel->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-action btn-toggle">
                                                    {{ $gradeLevel->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <button type="button" class="btn-action btn-edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editGradeLevelModal"
                                                    data-id="{{ $gradeLevel->id }}"
                                                    data-name="{{ $gradeLevel->name }}"
                                                    data-code="{{ $gradeLevel->code }}"

                                                    data-description="{{ $gradeLevel->description }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.gradelevel.destroy', $gradeLevel->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this grade level?');"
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
                                            <i class="fas fa-graduation-cap"></i>
                                            <h3>No Grade Levels Found</h3>
                                            <p>There are no grade levels in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards">
                        @forelse($gradeLevels as $index => $gradeLevel)
                            <div class="gradelevel-card">
                                <div class="gradelevel-card-header">
                                    <div class="gradelevel-icon">
                                        {{ substr($gradeLevel->name, 0, 1) }}
                                    </div>
                                    <div class="gradelevel-main-info">
                                        <div class="gradelevel-card-name">{{ $gradeLevel->name }}</div>
                                        <div class="gradelevel-card-code">{{ $gradeLevel->code }}</div>
                                        @if($gradeLevel->sections->count() > 0)
                                            <div class="text-sm text-gray-500 mt-1">
                                                {{ $gradeLevel->sections->count() }} section(s)
                                            </div>
                                        @endif
                                    </div>
                                    <div class="gradelevel-card-number">#{{ $index + 1 }}</div>
                                </div>

                                <div class="gradelevel-card-info">

                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="status-badge {{ $gradeLevel->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $gradeLevel->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Description:</span>
                                        <span class="info-value">{{ $gradeLevel->description ?: '-' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Advisers:</span>
                                        <span class="info-value">
                                            @php
                                                $sectionsWithAdvisers = $gradeLevel->sections->filter(function($section) {
                                                    return $section->has_adviser && $section->adviser;
                                                });
                                            @endphp

                                            @if($sectionsWithAdvisers->count() > 0)
                                                <div class="mobile-subjects">
                                                    @foreach($sectionsWithAdvisers as $section)
                                                        <span class="subject-badge" title="{{ $section->name }} - {{ $section->adviser->name }}">
                                                            {{ $section->code }}: {{ $section->adviser->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="no-subjects">No advisers</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="gradelevel-card-actions">
                                    <button type="button" class="btn-action btn-sections"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createSectionModal"
                                            data-gradelevel-id="{{ $gradeLevel->id }}"
                                            data-gradelevel-name="{{ $gradeLevel->name }}">
                                        Manage Sections
                                    </button>
                                    <form action="{{ route('admin.gradelevel.toggleStatus', $gradeLevel->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-action btn-toggle">
                                            {{ $gradeLevel->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <button type="button" class="btn-action btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editGradeLevelModal"
                                            data-id="{{ $gradeLevel->id }}"
                                            data-name="{{ $gradeLevel->name }}"
                                            data-code="{{ $gradeLevel->code }}"
                                            data-order="{{ $gradeLevel->order }}"
                                            data-description="{{ $gradeLevel->description }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.gradelevel.destroy', $gradeLevel->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this grade level?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-graduation-cap"></i>
                                <h3>No Grade Levels Found</h3>
                                <p>There are no grade levels in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.creategradelevel')
    @include('admin.createsection')


    <script>
document.addEventListener('DOMContentLoaded', function() {
    let currentGradeLevelId = null;
    let currentGradeLevelName = null;

    // Handle section modal opening
    const sectionButtons = document.querySelectorAll('.btn-sections');
    sectionButtons.forEach(button => {
        button.addEventListener('click', function() {
            currentGradeLevelId = this.getAttribute('data-gradelevel-id');
            currentGradeLevelName = this.getAttribute('data-gradelevel-name');

            // Set the grade level ID in the hidden input
            document.getElementById('grade_level_id').value = currentGradeLevelId;

            // Update modal title and current grade level name
            const modalTitle = document.getElementById('createSectionModalLabel');
            const currentGradeLevelSpan = document.getElementById('currentGradeLevelName');

            modalTitle.innerHTML = `<i class="fas fa-layer-group me-2"></i>Manage Sections - ${currentGradeLevelName}`;
            currentGradeLevelSpan.textContent = currentGradeLevelName;

            // Load sections for this grade level
            loadSections(currentGradeLevelId);
        });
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

        // Fetch sections from API - using the correct route name
        fetch(`/admin/sections/${gradeLevelId}`)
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
    function renderSections(sections) {
        const sectionsContainer = document.getElementById('sectionsListContainer');

        if (sections.length === 0) {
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
                            ${section.description ? `
                            <div class="section-description text-sm text-gray-600 mt-1">
                                <i class="fas fa-align-left"></i> ${section.description}
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    <div class="section-actions">
                        <button type="button" class="btn-section-action btn-section-edit"
                                onclick="editSection(${section.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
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

    // Handle section form submission
    const sectionForm = document.getElementById('createSectionForm');
    if (sectionForm) {
        sectionForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Show loading state
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
            submitButton.disabled = true;

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Reset form
                    this.reset();

                    // Reload sections list
                    if (currentGradeLevelId) {
                        loadSections(currentGradeLevelId);
                    }

                    // Show success message
                    showAlert('Section created successfully!', 'success');
                } else {
                    throw new Error(data.message || 'Failed to create section');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error creating section: ' + error.message, 'error');
            })
            .finally(() => {
                // Restore button state
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });
    }

    // Reset form when modal is closed
    document.getElementById('createSectionModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('createSectionForm').reset();
    });

    // Alert function
    function showAlert(message, type) {
        // Create a simple alert - you can replace this with a toast notification
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Add to the top of the page
        document.querySelector('.max-w-7xl').insertBefore(alertDiv, document.querySelector('.gradelevels-container'));

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        }, 5000);
    }
});

// Global functions for section actions
function editSection(sectionId) {
    // Implement edit functionality
    alert('Edit section ' + sectionId + ' - This functionality needs to be implemented');
}

function deleteSection(sectionId) {
    if (confirm('Are you sure you want to delete this section?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch(`/admin/sections/${sectionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Remove section from list
                const sectionElement = document.querySelector(`[data-section-id="${sectionId}"]`);
                if (sectionElement) {
                    sectionElement.remove();
                }
                showAlert('Section deleted successfully!', 'success');

                // If no sections left, show empty state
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
            } else {
                throw new Error(data.message || 'Failed to delete section');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error deleting section: ' + error.message, 'error');
        });
    }
}

// Edit modal population for grade levels
document.addEventListener('DOMContentLoaded', function() {
    const editModal = document.getElementById('editGradeLevelModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const code = button.getAttribute('data-code');
            const order = button.getAttribute('data-order');
            const description = button.getAttribute('data-description');
            const form = document.getElementById('editGradeLevelForm');
            form.action = `/admin/gradelevel/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_code').value = code;
            document.getElementById('edit_order').value = order;
            document.getElementById('edit_description').value = description || '';
        });
    }
});
</script>
</x-app-layout>
