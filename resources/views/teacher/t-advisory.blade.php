<x-app-layout>
    <x-slot name="header">
        My Advisory Class
    </x-slot>

    <style>
        :root {
            --primary-red: #A00028;
            --primary-dark: #8B0022;
            --light-red: #FEE2E2;
            --lighter-red: #FECACA;
            --gray-50: #F7FAFC;
            --gray-100: #EDF2F7;
            --gray-200: #E2E8F0;
            --gray-500: #718096;
            --gray-600: #4A5568;
            --gray-700: #2D3748;
            --gray-800: #1A202C;
        }

        * {
            box-sizing: border-box;
        }

        .advisory-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            margin-bottom: 2rem;
            width: 100%;
        }

        /* Header Section */
        .advisory-header {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            border-bottom: 1px solid var(--gray-200);
        }

        .advisory-title {
            font-size: clamp(1.5rem, 3vw, 1.875rem);
            font-weight: 700;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
            flex-wrap: wrap;
        }

        .advisory-title i {
            color: var(--primary-red);
            font-size: 1.75rem;
        }

        .advisory-content {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
        }

        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: clamp(1.5rem, 3vw, 2.5rem);
        }

        .stat-card {
            background: linear-gradient(135deg, #FFFFFF 0%, #F7FAFC 100%);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: clamp(1.25rem, 2vw, 1.75rem);
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
            border-color: var(--primary-red);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            width: clamp(42px, 4vw, 56px);
            height: clamp(42px, 4vw, 56px);
            background: linear-gradient(135deg, var(--light-red) 0%, var(--lighter-red) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-red);
            font-size: clamp(1.25rem, 2vw, 1.75rem);
            margin: 0 auto 1rem;
        }

        .stat-label {
            font-size: clamp(0.8rem, 1.5vw, 0.95rem);
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .stat-number {
            font-size: clamp(1.5rem, 3vw, 2.25rem);
            font-weight: 700;
            color: var(--primary-red);
            line-height: 1;
        }

        /* Filter Section */
        .filter-section {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #E2E8F0;
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .filter-header i {
            color: #A00028;
        }

        .filter-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2D3748;
            margin: 0;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-btn {
            flex: 1 1 auto;
            padding: 0.6rem 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 8px;
            background: white;
            color: #4A5568;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-align: center;
            min-width: 150px;
        }

        .filter-btn.active,
        .filter-btn.print-btn {
            background: #A00028;
            color: white;
            border-color: #A00028;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Section Cards */
        .sections-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: clamp(1rem, 2vw, 1.5rem);
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--primary-red);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .sections-header h3 {
            font-size: clamp(1.25rem, 2.5vw, 1.5rem);
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sections-header i {
            color: var(--primary-red);
        }

        .sections-count {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .sections-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 380px), 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: clamp(2rem, 4vw, 3rem);
        }

        .section-card {
            background: white;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .section-card:hover {
            border-color: var(--primary-red);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
            transform: translateY(-4px);
        }

        .section-card:hover::before {
            transform: scaleX(1);
        }

        .section-card-header {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            padding: clamp(1.25rem, 2vw, 1.5rem);
            color: white;
        }

        .section-title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .section-title {
            font-size: clamp(1.125rem, 2vw, 1.25rem);
            font-weight: 700;
            margin: 0;
        }

        .section-code {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 700;
            backdrop-filter: blur(10px);
            white-space: nowrap;
        }

        .section-subtitle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            opacity: 0.95;
        }

        .section-card-body {
            padding: clamp(1.25rem, 2vw, 1.5rem);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: clamp(0.75rem, 1.5vw, 1rem);
            margin-bottom: 1.25rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-item-label {
            font-size: clamp(0.7rem, 1.5vw, 0.75rem);
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item-value {
            font-size: clamp(0.9rem, 1.5vw, 1rem);
            font-weight: 600;
            color: var(--gray-800);
        }

        .section-description {
            background: var(--gray-50);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            color: var(--gray-600);
            line-height: 1.5;
        }

        .btn-view-students {
            width: 100%;
            padding: clamp(0.75rem, 1.5vw, 0.875rem);
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: clamp(0.875rem, 1.5vw, 0.9375rem);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.2);
        }

        .btn-view-students:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        /* Students Section */
        .students-section {
            background: white;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
            transition: all 0.3s ease;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .students-section-header {
            padding: clamp(1.25rem, 2vw, 1.75rem) clamp(1rem, 3vw, 2rem);
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            border-bottom: 2px solid var(--gray-200);
        }

        .students-title {
            font-size: clamp(1.125rem, 2vw, 1.25rem);
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .students-title i {
            color: var(--primary-red);
        }

        .students-title-section {
            color: var(--primary-red);
        }

        .students-title-grade {
            color: var(--gray-500);
            font-weight: 600;
            font-size: clamp(0.9rem, 1.5vw, 1rem);
        }

        .students-title-count {
            background: var(--primary-red);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        /* Table Styles - Mobile First Approach */
        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            position: relative;
            width: 100%;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .students-table thead th {
            padding: clamp(1rem, 1.5vw, 1.25rem) clamp(1rem, 1.5vw, 1.5rem);
            text-align: left;
            font-weight: 700;
            font-size: clamp(0.75rem, 1.5vw, 0.9rem);
            color: var(--gray-700);
            background: var(--gray-50);
            border-bottom: 2px solid var(--gray-200);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .students-table tbody tr {
            border-bottom: 1px solid var(--gray-200);
            transition: all 0.15s ease;
        }

        .students-table tbody tr:hover {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
        }

        .students-table tbody tr:last-child {
            border-bottom: none;
        }

        .students-table tbody td {
            padding: clamp(1rem, 1.5vw, 1.25rem) clamp(1rem, 1.5vw, 1.5rem);
            color: var(--gray-700);
            font-size: clamp(0.85rem, 1.5vw, 0.9375rem);
            vertical-align: middle;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: clamp(0.75rem, 1.5vw, 1rem);
        }

        .student-avatar {
            width: clamp(40px, 4vw, 48px);
            height: clamp(40px, 4vw, 48px);
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: clamp(0.9rem, 1.5vw, 1.1rem);
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.3);
        }

        .student-name {
            font-weight: 700;
            color: var(--gray-800);
            font-size: clamp(0.85rem, 1.5vw, 0.95rem);
        }

        .lrn-badge {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            color: var(--gray-700);
            padding: clamp(0.3rem, 1vw, 0.35rem) clamp(0.6rem, 1.5vw, 0.75rem);
            border-radius: 6px;
            font-size: clamp(0.75rem, 1.5vw, 0.8rem);
            font-weight: 700;
            font-family: 'Courier New', monospace;
            border: 1px solid var(--gray-200);
            display: inline-block;
        }

        .semester-badge {
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .semester-first {
            background: #E6F3FF;
            color: #0066CC;
            border: 1px solid #B3D9FF;
        }

        .semester-second {
            background: #FFF0E6;
            color: #CC6600;
            border: 1px solid #FFD9B3;
        }

        .semester-all {
            background: #E6F9F0;
            color: #008040;
            border: 1px solid #B3E6CC;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            font-size: clamp(0.8rem, 1.5vw, 0.85rem);
        }

        .contact-info i {
            color: var(--primary-red);
            font-size: 0.85rem;
        }

        .text-muted {
            color: var(--gray-500);
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-view-grades {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #A00028 0%, #8B0022 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            white-space: nowrap;
            flex: 1;
            min-width: 115px;
            text-align: center;
        }

        .btn-view-grades:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: clamp(3rem, 6vw, 4rem) clamp(1.5rem, 3vw, 2rem);
            color: var(--gray-500);
        }

        .empty-state-icon {
            width: clamp(70px, 10vw, 80px);
            height: clamp(70px, 10vw, 80px);
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--light-red) 0%, var(--lighter-red) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state-icon i {
            font-size: clamp(2rem, 4vw, 2.5rem);
            color: var(--primary-red);
        }

        .empty-state h3 {
            font-size: clamp(1.25rem, 3vw, 1.5rem);
            margin-bottom: 0.75rem;
            color: var(--gray-800);
            font-weight: 700;
        }

        .empty-state p {
            font-size: clamp(0.9rem, 2vw, 1rem);
            color: var(--gray-500);
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            /* Container adjustments */
            .advisory-header {
                padding: 1.25rem 1rem;
            }

            .advisory-title {
                font-size: 1.35rem;
                justify-content: center;
            }

            .advisory-content {
                padding: 1.25rem 1rem;
            }

            /* Stats grid */
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .stat-icon {
                width: 48px;
                height: 48px;
                font-size: 1.5rem;
            }

            .stat-number {
                font-size: 1.75rem;
            }

            .stat-label {
                font-size: 0.85rem;
            }

            /* Filter section */
            .filter-section {
                padding: 1.25rem 1rem;
            }

            .filter-buttons {
                flex-direction: column;
            }

            .filter-btn {
                width: 100%;
                min-width: auto;
            }

            /* Sections grid */
            .sections-grid {
                grid-template-columns: 1fr;
            }

            .sections-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            /* Students header */
            .students-section-header {
                padding: 1.25rem 1rem;
            }

            .students-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
                font-size: 1.1rem;
            }

            /* Table transformation for mobile */
            .table-wrapper {
                margin: 0;
                padding: 0;
            }

            .students-table,
            .students-table thead,
            .students-table tbody,
            .students-table th,
            .students-table td,
            .students-table tr {
                display: block;
                width: 100%;
            }

            .students-table {
                min-width: auto;
            }

            .students-table thead {
                display: none;
            }

            .students-table tbody tr {
                margin-bottom: 1.5rem;
                border: 2px solid var(--gray-200);
                border-radius: 12px;
                padding: 1.25rem;
                background: white;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
                display: block;
            }

            .students-table tbody tr:hover {
                background: white;
            }

            .students-table tbody td {
                padding: 0.75rem 0;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                width: 100%;
            }

            .students-table tbody td:not(:last-child) {
                border-bottom: 1px solid var(--gray-100);
            }

            .students-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--gray-700);
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
                flex-shrink: 0;
                text-align: left;
                margin-right: 1rem;
            }

            .students-table tbody td:first-child {
                padding-top: 0;
                display: block;
                text-align: left;
            }

            .students-table tbody td:first-child::before {
                display: none;
            }

            .students-table tbody td:last-child {
                padding-bottom: 0;
            }

            .student-info {
                flex-direction: row;
                gap: 0.75rem;
                width: 100%;
            }

            .student-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .lrn-badge {
                font-size: 0.75rem;
                padding: 0.3rem 0.7rem;
            }

            .contact-info {
                flex-wrap: wrap;
                justify-content: flex-end;
                text-align: right;
                font-size: 0.85rem;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-view-grades {
                width: 100%;
                min-width: auto;
            }

            /* Info grid adjustments */
            .info-grid {
                grid-template-columns: 1fr;
            }

            /* Empty state */
            .empty-state {
                padding: 3rem 1.5rem;
            }

            .empty-state h3 {
                font-size: 1.5rem;
            }

            .empty-state p {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .advisory-title {
                font-size: 1.25rem;
            }

            .advisory-title i {
                font-size: 1.35rem;
            }

            .sections-header h3 {
                font-size: 1.15rem;
            }

            .section-title {
                font-size: 1.1rem;
            }

            .stat-number {
                font-size: 1.5rem;
            }
        }

        /* Tablet Styles */
        @media (min-width: 769px) and (max-width: 1024px) {
            .students-table {
                font-size: 0.9rem;
            }

            .students-table thead th,
            .students-table tbody td {
                padding: 1rem 1.25rem;
            }

            .student-avatar {
                width: 42px;
                height: 42px;
                font-size: 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-buttons {
                flex-wrap: wrap;
            }

            .filter-btn {
                flex: 1 1 calc(50% - 0.5rem);
                min-width: 180px;
            }
        }

        /* Print Styles */
        @media print {
            .btn-view-students,
            .btn-view-grades,
            .filter-section {
                display: none;
            }

            .students-table {
                min-width: auto;
            }

            .students-table tbody tr:hover {
                background: white;
            }
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="advisory-container">
                <!-- Header -->
                <div class="advisory-header">
                    <h2 class="advisory-title">
                        <i class="fas fa-chalkboard-teacher"></i>
                        My Advisory Class
                    </h2>
                </div>

                <div class="advisory-content">
                    <!-- Statistics Grid -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div class="stat-label">Advisory Sections</div>
                            <div class="stat-number">{{ $totalSections }}</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-label">Total Students</div>
                            <div class="stat-number">{{ $totalStudents }}</div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="stat-label">Adviser Name</div>
                            <div class="stat-number" style="font-size: clamp(1rem, 2vw, 1.25rem);">{{ $teacher->name }}</div>
                        </div>
                    </div>

                    <!-- Semester Filter -->
                    <div class="filter-section">
                        <div class="filter-header">
                            <i class="fas fa-filter"></i>
                            <h3>Filter Students by Semester</h3>
                        </div>
                        <div class="filter-buttons">
                            <a href="{{ route('teacher.print-advisory', ['semester' => $currentSemester]) }}"
                               class="filter-btn print-btn"
                               target="_blank">
                                <i class="fas fa-print"></i>
                                Print Advisory List
                            </a>

                            <a href="{{ route('teacher.print-advisory-grades', ['semester' => $currentSemester]) }}"
                               class="filter-btn print-btn"
                               target="_blank">
                                <i class="fas fa-print"></i>
                                Print Advisory with Subjects & Grades
                            </a>

                            <a href="{{ route('teacher.t-advisory', ['semester' => 'all']) }}"
                               class="filter-btn {{ $currentSemester === 'all' ? 'active' : '' }}">
                                <i class="fas fa-users"></i>
                                All Students
                            </a>

                            <a href="{{ route('teacher.t-advisory', ['semester' => 'first']) }}"
                               class="filter-btn {{ $currentSemester === 'first' ? 'active' : '' }}">
                                <i class="fas fa-calendar-alt"></i>
                                First Semester
                            </a>

                            <a href="{{ route('teacher.t-advisory', ['semester' => 'second']) }}"
                               class="filter-btn {{ $currentSemester === 'second' ? 'active' : '' }}">
                                <i class="fas fa-calendar-alt"></i>
                                Second Semester
                            </a>
                        </div>
                    </div>

                    <!-- Advisory Sections -->
                    @if($advisedSections->count() > 0)
                        <div class="sections-header">
                            <h3>
                                <i class="fas fa-th-large"></i>
                                Advisory Sections
                            </h3>
                            <span class="sections-count">{{ $advisedSections->count() }} {{ $advisedSections->count() == 1 ? 'Section' : 'Sections' }}</span>
                        </div>

                        <div class="sections-grid">
                            @foreach($advisedSections as $section)
                                @php
                                    $totalStudentsInSection = $section->all_students->count();
                                    $currentSemesterStudentsCount = $section->students->count();
                                @endphp
                                <div class="section-card">
                                    <div class="section-card-header">
                                        <div class="section-title-row">
                                            <h4 class="section-title">{{ $section->name }}</h4>
                                            <div class="section-code">{{ $section->code }}</div>
                                        </div>
                                        <div class="section-subtitle">
                                            <i class="fas fa-graduation-cap"></i>
                                            {{ $section->gradeLevel->name ?? 'N/A' }}
                                        </div>
                                    </div>

                                    <div class="section-card-body">
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <span class="info-item-label">Room Number</span>
                                                <span class="info-item-value">{{ $section->room_number ?? 'N/A' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-item-label">Capacity</span>
                                                <span class="info-item-value">{{ $section->capacity ?? 'N/A' }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-item-label">Total Students</span>
                                                <span class="info-item-value">{{ $totalStudentsInSection }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-item-label">Current View</span>
                                                <span class="info-item-value">
                                                    {{ $currentSemesterStudentsCount }}
                                                    @if($currentSemester !== 'all')
                                                        ({{ $currentSemester === 'first' ? '1st' : '2nd' }} Sem)
                                                    @else
                                                        (All)
                                                    @endif
                                                </span>
                                            </div>
                                        </div>

                                        @if($section->description)
                                        <div class="section-description">
                                            <i class="fas fa-info-circle"></i> {{ $section->description }}
                                        </div>
                                        @endif

                                        <button type="button"
                                                class="btn-view-students"
                                                onclick="scrollToSection('section-{{ $section->id }}')">
                                            <i class="fas fa-users"></i>
                                            @if($currentSemesterStudentsCount > 0)
                                                View Students ({{ $currentSemesterStudentsCount }})
                                            @else
                                                No Students in Current Filter
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Students List for Each Section -->
                        @foreach($advisedSections as $section)
                            @php
                                $currentSemesterStudentsCount = $section->students->count();
                            @endphp

                            @if($currentSemesterStudentsCount > 0)
                                <div class="students-section" id="section-{{ $section->id }}">
                                    <div class="students-section-header">
                                        <h4 class="students-title">
                                            <i class="fas fa-users"></i>
                                            <span class="students-title-section">{{ $section->name }} ({{ $section->code }})</span>
                                            <span class="students-title-grade">{{ $section->gradeLevel->name ?? '' }}</span>
                                            <span class="students-title-count">
                                                {{ $currentSemesterStudentsCount }} {{ $currentSemesterStudentsCount == 1 ? 'student' : 'students' }}
                                                @if($currentSemester !== 'all')
                                                    ({{ $currentSemester === 'first' ? '1st' : '2nd' }} Semester)
                                                @endif
                                            </span>
                                        </h4>
                                    </div>

                                    <div class="table-wrapper">
                                        <table class="students-table">
                                            <thead>
                                                <tr>
                                                    <th>Student</th>
                                                    <th>LRN</th>
                                                    <th>Semester</th>

                                                    <th>Contact</th>
                                                    <th>Address</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($section->students as $student)
                                                    <tr>
                                                        <td data-label="Student">
                                                            <div class="student-info">
                                                                <div class="student-avatar">
                                                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                                                </div>
                                                                <span class="student-name">{{ $student->name }}</span>
                                                            </div>
                                                        </td>
                                                        <td data-label="LRN">
                                                            <span class="lrn-badge">{{ $student->lrn_number }}</span>
                                                        </td>
                                                        <td data-label="Semester">
                                                            @php
                                                                $sem = $student->semester ?? 'all';
                                                            @endphp

                                                            <span class="semester-badge {{ $sem === 'first' ? 'semester-first' : ($sem === 'second' ? 'semester-second' : 'semester-all') }}">
                                                                {{ $sem === 'first' ? '1st Semester' : ($sem === 'second' ? '2nd Semester' : 'All Semesters') }}
                                                            </span>
                                                        </td>

                                                        <td data-label="Contact">
                                                            @if($student->phone_number)
                                                                <div class="contact-info">
                                                                    <i class="fas fa-phone"></i>
                                                                    {{ $student->phone_number }}
                                                                </div>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td data-label="Address">
                                                            <span title="{{ $student->address }}">
                                                                {{ Str::limit($student->address, 30) }}
                                                            </span>
                                                        </td>
                                                        <td data-label="Action">
                                                            <div class="action-buttons">
                                                                <a href="{{ route('teacher.t-report-card', $student->id) }}"
                                                                    class="btn-view-grades">
                                                                        <i class="fas fa-chart-line"></i>
                                                                        View Grades
                                                                </a>
                                                                <a href="{{ route('teacher.print_card', $student->id) }}"
                                                                    class="btn-view-grades"
                                                                    target="_blank">
                                                                        <i class="fas fa-print"></i>
                                                                        Print Card
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @else
                                <div class="empty-state" id="section-{{ $section->id }}">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <h3>No Students in {{ $section->name }}</h3>
                                    <p>
                                        There are no students currently enrolled in this section
                                        @if($currentSemester !== 'all')
                                            for the <strong>{{ $currentSemester === 'first' ? '1st' : '2nd' }} Semester</strong>.
                                        @else
                                            across all semesters.
                                        @endif
                                    </p>
                                    @if($section->all_students->count() > 0 && $currentSemester !== 'all')
                                        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #A00028;">
                                            <i class="fas fa-info-circle"></i>
                                            This section has {{ $section->all_students->count() }} total students across all semesters.
                                            Try switching to "All Students" view to see them.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h3>No Advisory Class Assigned</h3>
                            <p>You are not currently assigned as an adviser to any section. Please contact the administrator if this is incorrect.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                // Highlight effect
                element.style.boxShadow = '0 0 0 4px rgba(160, 0, 40, 0.2)';
                setTimeout(() => {
                    element.style.boxShadow = '';
                }, 2000);
            }
        }

        // Add data labels for mobile table transformation
        document.addEventListener('DOMContentLoaded', function() {
            function addDataLabels() {
                const tableHeaders = document.querySelectorAll('.students-table thead th');
                const tableCells = document.querySelectorAll('.students-table tbody td');

                if (!tableHeaders.length || !tableCells.length) return;

                // Add data-label attributes to table cells for mobile display
                tableCells.forEach((cell, index) => {
                    const headerIndex = index % tableHeaders.length;
                    const headerText = tableHeaders[headerIndex].textContent;
                    cell.setAttribute('data-label', headerText);
                });
            }

            // Initialize data labels
            addDataLabels();

            // Re-apply on window resize
            window.addEventListener('resize', addDataLabels);
        });
    </script>
</x-app-layout>
