<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Teacher;
use App\Models\Subject;

class StudentDashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return view('student.dashboard')->with('error', 'Student profile not found.');
        }

        $subjectsCount = $student->subjects()->count();
        $gradeLevel = $student->gradeLevel;
        $section = $student->section;

        // Get all enrolled subjects with teachers and grade level
        $enrolledSubjects = $student->subjects()
            ->with(['teachers', 'gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Add latest grade to each subject
        foreach ($enrolledSubjects as $subject) {
            $subject->latestGrade = Grade::where('student_id', $student->id)
                ->where('subject_id', $subject->id)
                ->orderByRaw("
                    CASE
                        WHEN period = 'Fourth Quarter' THEN 1
                        WHEN period = 'Third Quarter' THEN 2
                        WHEN period = 'Second Quarter' THEN 3
                        WHEN period = 'First Quarter' THEN 4
                        WHEN period = 'Final Grade' THEN 5
                        ELSE 6
                    END
                ")
                ->first();
        }

        // Calculate grade statistics
        $allGrades = Grade::where('student_id', $student->id)->get();
        $totalGrades = $allGrades->count();
        $averageGrade = $allGrades->avg('grade') ?? 0;
        $passingGrades = $allGrades->where('grade', '>=', 75)->count();
        $failingGrades = $allGrades->where('grade', '<', 75)->count();

        return view('student.dashboard', compact(
            'subjectsCount',
            'gradeLevel',
            'section',
            'student',
            'enrolledSubjects',
            'totalGrades',
            'averageGrade',
            'passingGrades',
            'failingGrades'
        ));
    }

    public function subjects()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Student profile not found.');
        }

        // Load subjects with teacher and grade level information
        $subjects = $student->subjects()
            ->with(['teachers', 'gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        return view('student.s-subjects', compact('subjects', 'student'));
    }

    public function teachers()
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Student profile not found.');
        }

        // Get all teachers who teach the student's subjects
        $teachers = Teacher::whereHas('subjects', function($query) use ($student) {
            $query->whereHas('students', function($q) use ($student) {
                $q->where('students.id', $student->id);
            });
        })
        ->with(['subjects' => function($query) use ($student) {
            $query->whereHas('students', function($q) use ($student) {
                $q->where('students.id', $student->id);
            });
        }])
        ->get();

        return view('student.teachers', compact('teachers', 'student'));
    }

    public function grades(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Student profile not found.');
        }

        // Get all subjects the student is enrolled in
        $subjects = $student->subjects()
            ->with(['teachers', 'gradeLevel'])
            ->orderBy('subject_name')
            ->get();

        // Available grading periods
        $gradingPeriods = [
            'All Periods',
            'First Quarter',
            'Second Quarter',
            'Third Quarter',
            'Fourth Quarter',
            'Final Grade'
        ];

        // Get selected filters from request
        $selectedSubjectId = $request->get('subject_id');
        $selectedPeriod = $request->get('period', 'All Periods');

        // Build grades query
        $gradesQuery = Grade::where('student_id', $student->id)
            ->with(['subject', 'teacher']);

        // Filter by subject if selected
        if ($selectedSubjectId && $selectedSubjectId !== '') {
            $gradesQuery->where('subject_id', $selectedSubjectId);
        }

        // Filter by period if not "All Periods"
        if ($selectedPeriod && $selectedPeriod !== 'All Periods') {
            $gradesQuery->where('period', $selectedPeriod);
        }

        // Get grades ordered by subject and custom period order (PostgreSQL compatible)
        $grades = $gradesQuery->orderBy('subject_id')
            ->orderByRaw("
                CASE
                    WHEN period = 'First Quarter' THEN 1
                    WHEN period = 'Second Quarter' THEN 2
                    WHEN period = 'Third Quarter' THEN 3
                    WHEN period = 'Fourth Quarter' THEN 4
                    WHEN period = 'Final Grade' THEN 5
                    ELSE 6
                END
            ")
            ->get();

        // Group grades by subject for the all-subjects view
        $gradesBySubject = $grades->groupBy('subject_id');

        // Calculate statistics
        $totalGrades = $grades->count();
        $averageGrade = $grades->avg('grade') ?? 0;
        $passingGrades = $grades->where('grade', '>=', 75)->count();
        $failingGrades = $grades->where('grade', '<', 75)->count();

        // Get selected subject details
        $selectedSubject = null;
        if ($selectedSubjectId) {
            $selectedSubject = $subjects->firstWhere('id', $selectedSubjectId);
        }

        return view('student.s-grades', compact(
            'student',
            'subjects',
            'grades',
            'gradesBySubject',
            'selectedSubjectId',
            'selectedSubject',
            'selectedPeriod',
            'gradingPeriods',
            'totalGrades',
            'averageGrade',
            'passingGrades',
            'failingGrades'
        ));
    }
}
