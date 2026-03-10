<x-app-layout>
    <x-slot name="header">
        PROJECT E-CARD
    </x-slot>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #F8F9FA;
        }

        .dashboard-wrapper {
            padding: 2rem 0;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .dashboard-header {
            margin-bottom: 2.5rem;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1A1A1A;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.02em;
        }

        .dashboard-title i {
            color: #A00028;
            font-size: 1.75rem;
        }

        .dashboard-subtitle {
            color: #6B7280;
            font-size: 1rem;
            margin: 0;
        }

        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 0;
        }

        .stat-card {
            background: white;
            border: 2px solid #E5E7EB;
            border-radius: 16px;
            padding: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #A00028 0%, #C0003C 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            border-color: #A00028;
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15), 0 4px 8px rgba(0, 0, 0, 0.04);
            transform: translateY(-6px);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-content {
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
        }

        .stat-info {
            flex: 1;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1A1A1A;
            line-height: 1;
            margin-bottom: 0.75rem;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #A00028 50%, #A00028 50%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #4B5563;
            font-size: 0.9375rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            line-height: 1.4;
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #A00028 50%, #A00028 50%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.25);
            position: relative;
        }

        .stat-icon::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.15) 100%);
        }

        .view-details {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #FAFAFA 0%, #F5F5F5 100%);
            border-top: 1px solid #E5E7EB;
            color: #A00028;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
            letter-spacing: 0.02em;
        }

        .view-details:hover {
            background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
            color: #8B0022;
        }

        .view-details::after {
            content: '→';
            font-size: 1.25rem;
            transition: transform 0.2s ease;
        }

        .view-details:hover::after {
            transform: translateX(4px);
        }

        /* Sections Container */
        .sections-container {
            margin-top: 3rem;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border: 2px solid #E5E7EB;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
        }

        .filter-header i {
            color: #A00028;
            font-size: 1.25rem;
        }

        .filter-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1A1A1A;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .filter-form {
            display: flex;
            gap: 1.25rem;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 280px;
        }

        .form-label {
            display: block;
            margin-bottom: 0.625rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            letter-spacing: 0.01em;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 1.125rem;
            border: 2px solid #E5E7EB;
            border-radius: 10px;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
            background: white;
            cursor: pointer;
            font-weight: 500;
            color: #1A1A1A;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .form-select:focus {
            outline: none;
            border-color: #A00028;
            box-shadow: 0 0 0 4px rgba(160, 0, 40, 0.1), 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .form-select:hover {
            border-color: #A00028;
        }

        .btn-filter {
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            color: white;
            font-weight: 600;
            padding: 0.875rem 2rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 0.9375rem;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.25);
            position: relative;
            overflow: hidden;
        }

        .btn-filter::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.1) 100%);
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(160, 0, 40, 0.35);
        }

        .btn-filter:hover::before {
            opacity: 1;
        }

        .btn-filter:active {
            transform: translateY(0);
        }

        .btn-filter:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Subjects Section */
        .subjects-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1A1A1A;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #A00028;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            letter-spacing: -0.02em;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #A00028 0%, transparent 100%);
        }

        .section-title i {
            color: #A00028;
            font-size: 1.375rem;
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .subject-card {
            background: white;
            border: 2px solid rgba(160, 0, 40, 0.1);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .subject-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #A00028 0%, #C0003C 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .subject-card:hover {
            border-color: #A00028;
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(160, 0, 40, 0.15), 0 4px 8px rgba(0, 0, 0, 0.04);
        }

        .subject-card:hover::before {
            transform: scaleX(1);
        }

        .subject-card.active {
            border-color: #A00028;
            background: linear-gradient(135deg, #FFF5F5 0%, #FEE2E2 100%);
            box-shadow: 0 8px 20px rgba(160, 0, 40, 0.2);
        }

        .subject-card.active::before {
            transform: scaleX(1);
        }

        .subject-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            gap: 1rem;
        }

        .subject-code {
            font-weight: 700;
            color: #A00028;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
        }

        .student-count {
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
            white-space: nowrap;
        }

        .subject-name {
            color: #2D3748;
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            line-height: 1.6;
        }

        .grade-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.125rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
            color: #4A5568;
            border: 1px solid rgba(160, 0, 40, 0.1);
        }

        .grade-badge i {
            color: #A00028;
        }

        /* Students Section */
        .students-section {
            background: white;
            border: 2px solid rgba(160, 0, 40, 0.1);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .students-header {
            padding: 2rem 2.5rem;
            border-bottom: 2px solid rgba(160, 0, 40, 0.1);
            background: linear-gradient(135deg, #FAFAFA 0%, #F5F5F5 100%);
        }

        .students-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1A1A1A;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            letter-spacing: -0.01em;
        }

        .students-title i {
            color: #A00028;
            font-size: 1.25rem;
        }

        .students-title .text-muted {
            color: #6B7280;
            font-weight: 500;
            font-size: 1rem;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .students-table thead th {
            padding: 1.25rem 2rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.8125rem;
            color: #4A5568;
            background: #FAFAFA;
            border-bottom: 2px solid rgba(160, 0, 40, 0.1);
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .students-table tbody tr {
            border-bottom: 1px solid #F3F4F6;
            transition: all 0.2s ease;
        }

        .students-table tbody tr:hover {
            background: linear-gradient(135deg, #FAFAFA 0%, #F5F5F5 100%);
            transform: scale(1.005);
        }

        .students-table tbody tr:last-child {
            border-bottom: none;
        }

        .students-table tbody td {
            padding: 1.5rem 2rem;
            color: #2D3748;
            font-size: 0.9375rem;
            vertical-align: middle;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .student-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.125rem;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
            flex-shrink: 0;
            position: relative;
        }

        .student-avatar::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.2) 100%);
        }

        .student-details {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
        }

        .student-name {
            font-weight: 600;
            color: #1A1A1A;
            font-size: 0.9375rem;
        }

        .lrn-badge {
            background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
            color: #4B5563;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            border: 1px solid rgba(160, 0, 40, 0.1);
            display: inline-block;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            color: #4A5568;
            font-size: 0.9375rem;
            font-weight: 500;
        }

        .contact-info i {
            color: #A00028;
            font-size: 0.875rem;
        }

        .text-muted {
            color: #9CA3AF;
            font-style: italic;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.15);
        }

        .empty-state-icon i {
            font-size: 2.5rem;
            color: #A00028;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            color: #1A1A1A;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .empty-state p {
            font-size: 1rem;
            color: #6B7280;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 0 1rem;
            }

            .dashboard-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .stat-content {
                padding: 1.5rem;
                flex-direction: column;
                text-align: center;
            }

            .stat-icon {
                width: 56px;
                height: 56px;
                font-size: 1.75rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .view-details {
                padding: 0.875rem 1.5rem;
            }

            .filter-section {
                padding: 1.5rem;
            }

            .filter-form {
                flex-direction: column;
            }

            .form-group {
                min-width: 100%;
            }

            .btn-filter {
                width: 100%;
                justify-content: center;
            }

            .subjects-grid {
                grid-template-columns: 1fr;
            }

            .students-header {
                padding: 1.5rem;
            }

            .students-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
                font-size: 1.125rem;
            }

            .students-table thead th,
            .students-table tbody td {
                padding: 1rem 1.25rem;
            }

            .empty-state {
                padding: 3rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-title {
                font-size: 1.375rem;
            }

            .stat-number {
                font-size: 1.875rem;
            }

            .section-title {
                font-size: 1.25rem;
            }
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h3 class="dashboard-title">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Teacher Dashboard
                </h3>
                <p class="dashboard-subtitle">Overview of your subjects and students</p>
            </div>

            <!-- Add this after the dashboard header section -->
            <div class="search-section" style="background: white; border: 2px solid #E5E7EB; border-radius: 16px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
                <div class="search-header" style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.75rem;">
                    <i class="fas fa-search" style="color: #A00028; font-size: 1.25rem;"></i>
                    <h3 style="font-size: 1.125rem; font-weight: 600; color: #1A1A1A; margin: 0; letter-spacing: -0.01em;">Quick Search</h3>
                </div>
                <form id="searchForm" class="search-form" style="display: grid; grid-template-columns: 1fr auto auto; gap: 0.75rem; align-items: end;">
                    @csrf
                    <div class="search-input-group" style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="searchQuery" class="search-label" style="font-weight: 600; color: #4A5568; font-size: 0.875rem;">Search for Students</label>
                        <input type="text"
                            id="searchQuery"
                            name="query"
                            class="search-input"
                            style="padding: 0.75rem 1rem; border: 2px solid #E2E8F0; border-radius: 8px; font-size: 1rem; transition: all 0.3s ease; background: white;"
                            placeholder="Enter Student Name, LRN, or Email..."
                            required>
                    </div>
                    <div class="search-input-group" style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <label for="searchType" class="search-label" style="font-weight: 600; color: #4A5568; font-size: 0.875rem;">Search Type</label>
                        <select id="searchType" name="type" class="search-select" style="padding: 0.75rem 1rem; border: 2px solid #E2E8F0; border-radius: 8px; font-size: 1rem; background: white; cursor: pointer; transition: all 0.3s ease;">
                            <option value="all">All Students</option>
                            <option value="my_students">My Students Only</option>
                        </select>
                    </div>
                    <button type="submit" class="search-btn" id="searchBtn" style="background: #A00028; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 0.5rem; white-space: nowrap;">
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </form>
            </div>

            <!-- Search Results Section -->
            <div class="search-results" id="searchResults" style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); border: 1px solid #e2e8f0; margin-bottom: 2rem; display: none;">
                <div class="results-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                    <h4 class="results-title" style="font-size: 1.1rem; font-weight: 700; color: #2D3748; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-list"></i>
                        Search Results
                        <span class="results-count" id="resultsCount" style="background: #A00028; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">0 results</span>
                    </h4>
                </div>
                <div class="loading-spinner" id="loadingSpinner" style="display: none; text-align: center; padding: 2rem;">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top: 1rem;">Searching...</p>
                </div>
                <div class="results-grid" id="resultsGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
                    <!-- Results will be populated here by JavaScript -->
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <!-- Total Students -->
                <div class="stat-card" onclick="scrollToSection('students-section')">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">{{ $subjects->sum('students_count') }}</div>
                            <div class="stat-label">Total Enrolled Students</div>
                        </div>
                        <div class="stat-icon">🎓</div>
                    </div>
                    <a href="{{ route('teacher.enrolled-students') }}" class="view-details">
                        View Details
                    </a>
                </div>

                <!-- Total Subjects -->
                <div class="stat-card" onclick="scrollToSection('subjects-section')">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">{{ $subjects->count() }}</div>
                            <div class="stat-label">Total Subjects</div>
                        </div>
                        <div class="stat-icon">📚</div>
                    </div>
                    <a href="{{ route('teacher.t-subjects') }}" class="view-details">
                        View Details
                    </a>
                </div>

                <!-- Active Subjects -->
                <div class="stat-card" onclick="scrollToSection('subjects-section')">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">
                                {{ $subjects->filter(function($subject) { return $subject->students_count > 0; })->count() }}
                            </div>
                            <div class="stat-label">Active Subjects</div>
                        </div>
                        <div class="stat-icon">✅</div>
                    </div>
                    <a href="{{ route('teacher.t-subjects') }}" class="view-details">
                        View Details
                    </a>
                </div>

                <!-- Empty Subjects -->
                <div class="stat-card" onclick="scrollToSection('subjects-section')">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">
                                {{ $subjects->filter(function($subject) { return $subject->students_count === 0; })->count() }}
                            </div>
                            <div class="stat-label">Empty Subjects</div>
                        </div>
                        <div class="stat-icon">📭</div>
                    </div>
                    <a href="{{ route('teacher.t-subjects') }}" class="view-details">
                        View Details
                    </a>
                </div>

                <!-- Advisory Sections -->
                <div class="stat-card" onclick="window.location='{{ route('teacher.t-advisory') }}'">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalAdvisorySections }}</div>
                            <div class="stat-label">Total Advisory Sections</div>
                        </div>
                        <div class="stat-icon">🧑‍🏫</i></div>
                    </div>
                    <a href="{{ route('teacher.t-advisory') }}" class="view-details">
                        View Details
                    </a>
                </div>

                <div class="stat-card" onclick="window.location='{{ route('teacher.t-advisory') }}'">
                    <div class="stat-content">
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalAdvisoryStudents }}</div>
                            <div class="stat-label">Total Advisory Students</div>
                        </div>
                        <div class="stat-icon">👨‍🎓</i></div>
                    </div>
                    <a href="{{ route('teacher.t-advisory') }}" class="view-details">
                        View Details
                    </a>
                </div>
            </div>
            </div>

            <!-- Additional Sections (if needed) -->
            <div class="sections-container">
                <!-- You can add filter, subjects list, and students table here -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll to sections
            window.scrollToSection = function(sectionId) {
                const element = document.getElementById(sectionId);
                if (element) {
                    element.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            };

            // Prevent default on anchor links
            document.querySelectorAll('.view-details').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });

            // Auto-submit form when subject is selected
            const subjectSelect = document.getElementById('subject_id');
            if (subjectSelect) {
                subjectSelect.addEventListener('change', function() {
                    if (this.value) {
                        this.form.submit();
                    }
                });
            }

            // Add loading state when filtering
            const filterForm = document.getElementById('filterForm');
            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                        submitBtn.disabled = true;
                    }
                });
            }

            // Filter by subject when subject card is clicked
            window.filterBySubject = function(subjectId) {
                const subjectSelect = document.getElementById('subject_id');
                if (subjectSelect) {
                    subjectSelect.value = subjectId;
                    subjectSelect.form.submit();
                }
            };
        });




        // Teacher Search functionality
