<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #A00028;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #A00028;
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .filters {
            margin: 10px 0;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 5px;
            font-size: 11px;
        }
        .filters strong {
            color: #A00028;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #A00028;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 6px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            margin: 10px 0;
            padding: 10px;
            background: #e8f4f8;
            border-radius: 5px;
            font-size: 11px;
        }
        .school-info {
            margin-bottom: 15px;
            text-align: center;
        }
        .school-info h2 {
            color: #A00028;
            margin: 0;
            font-size: 16px;
        }
        .school-info p {
            margin: 2px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="school-info">
        <h2>BILBAO UYBICO NATIONAL HIGH SCHOOL</h2>
        <p>School Year {{ date('Y') }}-{{ date('Y') + 1 }}</p>
    </div>

    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Generated on: {{ $generatedAt }}</p>

        @if(!empty(array_filter($filters)))
        <div class="filters">
            <strong>FILTERS APPLIED:</strong>
            @if(!empty($filters['grade_level']))
                | Grade Level: {{ $gradeLevels->where('id', $filters['grade_level'])->first()->name ?? 'N/A' }}
            @endif
            @if(!empty($filters['section_id']))
                | Section: {{ $sections->where('id', $filters['section_id'])->first()->name ?? 'N/A' }}
            @endif
            @if(!empty($filters['track_id']))
                | Track: {{ $tracks->where('id', $filters['track_id'])->first()->name ?? 'N/A' }}
            @endif
            @if(!empty($filters['strand_id']))
                | Strand: {{ $strands->where('id', $filters['strand_id'])->first()->name ?? 'N/A' }}
            @endif
        </div>
        @endif
    </div>

    <div class="summary">
        <strong>TOTAL STUDENTS: {{ $students->count() }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>LRN</th>
                <th>STUDENT NAME</th>
                <th>EMAIL</th>
                <th>GRADE LEVEL</th>
                <th>SECTION</th>
                <th>TRACK</th>
                <th>STRAND</th>
                <th>GENDER</th>
                <th>BIRTH DATE</th>
                <th>CONTACT</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->lrn_number ?? 'N/A' }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->gradeLevel->name ?? 'N/A' }}</td>
                <td>{{ $student->section->name ?? 'N/A' }}</td>
                <td>{{ $student->track->name ?? 'N/A' }}</td>
                <td>{{ $student->strand->name ?? 'N/A' }}</td>
                <td>{{ ucfirst($student->sex) }}</td>
                <td>{{ $student->bdate ? $student->bdate->format('m/d/Y') : 'N/A' }}</td>
                <td>{{ $student->phone_number ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="text-align: center; padding: 20px;">
                    No students found matching the selected criteria.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($students->count() > 0)
    <div class="summary">
        <strong>SUMMARY:</strong>
        • Total Students: {{ $students->count() }}
        • Male: {{ $students->where('sex', 'male')->count() }}
        • Female: {{ $students->where('sex', 'female')->count() }}
    </div>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the School Management System</p>
        <p>Generated on: {{ $generatedAt }}</p>
    </div>
</body>
</html>
