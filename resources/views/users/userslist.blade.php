<x-app-layout>
    <x-slot name="header">
        User Management
    </x-slot>

    <style>
        .users-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .users-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .users-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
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

        .table-wrapper {
            overflow-x: auto;
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem) clamp(1.5rem, 3vw, 2rem);
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .users-table thead th {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            text-align: left;
            font-weight: 600;
            font-size: clamp(0.8rem, 2vw, 0.875rem);
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
        }

        .users-table thead th:first-child {
            width: 60px;
            text-align: center;
        }

        .users-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: background 0.15s ease;
        }

        .users-table tbody tr:hover {
            background: #F7FAFC;
        }

        .users-table tbody td {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            color: #2D3748;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .users-table tbody td:first-child {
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

        .btn-view {
            color: #3B82F6;
            border-color: #3B82F6;
        }

        .btn-view:hover {
            background: #3B82F6;
            color: white;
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

        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .role-administrator {
            background: #FEE2E2;
            color: #991B1B;
        }

        .role-teacher {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .role-student {
            background: #D1FAE5;
            color: #065F46;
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
        @media (max-width: 1024px) {
            .table-wrapper {
                padding: 1rem;
            }

            .users-table {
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
            .users-header {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-add-user {
                width: 100%;
                text-align: center;
            }

            .users-table {
                display: none;
            }

            /* Mobile Card View */
            .mobile-cards {
                display: block;
            }

            .user-card {
                background: white;
                border: 1px solid #E2E8F0;
                border-radius: 8px;
                padding: 1.25rem;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                transition: all 0.2s ease;
            }

            .user-card:hover {
                border-color: #A00028;
                box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
            }

            .user-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1rem;
                gap: 1rem;
            }

            .user-avatar {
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

            .user-main-info {
                flex: 1;
            }

            .user-card-name {
                font-weight: 600;
                color: #2D3748;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .user-card-email {
                font-size: 0.85rem;
                color: #718096;
                word-break: break-word;
            }

            .user-card-number {
                background: #F7FAFC;
                color: #718096;
                padding: 0.25rem 0.75rem;
                border-radius: 6px;
                font-size: 0.85rem;
                font-weight: 600;
                flex-shrink: 0;
            }

            .user-card-info {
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

            .user-card-actions {
                display: grid;
                gap: 0.5rem;
                padding-top: 1rem;
                border-top: 1px solid #E2E8F0;
            }

            .user-card-actions .btn-action {
                width: 100%;
                justify-content: center;
            }

            .user-card-actions form {
                width: 100%;
            }
        }

        @media (min-width: 769px) {
            .mobile-cards {
                display: none;
            }
        }

        /* Small mobile devices */
        @media (max-width: 480px) {
            .users-header {
                padding: 1rem;
            }

            .table-wrapper {
                padding: 0.75rem;
            }

            .user-card {
                padding: 1rem;
            }

            .user-card-name {
                font-size: 1rem;
            }

            .user-avatar {
                width: 45px;
                height: 45px;
                font-size: 1.1rem;
            }
        }

        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .users-table {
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
            .btn-add-user,
            .btn-action,
            .actions-cell {
                display: none !important;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="users-container">
                <div class="users-header">
                    <h2 class="users-title">Users List</h2>
                    <button type="button" class="btn-add-user" data-bs-toggle="modal" data-bs-target="#registerModal">
                        + Add User
                    </button>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>

                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #A00028 0%, #8B0022 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.8rem;">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="role-badge role-{{ strtolower($user->role) }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions-cell">

                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this user?');"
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
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="fas fa-users"></i>
                                            <h3>No Users Found</h3>
                                            <p>There are no users in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards">
                        @forelse($users as $index => $user)
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="user-avatar">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="user-main-info">
                                        <div class="user-card-name">{{ $user->name }}</div>
                                        <div class="user-card-email">{{ $user->email }}</div>
                                    </div>
                                    <div class="user-card-number">#{{ $index + 1 }}</div>
                                </div>

                                <div class="user-card-info">
                                    <div class="info-row">
                                        <span class="info-label">Role:</span>
                                        <span class="role-badge role-{{ strtolower($user->role) }}">
                                            {{ $user->role }}
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Registered:</span>
                                        <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Time:</span>
                                        <span class="info-value">{{ $user->created_at->format('h:i A') }}</span>
                                    </div>
                                </div>

                                <div class="user-card-actions">

                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="fas fa-trash"></i> Delete User
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <h3>No Users Found</h3>
                                <p>There are no users in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('users.create')
@include('users.edit')
</x-app-layout>
