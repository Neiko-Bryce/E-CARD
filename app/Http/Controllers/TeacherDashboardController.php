<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class TeacherDashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return view('teacher.dashboard')
                ->with('subjects', collect())
                ->with('error', 'Your teacher profile was not found. Please contact the administrator.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get advisory sections count for the dashboard
        $advisedSections = Section::where('adviser_id', $teacher->id)->get();
        $totalAdvisorySections = $advisedSections->count();

        // Calculate total students in advisory sections for current semester
        $totalAdvisoryStudents = 0;
        $sectionIds = $advisedSections->pluck('id')->toArray();

        if (!empty($sectionIds)) {
            $totalAdvisoryStudents = Student::whereIn('section_id', $sectionIds)
                ->where('semester', $currentSemester)
                ->count();
        }

        // Get the teacher's subjects for current semester with students count
        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with(['gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Manually add students_count to each subject for current semester
        $subjects->each(function ($subject) use ($currentSemester) {
            $subject->students_count = DB::table('student_subject')
                ->join('students', 'student_subject.student_id', '=', 'students.id')
                ->where('student_subject.subject_id', $subject->id)
                ->where('students.semester', $currentSemester)
                ->count();
        });

        // Calculate total statistics for current semester
        $totalStudents = $subjects->sum('students_count');
        $totalSubjects = $subjects->count();

        // If a specific subject is selected, load its students for current semester
        $selectedSubjectId = $request->get('subject_id');
        $selectedSubject = null;
        $filteredStudents = collect();

        if ($selectedSubjectId) {
            $selectedSubject = $subjects->firstWhere('id', $selectedSubjectId);
            if ($selectedSubject) {
                $filteredStudents = Student::whereHas('subjects', function($query) use ($selectedSubjectId) {
                    $query->where('subjects.id', $selectedSubjectId);
                })
                ->where('semester', $currentSemester)
                ->with(['gradeLevel', 'section'])
                ->orderBy('name')
                ->get();
            }
        }

        return view('teacher.dashboard', compact(
            'subjects',
            'selectedSubjectId',
            'selectedSubject',
            'filteredStudents',
            'totalAdvisorySections',
            'totalAdvisoryStudents',
            'totalStudents',
            'totalSubjects',
            'currentSemester'
        ));
    }

    public function subjects(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return view('teacher.t-subjects')
                ->with('subjects', collect())
                ->with('error', 'Your teacher profile was not found. Please contact the administrator.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with('gradeLevel')
            ->get();

         // Calculate statistics for both semesters
        $allSubjects = $teacher->subjects()->with('gradeLevel')->get();
        $firstSemesterCount = $allSubjects->where('semester', 'first')->count();
        $secondSemesterCount = $allSubjects->where('semester', 'second')->count();
        $totalSubjects = $allSubjects->count();

        return view('teacher.t-subjects', compact(
            'subjects',
            'currentSemester',
            'firstSemesterCount',
            'secondSemesterCount',
            'totalSubjects'
        ));
    }

    public function enrolledStudents(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get the teacher's subjects for current semester
        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with(['gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Manually add students_count to each subject for current semester
        $subjects->each(function ($subject) use ($currentSemester) {
            $subject->students_count = DB::table('student_subject')
                ->join('students', 'student_subject.student_id', '=', 'students.id')
                ->where('student_subject.subject_id', $subject->id)
                ->where('students.semester', $currentSemester)
                ->count();
        });

        // If a specific subject is selected, load its students for current semester
        $selectedSubjectId = $request->get('subject_id');
        $selectedSubject = null;
        $filteredStudents = collect();

        if ($selectedSubjectId) {
            $selectedSubject = $subjects->firstWhere('id', $selectedSubjectId);
            if ($selectedSubject) {
                $filteredStudents = Student::whereHas('subjects', function($query) use ($selectedSubjectId) {
                    $query->where('subjects.id', $selectedSubjectId);
                })
                ->where('semester', $currentSemester)
                ->with(['gradeLevel', 'section'])
                ->orderBy('name')
                ->get();
            }
        }

        return view('teacher.enrolled-students', compact(
            'subjects',
            'selectedSubjectId',
            'selectedSubject',
            'filteredStudents',
            'currentSemester'
        ));
    }

    public function grades(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get ALL subjects for the teacher (both semesters) for the dropdown
        $allSubjects = $teacher->subjects()
            ->with(['gradeLevel'])
            ->orderBy('semester')
            ->orderBy('subject_name')
            ->get();

        // Get subjects for current semester only for display
        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with(['gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Calculate statistics for both semesters
        $firstSemesterCount = $allSubjects->where('semester', 'first')->count();
        $secondSemesterCount = $allSubjects->where('semester', 'second')->count();

        // Selected subject and grading period
        $selectedSubjectId = $request->get('subject_id');
        $selectedPeriod = $request->get('period', 'First Quarter');
        $selectedSubject = null;
        $students = collect();

        if ($selectedSubjectId) {
            $selectedSubject = $allSubjects->firstWhere('id', $selectedSubjectId);
            if ($selectedSubject) {
                // FIXED: Load students based on the SUBJECT'S semester, not the current view semester
                $students = $selectedSubject->students()
                    ->where('semester', $selectedSubject->semester) // Use subject's semester, not current view
                    ->with(['grades' => function($query) use ($selectedSubjectId, $teacher, $selectedPeriod) {
                        $query->where('subject_id', $selectedSubjectId)
                            ->where('teacher_id', $teacher->id)
                            ->where('period', $selectedPeriod);
                    }])
                    ->with(['gradeLevel', 'section'])
                    ->orderBy('name')
                    ->get();
            }
        }

        // Available grading periods
        $gradingPeriods = [
            'First Quarter',
            'Second Quarter',
            'Third Quarter',
            'Fourth Quarter',
            'Final Grade'
        ];

        return view('teacher.t-grades', compact(
            'subjects',
            'allSubjects',
            'selectedSubjectId',
            'selectedSubject',
            'students',
            'selectedPeriod',
            'gradingPeriods',
            'currentSemester',
            'firstSemesterCount',
            'secondSemesterCount'
        ));
    }

    public function storeGrades(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'period' => 'required|string',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.grade' => 'nullable|numeric|min:0|max:100',
        ]);

        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found.');
        }

        try {
            foreach ($request->grades as $gradeData) {
                if (isset($gradeData['grade']) && $gradeData['grade'] !== '') {
                    Grade::updateOrCreate(
                        [
                            'student_id' => $gradeData['student_id'],
                            'subject_id' => $request->subject_id,
                            'teacher_id' => $teacher->id,
                            'period' => $request->period,
                        ],
                        [
                            'grade' => $gradeData['grade'],
                            'grading_date' => now(),
                            'remarks' => $gradeData['remarks'] ?? null,
                        ]
                    );
                } else {
                    // Remove grade if empty
                    Grade::where([
                        'student_id' => $gradeData['student_id'],
                        'subject_id' => $request->subject_id,
                        'teacher_id' => $teacher->id,
                        'period' => $request->period,
                    ])->delete();
                }
            }

            return redirect()->back()
                ->with('success', 'Grades saved successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error saving grades: ' . $e->getMessage());
        }
    }

    public function clearGrades(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'period' => 'required|string',
        ]);

        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'Teacher not found.'
            ], 404);
        }

        // Verify the subject belongs to this teacher
        $subject = $teacher->subjects()->find($request->subject_id);
        if (!$subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found or you do not have permission to clear grades for this subject.'
            ], 403);
        }

        try {
            // Get count before deletion for logging
            $gradesCount = Grade::where('subject_id', $request->subject_id)
                ->where('teacher_id', $teacher->id)
                ->where('period', $request->period)
                ->count();

            // Clear all grades for this subject and period
            $deletedCount = Grade::where('subject_id', $request->subject_id)
                ->where('teacher_id', $teacher->id)
                ->where('period', $request->period)
                ->delete();

            // Log the action
            \Log::info("Grades cleared by teacher {$teacher->id} for subject {$request->subject_id}, period {$request->period}. Deleted {$deletedCount} records.");

            return response()->json([
                'success' => true,
                'message' => 'Grades cleared successfully!',
                'deleted_count' => $deletedCount,
                'grades_count_before' => $gradesCount
            ]);

        } catch (\Exception $e) {
            \Log::error("Error clearing grades: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error clearing grades: ' . $e->getMessage()
            ], 500);
        }
    }

    public function advisory(Request $request)
        {
            $user = Auth::user();
            $teacher = Teacher::where('email', $user->email)->first();

            if (!$teacher) {
                return redirect()->route('teacher.dashboard')
                    ->with('error', 'Teacher profile not found.');
            }

            // Get current semester from request or use default
            $currentSemester = $request->get('semester', 'first');

            // Get the sections where this teacher is assigned as adviser
            $advisedSections = Section::where('adviser_id', $teacher->id)
                ->with(['gradeLevel'])
                ->get();

            // Get statistics - count ALL students across all semesters
            $totalStudents = 0;
            $totalSections = $advisedSections->count();

            // Load ALL students for each section (regardless of semester)
            foreach ($advisedSections as $section) {
                $allSectionStudents = Student::where('section_id', $section->id)
                    ->orderBy('name')
                    ->get();

                $section->setRelation('all_students', $allSectionStudents);

                // Also load students for current semester filter
                $currentSemesterStudents = $allSectionStudents;
                if ($currentSemester !== 'all') {
                    $currentSemesterStudents = $allSectionStudents->where('semester', $currentSemester);
                }

                $section->setRelation('students', $currentSemesterStudents);
                $totalStudents += $allSectionStudents->count(); // Count ALL students for total
            }

            return view('teacher.t-advisory', compact(
                'advisedSections',
                'totalStudents',
                'totalSections',
                'teacher',
                'currentSemester'
            ));
        }

    public function getStudentReportCard($studentId)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get student with related data
        $student = Student::with(['gradeLevel', 'section', 'subjects'])
            ->find($studentId);

        if (!$student) {
            return redirect()->route('teacher.t-advisory')
                ->with('error', 'Student not found.');
        }

        // Verify that the student is in one of the teacher's advisory sections
        $advisedSections = Section::where('adviser_id', $teacher->id)->pluck('id');
        if (!in_array($student->section_id, $advisedSections->toArray())) {
            return redirect()->route('teacher.t-advisory')
                ->with('error', 'You are not the adviser of this student.');
        }

        // Get all subjects the student is enrolled in
        $subjects = $student->subjects;

        // Get grades for all subjects across all periods
        $subjectGrades = [];
        $finalGrades = [];
        $gradingPeriods = ['First Quarter', 'Second Quarter', 'Third Quarter', 'Fourth Quarter'];

        foreach ($subjects as $subject) {
            $grades = [];
            foreach ($gradingPeriods as $period) {
                $grade = Grade::where('student_id', $studentId)
                    ->where('subject_id', $subject->id)
                    ->where('period', $period)
                    ->first();

                $grades[$period] = $grade ? $grade->grade : null;
            }

            $subjectGrades[$subject->id] = $grades;

            // Calculate final grade (average of all quarters)
            $validGrades = array_filter($grades);
            $finalGrades[$subject->id] = !empty($validGrades) ? array_sum($validGrades) / count($validGrades) : null;
        }

        // Calculate overall average
        $validFinalGrades = array_filter($finalGrades);
        $averageGrade = !empty($validFinalGrades) ? array_sum($validFinalGrades) / count($validFinalGrades) : null;

        // Get core values
        $coreValues = \App\Models\CoreValue::ordered()->get();

        // Get existing core value assessments for this student
        $studentCoreValues = \App\Models\StudentCoreValue::where('student_id', $studentId)
            ->pluck('rating', 'core_value_id')
            ->toArray();

        // Get existing report data
        $studentReport = \App\Models\StudentReport::where('student_id', $studentId)->first();

        return view('teacher.t-report-card', compact(
            'student',
            'subjects',
            'subjectGrades',
            'finalGrades',
            'averageGrade',
            'coreValues',
            'studentCoreValues',
            'studentReport',
            'teacher'
        ));
    }
    // NEW METHOD: Print Report Card
    public function printCard($studentId)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get student with related data
        $student = Student::with(['gradeLevel', 'section', 'subjects'])
            ->find($studentId);

        if (!$student) {
            return redirect()->route('teacher.t-advisory')
                ->with('error', 'Student not found.');
        }

        // Verify that the student is in one of the teacher's advisory sections
        $advisedSections = Section::where('adviser_id', $teacher->id)->pluck('id');
        if (!in_array($student->section_id, $advisedSections->toArray())) {
            return redirect()->route('teacher.t-advisory')
                ->with('error', 'You are not the adviser of this student.');
        }

        // Get all subjects the student is enrolled in
        $subjects = $student->subjects()->with(['gradeLevel'])->get();

        // Get grades for all subjects across all periods
        $subjectGrades = [];
        $finalGrades = [];
        $gradingPeriods = ['First Quarter', 'Second Quarter', 'Third Quarter', 'Fourth Quarter'];

        foreach ($subjects as $subject) {
            $grades = [];
            foreach ($gradingPeriods as $period) {
                $grade = Grade::where('student_id', $studentId)
                    ->where('subject_id', $subject->id)
                    ->where('period', $period)
                    ->first();

                $grades[$period] = $grade ? $grade->grade : null;
            }

            $subjectGrades[$subject->id] = $grades;

            // Calculate final grade (average of all quarters)
            $validGrades = array_filter($grades);
            $finalGrades[$subject->id] = !empty($validGrades) ? array_sum($validGrades) / count($validGrades) : null;
        }

        // Calculate overall average
        $validFinalGrades = array_filter($finalGrades);
        $averageGrade = !empty($validFinalGrades) ? array_sum($validFinalGrades) / count($validFinalGrades) : null;

        // Get core values
        $coreValues = \App\Models\CoreValue::ordered()->get();

        // Get existing core value assessments for this student - Get the LATEST/SUBMITTED rating
        $studentCoreValuesCollection = \App\Models\StudentCoreValue::where('student_id', $studentId)->get();

        $studentCoreValues = [];
        foreach ($studentCoreValuesCollection as $coreValueRecord) {
            // Store by core_value_id => rating (the submitted rating)
            $studentCoreValues[$coreValueRecord->core_value_id] = $coreValueRecord->rating;
        }

        // Get existing report data (adviser comments)
        $studentReport = \App\Models\StudentReport::where('student_id', $studentId)->first();

        return view('teacher.print_card', compact(
            'student',
            'subjects',
            'subjectGrades',
            'finalGrades',
            'averageGrade',
            'coreValues',
            'studentCoreValues',
            'studentReport',
            'teacher'
        ));
    }

    public function storeCoreValues(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'core_values' => 'required|array',
            'core_values.*' => 'required|in:AD,SO,RO,NO',
            'adviser_comments' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found.');
        }

        try {
            // Save core values
            foreach ($request->core_values as $coreValueId => $rating) {
                \App\Models\StudentCoreValue::updateOrCreate(
                    [
                        'student_id' => $request->student_id,
                        'core_value_id' => $coreValueId,
                    ],
                    [
                        'rating' => $rating,
                    ]
                );
            }

            // Save adviser comments
            \App\Models\StudentReport::updateOrCreate(
                [
                    'student_id' => $request->student_id,
                ],
                [
                    'adviser_comments' => $request->adviser_comments,
                    'school_year' => date('Y') . '-' . (date('Y') + 1),
                ]
            );

            return redirect()->back()
                ->with('success', 'Core values assessment saved successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error saving assessment: ' . $e->getMessage());
        }
    }

    public function reports(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get basic statistics for current semester
        $totalSubjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->count();

        // Get unique students across all subjects for current semester
        $subjectIds = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->pluck('subjects.id');

        $totalStudents = DB::table('student_subject')
            ->join('students', 'student_subject.student_id', '=', 'students.id')
            ->whereIn('subject_id', $subjectIds)
            ->where('students.semester', $currentSemester)
            ->distinct()
            ->count('student_id');

        // Get advisory sections count
        $totalAdvisorySections = Section::where('adviser_id', $teacher->id)->count();

        // Calculate total students in advisory sections for current semester
        $totalAdvisoryStudents = 0;
        $advisedSections = Section::where('adviser_id', $teacher->id)->get();

        foreach ($advisedSections as $section) {
            // Explicitly cast section ID to string for PostgreSQL compatibility
            $totalAdvisoryStudents += Student::where('section_id', (string)$section->id)
                ->where('semester', $currentSemester)
                ->count();
        }

        // Get teacher's subjects for current semester for filters
        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with(['gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Handle report generation - check if it's a POST request
        if ($request->isMethod('post') && $request->has('generate_report')) {
            return $this->generateReport($request, $teacher);
        }

        return view('teacher.t-reports', compact(
            'totalSubjects',
            'totalStudents',
            'totalAdvisorySections',
            'totalAdvisoryStudents',
            'subjects',
            'currentSemester'
        ));
    }

    private function generateReport($request, $teacher)
    {
        $reportType = $request->get('report_type');
        $format = $request->get('format', 'pdf');
        $subjectId = $request->get('subject_id');
        $period = $request->get('period', 'First Quarter');
        $currentSemester = $request->get('semester', 'first');

        switch ($reportType) {
            case 'subject-performance':
                return $this->generateSubjectPerformanceReport($teacher, $subjectId, $format, $currentSemester);

            case 'grade-distribution':
                return $this->generateGradeDistributionReport($teacher, $subjectId, $period, $format, $currentSemester);

            case 'student-progress':
                return $this->generateStudentProgressReport($teacher, $format, $currentSemester);

            case 'advisory-summary':
                return $this->generateAdvisorySummaryReport($teacher, $format, $currentSemester);

            case 'batch-report-cards':
                return $this->generateBatchReportCards($teacher, $format, $currentSemester);

            default:
                return redirect()->back()->with('error', 'Invalid report type.');
        }
    }

    private function generateSubjectPerformanceReport($teacher, $subjectId, $format, $currentSemester)
    {
        $subject = $subjectId ? $teacher->subjects()->find($subjectId) : null;
        $subjects = $teacher->subjects()
            ->where('semester', $currentSemester)
            ->with(['gradeLevel'])
            ->get();

        $data = [
            'teacher' => $teacher,
            'subject' => $subject,
            'subjects' => $subjects,
            'title' => 'Subject Performance Report - ' . ucfirst($currentSemester) . ' Semester',
            'currentSemester' => $currentSemester
        ];

        if ($format === 'pdf') {
            $pdf = \PDF::loadView('teacher.reports.subject-performance-pdf', $data);
            return $pdf->download('subject-performance-report-' . $currentSemester . '-' . now()->format('Y-m-d') . '.pdf');
        }

        // For HTML view (preview)
        return view('teacher.t-reports', $data);
    }

    private function generateGradeDistributionReport($teacher, $subjectId, $period, $format, $currentSemester)
    {
        $subject = $teacher->subjects()->find($subjectId);
        if (!$subject) {
            return redirect()->back()->with('error', 'Subject not found.');
        }

        // Get grades for this subject and period for current semester
        $grades = Grade::where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->where('period', $period)
            ->with(['student' => function($query) use ($currentSemester) {
                $query->where('semester', $currentSemester);
            }])
            ->get();

        $data = [
            'teacher' => $teacher,
            'subject' => $subject,
            'period' => $period,
            'grades' => $grades,
            'title' => 'Grade Distribution Report - ' . ucfirst($currentSemester) . ' Semester',
            'currentSemester' => $currentSemester
        ];

        if ($format === 'pdf') {
            $pdf = \PDF::loadView('teacher.reports.grade-distribution-pdf', $data);
            return $pdf->download('grade-distribution-' . $subject->subject_code . '-' . $currentSemester . '-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('teacher.t-reports', $data);
    }

    private function generateStudentProgressReport($teacher, $format, $currentSemester)
    {
        // Use Eloquent instead of raw DB query for better compatibility
        $studentIds = DB::table('student_subject')
            ->join('students', 'student_subject.student_id', '=', 'students.id')
            ->whereIn('subject_id', $teacher->subjects()->where('semester', $currentSemester)->pluck('subjects.id'))
            ->where('students.semester', $currentSemester)
            ->distinct()
            ->pluck('student_id');

        $students = Student::whereIn('id', $studentIds)->get();

        $data = [
            'teacher' => $teacher,
            'students' => $students,
            'title' => 'Student Progress Report - ' . ucfirst($currentSemester) . ' Semester',
            'currentSemester' => $currentSemester
        ];

        if ($format === 'pdf') {
            $pdf = \PDF::loadView('teacher.reports.student-progress-pdf', $data);
            return $pdf->download('student-progress-report-' . $currentSemester . '-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('teacher.t-reports', $data);
    }

    private function generateAdvisorySummaryReport($teacher, $format, $currentSemester)
    {
        $advisedSections = Section::where('adviser_id', $teacher->id)
            ->with(['gradeLevel'])
            ->get();

        // Load students separately to avoid PostgreSQL type issues
        foreach ($advisedSections as $section) {
            // Explicitly cast section ID to string for PostgreSQL compatibility
            $section->students = Student::where('section_id', (string)$section->id)
                ->where('semester', $currentSemester)
                ->get();
        }

        $data = [
            'teacher' => $teacher,
            'advisedSections' => $advisedSections,
            'title' => 'Advisory Class Summary Report - ' . ucfirst($currentSemester) . ' Semester',
            'currentSemester' => $currentSemester
        ];

        if ($format === 'pdf') {
            $pdf = \PDF::loadView('teacher.reports.advisory-summary-pdf', $data);
            return $pdf->download('advisory-summary-' . $currentSemester . '-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('teacher.t-reports', $data);
    }

    private function generateBatchReportCards($teacher, $format, $currentSemester)
    {
        $advisedSections = Section::where('adviser_id', $teacher->id)
            ->with(['gradeLevel'])
            ->get();

        // Load students with their data separately to avoid PostgreSQL issues
        foreach ($advisedSections as $section) {
            // Explicitly cast section ID to string for PostgreSQL compatibility
            $section->students = Student::where('section_id', (string)$section->id)
                ->where('semester', $currentSemester)
                ->with(['subjects', 'grades'])
                ->get();
        }

        $data = [
            'teacher' => $teacher,
            'advisedSections' => $advisedSections,
            'title' => 'Batch Report Cards - ' . ucfirst($currentSemester) . ' Semester',
            'currentSemester' => $currentSemester
        ];

        if ($format === 'pdf') {
            $pdf = \PDF::loadView('teacher.reports.batch-report-cards-pdf', $data);
            return $pdf->download('batch-report-cards-' . $currentSemester . '-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('teacher.t-reports', $data);
    }



    public function gradesReport($subject_id, $period)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.t-grades')
                ->with('error', 'Teacher profile not found.');
        }

        // Get the specific subject (ensuring it belongs to this teacher)
        $subject = $teacher->subjects()
            ->with(['gradeLevel'])
            ->findOrFail($subject_id);

        // Get students for this subject and period (use subject's semester and Grade.period)
        $students = $subject->students()
            ->where('semester', $subject->semester)
            ->with(['grades' => function($query) use ($subject_id, $period, $teacher) {
                $query->where('subject_id', $subject_id)
                    ->where('teacher_id', $teacher->id)
                    ->where('period', $period); // This should be 'period' to match your database
            }])
            ->with(['gradeLevel', 'section']) // Add these to match your main grades method
            ->orderBy('name')
            ->get();

        return view('teacher.gradesreport', compact('teacher', 'subject', 'students', 'period'));
    }


    public function printAdvisory(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get the sections where this teacher is assigned as adviser
        $advisedSections = Section::where('adviser_id', $teacher->id)
            ->with(['gradeLevel'])
            ->get();

        // Get statistics - count ALL students across all semesters
        $totalStudents = 0;
        $totalSections = $advisedSections->count();

        // Load ALL students for each section (regardless of semester)
        foreach ($advisedSections as $section) {
            $allSectionStudents = Student::where('section_id', $section->id)
                ->orderBy('name')
                ->get();

            $section->setRelation('all_students', $allSectionStudents);

            // Also load students for current semester filter
            $currentSemesterStudents = $allSectionStudents;
            if ($currentSemester !== 'all') {
                $currentSemesterStudents = $allSectionStudents->where('semester', $currentSemester);
            }

            $section->setRelation('students', $currentSemesterStudents);
            $totalStudents += $allSectionStudents->count(); // Count ALL students for total
        }

        return view('teacher.printadvisory', compact(
            'advisedSections',
            'totalStudents',
            'totalSections',
            'teacher',
            'currentSemester'
        ));
    }



    public function printAdvisoryWithGrades(Request $request)
    {
        $user = Auth::user();
        $teacher = Teacher::where('email', $user->email)->first();

        if (!$teacher) {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Teacher profile not found.');
        }

        // Get current semester from request or use default
        $currentSemester = $request->get('semester', 'first');

        // Get the sections where this teacher is assigned as adviser
        $advisedSections = Section::where('adviser_id', $teacher->id)
            ->with(['gradeLevel'])
            ->get();

        // Load students with their subjects and grades for each section
        foreach ($advisedSections as $section) {
            // Get students based on current semester filter
            $query = Student::where('section_id', $section->id)
                ->with(['subjects', 'grades', 'gradeLevel', 'track', 'strand'])
                ->orderBy('name');

            if ($currentSemester !== 'all') {
                $query->where('semester', $currentSemester);
            }

            $students = $query->get();

            // For each student, organize their grades by subject
            $students->each(function ($student) {
                // Get all subjects with their grades organized by period
                $student->subjects_with_grades = $student->subjects->map(function ($subject) use ($student) {
                    $subjectGrades = $student->grades->where('subject_id', $subject->id);

                    $gradesByPeriod = [
                        'First Quarter' => $subjectGrades->where('period', 'First Quarter')->first()->grade ?? null,
                        'Second Quarter' => $subjectGrades->where('period', 'Second Quarter')->first()->grade ?? null,
                        'Third Quarter' => $subjectGrades->where('period', 'Third Quarter')->first()->grade ?? null,
                        'Fourth Quarter' => $subjectGrades->where('period', 'Fourth Quarter')->first()->grade ?? null,
                    ];

                    // Calculate final grade (average of available quarters)
                    $validGrades = array_filter($gradesByPeriod);
                    $finalGrade = !empty($validGrades) ? array_sum($validGrades) / count($validGrades) : null;

                    return [
                        'subject' => $subject,
                        'grades' => $gradesByPeriod,
                        'final_grade' => $finalGrade
                    ];
                });

                // Calculate general average
                $validFinalGrades = $student->subjects_with_grades->pluck('final_grade')->filter();
                $student->general_average = $validFinalGrades->isNotEmpty() ? $validFinalGrades->avg() : null;
            });

            $section->setRelation('students', $students);
        }

        return view('teacher.printadvisorySubs&Grades', compact(
            'advisedSections',
            'teacher',
            'currentSemester'
        ));
    }
}
