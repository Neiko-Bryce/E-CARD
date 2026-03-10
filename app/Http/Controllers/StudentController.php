<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Subject;
use App\Models\GradeLevel;
use App\Models\Section;
use App\Models\Track;
use App\Models\Strand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['subjects', 'user', 'gradeLevel', 'section', 'track', 'strand'])
            ->orderBy('created_at', 'desc')
            ->get();

        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->active()->get();
        $subjects = Subject::with('gradeLevel')->orderBy('subject_name')->get();
        $tracks = \App\Models\Track::with('strands')->active()->get();
        $strands = \App\Models\Strand::with('track')->active()->get();

        return view('admin.enrollment', compact('students', 'gradeLevels', 'sections', 'subjects', 'tracks', 'strands'));
    }

    public function create()
    {
        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->active()->get();
        $subjects = Subject::with('gradeLevel')->orderBy('subject_name')->get();

        return view('admin.enrollment', compact('gradeLevels', 'sections', 'subjects'));
    }

    public function store(Request $request)
    {
        try {
            // Get grade level name to check if it's senior high
            $gradeLevel = GradeLevel::find($request->grade_level_id);
            $isSeniorHigh = $gradeLevel && (str_contains($gradeLevel->name, '11') || str_contains($gradeLevel->name, '12'));

            $validationRules = [
                'lrn_number' => 'required|unique:students,lrn_number',
                'name' => 'required|max:255',
                'email' => 'required|email|unique:users,email',
                'bdate' => 'required|date',
                'sex' => 'required|in:male,female',
                'address' => 'required|max:500',
                'grade_level_id' => 'required|exists:grade_level,id',
                'section_id' => 'required|exists:sections,id',
                'school_year' => 'required|string|max:9',
                'semester' => 'required|in:first,second',
                'phone_number' => 'nullable|max:20',
                'password' => 'required|string|min:8|confirmed',
            ];

            // Only require track and strand for senior high
            if ($isSeniorHigh) {
                $validationRules['track_id'] = 'required|exists:tracks,id';
                $validationRules['strand_id'] = 'required|exists:strands,id';
            }

            $request->validate($validationRules);

            // Create user account
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'Student',
                'email_verified_at' => now(),
            ]);

            // Prepare student data
            $studentData = [
                'lrn_number' => $request->lrn_number,
                'name' => $request->name,
                'bdate' => $request->bdate,
                'sex' => $request->sex,
                'email' => $request->email,
                'address' => $request->address,
                'grade_level_id' => $request->grade_level_id,
                'section_id' => $request->section_id,
                'school_year' => $request->school_year,
                'semester' => $request->semester,
                'phone_number' => $request->phone_number,
                'role' => 'Student',
                'password' => Hash::make($request->password),
            ];

            // Add track and strand only for senior high
            if ($isSeniorHigh) {
                $studentData['track_id'] = $request->track_id;
                $studentData['strand_id'] = $request->strand_id;
            }

            // Create student profile
            $student = Student::create($studentData);

            // Rest of your code remains the same...
            // Automatically enroll student in subjects
            $subjects = Subject::where('grade_level_id', $request->grade_level_id)
                ->where('semester', $request->semester)
                ->get();

            if ($subjects->count() > 0) {
                $student->subjects()->sync($subjects->pluck('id'));
            }

            $semesterText = $request->semester === 'first' ? 'first semester' : 'second semester';
            $subjectCount = $subjects->count();
            $gradeLevelName = GradeLevel::find($request->grade_level_id)->name;

            // Add track/strand info to success message for senior high
            $trackStrandInfo = '';
            if ($isSeniorHigh) {
                $trackName = \App\Models\Track::find($request->track_id)->name;
                $strandName = \App\Models\Strand::find($request->strand_id)->name;
                $trackStrandInfo = " Track: {$trackName}, Strand: {$strandName}.";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Student enrolled successfully for {$semesterText}!{$trackStrandInfo} " .
                            ($subjectCount > 0 ?
                                "Automatically enrolled in {$subjectCount} subjects for {$gradeLevelName}." :
                                "No subjects available for {$gradeLevelName} this semester.")
                ]);
            }

            return redirect()->route('admin.enrollment')
                ->with('success', 'Student enrolled successfully for ' . $semesterText . '!' . $trackStrandInfo . ' ' .
                    ($subjectCount > 0 ?
                        "Automatically enrolled in {$subjectCount} subjects for {$gradeLevelName}." :
                        "No subjects available for {$gradeLevelName} this semester."));

        } catch (\Exception $e) {
            \Log::error('Error enrolling student: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error enrolling student: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error enrolling student: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Student $student)
    {
        $student->load(['subjects', 'user', 'gradeLevel', 'section']);
        return view('admin.viewstudent', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load(['subjects', 'user', 'gradeLevel', 'section']);
        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->active()->get();
        $subjects = Subject::with('gradeLevel')->orderBy('subject_name')->get();

        return view('admin.students.edit', compact('student', 'gradeLevels', 'sections', 'subjects'));
    }

    public function update(Request $request, Student $student)
{
    // Simple email validation - check if user exists first
    $emailRule = 'required|email';
    if ($student->user && $student->user->id) {
        $emailRule .= '|unique:users,email,' . $student->user->id;
    } else {
        $emailRule .= '|unique:users,email';
    }

    $request->validate([
        'lrn_number' => 'required|unique:students,lrn_number,' . $student->id,
        'name' => 'required|max:255',
        'email' => $emailRule,
        'bdate' => 'required|date',
        'sex' => 'required|in:male,female',
        'address' => 'required|max:500',
        'grade_level_id' => 'required|exists:grade_level,id',
        'section_id' => 'required|exists:sections,id',
        'school_year' => 'required|string|max:9',
        'semester' => 'required|in:first,second',
        'phone_number' => 'nullable|max:20',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    try {
        // Update student profile FIRST
        $student->update([
            'lrn_number' => $request->lrn_number,
            'name' => $request->name,
            'bdate' => $request->bdate,
            'sex' => $request->sex,
            'email' => $request->email,
            'address' => $request->address,
            'grade_level_id' => $request->grade_level_id,
            'section_id' => $request->section_id,
            'school_year' => $request->school_year,
            'semester' => $request->semester,
            'phone_number' => $request->phone_number,
        ]);

        // Update user account if exists
        if ($student->user) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            // Update password if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $student->user->update($userData);
        }

        // Update subjects based on new grade level and semester
        $subjects = Subject::where('grade_level_id', $request->grade_level_id)
            ->where('semester', $request->semester)
            ->get();

        if ($subjects->count() > 0) {
            $student->subjects()->sync($subjects->pluck('id'));
        }

        return redirect()->route('admin.enrollment')
            ->with('success', 'Student updated successfully!');

    } catch (\Exception $e) {
        \Log::error('Error updating student: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Error updating student: ' . $e->getMessage())
            ->withInput();
    }


}


    public function destroy(Student $student)
    {
        // Delete user account if exists
        if ($student->user) {
            $student->user->delete();
        }

        // Delete student record
        $student->delete();

        return redirect()->route('admin.enrollment')
            ->with('success', 'Student deleted successfully!');
    }

    public function getStudentData(Student $student)
{
    $student->load(['subjects', 'user', 'gradeLevel', 'section', 'track', 'strand']);

    return response()->json([
        'id' => $student->id,
        'lrn_number' => $student->lrn_number,
        'name' => $student->name,
        'bdate' => $student->bdate,
        'sex' => $student->sex,
        'email' => $student->email,
        'address' => $student->address,
        'grade_level_id' => $student->grade_level_id,
        'section_id' => $student->section_id,
        'school_year' => $student->school_year,
        'semester' => $student->semester,
        'phone_number' => $student->phone_number,
        'track_id' => $student->track_id,
        'strand_id' => $student->strand_id,
        'subject_ids' => $student->subjects->pluck('id')->toArray(),
        'section' => $student->section ? [
            'id' => $student->section->id,
            'name' => $student->section->name,
            'code' => $student->section->code
        ] : null,
        'track' => $student->track ? [
            'id' => $student->track->id,
            'name' => $student->track->name
        ] : null,
        'strand' => $student->strand ? [
            'id' => $student->strand->id,
            'name' => $student->strand->name,
            'code' => $student->strand->code
        ] : null
    ]);
}

    // AJAX method to get sections by grade level
    public function getSectionsByGradeLevel($gradeLevelId)
    {
        try {
            $sections = Section::where('grade_level_id', $gradeLevelId)
                ->active()
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'room_number']);

            return response()->json($sections);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    // AJAX method to get subjects by grade level
    public function getSubjectsByGradeLevel($gradeLevelId)
    {
        try {
            $subjects = Subject::where('grade_level_id', $gradeLevelId)
                ->with('gradeLevel:id,name')
                ->orderBy('subject_name')
                ->get(['id', 'subject_code', 'subject_name', 'grade_level_id']);

            return response()->json($subjects);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    public function print(Student $student)
    {
        $student->load(['subjects', 'user', 'gradeLevel', 'section']);
        return view('admin.printEnrollment', compact('student'));
    }

    protected $casts = [
        'section_id' => 'string',
    ];
}
