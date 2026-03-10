<?php
namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Subject;
use App\Models\GradeLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherSubjectController extends Controller
{
    public function index()
    {
        try {
            // Get teachers with their subjects count and semester info
            $teachers = Teacher::with(['subjects' => function($query) {
                    $query->with('gradeLevel');
                }])
                ->withCount('subjects')
                ->orderBy('name')
                ->get();

            // Get subjects with semester data
            $subjects = Subject::with(['teachers' => function($query) {
                    $query->select('teachers.id', 'teachers.name')->first();
                }, 'gradeLevel'])
                ->withCount('teachers')
                ->orderBy('grade_level_id')
                ->orderBy('semester') // Order by semester
                ->orderBy('subject_name')
                ->get();

            // Get all grade levels for the filter
            $gradeLevels = GradeLevel::active()
                ->orderBy('order')
                ->orderBy('name')
                ->get();

            // Calculate statistics including semester breakdown
            $totalTeachers = Teacher::count();
            $totalSubjects = Subject::count();

            // Semester-specific statistics
            $firstSemesterSubjects = Subject::where('semester', 'first')->count();
            $secondSemesterSubjects = Subject::where('semester', 'second')->count();

            // Check if teacher_subject table exists
            try {
                $totalAssignments = DB::table('teacher_subject')->count();

                // Semester-specific assignments
                $firstSemesterAssignments = DB::table('teacher_subject')
                    ->join('subjects', 'teacher_subject.subject_id', '=', 'subjects.id')
                    ->where('subjects.semester', 'first')
                    ->count();

                $secondSemesterAssignments = DB::table('teacher_subject')
                    ->join('subjects', 'teacher_subject.subject_id', '=', 'subjects.id')
                    ->where('subjects.semester', 'second')
                    ->count();

            } catch (\Exception $e) {
                $totalAssignments = 0;
                $firstSemesterAssignments = 0;
                $secondSemesterAssignments = 0;
            }

            $unassignedSubjects = Subject::doesntHave('teachers')->count();
            $unassignedFirstSemester = Subject::where('semester', 'first')->doesntHave('teachers')->count();
            $unassignedSecondSemester = Subject::where('semester', 'second')->doesntHave('teachers')->count();

            return view('admin.assignteacher', compact(
                'teachers',
                'subjects',
                'gradeLevels',
                'totalTeachers',
                'totalSubjects',
                'totalAssignments',
                'unassignedSubjects',
                'firstSemesterSubjects',
                'secondSemesterSubjects',
                'firstSemesterAssignments',
                'secondSemesterAssignments',
                'unassignedFirstSemester',
                'unassignedSecondSemester'
            ));

        } catch (\Exception $e) {
            \Log::error('Error in TeacherSubjectController index: ' . $e->getMessage());

            // Return empty data with semester stats
            return view('admin.assignteacher', [
                'teachers' => collect(),
                'subjects' => collect(),
                'gradeLevels' => collect(),
                'totalTeachers' => 0,
                'totalSubjects' => 0,
                'totalAssignments' => 0,
                'unassignedSubjects' => 0,
                'firstSemesterSubjects' => 0,
                'secondSemesterSubjects' => 0,
                'firstSemesterAssignments' => 0,
                'secondSemesterAssignments' => 0,
                'unassignedFirstSemester' => 0,
                'unassignedSecondSemester' => 0
            ]);
        }
    }

    // Add a new method to get subjects by semester
    public function getSubjectsBySemester($semester)
    {
        try {
            $subjects = Subject::with(['teachers' => function($query) {
                    $query->select('teachers.id', 'teachers.name')->first();
                }, 'gradeLevel'])
                ->withCount('teachers')
                ->where('semester', $semester)
                ->orderBy('grade_level_id')
                ->orderBy('subject_name')
                ->get();

            return response()->json($subjects);
        } catch (\Exception $e) {
            \Log::error('Error getting subjects by semester: ' . $e->getMessage());
            return response()->json([]);
        }
    }

    // Update the assign method to handle semester validation
    public function assign(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id',
            'semester' => 'sometimes|in:first,second' // Optional semester parameter
        ]);

        $teacher = Teacher::findOrFail($request->teacher_id);

        // Check if any subjects are already assigned to other teachers
        $alreadyAssignedSubjects = Subject::whereIn('id', $request->subject_ids)
            ->whereHas('teachers', function($query) use ($teacher) {
                $query->where('teachers.id', '!=', $teacher->id);
            })
            ->pluck('subject_code')
            ->toArray();

        if (!empty($alreadyAssignedSubjects)) {
            return redirect()->back()
                ->with('error', 'Some subjects are already assigned to other teachers: ' . implode(', ', $alreadyAssignedSubjects))
                ->withInput();
        }

        // Additional check: Prevent assigning same subject in different semesters to same teacher
        $subjectsToAssign = Subject::whereIn('id', $request->subject_ids)->get();

        foreach ($subjectsToAssign as $subject) {
            $sameSubjectDifferentSemester = $teacher->subjects()
                ->where('subject_code', $subject->subject_code)
                ->where('semester', '!=', $subject->semester)
                ->exists();

            if ($sameSubjectDifferentSemester) {
                return redirect()->back()
                    ->with('error', "Teacher already teaches {$subject->subject_code} in another semester!")
                    ->withInput();
            }
        }

        // Sync the subjects (this will add new ones)
        $teacher->subjects()->syncWithoutDetaching($request->subject_ids);

        $semesterCounts = [
            'first' => $subjectsToAssign->where('semester', 'first')->count(),
            'second' => $subjectsToAssign->where('semester', 'second')->count()
        ];

        $successMessage = count($request->subject_ids) . ' subject(s) assigned to teacher successfully!';

        if ($semesterCounts['first'] > 0 && $semesterCounts['second'] > 0) {
            $successMessage .= " ({$semesterCounts['first']} first semester, {$semesterCounts['second']} second semester)";
        } elseif ($semesterCounts['first'] > 0) {
            $successMessage .= " (First semester)";
        } elseif ($semesterCounts['second'] > 0) {
            $successMessage .= " (Second semester)";
        }

        return redirect()->route('admin.assignteacher')
            ->with('success', $successMessage);
    }

    // ... rest of your existing methods (removeSubject) remain the same
    public function removeSubject($teacherId, $subjectId)
    {
        try {
            $teacher = Teacher::findOrFail($teacherId);
            $subject = Subject::findOrFail($subjectId);

            $teacher->subjects()->detach($subjectId);

            $semesterText = $subject->semester === 'first' ? 'first semester' : 'second semester';

            return redirect()->back()
                ->with('success', "Subject removed from teacher successfully! ({$semesterText})");
        } catch (\Exception $e) {
            \Log::error('Error removing subject: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error removing subject from teacher.');
        }
    }
}
