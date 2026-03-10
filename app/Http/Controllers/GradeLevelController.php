<?php
namespace App\Http\Controllers;

use App\Models\GradeLevel;
use App\Models\Section;
use App\Models\Track;
use Illuminate\Http\Request;

class GradeLevelController extends Controller
{
    public function index()
    {
        $gradeLevels = GradeLevel::with(['sections' => function($query) {
            $query->with(['adviser', 'track', 'strand'])->orderBy('name');
        }])->orderBy('order')->get();

        // Get active tracks for the dropdown
        $tracks = Track::with('strands')->active()->get();

        return view('admin.gradelevel', compact('gradeLevels', 'tracks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:grade_level,name', // Fixed table name
            'code' => 'required|string|max:10|unique:grade_level,code', // Fixed table name
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:1'
        ]);

        GradeLevel::create($request->all());

        return redirect()->route('admin.gradelevel')
            ->with('success', 'Grade level created successfully.');
    }

    public function update(Request $request, GradeLevel $gradelevel)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:grade_level,name,' . $gradelevel->id, // Fixed table name
            'code' => 'required|string|max:10|unique:grade_level,code,' . $gradelevel->id, // Fixed table name
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:1'
        ]);

        $gradelevel->update($request->all());

            return redirect()->route('admin.gradelevel')
                ->with('success', 'Grade level updated successfully.');
    }

    public function destroy(GradeLevel $gradelevel)
    {
        $gradelevel->delete();

            return redirect()->route('admin.gradelevel')
                ->with('success', 'Grade level deleted successfully.');
    }

    public function toggleStatus(GradeLevel $gradelevel)
    {
        $gradelevel->is_active = !$gradelevel->is_active;
        $gradelevel->save();

        return redirect()->route('admin.gradelevel')
            ->with('success', 'Grade level status updated successfully.');
    }

}
