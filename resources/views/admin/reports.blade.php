<x-app-layout>
    <x-slot name="header">
        REPORTS MANAGEMENT
    </x-slot>

    <style>
        :root {
            --primary-700: #A00028;
            --primary-800: #8B0022;
            --text-dark: #1a202c;
            --text-medium: #4a5568;
            --border-color: #cbd5e0;
            --bg-light: #f7fafc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header Section */
        .reports-header-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .reports-banner {
            background: linear-gradient(135deg, var(--primary-700) 0%, var(--primary-800) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            border-bottom: 4px solid #800020;
        }

        .reports-banner h1 {
            margin: 0 0 0.5rem 0;
            font-size: 1.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .reports-banner p {
            margin: 0;
            font-size: 0.95rem;
            opacity: 0.95;
        }

        /* Statistics Overview */
        .statistics-overview {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .statistics-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary-700);
            text-transform: uppercase;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-box {
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 1.25rem;
            text-align: center;
            transition: all 0.2s ease;
        }

        .stat-box:hover {
            border-color: var(--primary-700);
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-700);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-medium);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Reports Section */
        .reports-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .section-header {
            background: var(--bg-light);
            border-bottom: 2px solid var(--primary-700);
            padding: 1rem 1.5rem;
        }

        .section-header h2 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-dark);
            text-transform: uppercase;
        }

        .section-content {
            padding: 1.5rem;
        }

        /* Report Categories */
        .report-category {
            margin-bottom: 2rem;
        }

        .category-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-700);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .reports-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--border-color);
        }

        .reports-table thead {
            background: var(--bg-light);
        }

        .reports-table th {
            padding: 0.875rem 1rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.8rem;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color);
        }

        .reports-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        .reports-table tbody tr:hover {
            background: #fafafa;
        }

        .report-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .report-description {
            font-size: 0.85rem;
            color: var(--text-medium);
            margin-top: 0.25rem;
            line-height: 1.4;
        }

        .report-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .btn-configure {
            background: var(--primary-700);
            color: white;
        }

        .btn-configure:hover {
            background: var(--primary-800);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-generate {
            background: #2d3748;
            color: white;
        }

        .btn-generate:hover {
            background: #1a202c;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-view {
            background: #718096;
            color: white;
        }

        .btn-view:hover {
            background: #4a5568;
        }

        /* Filter Panel */
        .filter-panel {
            background: white;
            border: 2px solid var(--primary-700);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: none;
        }

        .filter-panel.active {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .filter-header {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-700);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            text-transform: uppercase;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .form-select {
            padding: 0.75rem;
            border: 1.5px solid var(--border-color);
            border-radius: 4px;
            font-size: 0.9rem;
            color: var(--text-dark);
            background: white;
            transition: all 0.2s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-700);
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-container {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .reports-table {
                font-size: 0.85rem;
            }

            .report-actions {
                flex-direction: column;
            }

            .btn-action {
                justify-content: center;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .page-container {
                max-width: 100%;
                padding: 0;
            }
        }
    </style>

    <div class="page-container">
        <!-- Header Section -->
        <div class="reports-header-section">
            <div class="reports-banner">
                <h1><i class="fas fa-file-alt"></i> Reports Management System</h1>
                <p>Bilbao Uybico National High School - Academic Year {{ date('Y') }}-{{ date('Y') + 1 }}</p>
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="statistics-overview">
            <h3 class="statistics-title"><i class="fas fa-chart-bar"></i> System Overview</h3>
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number" id="totalStudents">0</div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" id="totalTeachers">0</div>
                    <div class="stat-label">Total Teachers</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" id="totalSections">0</div>
                    <div class="stat-label">Active Sections</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" id="totalGradeLevels">0</div>
                    <div class="stat-label">Grade Levels</div>
                </div>
            </div>
        </div>

        <!-- Student Reports Filters -->
        <div id="studentFilters" class="filter-panel">
            <div class="filter-header"><i class="fas fa-filter"></i> Student Report Configuration</div>
            <form action="{{ route('admin.reports.students.filtered') }}" method="GET" target="_blank">
                <div class="filter-grid">
                    <div class="form-group">
                        <label class="form-label">Grade Level</label>
                        <select name="grade_level" class="form-select">
                            <option value="">All Grade Levels</option>
                            @foreach($gradeLevels as $gradeLevel)
                                <option value="{{ $gradeLevel->id }}">{{ $gradeLevel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Section</label>
                        <select name="section_id" class="form-select">
                            <option value="">All Sections</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Track</label>
                        <select name="track_id" class="form-select">
                            <option value="">All Tracks</option>
                            @foreach($tracks as $track)
                                <option value="{{ $track->id }}">{{ $track->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Strand</label>
                        <select name="strand_id" class="form-select">
                            <option value="">All Strands</option>
                            @foreach($strands as $strand)
                                <option value="{{ $strand->id }}">{{ $strand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="button" class="btn-action btn-configure" onclick="generatePDFReport('students')">
                        <i class="fas fa-file-pdf"></i> Generate PDF
                    </button>

                    <button type="button" class="btn-action btn-view" onclick="hideFilters('studentFilters')">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Teacher Reports Filters -->
        <div id="teacherFilters" class="filter-panel">
            <div class="filter-header"><i class="fas fa-filter"></i> Teacher Report Configuration</div>
            <form action="{{ route('admin.reports.teachers.filtered') }}" method="GET" target="_blank">
                <div class="filter-grid">
                    <div class="form-group">
                        <label class="form-label">Subject Assignment</label>
                        <select name="has_subjects" class="form-select">
                            <option value="">All Teachers</option>
                            <option value="1">With Subjects Assigned</option>
                            <option value="0">Without Subjects</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Advisory Class</label>
                        <select name="has_sections" class="form-select">
                            <option value="">All Teachers</option>
                            <option value="1">With Advisory Class</option>
                            <option value="0">Without Advisory Class</option>
                        </select>
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="button" class="btn-action btn-configure" onclick="generatePDFReport('teachers')">
                        <i class="fas fa-file-pdf"></i> Generate PDF
                    </button>
                    <button type="button" class="btn-action btn-view" onclick="hideFilters('teacherFilters')">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Available Reports Section -->
        <div class="reports-section">
            <div class="section-header">
                <h2><i class="fas fa-folder-open"></i> Available Reports</h2>
            </div>
            <div class="section-content">
                <!-- Student Reports -->
                <div class="report-category">
                    <h3 class="category-title"><i class="fas fa-user-graduate"></i> Student Records</h3>
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Report Name</th>
                                <th style="width: 35%;">Description</th>
                                <th style="width: 25%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="report-name">Student Master List</div>
                                    <div class="report-description">Complete listing of all enrolled students</div>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: #718096;">Comprehensive student directory with filtering options</span>
                                </td>
                                <td>
                                    <div class="report-actions">
                                        <button class="btn-action btn-configure" onclick="showFilters('studentFilters')">
                                            <i class="fas fa-cog"></i> Configure
                                        </button>

                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="report-name">Enrollment Summary</div>
                                    <div class="report-description">Statistical enrollment data by grade and section</div>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: #718096;">Enrollment statistics with demographic breakdowns</span>
                                </td>
                                <td>
                                    <div class="report-actions">
                                        <button class="btn-action btn-configure" onclick="alert('Coming soon')">
                                            <i class="fas fa-cog"></i> Configure
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Teacher Reports -->
                <div class="report-category">
                    <h3 class="category-title"><i class="fas fa-chalkboard-teacher"></i> Faculty Records</h3>
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Report Name</th>
                                <th style="width: 35%;">Description</th>
                                <th style="width: 25%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="report-name">Teacher Directory</div>
                                    <div class="report-description">Complete listing of all teaching staff</div>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: #718096;">Faculty directory with subject and section assignments</span>
                                </td>
                                <td>
                                    <div class="report-actions">
                                        <button class="btn-action btn-configure" onclick="showFilters('teacherFilters')">
                                            <i class="fas fa-cog"></i> Configure
                                        </button>

                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="report-name">Advisory Class Report</div>
                                    <div class="report-description">Teacher advisory assignments and class rosters</div>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: #718096;">Detailed advisory class assignments per teacher</span>
                                </td>
                                <td>
                                    <div class="report-actions">
                                        <button class="btn-action btn-configure" onclick="showFilters('teacherFilters')">
                                            <i class="fas fa-cog"></i> Configure
                                        </button>
                                        <button class="btn-action btn-generate" onclick="generateSimpleReport('teachers', 'pdf')">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Section Reports -->
                <div class="report-category">
                    <h3 class="category-title"><i class="fas fa-users"></i> Class Sections</h3>
                    <table class="reports-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Report Name</th>
                                <th style="width: 35%;">Description</th>
                                <th style="width: 25%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="report-name">Section Master List</div>
                                    <div class="report-description">All class sections with student lists</div>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: #718096;">Complete section directory with enrolled students</span>
                                </td>
                                <td>
                                    <div class="report-actions">
                                        <button class="btn-action btn-configure" onclick="showFilters('teacherFilters')">
                                            <i class="fas fa-cog"></i> Configure
                                        </button>
                                        <button class="btn-action btn-generate" onclick="generateSimpleReport('teachers', 'pdf')">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function showFilters(filterId) {
        // Hide all filters first
        document.querySelectorAll('.filter-panel').forEach(panel => {
            panel.classList.remove('active');
        });
        // Show the requested filter
        document.getElementById(filterId).classList.add('active');
        // Scroll to filter
        document.getElementById(filterId).scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function hideFilters(filterId) {
        document.getElementById(filterId).classList.remove('active');
    }

    // Generate PDF Report
    function generatePDFReport(type) {
        let url = '';
        let filters = '';

        switch (type) {
            case 'students':
                const studentForm = document.querySelector('#studentFilters form');
                if (studentForm) {
                    const formData = new FormData(studentForm);
                    filters = new URLSearchParams(formData).toString();
                }
                url = `{{ route('admin.reports.students') }}?export=pdf&${filters}`;
                break;

            case 'teachers':
                const teacherForm = document.querySelector('#teacherFilters form');
                if (teacherForm) {
                    const formData = new FormData(teacherForm);
                    filters = new URLSearchParams(formData).toString();
                }
                url = `{{ route('admin.reports.teachers') }}?export=pdf&${filters}`;
                break;

            case 'sections':
                url = `{{ route('admin.reports.sections') }}?export=pdf`;
                break;

            case 'enrollment-summary':
                url = `{{ route('admin.reports.enrollment.summary') }}?export=pdf`;
                break;
        }

        if (url) {
            window.open(url, '_blank');
        }
    }

    // Generate Excel Report
    function generateExcelReport(type) {
        let url = '';
        let filters = '';

        switch (type) {
            case 'students':
                const studentForm = document.querySelector('#studentFilters form');
                if (studentForm) {
                    const formData = new FormData(studentForm);
                    filters = new URLSearchParams(formData).toString();
                }
                url = `{{ route('admin.reports.students') }}?export=excel&${filters}`;
                break;

            case 'teachers':
                const teacherForm = document.querySelector('#teacherFilters form');
                if (teacherForm) {
                    const formData = new FormData(teacherForm);
                    filters = new URLSearchParams(formData).toString();
                }
                url = `{{ route('admin.reports.teachers') }}?export=excel&${filters}`;
                break;

            case 'sections':
                url = `{{ route('admin.reports.sections') }}?export=excel`;
                break;

            case 'quick-export-students':
                url = `{{ route('admin.reports.export', 'students') }}`;
                break;

            case 'quick-export-teachers':
                url = `{{ route('admin.reports.export', 'teachers') }}`;
                break;

            case 'quick-export-sections':
                url = `{{ route('admin.reports.export', 'sections') }}`;
                break;
        }

        if (url) {
            window.location.href = url;
        }
    }

    // Load statistics
    document.addEventListener('DOMContentLoaded', function() {
        // Load basic statistics
        fetch('{{ route('admin.reports.statistics') }}')
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                document.getElementById('totalStudents').textContent = data.totalStudents || 0;
                document.getElementById('totalTeachers').textContent = data.totalTeachers || 0;
                document.getElementById('totalSections').textContent = data.totalSections || 0;
                document.getElementById('totalGradeLevels').textContent = data.totalGradeLevels || 0;
            })
            .catch(error => {
                console.error('Error loading statistics:', error);
                document.querySelectorAll('.stat-number').forEach(el => {
                    if (el.textContent === '0') el.textContent = '—';
                });
            });

        // Initialize dynamic filters
        initializeDynamicFilters();
    });

    // Dynamic filter functionality - FIXED VERSION
    function initializeDynamicFilters() {
        // Grade level change - load sections
        const gradeLevelSelect = document.querySelector('#studentFilters select[name="grade_level"]');
        if (gradeLevelSelect) {
            gradeLevelSelect.addEventListener('change', function() {
                const gradeLevelId = this.value;
                const sectionSelect = document.querySelector('#studentFilters select[name="section_id"]');

                if (gradeLevelId) {
                    // FIXED: Use the correct route with parameter
                    fetch(`/admin/reports/sections-by-grade/${gradeLevelId}`)
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(sections => {
                            sectionSelect.innerHTML = '<option value="">All Sections</option>';
                            sections.forEach(section => {
                                const option = document.createElement('option');
                                option.value = section.id;
                                option.textContent = section.name + ' (' + section.code + ')';
                                sectionSelect.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error loading sections:', error);
                            sectionSelect.innerHTML = '<option value="">Error loading sections</option>';
                        });
                } else {
                    sectionSelect.innerHTML = '<option value="">All Sections</option>';
                }
            });
        }

        // Track change - load strands
        const trackSelect = document.querySelector('#studentFilters select[name="track_id"]');
        if (trackSelect) {
            trackSelect.addEventListener('change', function() {
                const trackId = this.value;
                const strandSelect = document.querySelector('#studentFilters select[name="strand_id"]');

                if (trackId) {
                    // FIXED: Use the correct route with parameter
                    fetch(`/admin/reports/strands-by-track/${trackId}`)
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(strands => {
                            strandSelect.innerHTML = '<option value="">All Strands</option>';
                            strands.forEach(strand => {
                                const option = document.createElement('option');
                                option.value = strand.id;
                                option.textContent = strand.name + ' (' + strand.code + ')';
                                strandSelect.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error loading strands:', error);
                            strandSelect.innerHTML = '<option value="">Error loading strands</option>';
                        });
                } else {
                    strandSelect.innerHTML = '<option value="">All Strands</option>';
                }
            });
        }

        // Also update the form submission to prevent default
        document.querySelectorAll('.filter-panel form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const panelId = this.closest('.filter-panel').id;

                if (panelId === 'studentFilters') {
                    generatePDFReport('students');
                } else if (panelId === 'teacherFilters') {
                    generatePDFReport('teachers');
                }
            });
        });
    }

    // Quick actions - FIXED VERSION
    function quickAction(action, type) {
        switch (action) {
            case 'pdf':
                generatePDFReport(type);
                break;
            case 'excel':
                if (type === 'students' || type === 'teachers' || type === 'sections') {
                    generateExcelReport(type);
                } else {
                    generateExcelReport('quick-export-' + type);
                }
                break;
        }
    }

    // Simple function to generate reports without filters
    function generateSimpleReport(reportType, format) {
        let url = '';

        switch (reportType) {
            case 'students':
                url = `{{ route('admin.reports.students') }}?export=${format}`;
                break;
            case 'teachers':
                url = `{{ route('admin.reports.teachers') }}?export=${format}`;
                break;
            case 'sections':
                url = `{{ route('admin.reports.sections') }}?export=${format}`;
                break;
            case 'enrollment':
                url = `{{ route('admin.reports.enrollment.summary') }}?export=${format}`;
                break;
        }

        if (url) {
            if (format === 'pdf') {
                window.open(url, '_blank');
            } else {
                window.location.href = url;
            }
        }
    }
</script>
</x-app-layout>