const searchForm = document.getElementById('searchForm');
const searchResults = document.getElementById('searchResults');
const resultsGrid = document.getElementById('resultsGrid');
const resultsCount = document.getElementById('resultsCount');
const loadingSpinner = document.getElementById('loadingSpinner');
const searchBtn = document.getElementById('searchBtn');

if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performTeacherSearch();
    });
}

function performTeacherSearch() {
    const query = document.getElementById('searchQuery').value.trim();
    const type = document.getElementById('searchType').value;

    if (!query) {
        showTeacherNotification('Please enter a search term', 'error');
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
    fetch('{{ route("teacher.dashboard.search") }}', {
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
        displayTeacherSearchResults(data);
    })
    .catch(error => {
        console.error('Search error:', error);
        showTeacherNotification('Error performing search. Please try again.', 'error');
        resultsGrid.innerHTML = `
            <div class="no-results" style="text-align: center; padding: 2rem; color: #718096;">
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

function displayTeacherSearchResults(data) {
    const results = data.results || [];
    resultsCount.textContent = `${results.length} result${results.length !== 1 ? 's' : ''}`;

    if (results.length === 0) {
        resultsGrid.innerHTML = `
            <div class="no-results" style="text-align: center; padding: 2rem; color: #718096;">
                <i class="fas fa-search"></i>
                <h3>No Results Found</h3>
                <p>Try adjusting your search terms or search type.</p>
            </div>
        `;
        return;
    }

    resultsGrid.innerHTML = results.map(result => `
        <div class="result-card" style="background: #F7FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 1.25rem; transition: all 0.3s ease;">
            <div class="result-header" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div class="result-avatar" style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #A00028, #8B0022); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.25rem; flex-shrink: 0;">
                    ${result.name ? result.name.charAt(0).toUpperCase() : '?'}
                </div>
                <div class="result-info" style="flex: 1;">
                    <div class="result-name" style="font-weight: 600; color: #2D3748; margin-bottom: 0.25rem; font-size: 1.1rem;">${result.name || 'Unknown'}</div>
                    <span class="result-type student" style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; background: #E6FFFA; color: #065F46; border: 1px solid #A7F3D0;">
                        Student
                    </span>
                </div>
            </div>
            <div class="result-details" style="display: grid; gap: 0.5rem; font-size: 0.875rem;">
                ${result.email ? `
                    <div class="result-detail" style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="detail-label" style="color: #718096; font-weight: 500;">Email:</span>
                        <span class="detail-value" style="color: #2D3748; font-weight: 600; text-align: right;">${result.email}</span>
                    </div>
                ` : ''}
                ${result.lrn_number ? `
                    <div class="result-detail" style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="detail-label" style="color: #718096; font-weight: 500;">LRN:</span>
                        <span class="detail-value" style="color: #2D3748; font-weight: 600; text-align: right;">${result.lrn_number}</span>
                    </div>
                ` : ''}
                ${result.grade_level ? `
                    <div class="result-detail" style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="detail-label" style="color: #718096; font-weight: 500;">Grade Level:</span>
                        <span class="detail-value" style="color: #2D3748; font-weight: 600; text-align: right;">${result.grade_level}</span>
                    </div>
                ` : ''}
                ${result.section ? `
                    <div class="result-detail" style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="detail-label" style="color: #718096; font-weight: 500;">Section:</span>
                        <span class="detail-value" style="color: #2D3748; font-weight: 600; text-align: right;">${result.section}</span>
                    </div>
                ` : ''}
            </div>
            <div class="result-actions" style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                <button type="button" class="result-btn profile" onclick="viewStudentProfile(${result.id})" style="flex: 1; padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.875rem; font-weight: 500; text-decoration: none; text-align: center; transition: all 0.2s ease; border: 1px solid; background: transparent; color: #A00028; border-color: #A00028;">
                    <i class="fas fa-user-graduate"></i> View Student Profile
                </button>
            </div>
        </div>
    `).join('');
}

// View Student Profile in Modal (Teacher version)
function viewStudentProfile(studentId) {
    fetch(`/teacher/students/${studentId}`)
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

            // Set report card button action
            document.getElementById('viewReportCardBtn').onclick = function() {
                window.location.href = `/teacher/t-report-card/${studentId}`;
            };

            // Show modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewStudentModal'));
            viewModal.show();
        })
        .catch(error => {
            console.error('Error fetching student data:', error);
            showTeacherNotification('Error loading student profile. Please try again.', 'error');
        });
}

function showTeacherNotification(message, type) {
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



<!-- View Student Profile Modal for Teacher -->
<div class="modal fade" id="viewStudentModal" tabindex="-1" aria-labelledby="viewStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);">
            <!-- Modal Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, #A00028, #8B0022); color: white; border-bottom: none; padding: 1.5rem 2rem;">
                <h5 class="modal-title" id="viewStudentModalLabel">
                    <i class="fas fa-user-graduate me-2"></i>
                    Student Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body" style="padding: 2rem; background: #f8fafc;">
                <div class="row">
                    <!-- Left Column - Personal & Academic Info -->
                    <div class="col-lg-6">
                        <!-- Personal Information Section -->
                        <div class="form-section mb-4">
                            <h6 class="section-title" style="color: #A00028; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-user-circle me-2"></i>
                                Personal Information
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-id-card me-2"></i>LRN Number
                                    </label>
                                    <div class="profile-info-value" id="view_student_lrn" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-user me-2"></i>Full Name
                                    </label>
                                    <div class="profile-info-value" id="view_student_name" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Birth Date
                                    </label>
                                    <div class="profile-info-value" id="view_student_bdate" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-venus-mars me-2"></i>Sex
                                    </label>
                                    <div class="profile-info-value" id="view_student_sex" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="fas fa-graduation-cap me-2"></i>Grade Level
                                    </label>
                                    <div class="profile-info-value" id="view_student_grade" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <!-- Track and Strand Fields -->
                                <div class="col-md-6" id="view_trackField" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-road me-2"></i>Track
                                    </label>
                                    <div class="profile-info-value" id="view_student_track" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6" id="view_strandField" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-link me-2"></i>Strand
                                    </label>
                                    <div class="profile-info-value" id="view_student_strand" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-layer-group me-2"></i>Section
                                    </label>
                                    <div class="profile-info-value" id="view_student_section" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt me-2"></i>School Year
                                    </label>
                                    <div class="profile-info-value" id="view_student_school_year" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-sync-alt me-2"></i>Semester
                                    </label>
                                    <div class="profile-info-value" id="view_student_semester" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Contact Info -->
                    <div class="col-lg-6">
                        <!-- Contact Information Section -->
                        <div class="form-section mb-4">
                            <h6 class="section-title" style="color: #A00028; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-address-card me-2"></i>
                                Contact Information
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email Address
                                    </label>
                                    <div class="profile-info-value" id="view_student_email" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-phone me-2"></i>Phone Number
                                    </label>
                                    <div class="profile-info-value" id="view_student_phone" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt me-2"></i>Address
                                    </label>
                                    <div class="profile-info-value" id="view_student_address" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
                                </div>
                            </div>
                        </div>

                        <!-- Enrollment Status -->
                        <div class="form-section">
                            <h6 class="section-title" style="color: #A00028; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-info-circle me-2"></i>
                                Enrollment Status
                            </h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Enrollment Date
                                    </label>
                                    <div class="profile-info-value" id="view_student_enrollment_date" style="padding: 0.75rem 1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: 500; color: #374151; min-height: 48px; display: flex; align-items: center;">-</div>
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
            <div class="modal-footer" style="background: white; border-top: 1px solid #e2e8f0; padding: 1.5rem 2rem;">
                <button type="button"
                        class="btn btn-secondary-custom"
                        data-bs-dismiss="modal"
                        style="background: linear-gradient(90deg,#fff,#f7fafc); border: 1px solid #A00028; color: #A00028; padding: .6rem 1.1rem; border-radius: 8px; box-shadow: 0 6px 18px rgba(160,0,40,0.08); transition: transform .15s ease, box-shadow .15s ease;">
                    <i class="fas fa-times me-2"></i>Close
                </button>
                <button type="button" class="btn btn-primary-custom" id="viewReportCardBtn" style="background: linear-gradient(135deg, #A00028 0%, #8B0022 100%); color: white; font-weight: 600; padding: 0.875rem 2rem; border-radius: 10px; border: none; cursor: pointer; transition: all 0.2s ease;">
                    <i class="fas fa-file-alt me-2"></i>View Report Card
                </button>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
