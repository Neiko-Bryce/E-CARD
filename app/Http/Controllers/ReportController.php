<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Section;
use App\Models\GradeLevel;
use App\Models\Track;
use App\Models\Strand;
use App\Models\Subject;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StudentsExport;
use App\Exports\TeachersExport;
use App\Exports\SectionsExport;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'totalSections' => Section::count(),
            'totalGradeLevels' => GradeLevel::count(),
            'totalTracks' => Track::count(),
            'totalStrands' => Strand::count(),
        ];

        return view('admin.reports', array_merge($stats, [
            'gradeLevels' => GradeLevel::active()->orderBy('order')->get(),
            'sections' => Section::with('gradeLevel')->orderBy('name')->get(),
            'tracks' => Track::all(),
            'strands' => Strand::all(),
        ]));
    }

    // STUDENT REPORTS
    public function students(Request $request)
    {
        $query = Student::with(['gradeLevel', 'section', 'track', 'strand', 'user'])
            ->orderBy('name');

        // Apply filters
        if ($request->filled('grade_level')) {
            $query->where('grade_level_id', $request->grade_level);
        }

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->filled('track_id')) {
            $query->where('track_id', $request->track_id);
        }

        if ($request->filled('strand_id')) {
            $query->where('strand_id', $request->strand_id);
        }

        $students = $query->get();

        // PDF Export
        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('admin.reports.pdf.students', [
                'students' => $students,
                'filters' => $request->all(),
                'gradeLevels' => GradeLevel::all(),
                'sections' => Section::all(),
                'tracks' => Track::all(),
                'strands' => Strand::all(),
                'title' => 'Students Master List',
                'generatedAt' => now()->format('F d, Y h:i A')
            ])->setPaper('a4', 'landscape');

            return $pdf->download('students-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            return (new StudentsExport($request->all()))->download('students-' . now()->format('Y-m-d') . '.xlsx');
        }

        return view('admin.reports.students', [
            'students' => $students,
            'gradeLevels' => GradeLevel::all(),
            'sections' => Section::all(),
            'tracks' => Track::all(),
            'strands' => Strand::all(),
            'filters' => $request->all()
        ]);
    }

    // TEACHER REPORTS
    public function teachers(Request $request)
    {
        $query = Teacher::with(['user', 'subjects', 'advisedSections'])
            ->orderBy('name');

        // Apply filters
        if ($request->filled('has_subjects')) {
            if ($request->has_subjects == '1') {
                $query->whereHas('subjects');
            } else {
                $query->whereDoesntHave('subjects');
            }
        }

        if ($request->filled('has_sections')) {
            if ($request->has_sections == '1') {
                $query->whereHas('advisedSections');
            } else {
                $query->whereDoesntHave('advisedSections');
            }
        }

        $teachers = $query->get();

        // PDF Export
        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('admin.reports.pdf.teachers', [
                'teachers' => $teachers,
                'filters' => $request->all(),
                'title' => 'Teachers Directory',
                'generatedAt' => now()->format('F d, Y h:i A')
            ])->setPaper('a4', 'landscape');

            return $pdf->download('teachers-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            return (new TeachersExport($request->all()))->download('teachers-' . now()->format('Y-m-d') . '.xlsx');
        }

        return view('admin.reports.teachers', [
            'teachers' => $teachers,
            'filters' => $request->all()
        ]);
    }

    // SECTION REPORTS
    public function sections(Request $request)
    {
        $sections = Section::with(['gradeLevel', 'adviser', 'students'])
            ->orderBy('grade_level_id')
            ->orderBy('name')
            ->get();

        // PDF Export
        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('admin.reports.pdf.sections', [
                'sections' => $sections,
                'title' => 'Sections Master List',
                'generatedAt' => now()->format('F d, Y h:i A')
            ])->setPaper('a4', 'landscape');

            return $pdf->download('sections-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            return (new SectionsExport())->download('sections-' . now()->format('Y-m-d') . '.xlsx');
        }

        return view('admin.reports.sections', [
            'sections' => $sections
        ]);
    }

    // ENROLLMENT SUMMARY
    public function enrollmentSummary(Request $request)
    {
        $enrollmentByGrade = GradeLevel::withCount(['students', 'sections'])
            ->get()
            ->map(function($grade) {
                return [
                    'grade_level' => $grade->name,
                    'student_count' => $grade->students_count,
                    'section_count' => $grade->sections_count,
                    'average_per_section' => $grade->sections_count > 0 ?
                        round($grade->students_count / $grade->sections_count, 1) : 0
                ];
            });

        $enrollmentByTrack = Track::withCount('students')->get();
        $enrollmentByGender = Student::selectRaw('sex, COUNT(*) as count')
            ->groupBy('sex')
            ->get();

        // PDF Export
        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('admin.reports.pdf.enrollment-summary', [
                'enrollmentByGrade' => $enrollmentByGrade,
                'enrollmentByTrack' => $enrollmentByTrack,
                'enrollmentByGender' => $enrollmentByGender,
                'totalStudents' => Student::count(),
                'totalSections' => Section::count(),
                'title' => 'Enrollment Summary Report',
                'generatedAt' => now()->format('F d, Y h:i A')
            ])->setPaper('a4', 'portrait');

            return $pdf->download('enrollment-summary-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('admin.reports.enrollment-summary', [
            'enrollmentByGrade' => $enrollmentByGrade,
            'enrollmentByTrack' => $enrollmentByTrack,
            'enrollmentByGender' => $enrollmentByGender,
            'totalStudents' => Student::count(),
            'totalSections' => Section::count(),
        ]);
    }

    // SECTION STUDENTS REPORT
    public function sectionStudents(Section $section)
    {
        $students = $section->students()
            ->with(['gradeLevel', 'track', 'strand', 'user'])
            ->orderBy('name')
            ->get();

        $pdf = PDF::loadView('admin.reports.pdf.section-students', [
            'section' => $section,
            'students' => $students,
            'title' => $section->name . ' Student Roster',
            'generatedAt' => now()->format('F d, Y h:i A')
        ])->setPaper('a4', 'portrait');

        return $pdf->download('section-' . $section->name . '-students-' . now()->format('Y-m-d') . '.pdf');
    }

    // QUICK EXPORTS
    public function export($type)
    {
        switch ($type) {
            case 'students':
                return (new StudentsExport())->download('students-' . now()->format('Y-m-d') . '.xlsx');
            case 'teachers':
                return (new TeachersExport())->download('teachers-' . now()->format('Y-m-d') . '.xlsx');
            case 'sections':
                return (new SectionsExport())->download('sections-' . now()->format('Y-m-d') . '.xlsx');
            default:
                return redirect()->back()->with('error', 'Invalid export type');
        }
    }

    // STATISTICS API
    public function getStatistics()
    {
        return response()->json([
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'totalSections' => Section::count(),
            'totalGradeLevels' => GradeLevel::count(),
            'totalTracks' => Track::count(),
            'totalStrands' => Strand::count(),
        ]);
    }

    // GET SECTIONS BY GRADE LEVEL (AJAX)
    public function getSectionsByGradeLevel($gradeLevelId)
    {
        $sections = Section::where('grade_level_id', $gradeLevelId)
            ->orderBy('name')
            ->get();

        return response()->json($sections);
    }

    // GET STRANDS BY TRACK (AJAX)
    public function getStrandsByTrack($trackId)
    {
        $strands = Strand::where('track_id', $trackId)
            ->orderBy('name')
            ->get();

        return response()->json($strands);
    }
}
