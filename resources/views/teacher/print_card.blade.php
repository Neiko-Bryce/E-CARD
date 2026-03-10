<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card - {{ $student->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4 landscape;
            margin: 0.3cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.3;
            color: #000;
            background: white;
            font-size: 11px;
        }

        .container {
            max-width: calc(297mm - 12mm);
            margin: 0 auto;
            padding: 8mm;
            background: white;
            box-sizing: border-box;

        }

        .page-inner {
            margin: 3mm; /* safe printable inset */
            box-sizing: border-box;
        }

        .school-name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
            color: #A00028;
            letter-spacing: 1px;
        }

        /* Main Content Layout */
        .main-content {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        /* Academic Performance Section */
        .academic-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .section-title {
            background: #A00028;
            color: white;
            padding: 10px;
            font-weight: bold;
            font-size: 12px;
            text-align: center;
        }

        .grades-content {
            padding: 12px;
            overflow-y: auto;
            flex: 1;
        }

        .semester-section {
            margin-bottom: 15px;
        }

        .semester-header {
            background: #f0f0f0;
            padding: 6px 8px;
            font-weight: bold;
            font-size: 11px;
            border-bottom: 2px solid #A00028;
            margin-bottom: 8px;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
            margin-bottom: 12px;
        }

        .grades-table th {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 6px 3px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }

        .grades-table td {
            border: 1px solid #ddd;
            padding: 6px 3px;
            font-size: 9px;
            text-align: center;
        }

        .grades-table td:first-child {
            text-align: left;
            font-weight: 600;
        }

        .subject-name {
            font-weight: 600;
        }

        .grade-cell {
            font-weight: bold;
        }

        .final-grade {
            background: #f9f9f9;
            font-weight: bold;
        }

        .no-grade {
            color: #999;
            font-style: italic;
        }

        /* Core Values Section */
        .core-values-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .core-values-content {
            padding: 10px;
            overflow-y: auto;
            flex: 1;
        }

        .core-values-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }

        .core-values-table th {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 6px 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .core-values-table td {
            border: 1px solid #ddd;
            padding: 6px 3px;
            font-size: 8px;
        }

        .core-values-table td:first-child {
            text-align: left;
            font-weight: 600;
        }

        .core-values-table td:not(:first-child) {
            text-align: center;
        }

        .rating-mark {
            font-size: 12px;
            font-weight: bold;
            color: #A00028;
        }

        /* Legend */
        .legend {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        .legend-title {
            font-weight: bold;
            margin-bottom: 4px;
            font-size: 9px;
        }

        .legend-items {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3px;
            font-size: 8px;
        }

        /* Comments Section */
        .comments-section {
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 20px;
            min-height: 70px;
            border-radius: 6px;
            background: #f8f8f8;
        }

        .comments-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 8px;
            color: #555;
        }

        .comments-text {
            font-size: 10px;
            line-height: 1.5;
        }

        /* Signatures */
        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .signature-block {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #A00028;
            margin-top: 35px;
            padding-top: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .signature-label {
            font-size: 9px;
            font-style: italic;
            margin-top: 2px;
            color: #666;
        }

        /* Print Button */
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 12px;
        }

        .print-btn {
            background: #A00028;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            background: #8B0022;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(160, 0, 40, 0.4);
        }

        .front-page {
            page-break-after: always;
        }

        @media print {
            /* browser may still impose margins — ensure inner content is inset */
            .container { max-width: calc(297mm - 14mm); padding: 0; }
            .page-inner { margin: 4mm; }

            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
                padding: 0;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .section-title {
                background: #A00028 !important;
                color: white !important;
            }
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="no-print" style="display: flex; gap: 12px; align-items: center; right: 40px;">
        <button class="print-btn" onclick="window.print()" style="min-width: 150px;">
            <i class="fas fa-print"></i>
            Print Report Card
        </button>
        <button class="print-btn" style="background: #555; min-width: 120px;" onclick="window.close()">
            <i class="fas fa-times"></i>
            Close
        </button>
    </div>

    <!-- FRONT PAGE -->
    <div class="container front-page">
        <!-- Two Column Layout -->
        <div style="display: grid; grid-template-columns: 45% 55%; gap: 15px; height: 100%;">

            <!-- LEFT COLUMN -->
            <div>
                <!-- Report on Attendance -->
                <div class="attendance-report" style="margin-bottom: 20px;">
                    <div style="background: #A00028; color: white; padding: 8px; text-align: center; font-weight: bold; font-size: 11px; margin-bottom: 10px;">
                        REPORT ON ATTENDANCE
                    </div>

                    @php
                        $months = ['Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar','Apr','May','Jun'];
                        // Expected structure (example):
                        // $attendance = [
                        //   'school_days' => ['Aug' => 20, 'Sep' => 22, ...],
                        //   'present' => ['Aug' => 19, 'Sep' => 21, ...],
                        //   'absent' => ['Aug' => 1, 'Sep' => 1, ...],
                        // ];
                        $schoolDays = $attendance['school_days'] ?? [];
                        $present = $attendance['present'] ?? [];
                        $absent = $attendance['absent'] ?? [];

                        $totalSchoolDays = 0;
                        $totalPresent = 0;
                        $totalAbsent = 0;
                        foreach ($months as $m) {
                            $totalSchoolDays += intval($schoolDays[$m] ?? 0);
                            $totalPresent += intval($present[$m] ?? 0);
                            $totalAbsent += intval($absent[$m] ?? 0);
                        }
                    @endphp

                    <table class="attendance-table" style="width:100%; border-collapse: collapse; font-size: 10px;">
                        <thead>
                            <tr>
                                <th style="width: 25%; text-align: left; padding: 6px; border: 1px solid #ddd;">Month</th>
                                @foreach($months as $m)
                                    <th style="padding: 6px; border: 1px solid #ddd; width: 6%;">{{ $m }}</th>
                                @endforeach
                                <th style="padding: 6px; border: 1px solid #ddd; width: 8%;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: bold; text-align: left; padding: 6px;">No. of school days</td>
                                @foreach($months as $m)
                                    <td style="text-align: center; padding: 6px; border: 1px solid #ddd;">
                                        {{ $schoolDays[$m] ?? '' }}
                                    </td>
                                @endforeach
                                <td style="text-align: center; padding: 6px; border: 1px solid #ddd; font-weight: bold;">{{ $totalSchoolDays > 0 ? $totalSchoolDays : '' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; text-align: left; padding: 6px;">No. of days present</td>
                                @foreach($months as $m)
                                    <td style="text-align: center; padding: 6px; border: 1px solid #ddd;">
                                        {{ $present[$m] ?? '' }}
                                    </td>
                                @endforeach
                                <td style="text-align: center; padding: 6px; border: 1px solid #ddd; font-weight: bold;">{{ $totalPresent > 0 ? $totalPresent : '' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; text-align: left; padding: 6px;">No. of days absent</td>
                                @foreach($months as $m)
                                    <td style="text-align: center; padding: 6px; border: 1px solid #ddd;">
                                        {{ $absent[$m] ?? '' }}
                                    </td>
                                @endforeach
                                <td style="text-align: center; padding: 6px; border: 1px solid #ddd; font-weight: bold;">{{ $totalAbsent > 0 ? $totalAbsent : '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Parent/Guardian's Signature -->
                <div class="parent-signature" style="margin-bottom: 15px;">
                    <div style="font-weight: bold; font-size: 11px; text-align: center; padding: 8px; border-bottom: 2px solid #000; margin-bottom: 15px;">
                        PARENT/GUARDIAN'S SIGNATURE
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <div style="font-size: 10px; margin-bottom: 5px;">1st Quarter</div>
                            <div style="border-bottom: 1px solid #000; padding-top: 25px;"></div>
                        </div>
                        <div>
                            <div style="font-size: 10px; margin-bottom: 5px;">2nd Quarter</div>
                            <div style="border-bottom: 1px solid #000; padding-top: 25px;"></div>
                        </div>
                        <div>
                            <div style="font-size: 10px; margin-bottom: 5px;">3rd Quarter</div>
                            <div style="border-bottom: 1px solid #000; padding-top: 25px;"></div>
                        </div>
                        <div>
                            <div style="font-size: 10px; margin-bottom: 5px;">4th Quarter</div>
                            <div style="border-bottom: 1px solid #000; padding-top: 25px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div style="border: 2px solid #000; padding: 15px;">
                <!-- Header -->
                <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="DepEd Logo" style="height: 80px;">
                        <div style="flex: 1; padding: 0 10px;">
                            <div style="font-size: 9px; line-height: 1.3;">
                                Republic of the Philippines<br>
                                Department of Education<br>
                                <em>Negros Island Region</em><br>
                                Division of Negros Occidental<br>
                                District of Hinoba-an
                            </div>
                            <div style="font-weight: bold; font-size: 13px; margin: 5px 0; text-transform: uppercase;">
                                BILBAO-UYBICO NATIONAL HIGH SCHOOL
                            </div>
                            <div style="font-size: 9px; font-style: italic;">
                                Brgy. Pook, Hinoba-an, Negros Occidental
                            </div>
                        </div>
                        <img src="{{ asset('template/dist/img/deped.png') }}" alt="School Logo" style="height: 80px;">
                    </div>

                    <div style="font-weight: bold; font-size: 14px; margin-top: 8px;">STUDENT'S REPORT CARD</div>
                    <div style="font-size: 10px; margin-top: 3px;">School Year 2025-2026</div>
                </div>

                <!-- Student Information -->
                <div style="border: 1px solid #ffffff; padding: 12px; margin-bottom: 15px; position: relative;">
                    <!-- Large School Logo Watermark -->
                    <div style="position: absolute; top: 100%; left: 50%; transform: translate(-50%, -50%); opacity: 0.30; z-index: 0;">
                        <img src="{{ asset('template/dist/img/bilbao.png') }}" alt="Watermark" style="height: 370px; width: auto;">
                    </div>

                    <div style="position: relative; z-index: 1;">
                        <div style="display: grid; gap: 8px; font-size: 10px;">
                            <div style="display: grid; grid-template-columns: 80px 1fr 60px 1fr;">
                                <span>Name:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">{{ $student->name }}</span>
                                <span style="text-align: right; padding-right: 5px;">LRN:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">{{ $student->lrn_number }}</span>
                            </div>

                            <div style="display: grid; grid-template-columns: 80px 1fr 40px 1fr 40px 1fr;">
                                <span>Birthday:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">
                                    {{ $student->bdate ? \Carbon\Carbon::parse($student->bdate)->format('F d, Y') : '' }}
                                </span>
                                <span style="text-align: right; padding-right: 5px;">Age:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">
                                    {{ $student->bdate ? \Carbon\Carbon::parse($student->bdate)->age : '' }}
                                </span>
                                <span style="text-align: right; padding-right: 5px;">Sex:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">{{ $student->sex }}</span>
                            </div>

                                                    <div style="display: grid; grid-template-columns: 80px 1fr;">
                                <span>Curriculum:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">K to 12 BASIC EDUCATION CURRICULUM</span>
                            </div>

                            <div style="display: grid; grid-template-columns: 80px 1fr 60px 1fr;">
                                <span>Grade:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">{{ $student->gradeLevel->name ?? '' }}</span>
                                <span style="text-align: right; padding-right: 5px;">Section:</span>
                                <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">{{ $student->section->name ?? '' }}</span>
                            </div>

                            @php
                                $strandCode = optional($student->strand)->code;
                                $trackName  = optional(optional($student->strand)->track)->name;
                            @endphp

                            @php
                                $gradeLevel = $student->gradeLevel->name ?? '';
                                $isSeniorHigh = str_contains($gradeLevel, '11') || str_contains($gradeLevel, '12');
                            @endphp

                            @if($isSeniorHigh)
                                <div style="display: grid; grid-template-columns: 80px 1fr;">
                                    <span>Track/Strand:</span>
                                    <span style="border-bottom: 1px solid #000; padding-bottom: 2px;">
                                        @php
                                            $strandName = optional($student->strand)->name;
                                            $trackName = optional(optional($student->strand)->track)->name;
                                            $strandCode = optional($student->strand)->code;
                                        @endphp

                                        @if($trackName && $strandCode)
                                            {{ $trackName }} / {{ $strandCode }}
                                        @elseif($trackName)
                                            {{ $trackName }}
                                        @elseif($strandName)
                                            {{ $strandName }}
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div style="font-size: 8px; margin-top: 12px; font-style: italic; line-height: 1.4;">
                            <strong>Dear Parent:</strong><br>
                            This report card shows the ability and progress your child has made in the different learning areas as well as his/her core values.<br>
                            The school welcomes you should you desire to know more about your child's progress.
                        </div>
                    </div>
                </div>

                <!-- Certificate of Transfer -->
                <div style="border: 1px solid #000; padding: 12px; margin-bottom: 10px;">
                    <div style="text-align: center; font-weight: bold; font-size: 11px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px;">
                        CERTIFICATE OF TRANSFER
                    </div>
                    <div style="font-size: 10px;">
                        <div style="display: grid; grid-template-columns: 120px 1fr 80px 1fr; gap: 8px; margin-bottom: 8px;">
                            <span>Admitted to Grade:</span>
                            <span style="border-bottom: 1px solid #000;"></span>
                            <span>Section:</span>
                            <span style="border-bottom: 1px solid #000;"></span>
                        </div>
                        <div style="display: grid; grid-template-columns: 170px 1fr; gap: 8px; margin-bottom: 15px;">
                            <span>Eligibility for Admission to Grade:</span>
                            <span style="border-bottom: 1px solid #000;"></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                            <div style="flex: 1;">
                                <div>Approved:</div>
                            </div>
                            <div style="text-align: center;">
                                <div style="font-weight: bold; margin-top: 20px;"></div>
                                <div style="border-top: 1px solid #000; padding-top: 2px; margin-top: 2px;">Principal I</div>
                                <div style="border-bottom: 1px solid #000; width: 150px; margin: 25px auto 2px;">{{ $teacher->name ?? '' }}</div>
                                <div style="font-size: 9px;">Class Adviser</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cancellation of Eligibility -->
                <div style="border: 1px solid #000; padding: 12px;">
                    <div style="text-align: center; font-weight: bold; font-size: 11px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px;">
                        CANCELLATION OF ELIGIBILITY TO TRANSFER
                    </div>
                    <div style="font-size: 10px;">
                        <div style="display: grid; grid-template-columns: 80px 1fr; gap: 8px; margin-bottom: 8px;">
                            <span>Admitted in:</span>
                            <span style="border-bottom: 1px solid #000;"></span>
                        </div>
                        <div style="display: grid; grid-template-columns: 80px 1fr; gap: 8px; margin-bottom: 15px;">
                            <span>Date:</span>
                            <span style="border-bottom: 1px solid #000;"></span>
                        </div>
                        <div style="text-align: right;">
                            <div style="border-bottom: 1px solid #000; width: 150px; margin-left: auto; margin-bottom: 2px; padding-top: 25px;"></div>
                            <div style="font-size: 9px;">Principal</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BACK PAGE -->
    <div class="container">
        <!-- Main Content Layout - LEFT: Grades, RIGHT: Core Values -->
        <div class="main-content">
            <!-- LEFT COLUMN: Academic Performance (Auto-adjusting) -->
            <div class="academic-section">
                <div class="section-title">REPORT ON LEARNING PROGRESS AND ACHIEVEMENT</div>
                <div class="grades-content">
                    @php
                        $firstSemesterSubjects = $subjects->where('semester', 'first');
                        $secondSemesterSubjects = $subjects->where('semester', 'second');
                        $minRows = 10; // ensure each semester table shows 10 rows for consistent layout
                    @endphp

                    <!-- FIRST SEMESTER -->
                    @if($firstSemesterSubjects->count() > 0)
                        <div class="semester-section">
                            <div class="semester-header">FIRST SEMESTER</div>
                            @php
                                $grouped = $firstSemesterSubjects->groupBy('subject_type');
                                $orderedTypes = ['core', 'applied', 'specialized'];

                                $printedRows = 0;
                            @endphp

                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">SUBJECT TYPE</th>
                                        <th style="width: 35%;">SUBJECTS</th>
                                        <th style="width: 22%;">1st Qtr</th>
                                        <th style="width: 22%;">2nd Qtr</th>
                                        <th style="width: 21%;">Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderedTypes as $type)
                                        @if(isset($grouped[$type]) && $grouped[$type]->count() > 0)
                                            @foreach($grouped[$type] as $subject)
                                                <tr>
                                                    <td class="subject-type" style="text-transform:capitalize;">{{ $subject->subject_type }}</td>
                                                    <td class="subject-name" style="text-align: left;">{{ $subject->subject_name }}</td>
                                                    <td class="grade-cell">
                                                        @if(isset($subjectGrades[$subject->id]['First Quarter']) && $subjectGrades[$subject->id]['First Quarter'] !== null)
                                                            {{ number_format($subjectGrades[$subject->id]['First Quarter'], 0) }}
                                                        @else
                                                            <span class="no-grade">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="grade-cell">
                                                        @if(isset($subjectGrades[$subject->id]['Second Quarter']) && $subjectGrades[$subject->id]['Second Quarter'] !== null)
                                                            {{ number_format($subjectGrades[$subject->id]['Second Quarter'], 0) }}
                                                        @else
                                                            <span class="no-grade">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="grade-cell final-grade">
                                                        @php
                                                            $q1 = $subjectGrades[$subject->id]['First Quarter'] ?? null;
                                                            $q2 = $subjectGrades[$subject->id]['Second Quarter'] ?? null;
                                                            $grades = array_filter([$q1, $q2], function($v){ return $v !== null && $v !== ''; });
                                                            $avg = !empty($grades) ? array_sum($grades) / count($grades) : null;
                                                        @endphp
                                                        @if($avg !== null)
                                                            {{ number_format($avg, 0) }}
                                                        @else
                                                            <span class="no-grade">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @php $printedRows++; @endphp
                                            @endforeach
                                        @endif
                                    @endforeach

                                    {{-- Pad rows to $minRows for consistent appearance --}}
                                    @for($i = $printedRows; $i < $minRows; $i++)
                                        <tr>
                                            <td class="subject-type">&nbsp;</td>
                                            <td class="subject-name">&nbsp;</td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell final-grade"><span class="no-grade">-</span></td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    @else
                        {{-- Show empty padded table when no first semester subjects --}}
                        <div class="semester-section">
                            <div class="semester-header">FIRST SEMESTER</div>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th style="width: 35%;">SUBJECTS</th>
                                        <th style="width: 22%;">1st Qtr</th>
                                        <th style="width: 22%;">2nd Qtr</th>
                                        <th style="width: 21%;">Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i = 0; $i < $minRows; $i++)
                                        <tr>
                                            <td class="subject-name">&nbsp;</td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell final-grade"><span class="no-grade">-</span></td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- SECOND SEMESTER -->
                    @if($secondSemesterSubjects->count() > 0)
                        <div class="semester-section">
                            <div class="semester-header">SECOND SEMESTER</div>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">SUBJECT TYPE</th>
                                        <th style="width: 35%;">SUBJECT</th>
                                        <th style="width: 22%;">3rd Qtr</th>
                                        <th style="width: 22%;">4th Qtr</th>
                                        <th style="width: 21%;">Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($secondSemesterSubjects as $subject)
                                        <tr>
                                            <td class="subject-name" style="text-align: left;"> {{ $subject->subject_name }}</td>
                                            <td class="grade-cell">
                                                @if(isset($subjectGrades[$subject->id]['Third Quarter']) && $subjectGrades[$subject->id]['Third Quarter'] !== null)
                                                    {{ number_format($subjectGrades[$subject->id]['Third Quarter'], 0) }}
                                                @else
                                                    <span class="no-grade">-</span>
                                                @endif
                                            </td>
                                            <td class="grade-cell">
                                                @if(isset($subjectGrades[$subject->id]['Fourth Quarter']) && $subjectGrades[$subject->id]['Fourth Quarter'] !== null)
                                                    {{ number_format($subjectGrades[$subject->id]['Fourth Quarter'], 0) }}
                                                @else
                                                    <span class="no-grade">-</span>
                                                @endif
                                            </td>
                                            <td class="grade-cell final-grade">
                                                @php
                                                    $q3 = $subjectGrades[$subject->id]['Third Quarter'] ?? null;
                                                    $q4 = $subjectGrades[$subject->id]['Fourth Quarter'] ?? null;
                                                    $grades = array_filter([$q3, $q4]);
                                                    $avg = !empty($grades) ? array_sum($grades) / count($grades) : null;
                                                @endphp
                                                @if($avg !== null)
                                                    {{ number_format($avg, 0) }}
                                                @else
                                                    <span class="no-grade">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                    {{-- Pad rows to $minRows for consistent appearance --}}
                                    @for($i = $secondSemesterSubjects->count(); $i < $minRows; $i++)
                                        <tr>
                                            <td class="subject-name">&nbsp;</td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell final-grade"><span class="no-grade">-</span></td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    @else
                        {{-- Show empty padded table when no second semester subjects --}}
                        <div class="semester-section">
                            <div class="semester-header">SECOND SEMESTER</div>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th style="width: 8%;">SUBJECT TYPE</th>
                                        <th style="width: 34%;">SUBJECT</th>
                                        <th style="width: 21%;">3rd Qtr</th>
                                        <th style="width: 22%;">4th Qtr</th>
                                        <th style="width: 17%;">Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i = 0; $i < $minRows; $i++)
                                        <tr>
                                            <td class="subject-type">&nbsp;</td>
                                            <td class="subject-name">&nbsp;</td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell"><span class="no-grade">-</span></td>
                                            <td class="grade-cell final-grade"><span class="no-grade">-</span></td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if($firstSemesterSubjects->count() === 0 && $secondSemesterSubjects->count() === 0)
                        <p style="text-align: center; padding: 20px; color: #666;">No subjects enrolled</p>
                    @endif
                </div>
            </div>

            <!-- RIGHT COLUMN: Core Values (LOCKED) -->
            <div class="core-values-section">
                <div class="section-title">REPORT ON LEARNER'S OBSERVED VALUES</div>
                <div class="core-values-content">
                    @if($coreValues->count() > 0)
                        <table class="core-values-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Core Values</th>
                            <th style="width: 45%;">Behavior Statement</th>
                            <th style="width: 7.5%;">AO</th>
                            <th style="width: 7.5%;">SO</th>
                            <th style="width: 7.5%;">RO</th>
                            <th style="width: 7.5%;">NO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Group core values by their type and maintain order
                            $groupedCoreValues = [];
                            $coreValueOrder = ['Maka-Diyos', 'Makatao', 'Makakalikasan', 'Makabansa'];

                            foreach($coreValues as $coreValue) {
                                $groupedCoreValues[$coreValue->core_value][] = $coreValue;
                            }

                        @endphp

                        @foreach($coreValueOrder as $coreValueType)
                            @if(isset($groupedCoreValues[$coreValueType]))
                                @foreach($groupedCoreValues[$coreValueType] as $index => $coreValue)
                                    <tr>
                                        @if($index === 0)
                                            <!-- First row - show core value name spanning all behavior statement rows -->
                                            <td rowspan="{{ count($groupedCoreValues[$coreValueType]) }}">
                                                <strong>{{ $coreValueType }}</strong>
                                            </td>
                                        @endif

                                        <!-- Behavior statement column: left aligned and allow wrapping -->
                                        <td style="font-weight: normal; text-align: left; white-space: normal;">
                                            @if($coreValue->behavior_statement)
                                                <span style="font-size: 8px; color: #666;">{{ $coreValue->behavior_statement }}</span>
                                            @endif
                                        </td>

                                        <!-- Rating columns -->
                                        <td>
                                            @if(isset($studentCoreValues[$coreValue->id]) && $studentCoreValues[$coreValue->id] == 'AD')
                                                <span class="rating-mark">✓</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($studentCoreValues[$coreValue->id]) && $studentCoreValues[$coreValue->id] == 'SO')
                                                <span class="rating-mark">✓</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($studentCoreValues[$coreValue->id]) && $studentCoreValues[$coreValue->id] == 'RO')
                                                <span class="rating-mark">✓</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($studentCoreValues[$coreValue->id]) && $studentCoreValues[$coreValue->id] == 'NO')
                                                <span class="rating-mark">✓</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>

                                            <div style="margin-top:8px;">
                                                <!-- Grading Scale Table -->
                                                <table style="width:100%; border-collapse:collapse; font-size:9px; margin-bottom:8px;">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="3" style="background:#A00028;color:#fff;padding:6px;font-weight:bold;text-align:left;">Learning Progress and Achievement</th>
                                                        </tr>
                                                        <tr>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:left;width:55%;">Descriptors</th>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:25%;">Grading Scale</th>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:20%;">Remarks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;">Outstanding</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">90 - 100</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Passed</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;">Very Satisfactory</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">85 - 89</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Passed</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;">Satisfactory</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">80 - 84</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Passed</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;">Fairly Satisfactory</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">75 - 79</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Passed</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;">Do Not Meet Expectations</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Below 75</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">Failed</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <!-- Observed Values Table -->
                                                <table style="width:100%; border-collapse:collapse; font-size:9px;">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4" style="background:#A00028;color:#fff;padding:6px;font-weight:bold;text-align:left;">Observed Values</th>
                                                        </tr>
                                                        <tr>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:20%;">Marking</th>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:30%;">Non-Numerical Rating</th>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:20%;">Marking</th>
                                                            <th style="background:#f5eef0;border:1px solid #ddd;padding:6px;text-align:center;width:30%;">Non-Numerical Rating</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">AO</td>
                                                            <td style="border:1px solid #ddd;padding:6px;">Always Observed</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">RO</td>
                                                            <td style="border:1px solid #ddd;padding:6px;">Rarely Observed</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">SO</td>
                                                            <td style="border:1px solid #ddd;padding:6px;">Sometimes Observed</td>
                                                            <td style="border:1px solid #ddd;padding:6px;text-align:center;">NO</td>
                                                            <td style="border:1px solid #ddd;padding:6px;">Not Observed</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                    @else
                        <p style="text-align: center; padding: 20px; color: #666;">No values assessed</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        @if($studentReport && $studentReport->adviser_comments)
            <div class="comments-section">
                <div class="comments-title">Adviser's Comments:</div>
                <div class="comments-text">{{ $studentReport->adviser_comments }}</div>
            </div>
        @endif
    </div>
</body>
</html>
