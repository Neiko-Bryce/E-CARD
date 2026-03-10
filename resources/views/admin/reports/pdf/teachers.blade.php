<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #A00028; padding-bottom: 10px; }
        .header h1 { color: #A00028; margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }
        .filters { margin: 10px 0; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 11px; }
        .filters strong { color: #A00028; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #A00028; color: white; padding: 8px; text-align: left; font-weight: bold; font-size: 11px; }
        td { padding: 6px; border: 1px solid #ddd; font-size: 10px; }
        tr:nth-child(even) { background: #f9f9f9; }
        .footer { margin-top: 20px; text-align: center; color: #666; font-size: 10px; border-top: 1px solid #ddd; padding-top: 10px; }
        .summary { margin: 10px 0; padding: 10px; background: #e8f4f8; border-radius: 5px; font-size: 11px; }
        .school-info { margin-bottom: 15px; text-align: center; }
        .school-info h2 { color: #A00028; margin: 0; font-size: 16px; }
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
    </div>

    <div class="summary">
        <strong>TOTAL TEACHERS: {{ $teachers->count() }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>TEACHER ID</th>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>SUBJECTS</th>
                <th>ADVISORY CLASS</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $index => $teacher)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $teacher->teacher_id }}</td>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->phone_number ?? 'N/A' }}</td>
                <td>{{ $teacher->subjects->pluck('subject_name')->join(', ') ?: 'None' }}</td>
                <td>{{ $teacher->advisedSections->pluck('name')->join(', ') ?: 'None' }}</td>
                <td>Active</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">No teachers found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Generated automatically by School Management System on {{ $generatedAt }}</p>
    </div>
</body>
</html>
