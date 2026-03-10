<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advisory Class Summary Report - {{ $teacher->name }}</title>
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
            min-width: 120px;
        }

        .info-value {
            font-size: 9px;
            flex: 1;
            border-bottom: 1px dotted #ccc;
            padding: 2px 0;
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
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* Students Table */
        .students-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        .students-table th {
            background: #e8e8e8;
            border: 1px solid #999;
            padding: 6px 5px;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            vertical-align: middle;
        }

        .students-table td {
            border: 1px solid #999;
            padding: 5px;
            vertical-align: middle;
            font-size: 9px;
        }

        .students-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .students-table tbody tr:hover {
            background: #f0f0f0;
        }

        .col-no {
            text-align: center;
            width: 40px;
            font-weight: bold;
        }

        .col-lrn {
            text-align: center;
            width: 100px;
            font-family: 'Courier New', monospace;
        }

        .col-name {
            font-weight: bold;
        }

        .col-status {
            text-align: center;
            width: 80px;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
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
            .no-print {
                display: none !important;
            }

            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            .container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 5mm !important;
                box-shadow: none !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .section-card {
                page-break-inside: avoid;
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


    <div class="container">
        <!-- Header -->
        <div class="school-header">
            <div class="logo-container">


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

            </div>
        </div>

        <!-- Form Title -->
        <div class="form-title">Advisory Class Summary Report</div>

        <!-- Teacher Information -->
        <div class="teacher-info-section">
            <div class="section-title">TEACHER/ADVISER INFORMATION</div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Teacher Name:</span>
                        <span class="info-value">{{ $teacher->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teacher ID:</span>
                        <span class="info-value">{{ $teacher->teacher_id ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value">{{ $teacher->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Report Generated:</span>
                        <span class="info-value">{{ now()->format('F d, Y h:i A') }}</span>
                    </div>
                    @php
                        $year = now()->year;
                        $month = now()->month;
                        $schoolYear = $month >= 6 ? $year . '-' . ($year + 1) : ($year - 1) . '-' . $year;
                    @endphp
                    <div class="info-row">
                        <span class="info-label">Academic Year:</span>
                        <span class="info-value">{{ $schoolYear }}</span>
                    </div>

                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        @php
            $totalStudents = 0;
            $maleStudents = 0;
            $femaleStudents = 0;
            foreach ($advisedSections as $section) {
                $totalStudents += $section->students->count();
                $maleStudents += $section->students->where('sex', 'male')->count();
                $femaleStudents += $section->students->where('sex', 'female')->count();
            }
        @endphp

        @php
            $malePct = $totalStudents ? round($maleStudents * 100 / $totalStudents, 1) : 0;
            $femalePct = $totalStudents ? round($femaleStudents * 100 / $totalStudents, 1) : 0;
        @endphp

        <div class="section-card" style="page-break-inside:avoid;">
            <div class="section-header-box" style="background:#A00028;color:#fff;">
                <span style="font-size:11px;letter-spacing:1px;">ADVISORY SUMMARY</span>
                <span style="font-size:9px;opacity:0.9;">Academic Year: {{ $schoolYear }}</span>
            </div>

            <div style="padding:10px;background:#ffffff;">
                <table style="width:100%;border-collapse:collapse;font-size:10px;color:#222;">
                    <tbody>
                        <tr>
                            <td style="width:65%;padding:8px 10px;border-bottom:1px solid #efefef;font-weight:700;">Total Advisory Sections</td>
                            <td style="width:35%;padding:8px 10px;border-bottom:1px solid #efefef;text-align:right;">{{ $advisedSections->count() }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 10px;border-bottom:1px solid #efefef;font-weight:700;">Total Enrolled Students</td>
                            <td style="padding:8px 10px;border-bottom:1px solid #efefef;text-align:right;">{{ $totalStudents }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 10px;border-bottom:1px solid #efefef;font-weight:700;">Male Students</td>
                            <td style="padding:8px 10px;border-bottom:1px solid #efefef;text-align:right;">{{ $maleStudents }} ({{ $malePct }}%)</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 10px;font-weight:700;">Female Students</td>
                            <td style="padding:8px 10px;text-align:right;">{{ $femaleStudents }} ({{ $femalePct }}%)</td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>

        <!-- Advisory Sections -->
        @if($advisedSections->count() > 0)
            @foreach($advisedSections as $section)
                <div class="section-card">
                    <!-- Section Header -->
                    <div class="section-header-box">
                        <span>{{ $section->section_name ?? $section->name ?? 'N/A' }}</span>
                        <span>{{ $section->students->count() }} Students</span>
                    </div>

                    <div class="section-info-line">
                        <span><strong>GRADE LEVEL:</strong> {{ $section->gradeLevel->name ?? 'N/A' }}</span>
                        <span><strong>SECTION CODE:</strong> {{ $section->code ?? 'N/A' }}</span>
                    </div>

                    @if($section->students->count() > 0)
                        <table class="students-table">
                            <thead>
                                <tr>
                                    <th class="col-no">No.</th>
                                    <th class="col-lrn">LRN Number</th>
                                    <th class="col-name">Student Name</th>
                                    <th class="col-sex">Sex</th>
                                    <th>Email Address</th>
                                    <th class="col-status">Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($section->students as $student)
                                    <tr>
                                        <td class="col-no">{{ $loop->iteration }}</td>
                                        <td class="col-lrn">{{ $student->lrn_number ?? 'N/A' }}</td>
                                        <td class="col-name">{{ $student->name }}</td>
                                        <td class="col-sex">{{ $student->sex ?? 'N/A' }}</td>
                                        <td>{{ $student->email ?? 'N/A' }}</td>
                                        <td class="col-address">{{ $student->address ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-notice">
                            No students enrolled in this section.
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="empty-notice" style="margin: 20px 0; border: 1px dashed #ccc; border-radius: 4px;">
                No advisory sections assigned to this teacher.
            </div>
        @endif

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line" style="display:inline-block;border-top:1px solid #000;margin-top:20px;padding-top:6px;padding-left:8px;padding-right:8px;min-width:190px;">
                    {{ $teacher->name }}
                </div>
                <div class="signature-position">Class Adviser - Signature Over Printed Name</div>
            </div>
        </div>
    </div>
</body>
</html>
