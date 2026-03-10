<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student Progress Report</title>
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
            margin-bottom: 40px;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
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
            margin-top: 6px;
            font-style: italic;
        }

        .teacher-info {
            background: #f4f4f4;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            line-height: 1.8;
            border: 1px solid #ccc;
        }

        .teacher-info strong {
            width: 180px;
            display: inline-block;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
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

        .student-row:nth-child(even) {
            background-color: #f9f9f9;
        }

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
        <div class="title">Student Progress Report</div>
        <div class="subtitle">Generated on: {{ now()->format('F j, Y') }}</div>
    </div>

    <div class="teacher-info">
        <strong>Teacher:</strong> {{ $teacher->name }}<br>
        <strong>Email:</strong> {{ $teacher->email }}<br>
        <strong>Total Students:</strong> {{ $students->count() }}
    </div>

    @if($students->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>LRN Number</th>
                    <th>Student Name</th>
                    <th>Grade Level</th>
                    <th>Section</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr class="student-row">
                    <td>{{ $student->lrn_number ?? 'N/A' }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->gradeLevel->name ?? 'N/A' }}</td>
                    <td>{{ $student->section->name ?? 'N/A' }}</td>
                    <td>{{ $student->email ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            No students found for this report.
        </div>
    @endif

    <div class="footer">
        This document is system-generated and does not require a signature.<br>
        Generated on {{ now()->format('F j, Y \a\t g:i A') }}
    </div>
</body>
</html>
