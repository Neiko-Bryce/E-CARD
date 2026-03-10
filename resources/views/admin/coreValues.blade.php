<x-app-layout>
    <x-slot name="header">
        Core Values Management
    </x-slot>

    <style>
        .core-values-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .core-values-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .core-values-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-core-value {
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

        .btn-add-core-value:hover {
            background: #8B0022;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem) clamp(1.5rem, 3vw, 2rem);
        }

        .core-values-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .core-values-table thead th {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            text-align: left;
            font-weight: 600;
            font-size: clamp(0.8rem, 2vw, 0.875rem);
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
        }

        .core-values-table thead th:first-child {
            width: 60px;
            text-align: center;
        }

        .core-values-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: background 0.15s ease;
        }

        .core-values-table tbody tr:hover {
            background: #F7FAFC;
        }

        .core-values-table tbody td {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            color: #2D3748;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .core-values-table tbody td:first-child {
            text-align: center;
            color: #718096;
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

        .core-value-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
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

        /* Mobile Card Layout */
        @media (max-width: 768px) {
            .core-values-header {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-add-core-value {
                width: 100%;
                text-align: center;
            }

            .core-values-table {
                display: none;
            }

            /* Mobile Card View */
            .mobile-cards {
                display: block;
            }

            .core-value-card {
                background: white;
                border: 1px solid #E2E8F0;
                border-radius: 8px;
                padding: 1.25rem;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                transition: all 0.2s ease;
            }

            .core-value-card:hover {
                border-color: #A00028;
                box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
            }

            .core-value-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1rem;
                gap: 1rem;
            }

            .core-value-icon {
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

            .core-value-main-info {
                flex: 1;
            }

            .core-value-card-name {
                font-weight: 600;
                color: #2D3748;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .core-value-card-behavior {
                font-size: 0.85rem;
                color: #718096;
                word-break: break-word;
            }

            .core-value-card-number {
                background: #F7FAFC;
                color: #718096;
                padding: 0.25rem 0.75rem;
                border-radius: 6px;
                font-size: 0.85rem;
                font-weight: 600;
                flex-shrink: 0;
            }

            .core-value-card-info {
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

            .core-value-card-actions {
                display: grid;
                gap: 0.5rem;
                padding-top: 1rem;
                border-top: 1px solid #E2E8F0;
            }

            .core-value-card-actions .btn-action {
                width: 100%;
                justify-content: center;
            }

            .core-value-card-actions form {
                width: 100%;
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
            <div class="core-values-container">
                <div class="core-values-header">
                    <h2 class="core-values-title">Core Values & Behavior Statements</h2>
                    <button type="button" class="btn-add-core-value" data-bs-toggle="modal" data-bs-target="#createCoreValueModal">
                        + Add Core Value
                    </button>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="core-values-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Core Value</th>
                                <th>Behavior Statement</th>


                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($coreValues as $index => $value)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="core-value-badge {{ strtolower(str_replace('-', '', $value->core_value)) }}">
                                            {{ $value->core_value }}
                                        </span>
                                    </td>
                                    <td>{{ $value->behavior_statement }}</td>


                                    <td>
                                        <div class="actions-cell">
                                            <button type="button"
                                                    class="btn-action btn-edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editCoreValueModal"
                                                    data-id="{{ $value->id }}"
                                                    data-core-value="{{ $value->core_value }}"
                                                    data-behavior-statement="{{ $value->behavior_statement }}"
                                                    data-order="{{ $value->order }}"
                                                    data-is-active="{{ $value->is_active }}"
                                                    style="min-width:120px; justify-content:center;">
                                                Edit Core Value
                                            </button>
                                            <form action="{{ route('admin.coreValues.destroy', $value->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this core value?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" style="min-width:120px; justify-content:center;">Delete Core Value</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="fas fa-star"></i>
                                            <h3>No Core Values Found</h3>
                                            <p>There are no core values in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards">
                        @forelse($coreValues as $index => $value)
                            <div class="core-value-card">
                                <div class="core-value-card-header">
                                    <div class="core-value-icon">
                                        {{ substr($value->core_value, 0, 1) }}
                                    </div>
                                    <div class="core-value-main-info">
                                        <div class="core-value-card-name">{{ $value->core_value }}</div>
                                        <div class="core-value-card-behavior">{{ Str::limit($value->behavior_statement, 60) }}</div>
                                    </div>
                                    <div class="core-value-card-number">#{{ $index + 1 }}</div>
                                </div>

                                <div class="core-value-card-info">
                                    <div class="info-row">
                                        <span class="info-label">Order:</span>
                                        <span class="info-value">{{ $value->order }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="info-value">
                                            @if($value->is_active)
                                                <span class="text-success">● Active</span>
                                            @else
                                                <span class="text-danger">● Inactive</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Created:</span>
                                        <span class="info-value">{{ $value->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                <div class="core-value-card-actions">
                                    <button type="button"
                                            class="btn-action btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCoreValueModal"
                                            data-id="{{ $value->id }}"
                                            data-core-value="{{ $value->core_value }}"
                                            data-behavior-statement="{{ $value->behavior_statement }}"
                                            data-order="{{ $value->order }}"
                                            data-is-active="{{ $value->is_active }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.coreValues.destroy', $value->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this core value?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-star"></i>
                                <h3>No Core Values Found</h3>
                                <p>There are no core values in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.createCoreValue')
    @include('admin.editCoreValue')
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit modal population
        const editModal = document.getElementById('editCoreValueModal');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const coreValue = button.getAttribute('data-core-value');
                const behaviorStatement = button.getAttribute('data-behavior-statement');
                const order = button.getAttribute('data-order');
                const isActive = button.getAttribute('data-is-active');

                const form = document.getElementById('editCoreValueForm');
                form.action = `/admin/core-values/${id}`;

                document.getElementById('edit_core_value').value = coreValue;
                document.getElementById('edit_behavior_statement').value = behaviorStatement;
                document.getElementById('edit_order').value = order;
                document.getElementById('edit_is_active').value = isActive;
            });
        }

        if (coreValueSelect && behaviorStatementTextarea) {
            coreValueSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                if (defaultStatements[selectedValue]) {
                    behaviorStatementTextarea.value = defaultStatements[selectedValue][0];
                } else {
                    behaviorStatementTextarea.value = '';
                }
            });
        }

        // Reset create form on close
        const createCoreValueModal = document.getElementById('createCoreValueModal');
        if (createCoreValueModal) {
            createCoreValueModal.addEventListener('hidden.bs.modal', function () {
                const form = document.getElementById('createCoreValueForm');
                if (form) {
                    form.reset();
                }
            });
        }

        // Reset edit form on close
        const editCoreValueModal = document.getElementById('editCoreValueModal');
        if (editCoreValueModal) {
            editCoreValueModal.addEventListener('hidden.bs.modal', function () {
                const form = document.getElementById('editCoreValueForm');
                if (form) {
                    form.reset();
                }
            });
        }
    });
</script>
