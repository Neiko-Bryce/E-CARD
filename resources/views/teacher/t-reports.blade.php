<x-app-layout>
    <x-slot name="header">
        Teacher Reports & Analytics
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
            --gray-300: #CBD5E1;
            --gray-400: #94A3B8;
            --gray-500: #64748B;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1E293B;
            --gray-900: #0F172A;
        }

        .reports-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        /* Header Section */
        .reports-header {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            border-bottom: 1px solid var(--gray-200);
        }

        .reports-title {
            font-size: clamp(1.5rem, 3vw, 1.875rem);
            font-weight: 700;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
        }

        .reports-title i {
            color: var(--primary-red);
            font-size: 1.75rem;
        }

        .reports-content {
            padding: clamp(1.5rem, 3vw, 2rem) clamp(1.25rem, 4vw, 2.5rem);
        }

        /* Quick Stats */
        .quick-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
            margin-bottom: clamp(2rem, 4vw, 3rem);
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

        .stat-subtext {
            font-size: clamp(0.7rem, 1.5vw, 0.8rem);
            color: var(--gray-400);
            margin-top: 0.25rem;
        }

        /* Report Sections */
        .report-section {
            margin-bottom: clamp(2rem, 4vw, 3rem);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: clamp(1rem, 2vw, 1.5rem);
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--primary-red);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-title {
            font-size: clamp(1.25rem, 2.5vw, 1.5rem);
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--primary-red);
        }

        /* Report Cards Grid */
        .report-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 350px), 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
        }

        .report-card {
            background: white;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: clamp(1.25rem, 2vw, 1.75rem);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .report-card::before {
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

        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(160, 0, 40, 0.15);
            border-color: var(--primary-red);
        }

        .report-card:hover::before {
            transform: scaleX(1);
        }

        .report-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .report-card-title {
            font-size: clamp(1.125rem, 2vw, 1.25rem);
            font-weight: 700;
            color: var(--gray-800);
            margin: 0;
            line-height: 1.3;
        }

        .report-card-icon {
            width: clamp(42px, 4vw, 48px);
            height: clamp(42px, 4vw, 48px);
            background: linear-gradient(135deg, var(--light-red) 0%, var(--lighter-red) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-red);
            font-size: clamp(1.25rem, 2vw, 1.5rem);
            flex-shrink: 0;
        }

        .report-card-description {
            color: var(--gray-600);
            font-size: clamp(0.85rem, 1.5vw, 0.95rem);
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .report-card-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--gray-200);
        }

        .report-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .report-stat-value {
            font-size: clamp(1.25rem, 2vw, 1.5rem);
            font-weight: 700;
            color: var(--primary-red);
            line-height: 1;
        }

        .report-stat-label {
            font-size: clamp(0.7rem, 1.5vw, 0.8rem);
            color: var(--gray-500);
            margin-top: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-generate {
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
            margin-top: 1rem;
        }

        .btn-generate:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }

        /* Filter Section */
        .filter-section {
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: clamp(1.5rem, 2vw, 2rem);
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr));
            gap: clamp(1rem, 2vw, 1.5rem);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: clamp(0.75rem, 1.5vw, 0.875rem);
            font-weight: 600;
            color: var(--gray-700);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-select, .form-input {
            padding: clamp(0.75rem, 2vw, 0.875rem) clamp(0.875rem, 2vw, 1rem);
            border: 2px solid var(--gray-300);
            border-radius: 8px;
            font-size: clamp(0.9rem, 2vw, 0.95rem);
            color: var(--gray-700);
            background: white;
            transition: all 0.2s ease;
            width: 100%;
        }

        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 3px rgba(160, 0, 40, 0.1);
        }

        .btn-apply {
            padding: clamp(0.75rem, 2vw, 0.875rem) clamp(1.5rem, 3vw, 1.75rem);
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: clamp(0.9rem, 2vw, 0.95rem);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 2px 8px rgba(160, 0, 40, 0.2);
            align-self: flex-end;
        }

        .btn-apply:hover {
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .quick-stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .report-cards-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .btn-apply {
                width: 100%;
            }

            .report-card-stats {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .report-stat {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        @media (max-width: 480px) {
            .quick-stats-grid {
                grid-template-columns: 1fr;
            }

            .reports-title {
                font-size: 1.25rem;
            }

            .reports-title i {
                font-size: 1.35rem;
            }

            .section-title {
                font-size: 1.15rem;
            }
        }

        /* Loading States */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: inherit;
        }

        .loading::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            border: 2px solid var(--gray-300);
            border-top: 2px solid var(--primary-red);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 1;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .close-modal {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s;
        }

        .close-modal:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            background: var(--gray-50);
            border-radius: 0 0 12px 12px;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .btn-cancel {
            padding: 0.75rem 1.5rem;
            background: var(--gray-300);
            color: var(--gray-700);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: var(--gray-400);
        }

        .btn-generate-modal {
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-generate-modal:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="reports-container">
                <!-- Header -->
                <div class="reports-header">
                    <h2 class="reports-title">
                        <i class="fas fa-chart-bar"></i>
                        Teacher Reports & Analytics
                    </h2>
                </div>

                <div class="reports-content">
                    <!-- Quick Stats -->
                    <div class="quick-stats-grid">
                        <!-- Your existing stat cards -->
                    </div>

                    <!-- Grade Reports Section -->
                    <div class="report-section">
                        <div class="section-header">
                            <h3 class="section-title">
                                <i class="fas fa-chart-line"></i>
                                Subject Report
                            </h3>
                        </div>

                        <div class="report-cards-grid">
                            <!-- Subject Performance Report -->
                            <div class="report-card">
                                <div class="report-card-header">
                                    <h4 class="report-card-title">Subject Performance Overview</h4>
                                    <div class="report-card-icon">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                </div>
                                <p class="report-card-description">
                                    Comprehensive analysis of student performance across all your subjects.
                                </p>
                                <div class="report-card-stats">
                                    <div class="report-stat">
                                        <span class="report-stat-value">{{ $subjects->count() ?? 0 }}</span>
                                        <span class="report-stat-label">Subjects</span>
                                    </div>
                                    <div class="report-stat">
                                        <span class="report-stat-value">{{ $totalStudents ?? 0 }}</span>
                                        <span class="report-stat-label">Students</span>
                                    </div>
                                </div>
                                <button class="btn-generate" onclick="openModal('subject-performance')">
                                    <i class="fas fa-download"></i> Generate Report
                                </button>
                            </div>




                        </div>
                    </div>

                    <!-- Advisory Class Reports -->
                    <div class="report-section">
                        <div class="section-header">
                            <h3 class="section-title">
                                <i class="fas fa-chalkboard-teacher"></i>
                                Advisory Class Reports
                            </h3>
                        </div>

                        <div class="report-cards-grid">
                            <!-- Class Summary Report -->
                            <div class="report-card">
                                <div class="report-card-header">
                                    <h4 class="report-card-title">Advisory Class Summary</h4>
                                    <div class="report-card-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <p class="report-card-description">
                                    Complete overview of your advisory class performance and statistics.
                                </p>
                                <div class="report-card-stats">
                                    <div class="report-stat">
                                        <span class="report-stat-value">{{ $totalAdvisoryStudents ?? 0 }}</span>
                                        <span class="report-stat-label">Students</span>
                                    </div>
                                    <div class="report-stat">
                                        <span class="report-stat-value">{{ $totalAdvisorySections ?? 0 }}</span>
                                        <span class="report-stat-label">Sections</span>
                                    </div>
                                </div>
                                <button class="btn-generate" onclick="generateReport('advisory-summary')">
                                    <i class="fas fa-download"></i> Generate Report
                                </button>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals for Report Configuration -->
    <div id="subject-performance-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Subject Performance Report</h3>
                <button class="close-modal" onclick="closeModal('subject-performance')">&times;</button>
            </div>
            <form method="POST" action="{{ route('teacher.t-reports') }}">
                @csrf
                <input type="hidden" name="generate_report" value="1">
                <input type="hidden" name="report_type" value="subject-performance">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-book"></i> Select Subject
                        </label>
                        <select name="subject_id" class="form-select">
                            <option value="">All Subjects</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">
                                    {{ $subject->subject_code }} - {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-file"></i> Report Format
                        </label>
                        <select name="format" class="form-select">
                            <option value="pdf">PDF Document</option>

                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('subject-performance')">Cancel</button>
                    <button type="submit" class="btn-generate-modal">
                        <i class="fas fa-download"></i> Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function openModal(reportType) {
            document.getElementById(reportType + '-modal').style.display = 'block';
        }

        function closeModal(reportType) {
            document.getElementById(reportType + '-modal').style.display = 'none';
        }

        function generateReport(reportType) {
            // Create a form and submit it for simple reports
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('teacher.t-reports') }}";

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = "{{ csrf_token() }}";
            form.appendChild(csrfToken);

            const generateReport = document.createElement('input');
            generateReport.type = 'hidden';
            generateReport.name = 'generate_report';
            generateReport.value = '1';
            form.appendChild(generateReport);

            const reportTypeInput = document.createElement('input');
            reportTypeInput.type = 'hidden';
            reportTypeInput.name = 'report_type';
            reportTypeInput.value = reportType;
            form.appendChild(reportTypeInput);

            document.body.appendChild(form);
            form.submit();
        }

        function generateBatchReportCards() {
            if (confirm('Are you sure you want to generate report cards for all {{ $totalAdvisoryStudents }} advisory students? This may take a few moments.')) {
                generateReport('batch-report-cards');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.getElementsByClassName('modal');
                for (let modal of modals) {
                    modal.style.display = 'none';
                }
            }
        });
    </script>
</x-app-layout>
