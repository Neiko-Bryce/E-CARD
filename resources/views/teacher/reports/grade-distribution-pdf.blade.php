<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Grade Distribution Report</title>
    <style>
        @page {
            size: A4;
            margin: 1in;
        }

        body {
            font-family: "Times New Roman", serif;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            color: #A00028;
            text-transform: uppercase;
        }

        .subtitle {
            font-size: 16px;
            color: #333;
            margin-top: 5px;
            font-style: italic;
        }

        .subject-info {
            background: #f4f4f4;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.8;
            border: 1px solid #ccc;
        }

        .subject-info strong {
            width: 200px;
            display: inline-block;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table th, .table td {
            border: 1px solid #ccc;
            padding: 10px 12px;
            text-align: left;
        }

        .table th {
            background-color: #A00028;
            color: white;
            text-align: center;
        }

        .table td {
            font-size: 14px;
        }

        /* Grade classification colors (subtle for printing) */
        .grade-A { background-color: #e8f5e9; }   /* Excellent */
        .grade-B { background-color: #fffde7; }   /* Very Good */
        .grade-C { background-color: #fff3e0; }   /* Good */
        .grade-D { background-color: #fbe9e7; }   /* Needs Improvement */
        .grade-F { background-color: #ffebee; }   /* Failed */

        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Grade Distribution Report</div>
        <div class="subtitle">{{ $period }} — {{ $subject->subject_name }}</div>
    </div>

    <div class="subject-info">
        <strong>Subject:</strong> {{ $subject->subject_name }} ({{ $subject->subject_code }})<br>
        <strong>Teacher:</strong> {{ $teacher->name }}<br>
        <strong>Grading Period:</strong> {{ $period }}<br>
        <strong>Total Grades Recorded:</strong> {{ $grades->count() }}<br>
        <strong>Report Date:</strong> {{ now()->format('F j, Y') }}
    </div>

    @if($grades->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Grade Level</th>
                    <th>Section</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                @php
                    $gradeClass = 'grade-';
                    if ($grade->grade >= 90) $gradeClass .= 'A';
                    elseif ($grade->grade >= 80) $gradeClass .= 'B';
                    elseif ($grade->grade >= 75) $gradeClass .= 'C';
                    elseif ($grade->grade >= 70) $gradeClass .= 'D';
                    else $gradeClass .= 'F';
                @endphp
                <tr class="{{ $gradeClass }}">
                    <td>{{ $grade->student->name ?? 'N/A' }}</td>
                    <td>{{ $grade->student->gradeLevel->name ?? 'N/A' }}</td>
                    <td>{{ $grade->student->section->name ?? 'N/A' }}</td>
                    <td style="text-align: center;">{{ $grade->grade ?? 'N/A' }}</td>
                    <td>
                        @php
                            if ($grade->grade >= 90) $remarks = 'Excellent';
                            elseif ($grade->grade >= 80) $remarks = 'Very Good';
                            elseif ($grade->grade >= 75) $remarks = 'Good';
                            elseif ($grade->grade >= 70) $remarks = 'Needs Improvement';
                            else $remarks = 'Failed';
                        @endphp
                        {{ $remarks }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            No grades found for this subject and period.
        </div>
    @endif

    <div class="footer">
        This document is system-generated and does not require a signature.<br>
        Generated on {{ now()->format('F j, Y \a\t g:i A') }}
    </div>
</body>
</html>
