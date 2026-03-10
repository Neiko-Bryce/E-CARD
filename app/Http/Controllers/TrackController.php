<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\Strand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackController extends Controller
{
    /**
     * Display tracks management page
     */
    public function index()
    {
        $tracks = Track::with(['strands' => function($query) {
            $query->orderBy('order')->orderBy('name');
        }])->orderBy('order')->orderBy('name')->get();

        return view('admin.tracks', compact('tracks'));
    }

    /**
     * Store a newly created track
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tracks,name',
            'code' => 'required|string|max:50|unique:tracks,code',
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean'
        ]);

        try {
            Track::create($validated);

            return redirect()->route('admin.tracks')
                ->with('success', 'Track created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating track: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update the specified track
     */
    public function update(Request $request, Track $track)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tracks,name,' . $track->id,
            'code' => 'required|string|max:50|unique:tracks,code,' . $track->id,
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean'
        ]);

        try {
            $track->update($validated);

            return redirect()->route('admin.tracks')
                ->with('success', 'Track updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating track: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified track
     */
    public function destroy(Track $track)
    {
        DB::transaction(function () use ($track) {
            // Delete all associated strands first
            $track->strands()->delete();
            // Then delete the track
            $track->delete();
        });

        return redirect()->route('admin.tracks')
            ->with('success', 'Track and all associated strands deleted successfully!');
    }

    /**
     * Toggle track status
     */
    public function toggleStatus(Track $track)
    {
        try {
            $track->update([
                'is_active' => !$track->is_active
            ]);

            $status = $track->is_active ? 'activated' : 'deactivated';

            return redirect()->route('admin.tracks')
                ->with('success', "Track {$status} successfully!");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating track status: ' . $e->getMessage());
        }
    }

    /**
     * Get strands for a specific track (AJAX)
     */
    public function getStrands(Track $track)
    {
        $strands = $track->strands()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return response()->json($strands);
    }

    /**
     * Store a new strand (AJAX VERSION - FIXED)
     */
    public function storeStrand(Request $request)
    {
        // Check if it's an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            try {
                $validated = $request->validate([
                    'track_id' => 'required|exists:tracks,id',
                    'name' => 'required|string|max:255',
                    'code' => 'required|string|max:50|unique:strands,code',
                    'description' => 'nullable|string|max:500',
                    'order' => 'required|integer|min:0',
                    'is_active' => 'boolean'
                ]);

                $strand = Strand::create($validated);

                return response()->json([
                    'success' => true,
                    'message' => 'Strand created successfully!',
                    'strand' => $strand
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
                    'message' => 'Error creating strand: ' . $e->getMessage()
                ], 500);
            }
        }

        // For non-AJAX requests (regular form submission)
        try {
            $validated = $request->validate([
                'track_id' => 'required|exists:tracks,id',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:strands,code',
                'description' => 'nullable|string|max:500',
                'order' => 'required|integer|min:0',
                'is_active' => 'boolean'
            ]);

            Strand::create($validated);

            return redirect()->route('admin.tracks')
                ->with('success', 'Strand created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating strand: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update a strand
     */
    public function updateStrand(Request $request, Strand $strand)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:strands,name,' . $strand->id,
            'code' => 'required|string|max:50|unique:strands,code,' . $strand->id,
            'description' => 'nullable|string|max:500',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean'
        ]);

        try {
            $strand->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Strand updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating strand: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a strand
     */
    public function destroyStrand(Strand $strand)
    {
        try {
            // Check if strand is used in any sections
            if ($strand->sections()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete strand. It is being used by one or more sections.'
                ], 422);
            }

            $strand->delete();

            return response()->json([
                'success' => true,
                'message' => 'Strand deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting strand: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle strand status
     */
    public function toggleStrandStatus(Strand $strand)
    {
        try {
            $strand->update([
                'is_active' => !$strand->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Strand status updated successfully!',
                'is_active' => $strand->is_active
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating strand status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all tracks for dropdown (AJAX)
     */
    public function getTracks()
    {
        $tracks = Track::active()
            ->with('activeStrands')
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return response()->json($tracks);
    }

    /**
     * Get active strands for a track (AJAX)
     */
    public function getActiveStrands(Track $track)
    {
        $strands = $track->activeStrands()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return response()->json($strands);
    }
}
