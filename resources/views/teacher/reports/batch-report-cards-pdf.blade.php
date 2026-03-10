<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Batch Report Cards</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #A00028; }
        .teacher-info { margin-bottom: 20px; text-align: center; }
        .report-card { border: 2px solid #333; padding: 20px; margin-bottom: 30px; page-break-inside: avoid; }
        .student-header { background: #f5f5f5; padding: 15px; margin: -20px -20px 20px -20px; border-bottom: 1px solid #ddd; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #A00028; color: white; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        .signature-area { margin-top: 40px; display: flex; justify-content: space-between; }
        .signature-line { border-top: 1px solid #333; width: 200px; text-align: center; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Batch Report Cards</div>
    </div>

    <div class="teacher-info">
        <strong>Teacher/Adviser:</strong> {{ $teacher->name }}<br>
        <strong>Generated on:</strong> {{ now()->format('F j, Y') }}
    </div>

    @if($advisedSections->count() > 0)
        @foreach($advisedSections as $section)
            @if($section->students->count() > 0)
                @foreach($section->students as $student)
                <div class="report-card">
                    <div class="student-header">
                        <strong>Student:</strong> {{ $student->name }}<br>
                        <strong>Section:</strong> {{ $section->section_name ?? $section->name ?? 'N/A' }}<br>
                        <strong>Grade Level:</strong> {{ isset($section->gradeLevel) && isset($section->gradeLevel->name) ? $section->gradeLevel->name : 'N/A' }}<br>
                        <strong>School Year:</strong> {{ date('Y') }}-{{ date('Y') + 1 }}
                    </div>

                    @if($student->subjects->count() > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>1st Quarter</th>
                                    <th>2nd Quarter</th>
                                    <th>3rd Quarter</th>
                                    <th>4th Quarter</th>
                                    <th>Final Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->subjects as $subject)
                                <tr>
                                    <td>{{ $subject->subject_name }}</td>
                                    <td>
                                        @php
                                            $grade1 = $student->grades->where('subject_id', $subject->id)->where('period', 'First Quarter')->first();
                                            echo $grade1 ? $grade1->grade : '-';
                                        @endphp
                                    </td>
                                    <td>
                                        @php
                                            $grade2 = $student->grades->where('subject_id', $subject->id)->where('period', 'Second Quarter')->first();
                                            echo $grade2 ? $grade2->grade : '-';
                                        @endphp
                                    </td>
                                    <td>
                                        @php
                                            $grade3 = $student->grades->where('subject_id', $subject->id)->where('period', 'Third Quarter')->first();
                                            echo $grade3 ? $grade3->grade : '-';
                                        @endphp
                                    </td>
                                    <td>
                                        @php
                                            $grade4 = $student->grades->where('subject_id', $subject->id)->where('period', 'Fourth Quarter')->first();
                                            echo $grade4 ? $grade4->grade : '-';
                                        @endphp
                                    </td>
                                    <td>
                                        @php
                                            $grades = [$grade1->grade ?? null, $grade2->grade ?? null, $grade3->grade ?? null, $grade4->grade ?? null];
                                            $validGrades = array_filter($grades);
                                            echo !empty($validGrades) ? round(array_sum($validGrades) / count($validGrades), 2) : '-';
                                        @endphp
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div style="text-align: center; color: #666; font-style: italic; padding: 20px;">
                            No subjects enrolled.
                        </div>
                    @endif

                    <div class="signature-area">
                        <div class="signature-line">
                            Parent's Signature
                        </div>
                        <div class="signature-line">
                            Adviser's Signature
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        @endforeach
    @else
        <div style="text-align: center; color: #666; font-style: italic; padding: 40px;">
            No advisory sections assigned.
        </div>
    @endif

    <div class="footer">
        Report cards generated automatically on {{ now()->format('F j, Y \a\t g:i A') }}
    </div>
</body>
</html>
