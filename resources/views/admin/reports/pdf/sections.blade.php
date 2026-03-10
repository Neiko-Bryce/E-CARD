<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #A00028; padding-bottom: 10px; }
        .header h1 { color: #A00028; margin: 0; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #A00028; color: white; padding: 8px; text-align: left; font-weight: bold; }
        td { padding: 6px; border: 1px solid #ddd; }
        .footer { margin-top: 20px; text-align: center; color: #666; font-size: 10px; }
        .school-info { margin-bottom: 15px; text-align: center; }
        .school-info h2 { color: #A00028; margin: 0; font-size: 16px; }
    </style>
</head>
<body>
    <div class="school-info">
        <h2>BILBAO UYBICO NATIONAL HIGH SCHOOL</h2>
        <p>Sections Master List - {{ date('F Y') }}</p>
    </div>

    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Generated on: {{ $generatedAt }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>SECTION</th>
                <th>GRADE LEVEL</th>
                <th>ADVISER</th>
                <th>STUDENTS</th>
                <th>ROOM</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $section)
            <tr>
                <td>{{ $section->name }}</td>
                <td>{{ $section->gradeLevel->name }}</td>
                <td>{{ $section->adviser->name ?? 'No Adviser' }}</td>
                <td>{{ $section->students_count ?? $section->students->count() }}</td>
                <td>{{ $section->room ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on: {{ $generatedAt }}</p>
    </div>
</body>
</html>
