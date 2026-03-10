<?php
namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\GradeLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectionController extends Controller
{
    public function index($gradeLevelId)
    {
        $sections = Section::where('grade_level_id', $gradeLevelId)
            ->with(['track', 'strand'])
            ->orderBy('name')
            ->get();

        return response()->json($sections);
    }
    public function store(Request $request)
    {
        if ($request->ajax()) {
            try {
                $gradeLevel = GradeLevel::find($request->grade_level_id);
                $isSeniorHigh = $gradeLevel && (str_contains($gradeLevel->name, '11') || str_contains($gradeLevel->name, '12'));

                $validationRules = [
                    'grade_level_id' => 'required|exists:grade_level,id', // Fixed - without 's'
                    'name' => 'required|string|max:255',
                    'code' => 'required|string|max:20|unique:sections,code',
                    'room_number' => 'nullable|string|max:50',
                    'capacity' => 'required|integer|min:1',
                    'description' => 'nullable|string|max:500',
                ];

                if ($isSeniorHigh) {
                    $validationRules['track_id'] = 'required|exists:tracks,id';
                    $validationRules['strand_id'] = 'required|exists:strands,id';
                }

                $validated = $request->validate($validationRules);

                // Remove track/strand for junior high
                if (!$isSeniorHigh) {
                    unset($validated['track_id']);
                    unset($validated['strand_id']);
                }

                $section = Section::create($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Section created successfully.',
                    'section' => $section
                ]);

            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $e->errors()
                ], 422);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating section: ' . $e->getMessage()
                ], 500);
            }
        }

        // Non-AJAX fallback
        return redirect()->back()->with('error', 'AJAX request required');
    }

    public function show(Section $section)
    {
        return response()->json($section);
    }


    public function update(Request $request, Section $section)
    {
        // Check if it's an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'code' => 'required|string|max:20|unique:sections,code,' . $section->id,
                    'room_number' => 'nullable|string|max:50',
                    'capacity' => 'required|integer|min:1',
                    'description' => 'nullable|string|max:500',
                ]);

                $section->update($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Section updated successfully.'
                ]);

            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $e->errors()
                ], 422);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating section: ' . $e->getMessage()
                ], 500);
            }
        }

        // For non-AJAX requests
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:sections,code,' . $section->id,
            'room_number' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        $section->update($request->all());

        return response()->json(['success' => true, 'message' => 'Section updated successfully.']);
    }

    public function destroy(Section $section)
    {
        // Check if it's an AJAX request
        if (request()->ajax() || request()->wantsJson()) {
            try {
                $section->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Section deleted successfully.'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting section: ' . $e->getMessage()
                ], 500);
            }
        }

        // For non-AJAX requests
        $section->delete();
        return response()->json(['success' => true, 'message' => 'Section deleted successfully.']);
    }

    public function toggleStatus(Section $section)
    {
        // Check if it's an AJAX request
        if (request()->ajax() || request()->wantsJson()) {
            try {
                $section->update([
                    'is_active' => !$section->is_active
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Section status updated successfully.',
                    'is_active' => $section->is_active
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating section status: ' . $e->getMessage()
                ], 500);
            }
        }

        // For non-AJAX requests
        $section->update([
            'is_active' => !$section->is_active
        ]);

        return response()->json(['success' => true, 'message' => 'Section status updated successfully.']);
    }


    // In your SectionController (or wherever you're loading sections)
    public function getSectionsByGradeLevel($gradeLevelId)
    {
        try {
            $sections = Section::with(['track', 'strand']) // Make sure to load relationships
                ->where('grade_level_id', $gradeLevelId)
                ->get();

            return response()->json($sections);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load sections'
            ], 500);
        }
    }
}
