<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Performance Report - {{ $teacher->name }}</title>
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

        /* Subjects Table */
        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        .subjects-table th {
            background: #e8e8e8;
            border: 1px solid #999;
            padding: 5px 3px;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7px;
            vertical-align: middle;
        }

        .subjects-table td {
            border: 1px solid #999;
            padding: 4px 3px;
            vertical-align: middle;
            font-size: 8px;
        }

        .subjects-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        /* Column specific styles */
        .col-no {
            text-align: center;
            width: 30px;
            font-weight: bold;
        }

        .col-type {
            text-align: center;
            width: 80px;
        }

        .col-code {
            width: 80px;
            text-align: center;
            font-weight: bold;
            color: #A00028;
            font-family: 'Courier New', monospace;
        }

        .col-name {
            width: 150px;
            font-weight: bold;
        }

        .col-desc {
            width: auto;
        }

        /* Subject Type Badges */
        .subject-type-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-core {
            background: #e8f4fd;
            color: #1a73e8;
            border: 1px solid #bfdbfe;
        }

        .badge-applied {
            background: #f0f8ff;
            color: #1967d2;
            border: 1px solid #c7e0ff;
        }

        .badge-specialized {
            background: #f0fff0;
            color: #0d652d;
            border: 1px solid #c6f6d5;
        }

        .badge-na {
            background: #f5f5f5;
            color: #666;
            border: 1px solid #ddd;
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

            .subjects-table {
                page-break-inside: auto;
            }

            .subjects-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .subjects-table thead {
                display: table-header-group;
            }

            /* Keep backgrounds */
            .school-header,
            .form-title,
            .section-title,
            .section-header-box,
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

    <div class="container">
        <!-- Header -->
        <div class="school-header">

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

        </div>

        <!-- Form Title -->
        <div class="form-title">Subject Performance Report</div>

        <!-- Teacher Information -->
        <div class="teacher-info-section">
            <div class="section-title">TEACHER INFORMATION</div>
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
                        <span class="info-value">{{ now()->format('F d, Y h:i A') }}</span>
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
                    @php
                        if ($month >= 6 && $month <= 10) {
                            $semester = 'First Semester';
                        } elseif ($month >= 11 || $month <= 3) {
                            $semester = 'Second Semester';
                        } else {
                            $semester = 'Summer Term';
                        }
                    @endphp
                    <div class="info-row">
                        <span class="info-label">Semester:</span>
                        <span class="info-value">{{ $semester }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Subject Highlight (if specific subject is selected) -->
        @if($subject)
        <div class="section-card">
            <div class="section-header-box">
                <span>SELECTED SUBJECT DETAILS</span>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Subject Code:</span>
                        <span class="info-value">{{ $subject->subject_code }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Subject Name:</span>
                        <span class="info-value">{{ $subject->subject_name }}</span>
                    </div>
                    <div class="info-row" style="grid-column: 1 / -1;">
                        <span class="info-label">Description:</span>
                        <span class="info-value">{{ $subject->description ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Subjects Table -->
        <div class="section-card">
            <div class="section-header-box">
                <span>SUBJECTS LIST</span>
                <span>{{ $subjects->count() }} Subjects</span>
            </div>

            @if($subjects->count() > 0)
                <table class="subjects-table">
                    <thead>
                        <tr>
                            <th class="col-no">No.</th>
                            <th class="col-type">SUBJECT TYPE</th>
                            <th class="col-code">SUBJECT CODE</th>
                            <th class="col-name">SUBJECT NAME</th>
                            <th class="col-desc">DESCRIPTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subj)
                        <tr>
                            <td class="col-no">{{ $loop->iteration }}</td>
                            <td class="col-type">
                                @php
                                    $type = strtolower(trim((string) data_get($subj, 'subject_type', '')));
                                @endphp
                                @if($type === 'core')
                                    <span class="subject-type-badge badge-core">Core</span>
                                @elseif($type === 'applied')
                                    <span class="subject-type-badge badge-applied">Applied</span>
                                @elseif(in_array($type, ['specialized', 'strand', 'track']))
                                    <span class="subject-type-badge badge-specialized">Specialized</span>
                                @else
                                    <span class="subject-type-badge badge-na">N/A</span>
                                @endif
                            </td>
                            <td class="col-code">{{ $subj->subject_code }}</td>
                            <td class="col-name">{{ $subj->subject_name }}</td>
                            <td class="col-desc">{{ $subj->description ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-notice">
                    No subjects found for this teacher.
                </div>
            @endif
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">{{ $teacher->name }}</div>
                <div class="signature-position">Subject Teacher - Signature Over Printed Name</div>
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
