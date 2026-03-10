<x-app-layout>
    <x-slot name="header">
        Subject Management
    </x-slot>

    <style>
        .subjects-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }

        .subjects-header {
            padding: clamp(1.25rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .subjects-title {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            font-weight: 600;
            color: #2D3748;
        }

        .btn-add-subject {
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

        .btn-add-subject:hover {
            background: #8B0022;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 4vw, 2rem) clamp(1.5rem, 3vw, 2rem);
        }

        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .subjects-table thead th {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            text-align: left;
            font-weight: 600;
            font-size: clamp(0.8rem, 2vw, 0.875rem);
            color: #2D3748;
            background: #F7FAFC;
            border-bottom: 2px solid #E2E8F0;
            white-space: nowrap;
        }

        .subjects-table thead th:first-child {
            width: 60px;
            text-align: center;
        }

        .subjects-table tbody tr {
            border-bottom: 1px solid #E2E8F0;
            transition: background 0.15s ease;
        }

        .subjects-table tbody tr:hover {
            background: #F7FAFC;
        }

        .subjects-table tbody td {
            padding: clamp(0.6rem, 2vw, 0.85rem) clamp(0.75rem, 2vw, 1rem);
            color: #2D3748;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        .subjects-table tbody td:first-child {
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

        .grade-level-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .grade-7 {
            background: #FEE2E2;
            color: #991B1B;
        }

        .grade-8 {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .grade-9 {
            background: #D1FAE5;
            color: #065F46;
        }

        .grade-10 {
            background: #FEF3C7;
            color: #92400E;
        }

        .grade-11 {
            background: #E0E7FF;
            color: #3730A3;
        }

        .grade-12 {
            background: #FCE7F3;
            color: #9D174D;
        }

        .track-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #F3F4F6;
            color: #6B7280;
            border: 1px solid #E5E7EB;
        }

        .track-badge.core {
            background: #ECFDF5;
            color: #065F46;
            border-color: #A7F3D0;
        }

        .track-badge.academic {
            background: #EFF6FF;
            color: #1E40AF;
            border-color: #93C5FD;
        }

        .track-badge.tv {
            background: #FEF3C7;
            color: #92400E;
            border-color: #FCD34D;
        }

        .track-badge.sports {
            background: #FCE7F3;
            color: #9D174D;
            border-color: #F9A8D4;
        }

        .track-badge.arts {
            background: #F3E8FF;
            color: #7C3AED;
            border-color: #C4B5FD;
        }

        .strand-badge {
            display: inline-block;
            padding: 0.15rem 0.5rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 500;
            background: #F8FAFC;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .section-badge {
            display: inline-block;
            padding: 0.15rem 0.5rem;
            margin: 0.1rem;
            border-radius: 6px;
            font-size: 0.7rem;
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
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

            .subjects-table {
                min-width: 900px;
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
            .subjects-header {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-add-subject {
                width: 100%;
                text-align: center;
            }

            .subjects-table {
                display: none;
            }

            /* Mobile Card View */
            .mobile-cards {
                display: block;
            }

            .subject-card {
                background: white;
                border: 1px solid #E2E8F0;
                border-radius: 8px;
                padding: 1.25rem;
                margin-bottom: 1rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                transition: all 0.2s ease;
            }

            .subject-card:hover {
                border-color: #A00028;
                box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
            }

            .subject-card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1rem;
                gap: 1rem;
            }

            .subject-icon {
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

            .subject-main-info {
                flex: 1;
            }

            .subject-card-name {
                font-weight: 600;
                color: #2D3748;
                font-size: 1.1rem;
                margin-bottom: 0.25rem;
            }

            .subject-card-code {
                font-size: 0.85rem;
                color: #718096;
                word-break: break-word;
            }

            .subject-card-number {
                background: #F7FAFC;
                color: #718096;
                padding: 0.25rem 0.75rem;
                border-radius: 6px;
                font-size: 0.85rem;
                font-weight: 600;
                flex-shrink: 0;
            }

            .subject-card-info {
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

            .subject-card-actions {
                display: grid;
                gap: 0.5rem;
                padding-top: 1rem;
                border-top: 1px solid #E2E8F0;
            }

            .subject-card-actions .btn-action {
                width: 100%;
                justify-content: center;
            }

            .subject-card-actions form {
                width: 100%;
            }

            .badges-container {
                display: flex;
                flex-wrap: wrap;
                gap: 0.3rem;
                margin-top: 0.25rem;
            }
        }

        @media (min-width: 769px) {
            .mobile-cards {
                display: none;
            }
        }

        /* Small mobile devices */
        @media (max-width: 480px) {
            .subjects-header {
                padding: 1rem;
            }

            .table-wrapper {
                padding: 0.75rem;
            }

            .subject-card {
                padding: 1rem;
            }

            .subject-card-name {
                font-size: 1rem;
            }

            .subject-icon {
                width: 45px;
                height: 45px;
                font-size: 1.1rem;
            }
        }

        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .subjects-table {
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
            .btn-add-subject,
            .btn-action,
            .actions-cell {
                display: none !important;
            }
        }



    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="subjects-container">
                <div class="subjects-header">
                    <h2 class="subjects-title">Subjects List</h2>

                    <div style="flex:1; display:flex; justify-content:flex-end; gap:0.75rem; align-items:center; min-width:220px;">
                        <input id="subjectSearch" type="search" placeholder="Search subjects..." aria-label="Search subjects"
                               style="padding:0.5rem 0.75rem; border:1px solid #E2E8F0; border-radius:6px; width:100%; max-width:420px;" />

                        <button type="button" class="btn-add-subject" data-bs-toggle="modal" data-bs-target="#createSubjectModal">
                            + Add Subject
                        </button>
                    </div>
                </div>

                <div class="table-wrapper">
                    <!-- Desktop Table View -->
                    <table class="subjects-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject Type</th>
                                <th>Subject Name</th>
                                <th>Grade Level</th>
                                <th>Track</th>
                                <th>Strand</th>
                                <th>Sections</th>
                                <th>Semester</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="subjectsTableBody">
                            @forelse($subjects as $index => $subject)
                                <tr class="subject-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="subject-type-badge {{ $subject->subject_type }}">
                                            @if($subject->subject_type == 'core')
                                                Core Subject
                                            @elseif($subject->subject_type == 'applied')
                                                Applied Subject
                                            @elseif($subject->subject_type == 'specialized')
                                                Specialized Subject
                                            @endif
                                        </span>
                                    </td>

                                    <td class="cell-subject-name">{{ $subject->subject_name }}</td>
                                    <td>
                                        @php
                                            $gradeName = $subject->gradeLevel;
                                            if (is_object($gradeName)) {
                                                $gradeName = $gradeName->name ?? null;
                                            } elseif (is_array($gradeName)) {
                                                $gradeName = $gradeName['name'] ?? null;
                                            } elseif (is_string($gradeName)) {
                                                $gradeName = trim($gradeName) === '' ? null : $gradeName;
                                            }
                                        @endphp
                                        @if($gradeName)
                                            <span class="grade-level-badge grade-{{ str_replace(' ', '', strtolower($gradeName)) }}">
                                                {{ $gradeName }}
                                            </span>
                                        @else
                                            <span class="text-muted text-sm">N/A</span>
                                            <small class="d-block text-danger">No grade level assigned</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($subject->track)
                                            <span class="strand-badge {{ strtolower($subject->track->code ?? '') }}">
                                                {{ $subject->track->code }}
                                            </span>
                                        @else
                                            <span class="strand-badge">Core Subject</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($subject->strand)
                                            <span class="strand-badge">
                                                {{ $subject->strand->code }}
                                            </span>
                                        @else
                                            <span class="text-muted text-sm">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="cell-sections" style="display:flex; flex-wrap:wrap; gap:0.2rem;">
                                            @if($subject->sections->count() > 0)
                                                @foreach($subject->sections as $section)
                                                    <span class="section-badge">{{ $section->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted text-sm">No sections</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="semester-badge">
                                            {{ ucfirst($subject->semester) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <a href="#"
                                                class="btn-action btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editSubjectModal"
                                                data-subject-id="{{ $subject->id }}"
                                                data-subject-type="{{ $subject->subject_type }}"
                                                data-subject-code="{{ $subject->subject_code }}"
                                                data-subject-name="{{ $subject->subject_name }}"
                                                data-grade-level-id="{{ $subject->grade_level_id }}"
                                                data-track-id="{{ $subject->track_id }}"
                                                data-strand-id="{{ $subject->strand_id }}"
                                                data-description="{{ $subject->description }}"
                                                data-semester="{{ $subject->semester }}"
                                                data-sections="{{ $subject->sections->pluck('id')->toJson() }}"
                                                style="min-width:100px; justify-content:center;">
                                                Edit Subject
                                            </a>
                                            <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this subject?');"
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" style="min-width:100px; justify-content:center;">Delete Subject</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="no-data-row">
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="fas fa-book"></i>
                                            <h3>No Subjects Found</h3>
                                            <p>There are no subjects in the system yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Mobile Card View -->
                    <div class="mobile-cards" id="mobileCardsContainer">
                        @forelse($subjects as $index => $subject)
                            <div class="subject-card">
                                <div class="subject-card-header">
                                    <div class="subject-icon">
                                        {{ substr($subject->subject_name, 0, 1) }}
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Subject Type:</span>
                                        <span class="info-value">
                                            <span class="subject-type-badge {{ $subject->subject_type }}">
                                                {{ ucfirst($subject->subject_type) }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="subject-main-info">
                                        <div class="subject-card-name">{{ $subject->subject_name }}</div>

                                        <div class="badges-container">
                                            @php
                                                $gradeName = $subject->gradeLevel;
                                                if (is_object($gradeName)) {
                                                    $gradeName = $gradeName->name ?? null;
                                                } elseif (is_array($gradeName)) {
                                                    $gradeName = $gradeName['name'] ?? null;
                                                } elseif (is_string($gradeName)) {
                                                    $gradeName = trim($gradeName) === '' ? null : $gradeName;
                                                }
                                            @endphp
                                            @if($gradeName)
                                                <span class="grade-level-badge grade-{{ str_replace(' ', '', strtolower($gradeName)) }}">
                                                    {{ $gradeName }}
                                                </span>
                                            @else
                                                <span class="grade-level-badge grade-unknown">N/A</span>
                                            @endif
                                            @if($subject->track)
                                                <span class="track-badge {{ strtolower($subject->track->name ?? '') }}">
                                                    {{ $subject->track->name }}
                                                </span>
                                            @else
                                                <span class="track-badge core">Core</span>
                                            @endif
                                            @if($subject->strand)
                                                <span class="strand-badge">
                                                    {{ $subject->strand->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="subject-card-number">#{{ $index + 1 }}</div>
                                </div>

                                <div class="subject-card-info">
                                    <div class="info-row">
                                        <span class="info-label">Semester:</span>
                                        <span class="info-value">{{ ucfirst($subject->semester) }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Sections:</span>
                                        <span class="info-value">
                                            @if($subject->sections->count() > 0)
                                                @foreach($subject->sections as $section)
                                                    <span class="section-badge">{{ $section->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">No sections</span>
                                            @endif
                                        </span>
                                    </div>
                                    @if($subject->description)
                                    <div class="info-row">
                                        <span class="info-label">Description:</span>
                                        <span class="info-value">{{ Str::limit($subject->description, 50) }}</span>
                                    </div>
                                    @endif
                                    <div class="info-row">
                                        <span class="info-label">Created:</span>
                                        <span class="info-value">{{ $subject->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                <div class="subject-card-actions">
                                    <a href="#"
                                    class="btn-action btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editSubjectModal"
                                    data-subject-id="{{ $subject->id }}"
                                    data-subject-code="{{ $subject->subject_code }}"
                                    data-subject-name="{{ $subject->subject_name }}"
                                    data-subject-type="{{ $subject->subject_type }}"
                                    data-grade-level-id="{{ $subject->grade_level_id }}"
                                    data-track-id="{{ $subject->track_id }}"
                                    data-strand-id="{{ $subject->strand_id }}"
                                    data-description="{{ $subject->description }}"
                                    data-semester="{{ $subject->semester }}"
                                    data-sections="{{ $subject->sections->pluck('id')->toJson() }}">
                                        <i class="fas fa-edit"></i> Edit Subject
                                    </a>
                                    <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this subject?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="fas fa-trash"></i> Delete Subject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-book"></i>
                                <h3>No Subjects Found</h3>
                                <p>There are no subjects in the system yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function(){
        var input = document.getElementById('subjectSearch');
        if (!input) return;

        function normalize(s){
            return String(s || '').toLowerCase();
        }

        function rowMatches(row, q){
            // search relevant cells and badges
            var texts = [];
            // subject name cell
            var name = row.querySelector('.cell-subject-name');
            if (name) texts.push(name.textContent);
            // subject type & semester
            texts.push(row.textContent);
            return normalize(texts.join(' ')).indexOf(q) !== -1;
        }

        function cardMatches(card, q){
            return normalize(card.textContent).indexOf(q) !== -1;
        }

        var debounceTimer = null;
        input.addEventListener('input', function(){
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function(){
                var q = normalize(input.value.trim());
                var tbody = document.getElementById('subjectsTableBody');
                var rows = tbody ? Array.prototype.slice.call(tbody.querySelectorAll('tr.subject-row')) : [];
                var anyVisibleTable = false;

                rows.forEach(function(r){
                    var match = q === '' ? true : rowMatches(r, q);
                    r.style.display = match ? '' : 'none';
                    if (match) anyVisibleTable = true;
                });

                // handle table "no results" row
                var existingNoResults = tbody ? tbody.querySelector('tr.__search_no_results') : null;
                if (!anyVisibleTable && q !== '') {
                    if (!existingNoResults && tbody) {
                        var noRow = document.createElement('tr');
                        noRow.className = '__search_no_results';
                        noRow.innerHTML = '<td colspan="9"><div class="empty-state"><i class="fas fa-search"></i><h3>No results found</h3><p>No subjects match your search.</p></div></td>';
                        tbody.appendChild(noRow);
                    }
                } else {
                    if (existingNoResults) existingNoResults.remove();
                }

                // mobile cards
                var mobileContainer = document.getElementById('mobileCardsContainer');
                if (mobileContainer) {
                    var cards = Array.prototype.slice.call(mobileContainer.querySelectorAll('.subject-card'));
                    var anyVisibleCards = false;
                    cards.forEach(function(c){
                        var match = q === '' ? true : cardMatches(c, q);
                        c.style.display = match ? '' : 'none';
                        if (match) anyVisibleCards = true;
                    });
                    // mobile no results block
                    var mobileNo = mobileContainer.querySelector('.__mobile_search_no_results');
                    if (!anyVisibleCards && q !== '') {
                        if (!mobileNo) {
                            var div = document.createElement('div');
                            div.className = '__mobile_search_no_results empty-state';
                            div.innerHTML = '<i class="fas fa-search"></i><h3>No results found</h3><p>No subjects match your search.</p>';
                            mobileContainer.appendChild(div);
                        }
                    } else {
                        if (mobileNo) mobileNo.remove();
                    }
                }
            }, 200);
        });
    })();
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        function toTitleCase(s) {
            return String(s || '').toLowerCase().replace(/\b\w/g, function (ch) { return ch.toUpperCase(); });
        }

        function updateValueKeepCaret(el, val) {
            try {
                var start = el.selectionStart, end = el.selectionEnd;
                el.value = val;
                el.setSelectionRange(start, end);
            } catch (e) {
                el.value = val;
            }
        }

        function shouldSkip(el) {
            return !el || el.type === 'hidden' || el.type === 'password' || el.readOnly;
        }

        function bindAutoCap(el) {
            if (shouldSkip(el)) return;

            el.addEventListener('input', function () {
                var v = el.value;
                var transformed = v.replace(/\b\w/g, function (c) { return c.toUpperCase(); });
                if (transformed !== v) updateValueKeepCaret(el, transformed);
            });

            el.addEventListener('blur', function () {
                if (!el.value) return;
                el.value = toTitleCase(el.value.trim());
            });
        }

        var selector = [
            'input[data-autocapitalize="true"]',
            'textarea[data-autocapitalize="true"]',
            'input[name*="name"]',
            'textarea[name*="name"]',
            'input[name*="subject"]',
            'textarea[name*="subject"]'
        ].join(',');

        document.querySelectorAll(selector).forEach(bindAutoCap);

        var mo = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (n) {
                    if (n.nodeType !== 1) return;
                    if (n.matches && n.matches(selector)) bindAutoCap(n);
                    if (n.querySelectorAll) n.querySelectorAll(selector).forEach(bindAutoCap);
                });
            });
        });
        mo.observe(document.body, { childList: true, subtree: true });

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                form.querySelectorAll(selector).forEach(function (i) {
                    if (i.value) i.value = toTitleCase(i.value.trim());
                });
            });
        });
    });
    </script>
    @include('admin.createsubject')
    @include('admin.editsubject')
</x-app-layout>
