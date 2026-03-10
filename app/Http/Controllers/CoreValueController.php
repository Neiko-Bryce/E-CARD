<?php
// app/Http/Controllers/CoreValueController.php

namespace App\Http\Controllers;

use App\Models\CoreValue;
use Illuminate\Http\Request;

class CoreValueController extends Controller
{
    public function index()
    {
        $coreValues = CoreValue::ordered()->get();

        return view('admin.coreValues', compact('coreValues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'core_value' => 'required|string|max:255',
            'behavior_statement' => 'required|string',
            'order' => 'nullable|integer|min:0'
        ]);

        CoreValue::create($validated);

        return redirect()->route('admin.coreValues')
            ->with('success', 'Core value added successfully!');
    }

    // Add the edit function
    public function edit($id)
    {
        $coreValue = CoreValue::findOrFail($id);
        return response()->json($coreValue);
    }

    public function update(Request $request, $id)
    {
        $coreValue = CoreValue::findOrFail($id);

        $validated = $request->validate([
            'core_value' => 'required|string|max:255',
            'behavior_statement' => 'required|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $coreValue->update($validated);

        return redirect()->route('admin.coreValues')
            ->with('success', 'Core value updated successfully!');
    }

    public function destroy($id)
    {
        $coreValue = CoreValue::findOrFail($id);
        $coreValue->delete();

        return redirect()->route('admin.coreValues')
            ->with('success', 'Core value deleted successfully!');
    }
}
