<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OFFICIAL STUDENT ENROLLMENT FORM - {{ $student->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @page {
            size: A4 landscape;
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
            max-width: 297mm;
            margin: 0 auto;
            padding: 8mm;
            background: white;
        }

        /* Header Styles */
        .school-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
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
            font-size: 14px;
            margin: 10px 0 15px;
            padding: 8px;
            background: #A00028;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Main Content Layout */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        /* Left Column - Student Information */
        .student-info-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
        }

        .section-title {
            background: #A00028;
            color: white;
            padding: 8px;
            font-weight: bold;
            font-size: 11px;
            text-align: center;
        }

        .section-content {
            padding: 12px;
        }

        .info-grid {
            display: grid;
            gap: 8px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 8px;
            align-items: start;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 9px;
        }

        .info-value {
            font-size: 9px;
            padding: 2px 0;
            border-bottom: 1px dotted #ccc;
        }

        /* Track & Strand Section */
        .track-strand-section {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px;
            margin: 10px 0;
        }

        .track-strand-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .track-strand-item {
            text-align: center;
        }

        .track-strand-label {
            font-weight: bold;
            font-size: 8px;
            color: #A00028;
            margin-bottom: 3px;
        }

        .track-strand-value {
            font-size: 10px;
            font-weight: bold;
            padding: 4px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        /* Right Column - Subjects Section */
        .subjects-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: fit-content;
        }

        .subjects-content {
            padding: 10px;
            flex: 1;
        }

        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
            margin-top: 5px;
        }

        .subjects-table th {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 6px 4px;
            font-size: 8px;
            font-weight: bold;
            text-align: left;
        }

        .subjects-table td {
            border: 1px solid #ddd;
            padding: 5px 4px;
            font-size: 8px;
            vertical-align: top;
        }

        .subject-code {
            font-weight: bold;
            width: 70px;
            color: #A00028;
        }

        .subject-name {
            flex: 1;
        }

        .subject-type {
            width: 50px;
            text-align: center;
            font-size: 7px;
            font-weight: bold;
            background: #f0f0f0;
            border-radius: 2px;
            padding: 1px 3px;
        }

        .core-subject {
            background: #e8f4fd;
            color: #1a73e8;
        }

        .track-subject {
            background: #f0f8ff;
            color: #1967d2;
        }

        .strand-subject {
            background: #f0fff0;
            color: #0d652d;
        }

        /* Semester Sections */
        .semester-section {
            margin-bottom: 12px;
        }

        .semester-header {
            background: #f8f9fa;
            padding: 5px 8px;
            font-weight: bold;
            font-size: 9px;
            border-left: 3px solid #A00028;
            margin-bottom: 6px;
        }

        /* Summary Section */
        .summary-section {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px;
            margin-top: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            font-size: 8px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            border-bottom: 1px dotted #ccc;
        }

        .summary-label {
            font-weight: bold;
            color: #555;
        }

        .summary-value {
            font-weight: bold;
            color: #A00028;
        }

        /* Signature Section */
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
            padding-top: 5px;
            border-top: 1px solid #A00028;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 25px;
            padding-top: 4px;
            font-size: 8px;
            font-weight: bold;
        }

        .signature-name {
            font-weight: bold;
            font-size: 8px;
            margin-top: 2px;
        }

        .signature-position {
            font-size: 7px;
            font-style: italic;
            color: #666;
        }

        /* Footer */
        .form-footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            text-align: center;
        }

        .timestamp {
            font-size: 8px;
            color: #666;
            margin-bottom: 5px;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
        }

        .btn-print {
            background: #A00028;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 9px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-print:hover {
            background: #8B0022;
        }

        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .container {
                max-width: 100%;
                padding: 5mm;
            }

            .btn-print {
                display: none !important;
            }
        }

        /* Screen Styles */
        @media screen and (max-width: 297mm) {
            body {
                padding: 15px;
                background: #f5f5f5;
            }

            .container {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }
        }

        /* No Print Button Container */
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i>
            Print Form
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
                    Brgy. Po-ok, Hinoba-an, Negros Occidental 6114
                </div>
            </div>
            <div class="logo-container">
                <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="School Logo">
            </div>
        </div>

        <!-- Form Title -->
        <div class="form-title">Official Student Enrollment Form</div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- LEFT COLUMN - Student Information -->
            <div class="student-info-section">
                <div class="section-title">STUDENT INFORMATION</div>
                <div class="section-content">
                    <div class="info-grid">
                        <div class="info-row">
                            <span class="info-label">LRN Number:</span>
                            <span class="info-value">{{ $student->lrn_number }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Student Name:</span>
                            <span class="info-value">{{ $student->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Birth Date:</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($student->bdate)->format('F d, Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Sex:</span>
                            <span class="info-value">{{ ucfirst($student->sex) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email Address:</span>
                            <span class="info-value">{{ $student->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone Number:</span>
                            <span class="info-value">{{ $student->phone_number ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Address:</span>
                            <span class="info-value">{{ $student->address }}</span>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div style="margin-top: 12px;">
                        <div class="info-row">
                            <span class="info-label">Grade Level:</span>
                            <span class="info-value">{{ $student->gradeLevel->name ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Section:</span>
                            <span class="info-value">{{ $student->section->name ?? 'N/A' }} ({{ $student->section->code ?? '' }})</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">School Year:</span>
                            <span class="info-value">{{ $student->school_year }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Semester:</span>
                            <span class="info-value">{{ ucfirst($student->semester) }} Semester</span>
                        </div>
                    </div>

                    <!-- Track & Strand Information -->
                    @if($student->track || $student->strand)
                    <div class="track-strand-section">
                        <div style="text-align: center; font-weight: bold; font-size: 9px; color: #A00028; margin-bottom: 6px;">
                            SENIOR HIGH SCHOOL PROGRAM
                        </div>
                        <div class="track-strand-grid">
                            @if($student->track)
                            <div class="track-strand-item">
                                <div class="track-strand-label">TRACK</div>
                                <div class="track-strand-value">{{ $student->track->name }}</div>
                            </div>
                            @endif
                            @if($student->strand)
                            <div class="track-strand-item">
                                <div class="track-strand-label">STRAND</div>
                                <div class="track-strand-value">{{ $student->strand->name }} ({{ $student->strand->code ?? '' }})</div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Enrollment Details -->
                    <div class="summary-section">
                        <div style="font-weight: bold; font-size: 9px; color: #A00028; margin-bottom: 6px; text-align: center;">
                            ENROLLMENT SUMMARY
                        </div>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <span class="summary-label">Enrollment Date:</span>
                                <span class="summary-value">{{ $student->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Total Subjects:</span>
                                <span class="summary-value">{{ $student->subjects->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Status:</span>
                                <span class="summary-value" style="color: #28a745;">ENROLLED</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Academic Level:</span>
                                <span class="summary-value">
                                    @if($student->gradeLevel && (str_contains($student->gradeLevel->name, '11') || str_contains($student->gradeLevel->name, '12')))
                                        SENIOR HIGH
                                    @else
                                        JUNIOR HIGH
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN - Subjects (MAXIMUM SPACE) -->
            <div class="subjects-section">
                <div class="section-title">
                    ENROLLED SUBJECTS - {{ ucfirst($student->semester) }} SEMESTER
                    <span style="font-weight: normal; font-size: 8px;">
                        ({{ $student->subjects->count() }} Subjects)
                    </span>
                </div>
                <div class="subjects-content">
                    @php
                        $currentSemesterSubjects = $student->subjects->where('semester', $student->semester);
                        $coreSubjects = $currentSemesterSubjects->where('track_id', null)->where('strand_id', null);
                        $trackSubjects = $currentSemesterSubjects->where('track_id', '!=', null)->where('strand_id', null);
                        $strandSubjects = $currentSemesterSubjects->where('strand_id', '!=', null);
                    @endphp

                    <!-- Core Subjects -->
                    @if($coreSubjects->count() > 0)
                    <div class="semester-section">
                        <div class="semester-header">CORE SUBJECTS ({{ $coreSubjects->count() }})</div>
                        <table class="subjects-table">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Code</th>
                                    <th>Subject Name</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coreSubjects as $subject)
                                <tr>
                                    <td class="subject-code">{{ $subject->subject_code }}</td>
                                    <td class="subject-name">{{ $subject->subject_name }}</td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <!-- Track Subjects -->
                    @if($trackSubjects->count() > 0)
                    <div class="semester-section">
                        <div class="semester-header">TRACK SUBJECTS ({{ $trackSubjects->count() }})</div>
                        <table class="subjects-table">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Code</th>
                                    <th>Subject Name</th>
                                    <th style="width: 50px;">Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trackSubjects as $subject)
                                <tr>
                                    <td class="subject-code">{{ $subject->subject_code }}</td>
                                    <td class="subject-name">{{ $subject->subject_name }}</td>
                                    <td>
                                        <span class="subject-type track-subject">
                                            {{ $subject->track ? substr($subject->track->name, 0, 6) : 'TRACK' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <!-- Strand Subjects -->
                    @if($strandSubjects->count() > 0)
                    <div class="semester-section">
                        <div class="semester-header">STRAND SUBJECTS ({{ $strandSubjects->count() }})</div>
                        <table class="subjects-table">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Subject Type</th>

                                    <th>Subject Name</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($strandSubjects as $subject)
                                <tr>
                                    <td class="subject-type">{{ $subject->subject_type }}</td>

                                    <td class="subject-name">{{ $subject->subject_name }}</td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    @if($currentSemesterSubjects->count() === 0)
                    <div style="text-align: center; padding: 20px; color: #666; font-size: 9px;">
                        No subjects enrolled for {{ ucfirst($student->semester) }} Semester
                    </div>
                    @endif

                    <!-- Subject Summary -->
                    @if($currentSemesterSubjects->count() > 0)
                    <div class="summary-section">
                        <div style="font-weight: bold; font-size: 8px; color: #A00028; margin-bottom: 5px; text-align: center;">
                            SUBJECTS SUMMARY
                        </div>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <span class="summary-label">Core Subjects:</span>
                                <span class="summary-value">{{ $coreSubjects->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Track Subjects:</span>
                                <span class="summary-value">{{ $trackSubjects->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Strand Subjects:</span>
                                <span class="summary-value">{{ $strandSubjects->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Total:</span>
                                <span class="summary-value">{{ $currentSemesterSubjects->count() }}</span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Student's Signature</div>
                <div class="signature-position">Over Printed Name</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Parent/Guardian's Signature</div>
                <div class="signature-position">Relationship to Student</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Registrar's Signature</div>
                <div class="signature-position">School Registrar</div>
            </div>
        </div>


    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });

        window.addEventListener('afterprint', function() {
            setTimeout(function() {
                // Optional: auto-close after printing
                // window.close();
            }, 1000);
        });
    </script>
</body>
</html>
