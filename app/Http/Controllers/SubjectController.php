<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\GradeLevel;
use App\Models\Section;
use App\Models\Track;
use App\Models\Strand;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with(['gradeLevel', 'track', 'strand', 'sections']);

        // Apply filters if provided
        if ($request->has('grade_level') && $request->grade_level) {
            $query->where('grade_level_id', $request->grade_level);
        }

        if ($request->has('section') && $request->section) {
            $query->whereHas('sections', function($q) use ($request) {
                $q->where('sections.id', $request->section);
            });
        }
        if ($request->has('semester') && $request->semester) {
        $query->where('semester', $request->semester);
        }

        $subjects = $query->orderBy('grade_level_id')->orderBy('subject_name')->get();
        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->orderBy('name')->get();
        $tracks = Track::active()->orderBy('name')->get();
        $strands = Strand::active()->orderBy('name')->get();

        return view('admin.subjects', compact('subjects', 'gradeLevels', 'sections', 'tracks', 'strands'));
    }

    public function create()
    {
        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->orderBy('name')->get();

        return view('admin.createsubject', compact('gradeLevels', 'sections'));
    }

    public function store(Request $request)
{
    $request->validate([
        'subject_code' => 'required|unique:subjects|max:20',
        'subject_name' => 'required|max:255',
        'subject_type' => 'required|in:core,applied,specialized',
        'grade_level_id' => 'required|exists:grade_level,id',
        'semester' => 'required|in:first,second',
        'track_id' => 'nullable|exists:tracks,id',
        'strand_id' => 'nullable|exists:strands,id',
        'sections' => 'nullable|array',
        'sections.*' => 'exists:sections,id',
        'description' => 'nullable|max:500',
    ]);

    // Create the subject
    $subject = Subject::create([
        'subject_code' => $request->subject_code,
        'subject_name' => $request->subject_name,
        'subject_type' => $request->subject_type,
        'grade_level_id' => $request->grade_level_id,
        'semester' => $request->semester,
        'track_id' => $request->track_id,
        'strand_id' => $request->strand_id,
        'description' => $request->description,

    ]);

    // Sync sections to the pivot table
    if ($request->has('sections')) {
        $subject->sections()->sync($request->sections);
    }

    return redirect()->route('admin.subjects')
        ->with('success', 'Subject created successfully.');
}

    public function show(Subject $subject)
    {
        $subject->load('gradeLevel', 'sections.gradeLevel');
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $gradeLevels = GradeLevel::active()->orderBy('order')->get();
        $sections = Section::with('gradeLevel')->orderBy('name')->get();
        $subject->load('sections');

        return view('admin.editsubject', compact('subject', 'gradeLevels', 'sections'));
    }

    public function update(Request $request, Subject $subject)
{
    $request->validate([
        'subject_code' => 'required|max:20|unique:subjects,subject_code,' . $subject->id,
        'subject_name' => 'required|max:255',
        'subject_type' => 'required|in:core,applied,specialized',
        'grade_level_id' => 'required|exists:grade_level,id',
        'semester' => 'required|in:first,second',
        'sections' => 'nullable|array',
        'sections.*' => 'exists:sections,id',
        'description' => 'nullable|max:500',
    ]);

    $subject->update([
        'subject_code' => $request->subject_code,
        'subject_name' => $request->subject_name,
        'subject_type' => $request->subject_type,
        'grade_level_id' => $request->grade_level_id,
        'semester' => $request->semester,
        'description' => $request->description,
    ]);

    // Sync sections
    if ($request->has('sections')) {
        $subject->sections()->sync($request->sections);
    } else {
        $subject->sections()->detach();
    }

    return redirect()->route('admin.subjects')
        ->with('success', 'Subject updated successfully.');
}

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('admin.subjects')
            ->with('success', 'Subject deleted successfully.');
    }

    // API method to get subjects by grade level
    public function getByGradeLevel($gradeLevelId)
    {
        $subjects = Subject::where('grade_level_id', $gradeLevelId)
            ->orderBy('subject_name')
            ->get();

        return response()->json($subjects);
    }

    // API method to get subjects by grade level and section
    public function getByGradeLevelAndSection($gradeLevelId, $sectionId = null)
    {
        $query = Subject::where('grade_level_id', $gradeLevelId);

        if ($sectionId) {
            $query->whereHas('sections', function($q) use ($sectionId) {
                $q->where('sections.id', $sectionId);
            });
        }

        $subjects = $query->orderBy('subject_name')->get();

        return response()->json($subjects);
    }
}
