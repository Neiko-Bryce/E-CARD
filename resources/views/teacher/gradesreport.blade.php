<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Grades Report - {{ $teacher->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0.5cm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.3;
            color: #333;
            background: white;
            font-size: 10px;
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 8mm;
            background: white;
        }

        /* Header Styles */
        .school-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 2px solid #A00028;
        }

        .logo-container img {
            height: 70px;
            width: auto;
        }

        .school-info {
            flex: 1;
            text-align: center;
            padding: 0 15px;
        }

        .school-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
            color: #A00028;
        }

        .school-details {
            font-size: 9px;
            line-height: 1.3;
        }

        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            margin: 8px 0 12px;
            padding: 8px;
            background: #A00028;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Teacher Information Section */
        .teacher-info-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .section-title {
            background: #A00028;
            color: white;
            padding: 6px;
            font-weight: bold;
            font-size: 10px;
            text-align: center;
        }

        .section-content {
            padding: 10px;
            background: #f8f9fa;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .info-row {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 9px;
            min-width: 100px;
        }

        .info-value {
            font-size: 9px;
            flex: 1;
            border-bottom: 1px dotted #ccc;
            padding: 2px 0;
        }

        /* Section Card */
        .section-card {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .section-header-box {
            background: #A00028;
            color: white;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-info-line {
            font-size: 8px;
            padding: 5px 10px;
            background: #f5f5f5;
            border-bottom: 1px solid #ddd;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }

        /* Students Table */
        .students-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        .students-table th {
            background: #e8e8e8;
            border: 1px solid #999;
            padding: 5px 3px;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7px;
            vertical-align: middle;
        }

        .students-table td {
            border: 1px solid #999;
            padding: 4px 3px;
            vertical-align: middle;
            font-size: 8px;
        }

        .students-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        /* Column specific styles */
        .col-no {
            text-align: center;
            width: 30px;
            font-weight: bold;
        }

        .col-lrn {
            text-align: center;
            width: 90px;
            font-family: 'Courier New', monospace;
        }

        .col-name {
            width: 150px;
            font-weight: bold;
        }

        .col-subject {
            width: 50px;
            text-align: center;
            font-size: 7px;
        }

        .col-grade {
            width: 40px;
            text-align: center;
        }

        .col-remarks {
            width: 80px;
            text-align: center;
            font-size: 7px;
        }

        .col-period {
            width: 60px;
            text-align: center;
            font-size: 7px;
        }

        .grade-cell {
            text-align: center;
            font-size: 7px;
            min-height: 18px;
        }

        .grade-passing {
            background: #d1fae5;
            color: #065f46;
            font-weight: bold;
        }

        .grade-failing {
            background: #fee2e2;
            color: #991b1b;
            font-weight: bold;
        }

        .grade-pending {
            background: #fef3c7;
            color: #92400e;
            font-style: italic;
        }

        /* Summary Section */
        .summary-section {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px;
            margin-bottom: 12px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            text-align: center;
        }

        .summary-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 3px;
            padding: 6px;
        }

        .summary-number {
            font-size: 18px;
            font-weight: bold;
            color: #A00028;
            margin-bottom: 3px;
        }

        .summary-label {
            font-size: 8px;
            font-weight: bold;
            color: #555;
            text-transform: uppercase;
        }

        /* Signature Section */
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #A00028;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 4px;
            font-size: 9px;
            font-weight: bold;
        }

        .signature-position {
            font-size: 7px;
            font-style: italic;
            color: #666;
            margin-top: 2px;
        }

        /* Footer */
        .form-footer {
            margin-top: 12px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .timestamp {
            font-size: 7px;
            color: #666;
        }

        /* No Print Button */
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }

        .btn-print {
            background: #A00028;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-print:hover {
            background: #8B0022;
        }

        .btn-close {
            background: #555;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-close:hover {
            background: #333;
        }

        .empty-notice {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
            font-size: 9px;
        }

        /* Semester Badges */
        .semester-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 7px;
            font-weight: bold;
            margin-left: 5px;
        }

        .semester-first {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .semester-second {
            background: #FCE7F3;
            color: #9D174D;
        }

        /* Print Styles */
        @media print {
            /* Hide all non-report elements */
            .no-print {
                display: none !important;
            }

            /* Reset body */
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                height: auto !important;
                overflow: visible !important;
            }

            /* Container settings */
            .container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 5mm !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            /* Ensure colors print */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            /* Section breaks */
            .section-card {
                page-break-inside: avoid;
            }

            .students-table {
                page-break-inside: auto;
            }

            .students-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .students-table thead {
                display: table-header-group;
            }

            /* Keep backgrounds */
            .school-header,
            .form-title,
            .section-title,
            .section-header-box,
            .summary-section,
            .section-content {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        /* Screen Styles */
        @media screen and (max-width: 210mm) {
            body {
                padding: 15px;
                background: #f5f5f5;
            }

            .container {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Print Buttons -->
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i>
            Print Report
        </button>
        <button class="btn-print" style="background: #555;" onclick="window.close()">
            <i class="fas fa-times"></i>
            Close
        </button>
    </div>

    <div class="container">
        <!-- Header -->
        <div class="school-header">
            <div class="logo-container">
                <img src="{{ asset('template/dist/img/deped.png') }}" alt="DepEd Logo">
            </div>
            <div class="school-info">
                <div class="school-details">
                    Republic of the Philippines<br>
                    Department of Education<br>
                    REGION VI - WESTERN VISAYAS
                </div>
                <div class="school-name">Bilbao Uybico National High School</div>
                <div class="school-details">
                    Brgy Po-ok, Hinoba-an, Negros Occidental, 6114
                </div>
            </div>
            <div class="logo-container">
                <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="School Logo">
            </div>
        </div>

        <!-- Form Title -->
        <div class="form-title">Subject Grades Report - {{ $subject->subject_name }}</div>

        <!-- Teacher Information -->
        <div class="teacher-info-section">
            <div class="section-title">TEACHER & SUBJECT INFORMATION</div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Teacher Name:</span>
                        <span class="info-value">{{ $teacher->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Subject:</span>
                        <span class="info-value">{{ $subject->subject_code }} - {{ $subject->subject_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teacher ID:</span>
                        <span class="info-value">{{ $teacher->teacher_id ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Semester:</span>
                        <span class="info-value">{{ $subject->semester === 'first' ? '1st Semester' : '2nd Semester' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value">{{ $teacher->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Grade Level:</span>
                        <span class="info-value">{{ $subject->gradeLevel->name ?? 'All Grades' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Report Generated:</span>
                        <span class="info-value">{{ now()->format('F d, Y h:i A') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Grading Period:</span>
                        <span class="info-value">{{ $period }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        @php
            $totalStudents = $students->count();
            $gradesWithValues = $students->filter(function($student) {
                return $student->grades->first() && $student->grades->first()->grade !== null;
            });
            $totalGrades = $gradesWithValues->count();
            $passedStudents = $gradesWithValues->filter(function($student) {
                return $student->grades->first()->grade >= 75;
            })->count();

            $completionRate = $totalStudents > 0 ? round(($totalGrades / $totalStudents) * 100, 1) : 0;
            $passingRate = $totalGrades > 0 ? round(($passedStudents / $totalGrades) * 100, 1) : 0;
            $classAverage = $totalGrades > 0
                ? number_format($gradesWithValues->avg(function($student) {
                    return $student->grades->first()->grade;
                }), 2)
                : 0;
        @endphp

        <!-- Subject Grades -->
        <div class="section-card">
            <!-- Subject Header -->
            <div class="section-header-box">
                <span>
                    {{ $subject->subject_code }} - {{ $subject->subject_name }}
                    <span class="semester-badge {{ $subject->semester === 'first' ? 'semester-first' : 'semester-second' }}">
                        {{ $subject->semester === 'first' ? '1st Sem' : '2nd Sem' }}
                    </span>
                </span>
                <span>{{ $totalStudents }} Students • {{ $period }}</span>
            </div>

            <div class="section-info-line">
                <span><strong>GRADE LEVEL:</strong> {{ $subject->gradeLevel->name ?? 'All Grades' }}</span>
                <span><strong>SUBJECT TYPE:</strong> {{ $subject->subject_type ?? 'Core Subject' }}</span>
                <span><strong>COMPLETION RATE:</strong> {{ $completionRate }}%</span>
            </div>

            @if($students->count() > 0)
                <table class="students-table">
                    <thead>
                        <tr>
                            <th class="col-no">No.</th>
                            <th class="col-lrn">LRN</th>
                            <th class="col-name">STUDENT NAME</th>
                            <th class="col-grade">GRADE</th>
                            <th class="col-remarks">REMARKS</th>
                            <th class="col-period">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            @php
                                $gradeRecord = $student->grades->first(); // Get the first grade record for this student
                                $grade = $gradeRecord ? $gradeRecord->grade : null;
                                $remarks = $gradeRecord ? $gradeRecord->remarks : '';

                                if ($grade !== null) {
                                    $status = $grade >= 75 ? 'Passed' : 'Failed';
                                    $statusClass = $grade >= 75 ? 'grade-passing' : 'grade-failing';
                                } else {
                                    $status = 'Not Graded';
                                    $statusClass = 'grade-pending';
                                }
                            @endphp
                            <tr>
                                <td class="col-no">{{ $loop->iteration }}</td>
                                <td class="col-lrn">{{ $student->lrn_number ?? 'N/A' }}</td>
                                <td class="col-name">{{ $student->name }}</td>
                                <td class="grade-cell {{ $statusClass }}">
                                    {{ $grade !== null ? number_format($grade, 2) : '—' }}
                                </td>
                                <td class="col-remarks">{{ $remarks ?: '—' }}</td>
                                <td class="grade-cell {{ $statusClass }}">
                                    {{ $status }}
                                </td>
                            </tr>
                        @endforeach

                        <!-- Summary Row -->
                        @php
                            $gradesWithValues = $students->filter(function($student) {
                                return $student->grades->first() && $student->grades->first()->grade !== null;
                            });

                            $classAverage = $gradesWithValues->count() > 0
                                ? number_format($gradesWithValues->avg(function($student) {
                                    return $student->grades->first()->grade;
                                }), 2)
                                : '—';

                            $passedStudents = $gradesWithValues->filter(function($student) {
                                return $student->grades->first()->grade >= 75;
                            })->count();

                            $passingRate = $gradesWithValues->count() > 0
                                ? round(($passedStudents / $gradesWithValues->count()) * 100, 1)
                                : 0;
                        @endphp

                        <tr style="background: #e8f4fd; font-weight: bold;">
                            <td colspan="3" style="text-align: right; border-right: none;">CLASS SUMMARY:</td>
                            <td class="grade-cell" style="background: #d1ecf1;">
                                {{ $classAverage }}
                            </td>
                            <td class="col-remarks" style="background: #d1ecf1;">
                                {{ $gradesWithValues->count() }}/{{ $students->count() }} Graded
                            </td>
                            <td class="grade-cell" style="background: #d1ecf1;">
                                {{ $passingRate }}% Passed
                            </td>
                        </tr>
                    </tbody>
                </table>
            @else
                <div class="empty-notice">
                    No students currently enrolled in this subject.
                </div>
            @endif
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">{{ $teacher->name }}</div>
                <div class="signature-position">Teacher - Signature Over Printed Name</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-position">School Principal - Signature Over Printed Name</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="form-footer">
            <div class="timestamp">
                Generated on: {{ now()->format('F d, Y \a\t h:i A') }}
            </div>
            <div class="timestamp">
                Page 1 of 1
            </div>
        </div>
    </div>

    <script>
        // Auto-print option
        @if(request()->has('autoprint'))
        window.onload = function() {
            window.print();
        }
        @endif

        // Close window after print
        window.onafterprint = function() {
            // Optional: close window after printing
            // window.close();
        };
    </script>
</body>
</html>
