<x-app-layout>
    <x-slot name="header">
        Teacher Management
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

        /* Subject Badge Styles */
        .subject-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin: 0.1rem;
            background: #DBEAFE;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
        }

        .subject-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            max-width: 300px;
        }

        .no-subjects {
            color: #718096;
            font-style: italic;
            font-size: 0.85rem;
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

            .mobile-subjects {
                display: flex;
                flex-wrap: wrap;
                gap: 0.25rem;
                margin-top: 0.25rem;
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
                    <h2 class="users-title">Teachers List</h2>

                    <!-- Search + Actions -->
                    <div style="display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <input id="teacherSearch" type="search" placeholder="Search Teachers"
                                   aria-label="Search teachers"
                                   style="padding: 0.5rem 0.75rem; border: 1px solid #E2E8F0; border-radius: 6px; min-width: 220px; font-size: 0.95rem;" />
                            <button id="teacherSearchClear" type="button" title="Clear" style="background:transparent; border:0; color:#718096; cursor:pointer; font-size:1rem;"></button>
                        </div>

                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <button type="button" class="btn-add-user" data-bs-toggle="modal" data-bs-target="#createTeacherModal">
                                + Add New Teacher
                            </button>
                            <a href="{{ route('admin.assignteacher') }}" class="btn-add-user" style="background: #8B0022;">
                                <i class="fas fa-link me-2"></i>Assign Subject Teacher
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Teacher ID</th>
                                <th>Assigned Subjects</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachers as $index => $teacher)
                                @php
                                    $subjectsText = $teacher->subjects ? $teacher->subjects->pluck('subject_name')->implode(' ') : '';
                                    $searchText = strtolower($teacher->name . ' ' . $teacher->email . ' ' . $teacher->teacher_id . ' ' . $subjectsText);
                                @endphp
                                <tr data-teacher-search="{{ $searchText }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #A00028 0%, #8B0022 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.8rem;">
                                                {{ substr($teacher->name, 0, 1) }}
                                            </div>
                                            {{ $teacher->name }}
                                        </div>
                                    </td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>
                                        <span style="background: #F7FAFC; color: #718096; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
                                            {{ $teacher->teacher_id }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(!empty($teacher->subjects) && $teacher->subjects->count() > 0)
                                            <div class="subject-list">
                                                @foreach($teacher->subjects as $subject)
                                                    <span class="subject-badge" title="{{ $subject->subject_name }} ({{ $subject->grade_level }})">
                                                        {{ $subject->subject_name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="no-subjects">No subjects assigned</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="actions-cell">
                                            <a href="{{ route('admin.teachers.advised-students', $teacher->id) }}"
                                                class="btn-action btn-view"
                                                target="_blank"
                                                style="min-width:120px; justify-content:center;">
                                                    Advised Students
                                             </a>

                                            <button type="button"
                                                    class="btn-action btn-edit"
                                                    onclick="openEditTeacherModal({{ $teacher->id }})"
                                                    style="min-width:120px; justify-content:center;">
                                                Edit Teacher
                                            </button>
                                            <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this teacher?');"
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" style="min-width:120px; justify-content:center;">Delete Teacher</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                            <h3>No Teachers Found</h3>
                                            <p>There are no teachers in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards">
                        @forelse($teachers as $index => $teacher)
                            @php
                                $subjectsTextMobile = $teacher->subjects ? $teacher->subjects->pluck('subject_name')->implode(' ') : '';
                                $searchTextMobile = strtolower($teacher->name . ' ' . $teacher->email . ' ' . $teacher->teacher_id . ' ' . $subjectsTextMobile);
                            @endphp
                            <div class="user-card" data-teacher-search="{{ $searchTextMobile }}">
                                <div class="user-card-header">
                                    <div class="user-avatar">
                                        {{ substr($teacher->name, 0, 1) }}
                                    </div>
                                    <div class="user-main-info">
                                        <div class="user-card-name">{{ $teacher->name }}</div>
                                        <div class="user-card-email">{{ $teacher->email }}</div>
                                    </div>
                                    <div class="user-card-number">#{{ $index + 1 }}</div>
                                </div>

                                <div class="user-card-info">
                                    <div class="info-row">
                                        <span class="info-label">Teacher ID:</span>
                                        <span class="info-value">{{ $teacher->teacher_id }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Subjects:</span>
                                        <span class="info-value">
                                            @if(!empty($teacher->subjects) && $teacher->subjects->count() > 0)
                                                <div class="mobile-subjects">
                                                    @foreach($teacher->subjects as $subject)
                                                        <span class="subject-badge" title="{{ $subject->subject_name }} ({{ $subject->grade_level }})">
                                                            {{ $subject->subject_code }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="no-subjects">No subjects</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Registered:</span>
                                        <span class="info-value">{{ $teacher->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                <div class="user-card-actions">
                                   <a href="{{ route('admin.teachers.advised-students', $teacher->id) }}"
                                        class="btn-action btn-view"
                                        target="_blank">
                                            <i class="fas fa-users me-1"></i> Advised Students
                                        </a>
                                    <button type="button"
                                            class="btn-action btn-edit"
                                            onclick="openEditTeacherModal({{ $teacher->id }})">
                                        <i class="fas fa-edit"></i> Edit Teacher
                                    </button>
                                    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this teacher?');">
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
                                <i class="fas fa-chalkboard-teacher"></i>
                                <h3>No Teachers Found</h3>
                                <p>There are no teachers in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var input = document.getElementById('teacherSearch');
            var clearBtn = document.getElementById('teacherSearchClear');

            function normalize(s) {
                return (s || '').toLowerCase();
            }

            function filterList() {
                var q = normalize(input.value.trim());
                // Table rows
                document.querySelectorAll('table.users-table tbody tr[data-teacher-search]').forEach(function (tr) {
                    var hay = normalize(tr.getAttribute('data-teacher-search'));
                    tr.style.display = q === '' || hay.indexOf(q) !== -1 ? '' : 'none';
                });
                // Mobile cards
                document.querySelectorAll('.mobile-cards .user-card[data-teacher-search]').forEach(function (card) {
                    var hay = normalize(card.getAttribute('data-teacher-search'));
                    card.style.display = q === '' || hay.indexOf(q) !== -1 ? '' : 'none';
                });
            }

            if (input) {
                input.addEventListener('input', function () {
                    filterList();
                });
            }
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    if (input) {
                        input.value = '';
                        input.focus();
                        filterList();
                    }
                });
            }

            // Optional: allow pressing Esc to clear
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && document.activeElement === input) {
                    input.value = '';
                    filterList();
                }
            });
        })();
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        function toTitleCase(str) {
            return str.toLowerCase().replace(/\b\w/g, function (ch) { return ch.toUpperCase(); });
        }

        function setValueKeepCaret(el, newVal) {
            try {
                var start = el.selectionStart, end = el.selectionEnd;
                el.value = newVal;
                el.setSelectionRange(start, end);
            } catch (e) {
                el.value = newVal;
            }
        }

        function bindCapitalization(el) {
            if (!el) return;
            // ignore hidden/password/readonly inputs
            if (el.type === 'hidden' || el.type === 'password' || el.readOnly) return;

            el.addEventListener('input', function () {
                var v = el.value;
                var transformed = v.replace(/\b\w/g, function (c) { return c.toUpperCase(); });
                if (transformed !== v) setValueKeepCaret(el, transformed);
            });

            el.addEventListener('blur', function () {
                if (!el.value) return;
                el.value = toTitleCase(el.value.trim());
            });
        }

        // Find name inputs or inputs explicitly marked for autocapitalize (covers modals/partials)
        var nodeList = document.querySelectorAll(
            'input[data-autocapitalize="true"], input[name*="name"], textarea[data-autocapitalize="true"], textarea[name*="name"]'
        );
        nodeList.forEach(bindCapitalization);

        // Observe DOM for added inputs (e.g., modals inserted later or via JS)
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (n) {
                    if (n.nodeType !== 1) return;
                    if (n.matches && n.matches('input[data-autocapitalize="true"], input[name*="name"], textarea[data-autocapitalize="true"], textarea[name*="name"]')) {
                        bindCapitalization(n);
                    }
                    if (n.querySelectorAll) {
                        n.querySelectorAll('input[data-autocapitalize="true"], input[name*="name"], textarea[data-autocapitalize="true"], textarea[name*="name"]').forEach(bindCapitalization);
                    }
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });

        // Ensure capitalization just before any form submit
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                form.querySelectorAll('input[name*="name"], textarea[name*="name"], input[data-autocapitalize="true"], textarea[data-autocapitalize="true"]').forEach(function (i) {
                    if (i.value) i.value = toTitleCase(i.value.trim());
                });
            });
        });
    });
    </script>
    @include('admin.createteacher')
    @include('admin.editteacher')
</x-app-layout>



