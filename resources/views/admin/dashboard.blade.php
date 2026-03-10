<x-app-layout>
    <x-slot name="header">
        PROJECT E-CARDS - ADMIN DASHBOARD
    </x-slot>

    <style>
        .dashboard-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            padding: 2.5rem 0;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #A00028, #8B0022);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .stat-info {
            flex: 1;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            background: linear-gradient(135deg, #A00028, #8B0022);
            color: white;
            flex-shrink: 0;
        }

        .view-details {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #A00028;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            padding: 0.5rem 0;
        }

        .view-details:hover {
            color: #8B0022;
            gap: 0.75rem;
        }

        /* Quick Actions Section */
        .quick-actions {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: #A00028;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: #374151;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #A00028;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        .action-btn:hover .action-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: #A00028;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: all 0.3s ease;
        }

        .action-text {
            flex: 1;
        }

        .action-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .action-desc {
            font-size: 0.875rem;
            color: #6b7280;
            transition: color 0.3s ease;
        }

        .action-btn:hover .action-desc {
            color: rgba(255, 255, 255, 0.9);
        }

        /* Recent Activity */
        .recent-activity {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        .activity-list {
            space-y: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 8px;
            transition: background 0.2s ease;
        }

        .activity-item:hover {
            background: #f8fafc;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #A00028;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .dashboard-wrapper {
                padding: 1.5rem 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions,
            .recent-activity {
                padding: 1.5rem;
            }
        }

        /* Connected Cards Layout */
        .track-card, .strand-card {
            position: relative;
        }

        /* Visual connection between cards */
        .track-card::after {
            content: '+';
            position: absolute;
            right: -12px;
            top: 50%;
            transform: translateY(-50%);
            background: #A00028;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.875rem;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
        }

        .strand-card {
            margin-left: 20px;
        }

        .strand-card::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 50%;
            width: 20px;
            height: 2px;
            background: #A00028;
            transform: translateY(-50%);
        }

        /* Hover effects for connection */
        .track-card:hover::after,
        .strand-card:hover::before {
            background: #8B0022;
        }

        /* Subtext styling */
        .stat-subtext {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* Mobile responsiveness for connected cards */
        @media (max-width: 768px) {
            .track-card::after,
            .strand-card::before {
                display: none;
            }

            .strand-card {
                margin-left: 0;
            }
        }


        /* Search Section Styles */
        .search-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .search-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .search-header i {
            color: #A00028;
        }

        .search-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2D3748;
            margin: 0;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 0.75rem;
            align-items: end;
        }

        .search-input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .search-label {
            font-weight: 600;
            color: #4A5568;
            font-size: 0.875rem;
        }

        .search-input {
            padding: 0.75rem 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .search-input::placeholder {
            color: #A0AEC0;
        }

        .search-select {
            padding: 0.75rem 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-select:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .search-btn {
            background: #A00028;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .search-btn:hover {
            background: #8B0022;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        .search-btn:disabled {
            background: #CBD5E0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Search Results Section */
        .search-results {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            display: none;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .results-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2D3748;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .results-count {
            background: #A00028;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        .result-card {
            background: #F7FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 1.25rem;
            transition: all 0.3s ease;
        }

        .result-card:hover {
            border-color: #A00028;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
            transform: translateY(-2px);
        }

        .result-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .result-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A00028, #8B0022);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .result-info {
            flex: 1;
        }

        .result-name {
            font-weight: 600;
            color: #2D3748;
            margin-bottom: 0.25rem;
            font-size: 1.1rem;
        }

        .result-type {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .result-type.student {
            background: #E6FFFA;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .result-type.teacher {
            background: #EBF8FF;
            color: #1A365D;
            border: 1px solid #90CDF4;
        }

        .result-details {
            display: grid;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .result-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-label {
            color: #718096;
            font-weight: 500;
        }

        .detail-value {
            color: #2D3748;
            font-weight: 600;
            text-align: right;
        }

        .result-actions {
            margin-top: 1rem;
            display: flex;
            gap: 0.5rem;
        }

        .result-btn {
            flex: 1;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
            border: 1px solid;
        }

        .result-btn.view {
            background: #3B82F6;
            color: white;
            border-color: #3B82F6;
        }

        .result-btn.view:hover {
            background: #2563EB;
            border-color: #2563EB;
        }

        .result-btn.profile {
            background: transparent;
            color: #A00028;
            border-color: #A00028;
        }

        .result-btn.profile:hover {
            background: #A00028;
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 2rem;
            color: #718096;
        }

        .no-results i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        /* Responsive Design for Search */
        @media (max-width: 768px) {
            .search-form {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .search-btn {
                width: 100%;
                justify-content: center;
            }

            .results-grid {
                grid-template-columns: 1fr;
            }

            .result-header {
                flex-direction: column;
                text-align: center;
                gap: 0.75rem;
            }

            .result-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .search-section {
                padding: 1.25rem;
            }

            .results-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }



        /* Profile View Styles */
        .profile-info-value {
            padding: 0.75rem 1rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-weight: 500;
            color: #374151;
            min-height: 48px;
            display: flex;
            align-items: center;
        }

        .teacher-avatar-lg {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A00028, #8B0022);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            margin: 0 auto;
            border: 4px solid #e2e8f0;
        }

        /* Modal specific styles */
        .teacher-modal .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .teacher-modal-header {
            background: linear-gradient(135deg, #A00028, #8B0022);
            color: white;
            border-bottom: none;
            padding: 1.5rem 2rem;
        }

        .teacher-modal-body {
            padding: 2rem;
            background: #f8fafc;
        }

        .teacher-modal-footer {
            background: white;
            border-top: 1px solid #e2e8f0;
            padding: 1.5rem 2rem;
        }

        .section-title {
            color: #A00028;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }

    </style>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">
            <!-- NEW: Search Section -->
            <div class="search-section">
                <div class="search-header">
                    <i class="fas fa-search"></i>
                    <h3>Quick Search</h3>
                </div>
                <form id="searchForm" class="search-form">
                    @csrf
                    <div class="search-input-group">
                        <label for="searchQuery" class="search-label">Search for Student or Teacher</label>
                        <input type="text"
                               id="searchQuery"
                               name="query"
                               class="search-input"
                               placeholder="Enter Name, LRN, Teacher ID, or Email..."
                               required>
                    </div>
                    <div class="search-input-group">
                        <label for="searchType" class="search-label">Search Type</label>
                        <select id="searchType" name="type" class="search-select">
                            <option value="all">All (Students & Teachers)</option>
                            <option value="students">Students Only</option>
                            <option value="teachers">Teachers Only</option>
                        </select>
                    </div>
                    <button type="submit" class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </form>
            </div>

            <!-- NEW: Search Results Section -->
            <div class="search-results" id="searchResults">
                <div class="results-header">
                    <h4 class="results-title">
                        <i class="fas fa-list"></i>
                        Search Results
                        <span class="results-count" id="resultsCount">0 results</span>
                    </h4>
                </div>
                <div class="loading-spinner" id="loadingSpinner">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top: 1rem;">Searching...</p>
                </div>
                <div class="results-grid" id="resultsGrid">
                    <!-- Results will be populated here by JavaScript -->
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="stats-grid">
                <!-- Enrolled Students -->
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="studentsCount">0</div>
                            <div class="stat-label">Enrolled Students</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.enrollment') }}" class="view-details">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Teachers -->
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="teachersCount">0</div>
                            <div class="stat-label">Teachers</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.teachers') }}" class="view-details">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Subjects -->
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="subjectsCount">0</div>
                            <div class="stat-label">Subjects</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.subjects') }}" class="view-details">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Grade Levels -->
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="gradeLevelsCount">0</div>
                            <div class="stat-label">Grade Levels</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.gradelevel') }}" class="view-details">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="tracksCount">0</div>
                            <div class="stat-label">Tracks</div>
                            <div class="stat-subtext" id="activeTracks">0 Active</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-road"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.tracks') }}" class="view-details">
                        Manage Tracks <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Strands -->
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number" id="strandsCount">0</div>
                            <div class="stat-label">Strands</div>
                            <div class="stat-subtext" id="activeStrands">0 Active</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-code-branch"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.tracks') }}" class="view-details">
                        Manage Strands <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Actions Section -->
            <div class="quick-actions">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
                <div class="actions-grid">
                    <a href="{{ route('admin.enrollment') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="action-text">
                            <div class="action-title">Enroll Student</div>
                            <div class="action-desc">Add new student to system</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.teachers') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="action-text">
                            <div class="action-title">Add Teacher</div>
                            <div class="action-desc">Register new teacher account</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.subjects') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="action-text">
                            <div class="action-title">Create Subject</div>
                            <div class="action-desc">Add new subject to curriculum</div>
                        </div>
                    </a>

                    <a href="{{ route('admin.gradelevel') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="action-text">
                            <div class="action-title">Manage Grades</div>
                            <div class="action-desc">Add or edit grade levels</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="recent-activity">
                <h2 class="section-title">
                    <i class="fas fa-history"></i>
                    Recent Activity
                </h2>
                <div class="activity-list" id="recentActivities">
                    <div class="empty-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading recent activity...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- View Student Profile Modal -->
<div class="modal fade" id="viewStudentModal" tabindex="-1" aria-labelledby="viewStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content teacher-modal">
            <!-- Modal Header -->
            <div class="modal-header teacher-modal-header">
                <h5 class="modal-title" id="viewStudentModalLabel">
                    <i class="fas fa-user-graduate me-2"></i>
                    Student Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body teacher-modal-body">
                <div class="row">
                    <!-- Left Column - Personal & Academic Info -->
                    <div class="col-lg-6">
                        <!-- Personal Information Section -->
                        <div class="form-section mb-4">
                            <h6 class="section-title">
                                <i class="fas fa-user-circle me-2"></i>
                                Personal Information
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-id-card me-2"></i>LRN Number
                                    </label>
                                    <div class="profile-info-value" id="view_student_lrn">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-user me-2"></i>Full Name
                                    </label>
                                    <div class="profile-info-value" id="view_student_name">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Birth Date
                                    </label>
                                    <div class="profile-info-value" id="view_student_bdate">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-venus-mars me-2"></i>Sex
                                    </label>
                                    <div class="profile-info-value" id="view_student_sex">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-graduation-cap me-2"></i>Grade Level
                                    </label>
                                    <div class="profile-info-value" id="view_student_grade">-</div>
                                </div>

                                <!-- Track and Strand Fields -->
                                <div class="col-md-6" id="view_trackField" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-road me-2"></i>Track
                                    </label>
                                    <div class="profile-info-value" id="view_student_track">-</div>
                                </div>

                                <div class="col-md-6" id="view_strandField" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-link me-2"></i>Strand
                                    </label>
                                    <div class="profile-info-value" id="view_student_strand">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-layer-group me-2"></i>Section
                                    </label>
                                    <div class="profile-info-value" id="view_student_section">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt me-2"></i>School Year
                                    </label>
                                    <div class="profile-info-value" id="view_student_school_year">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-sync-alt me-2"></i>Semester
                                    </label>
                                    <div class="profile-info-value" id="view_student_semester">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Contact Info -->
                    <div class="col-lg-6">
                        <!-- Contact Information Section -->
                        <div class="form-section mb-4">
                            <h6 class="section-title">
                                <i class="fas fa-address-card me-2"></i>
                                Contact Information
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email Address
                                    </label>
                                    <div class="profile-info-value" id="view_student_email">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-phone me-2"></i>Phone Number
                                    </label>
                                    <div class="profile-info-value" id="view_student_phone">-</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt me-2"></i>Address
                                    </label>
                                    <div class="profile-info-value" id="view_student_address">-</div>
                                </div>
                            </div>
                        </div>

                        <!-- Enrollment Status -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>
                                Enrollment Status
                            </h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Enrollment Date
                                    </label>
                                    <div class="profile-info-value" id="view_student_enrollment_date">-</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-check-circle me-2"></i>Status
                                    </label>
                                    <div class="profile-info-value">
                                        <span class="badge bg-success" id="view_student_status">Active</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer teacher-modal-footer">
                <button type="button"
                        class="btn btn-secondary-custom"
                        data-bs-dismiss="modal"
                        style="background: linear-gradient(90deg,#fff,#f7fafc); border: 1px solid #A00028; color: #A00028; padding: .6rem 1.1rem; border-radius: 8px; box-shadow: 0 6px 18px rgba(160,0,40,0.08); transition: transform .15s ease, box-shadow .15s ease;">
                    <i class="fas fa-times me-2"></i>Close
                </button>

                <!-- Edit button hidden -->
                <button type="button"
                        class="btn btn-primary-custom"
                        id="editStudentBtn"
                        style="display: none;">
                    <i class="fas fa-edit me-2"></i>Edit Student
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Teacher Profile Modal -->
<div class="modal fade" id="viewTeacherModal" tabindex="-1" aria-labelledby="viewTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content teacher-modal">
            <!-- Modal Header -->
            <div class="modal-header teacher-modal-header">
                <h5 class="modal-title" id="viewTeacherModalLabel">
                    <i class="fas fa-chalkboard-teacher me-2"></i>
                    Teacher Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body teacher-modal-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <div class="teacher-avatar-lg">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h5 class="mt-3" id="view_teacher_name">-</h5>
                        <div class="badge bg-primary mt-2" id="view_teacher_status">Active</div>
                    </div>

                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-id-card me-2"></i>Teacher ID
                                </label>
                                <div class="profile-info-value" id="view_teacher_id">-</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email Address
                                </label>
                                <div class="profile-info-value" id="view_teacher_email">-</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2"></i>Phone Number
                                </label>
                                <div class="profile-info-value" id="view_teacher_phone">-</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-2"></i>Birth Date
                                </label>
                                <div class="profile-info-value" id="view_teacher_bdate">-</div>
                            </div>

                            <div class="col-6">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Address
                                </label>
                                <div class="profile-info-value" id="view_teacher_address">-</div>
                            </div>



                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt me-2"></i>Date Joined
                                </label>
                                <div class="profile-info-value" id="view_teacher_join_date">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer teacher-modal-footer">
                <button type="button"
                        class="btn btn-secondary-custom"
                        data-bs-dismiss="modal"
                        style="background: linear-gradient(90deg,#fff,#f7fafc); border: 1px solid #A00028; color: #A00028; padding: .6rem 1.1rem; border-radius: 8px; box-shadow: 0 6px 18px rgba(160,0,40,0.08); transition: transform .15s ease, box-shadow .15s ease;">
                    <i class="fas fa-times me-2"></i>Close
                </button>
                <button type="button" class="btn btn-primary-custom" id="editTeacherBtn" style="display: none;" aria-hidden="true" hidden>
                    <i class="fas fa-edit me-2"></i>Edit Teacher
                </button>
            </div>
        </div>
    </div>
</div>
</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load statistics
    loadStatistics();

    // Load recent activities
    loadRecentActivities();

    // Refresh stats every 30 seconds
    setInterval(loadStatistics, 30000);
});

function loadStatistics() {
    // Using AJAX to fetch real data from your backend
    fetch('/admin/dashboard/data')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Update statistics with animation
            animateCounter('studentsCount', data.totalStudents);
            animateCounter('teachersCount', data.totalTeachers);
            animateCounter('subjectsCount', data.totalSubjects);
            animateCounter('gradeLevelsCount', data.totalGradeLevels);

            // UPDATE SEPARATE TRACKS & STRANDS
            animateCounter('tracksCount', data.totalTracks);
            animateCounter('strandsCount', data.totalStrands);

            // Update active counts
            document.getElementById('activeTracks').textContent =
                data.activeTracks + ' Active';
            document.getElementById('activeStrands').textContent =
                data.activeStrands + ' Active';
        })

        .catch(error => {
            console.error('Error loading statistics:', error);
            // Fallback to direct database count if API fails
            loadStatisticsFallback();
        });
}

function loadStatisticsFallback() {
    // Fallback: You can make direct AJAX calls to count endpoints
    // This is a backup if the main dashboard data endpoint doesn't exist
    Promise.all([
        fetch('/api/students/count').then(r => r.json()),
        fetch('/api/teachers/count').then(r => r.json()),
        fetch('/api/subjects/count').then(r => r.json()),
        fetch('/api/grade-levels/count').then(r => r.json()),
        fetch('/api/tracks/count').then(r => r.json()),
        fetch('/api/strands/count').then(r => r.json()),
        fetch('/api/tracks/active/count').then(r => r.json()),
        fetch('/api/strands/active/count').then(r => r.json())

    ])
    .then(([students, teachers, subjects, gradeLevels, tracks, strands, activeTracks, activeStrands]) => {
        animateCounter('studentsCount', students.count || 0);
        animateCounter('teachersCount', teachers.count || 0);
        animateCounter('subjectsCount', subjects.count || 0);
        animateCounter('gradeLevelsCount', gradeLevels.count || 0);

        animateCounter('tracksCount', tracks.count || 0);
        animateCounter('strandsCount', strands.count || 0);

        document.getElementById('activeTracks').textContent =
            (activeTracks.count || 0) + ' Active';
        document.getElementById('activeStrands').textContent =
            (activeStrands.count || 0) + ' Active';
    })
    .catch(error => {
        console.error('Error in fallback statistics:', error);
    });
}

function loadRecentActivities() {
    fetch('/admin/dashboard/activities')
        .then(response => response.json())
        .then(activities => {
            const container = document.getElementById('recentActivities');

            if (activities.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>No recent activity</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = activities.map(activity => `
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas ${activity.icon}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">${activity.text}</div>
                        <div class="activity-time">${activity.time}</div>
                    </div>
                </div>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading activities:', error);
            document.getElementById('recentActivities').innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Failed to load activities</p>
                </div>
            `;
        });
}

function animateCounter(elementId, targetValue) {
    const element = document.getElementById(elementId);
    if (!element) return;

    const currentValue = parseInt(element.textContent) || 0;

    if (currentValue === targetValue) return;

    const duration = 1000; // 1 second
    const steps = 60;
    const stepValue = (targetValue - currentValue) / steps;
    let currentStep = 0;

    const timer = setInterval(() => {
        currentStep++;
        const newValue = Math.floor(currentValue + (stepValue * currentStep));

        element.textContent = newValue.toLocaleString();

        // Add pulse animation
        element.style.transform = 'scale(1.1)';
        setTimeout(() => {
            element.style.transform = 'scale(1)';
        }, 150);

        if (currentStep >= steps) {
            element.textContent = targetValue.toLocaleString();
            clearInterval(timer);
        }
    }, duration / steps);
}

// Initialize with some default values after a short delay
setTimeout(() => {
    // These will be overwritten when the real data loads
    document.getElementById('studentsCount').textContent = '0';
    document.getElementById('teachersCount').textContent = '0';
    document.getElementById('subjectsCount').textContent = '0';
    document.getElementById('gradeLevelsCount').textContent = '0';
}, 100);


// NEW: Search functionality
const searchForm = document.getElementById('searchForm');
const searchResults = document.getElementById('searchResults');
const resultsGrid = document.getElementById('resultsGrid');
const resultsCount = document.getElementById('resultsCount');
const loadingSpinner = document.getElementById('loadingSpinner');
const searchBtn = document.getElementById('searchBtn');

if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
    });
}

function performSearch() {
    const query = document.getElementById('searchQuery').value.trim();
    const type = document.getElementById('searchType').value;

    if (!query) {
        showNotification('Please enter a search term', 'error');
        return;
    }

    // Show loading state
    loadingSpinner.style.display = 'block';
    resultsGrid.innerHTML = '';
    searchResults.style.display = 'block';
    searchBtn.disabled = true;
    searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';

    // Prepare search data
    const searchData = {
        query: query,
        type: type,
        _token: '{{ csrf_token() }}'
    };

    // Perform AJAX search
    fetch('{{ route('admin.dashboard.search') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(searchData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        displaySearchResults(data);
    })
    .catch(error => {
        console.error('Search error:', error);
        showNotification('Error performing search. Please try again.', 'error');
        resultsGrid.innerHTML = `
            <div class="no-results">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Search Error</h3>
                <p>Unable to perform search at this time.</p>
            </div>
        `;
    })
    .finally(() => {
        loadingSpinner.style.display = 'none';
        searchBtn.disabled = false;
        searchBtn.innerHTML = '<i class="fas fa-search"></i> Search';
    });
}

function displaySearchResults(data) {
    const results = data.results || [];
    resultsCount.textContent = `${results.length} result${results.length !== 1 ? 's' : ''}`;

    if (results.length === 0) {
        resultsGrid.innerHTML = `
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>No Results Found</h3>
                <p>Try adjusting your search terms or search type.</p>
            </div>
        `;
        return;
    }

    resultsGrid.innerHTML = results.map(result => `
        <div class="result-card">
            <div class="result-header">
                <div class="result-avatar">
                    ${result.name ? result.name.charAt(0).toUpperCase() : '?'}
                </div>
                <div class="result-info">
                    <div class="result-name">${result.name || 'Unknown'}</div>
                    <span class="result-type ${result.type}">
                        ${result.type === 'student' ? 'Student' : 'Teacher'}
                    </span>
                </div>
            </div>
            <div class="result-details">
                ${result.email ? `
                    <div class="result-detail">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">${result.email}</span>
                    </div>
                ` : ''}
                ${result.lrn_number ? `
                    <div class="result-detail">
                        <span class="detail-label">LRN:</span>
                        <span class="detail-value">${result.lrn_number}</span>
                    </div>
                ` : ''}
                ${result.teacher_id ? `
                    <div class="result-detail">
                        <span class="detail-label">Teacher ID:</span>
                        <span class="detail-value">${result.teacher_id}</span>
                    </div>
                ` : ''}
                ${result.grade_level ? `
                    <div class="result-detail">
                        <span class="detail-label">Grade Level:</span>
                        <span class="detail-value">${result.grade_level}</span>
                    </div>
                ` : ''}
                ${result.section ? `
                    <div class="result-detail">
                        <span class="detail-label">Section:</span>
                        <span class="detail-value">${result.section}</span>
                    </div>
                ` : ''}
            </div>
            <div class="result-actions">
                ${result.type === 'student' ? `
                    <button type="button" class="result-btn profile" onclick="viewStudentProfile(${result.id})">
                        <i class="fas fa-user-graduate"></i> View Student Profile
                    </button>
                ` : `
                    <button type="button" class="result-btn profile" onclick="viewTeacherProfile(${result.id})">
                        <i class="fas fa-chalkboard-teacher"></i> View Teacher Profile
                    </button>
                `}
            </div>
        </div>
    `).join('');
}

// View Student Profile in Modal
function viewStudentProfile(studentId) {
    fetch(`/admin/students/${studentId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Populate student data in modal
            document.getElementById('view_student_lrn').textContent = data.lrn_number || '-';
            document.getElementById('view_student_name').textContent = data.name || '-';
            document.getElementById('view_student_bdate').textContent = data.bdate ? new Date(data.bdate).toLocaleDateString() : '-';
            document.getElementById('view_student_sex').textContent = data.sex ? data.sex.charAt(0).toUpperCase() + data.sex.slice(1) : '-';
            document.getElementById('view_student_grade').textContent = data.grade_level_name || '-';
            document.getElementById('view_student_section').textContent = data.section_name || '-';
            document.getElementById('view_student_school_year').textContent = data.school_year || '-';
            document.getElementById('view_student_semester').textContent = data.semester ? data.semester.charAt(0).toUpperCase() + data.semester.slice(1) + ' Semester' : '-';
            document.getElementById('view_student_email').textContent = data.email || '-';
            document.getElementById('view_student_phone').textContent = data.phone_number || '-';
            document.getElementById('view_student_address').textContent = data.address || '-';
            document.getElementById('view_student_enrollment_date').textContent = data.created_at ? new Date(data.created_at).toLocaleDateString() : '-';

            // Handle track and strand
            const trackField = document.getElementById('view_trackField');
            const strandField = document.getElementById('view_strandField');

            if (data.track_name) {
                trackField.style.display = 'block';
                strandField.style.display = 'block';
                document.getElementById('view_student_track').textContent = data.track_name || '-';
                document.getElementById('view_student_strand').textContent = data.strand_name || '-';
            } else {
                trackField.style.display = 'none';
                strandField.style.display = 'none';
            }

            // Set edit button action
            document.getElementById('editStudentBtn').onclick = function() {
                // Close the view modal
                const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewStudentModal'));
                viewModal.hide();

                // Open edit modal (you'll need to implement this function)
                openEditStudentModal(studentId);
            };

            // Show modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewStudentModal'));
            viewModal.show();
        })
        .catch(error => {
            console.error('Error fetching student data:', error);
            showNotification('Error loading student profile. Please try again.', 'error');
        });
}

// View Teacher Profile in Modal
function viewTeacherProfile(teacherId) {
    fetch(`/admin/teachers/${teacherId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Populate teacher data in modal
            document.getElementById('view_teacher_name').textContent = data.name || '-';
            document.getElementById('view_teacher_id').textContent = data.teacher_id || '-';
            document.getElementById('view_teacher_email').textContent = data.email || '-';
            document.getElementById('view_teacher_phone').textContent = data.phone_number || '-';
            document.getElementById('view_teacher_bdate').textContent = data.bdate ? new Date(data.bdate).toLocaleDateString() : '-';
            document.getElementById('view_teacher_address').textContent = data.address || '-';

            document.getElementById('view_teacher_join_date').textContent = data.created_at ? new Date(data.created_at).toLocaleDateString() : '-';

            // Set edit button action
            document.getElementById('editTeacherBtn').onclick = function() {
                // Close the view modal
                const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewTeacherModal'));
                viewModal.hide();

                // Open edit modal for teacher (you'll need to implement this)
                // openEditTeacherModal(teacherId);
                window.location.href = `/admin/teachers/${teacherId}/edit`;
            };

            // Show modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewTeacherModal'));
            viewModal.show();
        })
        .catch(error => {
            console.error('Error fetching teacher data:', error);
            showNotification('Error loading teacher profile. Please try again.', 'error');
        });
}

function showNotification(message, type) {
    // Create a simple notification
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
    `;
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}
</script>
