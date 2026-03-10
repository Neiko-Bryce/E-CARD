<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Adviser Report — {{ $teacher->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .col-avg {
            width: 50px;
            text-align: center;
            background: #f0f0f0;
        }

        .subject-grade-cell {
            text-align: center;
            font-size: 7px;
            min-height: 18px;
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
            grid-template-columns: repeat(3, 1fr);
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
        <button class="btn-close" onclick="window.close()">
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
        <div class="form-title">Class Adviser's Student Roster Report</div>

        <!-- Teacher Information -->
        <div class="teacher-info-section">
            <div class="section-title">ADVISER INFORMATION</div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Teacher Name:</span>
                        <span class="info-value">{{ $teacher->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teacher ID:</span>
                        <span class="info-value">{{ $teacher->teacher_id }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value">{{ $teacher->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Report Generated:</span>
                        <span class="info-value">{{ now('Asia/Manila')->format('F d, Y h:i A') }}</span>
                    </div>
                    @php
                        $year = now()->year;
                        $month = now()->month;
                        $schoolYear = $month >= 6 ? $year . '-' . ($year + 1) : ($year - 1) . '-' . $year;
                    @endphp
                    <div class="info-row">
                        <span class="info-label">School Year:</span>
                        <span class="info-value">{{ $schoolYear }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Semester:</span>
                        <span class="info-value">
                            @php
                                // Get all semesters from students to show in the report
                                $allSemesters = $students->pluck('semester')->unique()->filter()->values();
                                if ($allSemesters->count() === 1) {
                                    echo $allSemesters->first() === 'first' ? 'First Semester' : 'Second Semester';
                                } elseif ($allSemesters->count() > 1) {
                                    echo 'All Semesters';
                                } else {
                                    echo 'N/A';
                                }
                            @endphp
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        @php
            $totalStudents = $students->count();
            $totalSections = $advisedSections->count();
        @endphp

        <!-- Sections and Students -->
        @if($advisedSections->count() > 0)
            @foreach($advisedSections as $section)
                @php
                    $sectionStudents = $students->where('section_id', $section->id);
                    $allSubjects = collect();

                    // Get all unique subjects from students in this section
                    foreach ($sectionStudents as $student) {
                        $allSubjects = $allSubjects->merge($student->subjects);
                    }
                    $allSubjects = $allSubjects->unique('id')->take(8);
                @endphp

                <div class="section-card">
                    <!-- Section Header -->
                    <div class="section-header-box">
                        <span>{{ $section->name }} ({{ $section->code }})</span>
                        <span>{{ $sectionStudents->count() }} Students</span>
                    </div>

                    @if($sectionStudents->count() > 0)
                        @php
                            $sampleStudent = $sectionStudents->first();
                        @endphp
                        <div class="section-info-line">
                            <span><strong>GRADE LEVEL:</strong> {{ optional($sampleStudent->gradeLevel)->name ?? 'N/A' }}</span>
                            <span><strong>TRACK:</strong> {{ optional($sampleStudent->track)->name ?? 'N/A' }} - {{ optional($sampleStudent->track)->code ?? 'N/A' }}</span>
                            <span><strong>STRAND:</strong> {{ optional($sampleStudent->strand)->name ?? 'N/A' }} - {{ optional($sampleStudent->strand)->code ?? 'N/A' }}</span>
                        </div>

                        <table class="students-table">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="col-no">No.</th>
                                    <th rowspan="2" class="col-lrn">LRN</th>
                                    <th rowspan="2" class="col-name">STUDENT NAME</th>
                                    <th colspan="{{ $allSubjects->count() }}" style="border-bottom: 1px solid #999;">
                                        SUBJECT ENROLLED / GRADE
                                    </th>
                                    <th rowspan="2" class="col-avg">GENERAL<br>AVERAGE</th>
                                </tr>
                                <tr>
                                    @foreach($allSubjects as $subject)
                                        <th class="col-subject" title="{{ $subject->subject_name }}">
                                            {{ $subject->subject_code ?? substr($subject->subject_name, 0, 8) }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sectionStudents as $student)
                                    @php
                                        // Calculate grades for each subject and general average
                                        $subjectGrades = [];
                                        $allFinalGrades = [];

                                        foreach ($allSubjects as $subject) {
                                            $enrolled = $student->subjects->contains('id', $subject->id);
                                            $grade = '—';
                                            $finalGrade = null;

                                            if ($enrolled) {
                                                $subjectGradesCollection = $student->grades->where('subject_id', $subject->id);

                                                if ($subjectGradesCollection->isNotEmpty()) {
                                                    // Try to get final grade first
                                                    $finalGradeRecord = $subjectGradesCollection->where('period', 'Final Grade')->first();
                                                    if ($finalGradeRecord && $finalGradeRecord->grade !== null) {
                                                        $finalGrade = $finalGradeRecord->grade;
                                                        $grade = number_format($finalGrade, 0);
                                                    } else {
                                                        // Calculate average from quarters
                                                        $quarterGrades = [
                                                            $subjectGradesCollection->where('period', 'First Quarter')->first()->grade ?? null,
                                                            $subjectGradesCollection->where('period', 'Second Quarter')->first()->grade ?? null,
                                                            $subjectGradesCollection->where('period', 'Third Quarter')->first()->grade ?? null,
                                                            $subjectGradesCollection->where('period', 'Fourth Quarter')->first()->grade ?? null,
                                                        ];

                                                        $validGrades = array_filter($quarterGrades);
                                                        if (!empty($validGrades)) {
                                                            $finalGrade = array_sum($validGrades) / count($validGrades);
                                                            $grade = number_format($finalGrade, 0);
                                                        }
                                                    }

                                                    if ($finalGrade !== null) {
                                                        $allFinalGrades[] = $finalGrade;
                                                    }
                                                }
                                            }

                                            $subjectGrades[$subject->id] = $grade;
                                        }

                                        // Calculate general average
                                        $generalAverage = '—';
                                        if (!empty($allFinalGrades)) {
                                            $generalAverage = number_format(array_sum($allFinalGrades) / count($allFinalGrades), 0);
                                        }
                                    @endphp
                                    <tr>
                                        <td class="col-no">{{ $loop->iteration }}</td>
                                        <td class="col-lrn">{{ $student->lrn_number ?? 'N/A' }}</td>
                                        <td class="col-name">{{ $student->name }}</td>

                                        @foreach($allSubjects as $subject)
                                            <td class="subject-grade-cell">
                                                {{ $subjectGrades[$subject->id] }}
                                            </td>
                                        @endforeach

                                        <td class="col-avg">
                                            {{ $generalAverage }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-notice">
                            No students currently enrolled in this section.
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="empty-notice" style="margin: 20px 0; border: 1px dashed #ccc; border-radius: 4px;">
                This faculty member is not currently assigned as an adviser to any grade level & sections.
            </div>
        @endif

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">{{ $teacher->name }}</div>
                <div class="signature-position">Class Adviser - Signature Over Printed Name</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-position">School Principal - Signature Over Printed Name</div>
            </div>
        </div>

    </div>

</body>
</html>
