<?php

namespace App\Http\Controllers;

use App\Models\GradeLevel;
use App\Models\Section;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdviserAssignmentController extends Controller
{
    public function index()
    {
        try {
            // Get teachers with their advised sections count
            $teachers = Teacher::with(['advisedSections.gradeLevel', 'user'])
                ->withCount('advisedSections')
                ->orderBy('name')
                ->get();

            // Get grade levels with sections and advisers
            $gradeLevels = GradeLevel::with(['sections' => function($query) {
                    $query->with('adviser')->orderBy('name');
                }])
                ->active()
                ->orderBy('order')
                ->get();

            // Calculate statistics
            $totalTeachers = Teacher::count();
            $totalSections = Section::count();
            $sectionsWithAdviser = Section::whereNotNull('adviser_id')->count();
            $sectionsWithoutAdviser = Section::whereNull('adviser_id')->count();

            return view('admin.assignadviser', compact(
                'teachers',
                'gradeLevels',
                'totalTeachers',
                'totalSections',
                'sectionsWithAdviser',
                'sectionsWithoutAdviser'
            ));

        } catch (\Exception $e) {
            \Log::error('Error in AdviserAssignmentController index: ' . $e->getMessage());

            $teachers = collect();
            $gradeLevels = collect();
            $totalTeachers = 0;
            $totalSections = 0;
            $sectionsWithAdviser = 0;
            $sectionsWithoutAdviser = 0;

            return view('admin.assignadviser', compact(
                'teachers',
                'gradeLevels',
                'totalTeachers',
                'totalSections',
                'sectionsWithAdviser',
                'sectionsWithoutAdviser'
            ))->with('error', 'Error loading data. Please try again.');
        }
    }

    public function assign(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'section_ids' => 'required|array',
            'section_ids.*' => 'exists:sections,id'
        ]);

        try {
            $teacher = Teacher::findOrFail($request->teacher_id);

            // Check if any sections are already assigned to other teachers
            $alreadyAssignedSections = Section::whereIn('id', $request->section_ids)
                ->whereNotNull('adviser_id')
                ->where('adviser_id', '!=', $teacher->id)
                ->with('adviser')
                ->get();

            if ($alreadyAssignedSections->isNotEmpty()) {
                $sectionNames = $alreadyAssignedSections->map(function($section) {
                    return $section->name . ' (advised by ' . $section->adviser->name . ')';
                })->implode(', ');

                return redirect()->back()
                    ->with('error', 'Some sections are already assigned to other advisers: ' . $sectionNames)
                    ->withInput();
            }

            // Assign sections to the teacher as adviser
            Section::whereIn('id', $request->section_ids)->update([
                'adviser_id' => $teacher->id
            ]);

            return redirect()->route('admin.assignadviser')
                ->with('success', count($request->section_ids) . ' section(s) assigned to ' . $teacher->name . ' as adviser successfully!');

        } catch (\Exception $e) {
            \Log::error('Error assigning adviser: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error assigning adviser. Please try again.')
                ->withInput();
        }
    }

    public function removeAdviser($sectionId)
    {
        try {
            $section = Section::findOrFail($sectionId);

            $section->update([
                'adviser_id' => null
            ]);

            return redirect()->back()
                ->with('success', 'Adviser removed from section successfully!');

        } catch (\Exception $e) {
            \Log::error('Error removing adviser: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error removing adviser from section.');
        }
    }

    public function getSectionsByGradeLevel($gradeLevelId)
    {
        try {
            $sections = Section::where('grade_level_id', $gradeLevelId)
                ->with(['adviser', 'gradeLevel'])
                ->orderBy('name')
                ->get();

            return response()->json($sections);
        } catch (\Exception $e) {
            \Log::error('Error fetching sections: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching sections'], 500);
        }
    }
}
