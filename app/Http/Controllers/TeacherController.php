<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.teachers', compact('teachers'));
    }

    public function create()
    {
        return view('admin.createteacher');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'bdate' => 'required|date',
            'phone_number' => 'nullable|max:20',
            'address' => 'nullable|max:500',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $password = $request->password;


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => 'Teacher',
            'email_verified_at' => now(),
        ]);

        // Create teacher profile
        $teacher = Teacher::create([
            'teacher_id' => Teacher::generateTeacherId(),
            'name' => $request->name,
            'bdate' => $request->bdate,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'user_id' => $user->id,

        ]);


        return redirect()->route('admin.teachers')
            ->with('success', 'Teacher created successfully.');
    }

    public function show(Teacher $teacher)
{
    $teacher->load('user');
    return response()->json($teacher); // Changed from view to JSON response
}

public function edit(Teacher $teacher)
{
    $teacher->load('user');
    return view('admin.editteacher', compact('teacher'));
}

    public function update(Request $request, Teacher $teacher)
    {
        $emailRule = 'required|email';
    if ($teacher->user && $teacher->user->id) {
        $emailRule .= '|unique:users,email,' . $teacher->user->id;
    } else {
        $emailRule .= '|unique:users,email';
    }
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|unique:teachers,email,' . $teacher->id,
            'bdate' => 'required|date',
            'phone_number' => 'nullable|max:20',
            'address' => 'nullable|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        try {
            // Check if teacher has a user account
            if (!$teacher->user) {
                // If no user account exists, create one
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password ?? Str::random(12)),
                    'role' => 'Teacher',
                    'email_verified_at' => now(),
                ]);

                // Update teacher with user_id
                $teacher->update(['user_id' => $user->id]);
                $teacher->refresh(); // Refresh the teacher instance
            }

            // Prepare user data
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            // Update password if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            // Update user account
            $teacher->user->update($userData);

            // Update teacher profile
            $teacher->update([
                'name' => $request->name,
                'bdate' => $request->bdate,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
            ]);

            return redirect()->route('admin.teachers')
                ->with('success', 'Teacher updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while updating the teacher: ' . $e->getMessage()]);
        }
    }

    public function destroy(Teacher $teacher)
{
    try {
        // Use database transaction to ensure data consistency
        \DB::transaction(function () use ($teacher) {
            // Delete related records first to avoid foreign key constraints

            // Detach subjects (many-to-many relationship)
            if ($teacher->subjects()->exists()) {
                $teacher->subjects()->detach();
            }

            // Detach sections (many-to-many relationship)
            if ($teacher->sections()->exists()) {
                $teacher->sections()->detach();
            }

            // Delete grades
            if ($teacher->grades()->exists()) {
                $teacher->grades()->delete();
            }

            // Update advised sections to remove this teacher as adviser
            if ($teacher->advisedSections()->exists()) {
                $teacher->advisedSections()->update(['adviser_id' => null]);
            }

            // Delete user account if exists
            if ($teacher->user) {
                $teacher->user->delete();
            }

            // Finally delete the teacher record
            $teacher->delete();
        });

        return redirect()->route('admin.teachers')
            ->with('success', 'Teacher deleted successfully!');

    } catch (\Exception $e) {
        return redirect()->route('admin.teachers')
            ->with('error', 'Failed to delete teacher: ' . $e->getMessage());
    }
}


   public function advisedStudents(Teacher $teacher)
{
    // Get the sections where this teacher is an adviser
    $advisedSections = \App\Models\Section::where('adviser_id', $teacher->id)->get();

    // Get all students from these sections with their subjects and grades
    $students = \App\Models\Student::whereIn('section_id', $advisedSections->pluck('id'))
        ->with([
            'gradeLevel',
            'section',
            'subjects',
            'grades' => function($query) {
                $query->with('subject')
                      ->orderBy('created_at', 'desc');
            }
        ])
        ->orderBy('name')
        ->get();

    return view('admin.view_advisedlist', compact('teacher', 'students', 'advisedSections'));
}


}
