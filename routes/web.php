<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherSubjectController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeLevelController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AdviserAssignmentController;
use App\Http\Controllers\CoreValueController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BackupController;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\GradeLevel;




Route::get('/', function () {
    return view('welcome');
});

// =============================================
// DASHBOARD REDIRECT BASED ON ROLE
// =============================================
Route::get('/dashboard', function () {
    if (auth()->check()) {
        switch (auth()->user()->role) {
            case 'Administrator':
                return redirect()->route('admin.dashboard');
            case 'Teacher':
                return redirect()->route('teacher.dashboard');
            case 'Student':
                return redirect()->route('student.dashboard');
        }
    }

    return redirect('welcome');
})->middleware(['auth', 'verified'])->name('dashboard');

// =============================================
// ADMINISTRATOR ROUTES
// =============================================
Route::middleware(['auth', 'verified', 'Administrator'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Dashboard Data API endpoints
Route::get('/admin/dashboard/data', function () {
    $totalStudents = Student::count();
    $totalTeachers = Teacher::count();
    $totalSubjects = Subject::count();
    $totalGradeLevels = GradeLevel::count();

    // TRACKS & STRANDS DATA
    $totalTracks = \App\Models\Track::count();
    $totalStrands = \App\Models\Strand::count();
    $activeTracks = \App\Models\Track::where('is_active', true)->count();
    $activeStrands = \App\Models\Strand::where('is_active', true)->count();

    return response()->json([
        'totalStudents' => $totalStudents,
        'totalTeachers' => $totalTeachers,
        'totalSubjects' => $totalSubjects,
        'totalGradeLevels' => $totalGradeLevels,
        'totalTracks' => $totalTracks,
        'totalStrands' => $totalStrands,
        'activeTracks' => $activeTracks,
        'activeStrands' => $activeStrands,
    ]);
});

Route::get('/admin/dashboard/activities', function () {
    $activities = [];

    // Get recent students (last 3)
    $recentStudents = Student::with('gradeLevel')
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();

    foreach ($recentStudents as $student) {
        $activities[] = [
            'icon' => 'fa-user-plus',
            'text' => "New student enrolled: {$student->name}",
            'time' => $student->created_at->diffForHumans()
        ];
    }

    // Get recent teachers (last 2)
    $recentTeachers = Teacher::orderBy('created_at', 'desc')
        ->take(2)
        ->get();

    foreach ($recentTeachers as $teacher) {
        $activities[] = [
            'icon' => 'fa-chalkboard-teacher',
            'text' => "New teacher registered: {$teacher->name}",
            'time' => $teacher->created_at->diffForHumans()
        ];
    }

    return response()->json($activities);
});

// Count endpoints for fallback
Route::get('/api/students/count', function () {
    return response()->json(['count' => Student::count()]);
});

Route::get('/api/teachers/count', function () {
    return response()->json(['count' => Teacher::count()]);
});

Route::get('/api/subjects/count', function () {
    return response()->json(['count' => Subject::count()]);
});

Route::get('/api/grade-levels/count', function () {
    return response()->json(['count' => GradeLevel::count()]);
});

Route::get('/api/tracks/active/count', function () {
    return response()->json(['count' => \App\Models\Track::where('is_active', true)->count()]);
});

Route::get('/api/strands/active/count', function () {
    return response()->json(['count' => \App\Models\Strand::where('is_active', true)->count()]);
});


// Search route for dashboard - UPDATED FOR CASE-INSENSITIVE
Route::post('/admin/dashboard/search', function (Illuminate\Http\Request $request) {
    $query = $request->input('query');
    $type = $request->input('type', 'all');

    $results = [];

    if ($type === 'all' || $type === 'students') {
        $students = App\Models\Student::with(['gradeLevel', 'section', 'track', 'strand'])
            ->where(function($q) use ($query) {
                $q->where('name', 'ILIKE', "%{$query}%")  // Changed to ILIKE for case-insensitive
                  ->orWhere('lrn_number', 'ILIKE', "%{$query}%")
                  ->orWhere('email', 'ILIKE', "%{$query}%");
            })
            ->limit(10)
            ->get()
            ->map(function($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'lrn_number' => $student->lrn_number,
                    'grade_level' => $student->gradeLevel->name ?? 'N/A',
                    'section' => $student->section->name ?? 'N/A',
                    'type' => 'student'
                ];
            });

        $results = array_merge($results, $students->toArray());
    }

    if ($type === 'all' || $type === 'teachers') {
        $teachers = App\Models\Teacher::where(function($q) use ($query) {
                $q->where('name', 'ILIKE', "%{$query}%")  // Changed to ILIKE for case-insensitive
                  ->orWhere('teacher_id', 'ILIKE', "%{$query}%")
                  ->orWhere('email', 'ILIKE', "%{$query}%");
            })
            ->limit(10)
            ->get()
            ->map(function($teacher) {
                return [
                    'id' => $teacher->id,
                    'name' => $teacher->name,
                    'email' => $teacher->email,
                    'teacher_id' => $teacher->teacher_id,
                    'type' => 'teacher'
                ];
            });

        $results = array_merge($results, $teachers->toArray());
    }

    return response()->json([
        'success' => true,
        'results' => $results
    ]);
})->name('admin.dashboard.search');

// Add these routes for fetching individual records
Route::get('/admin/students/{id}', function ($id) {
    $student = App\Models\Student::with(['gradeLevel', 'section', 'track', 'strand'])->find($id);

    if (!$student) {
        return response()->json(['error' => 'Student not found'], 404);
    }

    return response()->json([
        'id' => $student->id,
        'name' => $student->name,
        'email' => $student->email,
        'lrn_number' => $student->lrn_number,
        'bdate' => $student->bdate,
        'sex' => $student->sex,
        'phone_number' => $student->phone_number,
        'address' => $student->address,
        'school_year' => $student->school_year,
        'semester' => $student->semester,
        'grade_level_id' => $student->grade_level_id,
        'grade_level_name' => $student->gradeLevel->name ?? null,
        'section_id' => $student->section_id,
        'section_name' => $student->section->name ?? null,
        'track_id' => $student->track_id,
        'track_name' => $student->track->name ?? null,
        'strand_id' => $student->strand_id,
        'strand_name' => $student->strand->name ?? null,
        'created_at' => $student->created_at,
    ]);
});

Route::get('/admin/teachers/{id}', function ($id) {
    $teacher = App\Models\Teacher::find($id);

    if (!$teacher) {
        return response()->json(['error' => 'Teacher not found'], 404);
    }

    return response()->json([
        'id' => $teacher->id,
        'name' => $teacher->name,
        'email' => $teacher->email,
        'teacher_id' => $teacher->teacher_id,
        'bdate' => $teacher->bdate,
        'gender' => $teacher->gender,
        'phone_number' => $teacher->phone_number,
        'address' => $teacher->address,
        'created_at' => $teacher->created_at,
    ]);
});



// Reports Routes - COMPLETE FUNCTIONAL VERSION
    Route::prefix('admin/reports')->name('admin.reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');

    // Student Reports
    Route::get('/students', [ReportController::class, 'students'])->name('students');
    Route::get('/students/filtered', [ReportController::class, 'students'])->name('students.filtered');

    // Teacher Reports
    Route::get('/teachers', [ReportController::class, 'teachers'])->name('teachers');
    Route::get('/teachers/filtered', [ReportController::class, 'teachers'])->name('teachers.filtered');

    // Section Reports
    Route::get('/sections', [ReportController::class, 'sections'])->name('sections');
    Route::get('/sections/{section}/students', [ReportController::class, 'sectionStudents'])->name('sections.students');

    // Enrollment Reports
    Route::get('/enrollment/summary', [ReportController::class, 'enrollmentSummary'])->name('enrollment.summary');

    // Export routes
    Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');

    // API routes for filters
    Route::get('/statistics', [ReportController::class, 'getStatistics'])->name('statistics');
    Route::get('/sections-by-grade/{gradeLevelId}', [ReportController::class, 'getSectionsByGradeLevel'])->name('sections.by-grade');
    Route::get('/strands-by-track/{trackId}', [ReportController::class, 'getStrandsByTrack'])->name('strands.by-track');
    });


    // Backup routes disabled to prevent user access
    /*
    Route::prefix('admin/backup')->name('admin.backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/create', [BackupController::class, 'createBackup'])->name('create');
        Route::get('/download/{filename}', [BackupController::class, 'downloadBackup'])->name('download');
        Route::delete('/delete/{filename}', [BackupController::class, 'deleteBackup'])->name('delete');
        Route::post('/restore', [BackupController::class, 'restoreBackup'])->name('restore');
    });

    });*/


    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('users.userslist');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Subject Management
    Route::get('/admin/subjects', [SubjectController::class, 'index'])->name('admin.subjects');
    Route::get('/admin/subjects/create', [SubjectController::class, 'create'])->name('admin.createsubject');
    Route::post('/admin/subjects', [SubjectController::class, 'store'])->name('admin.subjects.store');
    Route::get('/admin/subjects/{id}/edit', [SubjectController::class, 'edit'])->name('admin.subjects.edit');
    Route::put('/admin/subjects/{subject}', [SubjectController::class, 'update'])->name('admin.subjects.update');
    Route::delete('/admin/subjects/{id}', [SubjectController::class, 'destroy'])->name('admin.subjects.destroy');

    // API routes
    Route::get('/api/subjects/grade-level/{gradeLevelId}', [SubjectController::class, 'getByGradeLevel']);
    Route::get('/api/subjects/grade-level/{gradeLevelId}/section/{sectionId}', [SubjectController::class, 'getByGradeLevelAndSection']);

    // Teacher Management
    Route::get('/admin/teachers', [TeacherController::class, 'index'])->name('admin.teachers');
    Route::get('/admin/teachers/create', [TeacherController::class, 'create'])->name('admin.createteacher');
    Route::post('/admin/teachers', [TeacherController::class, 'store'])->name('admin.teachers.store');
    Route::get('/admin/teachers/{teacher}', [TeacherController::class, 'show'])->name('admin.teachers.show');
    Route::get('/admin/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('admin.teachers.edit');
    Route::put('/admin/teachers/{teacher}', [TeacherController::class, 'update'])->name('admin.teachers.update');
    Route::delete('/admin/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('admin.teachers.destroy');
    Route::get('/admin/teachers/{teacher}/advised-students', [TeacherController::class, 'advisedStudents'])->name('admin.teachers.advised-students');


    Route::get('/teachers/assign', [TeacherSubjectController::class, 'index'])->name('admin.assignteacher');
    Route::get('/admin/teachers/{teacher}/subjects', [TeacherSubjectController::class, 'getTeacherSubjects'])
    ->name('admin.teachers.subjects.get');
    Route::post('/admin/teachers/assign', [TeacherSubjectController::class, 'assign'])
    ->name('admin.teachers.assign.store');
    Route::delete('/admin/teachers/{teacher}/subjects/{subject}', [TeacherSubjectController::class, 'removeSubject'])
    ->name('admin.teachers.subjects.remove');

    // Student Enrollment Management
    Route::get('/admin/enrollment', [StudentController::class, 'index'])->name('admin.enrollment');
    Route::get('/admin/students/create', [StudentController::class, 'create'])->name('admin.students.create');
    Route::post('/admin/students', [StudentController::class, 'store'])->name('admin.students.store');
    Route::get('/admin/students/{student}/edit', [StudentController::class, 'edit'])->name('admin.editstudent');
    Route::put('/admin/students/{student}', [StudentController::class, 'update'])->name('admin.students.update');
    Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])->name('admin.students.destroy');
    Route::get('/admin/students/{student}', [StudentController::class, 'getStudentData'])->name('admin.students.getData');
    Route::get('/admin/students/{student}/print', [StudentController::class, 'print'])->name('admin.students.print');

    // Grade Level and Section Management
    Route::get('/admin/gradelevel', [GradeLevelController::class, 'index'])->name('admin.gradelevel');
    Route::post('/admin/gradelevel', [GradeLevelController::class, 'store'])->name('admin.gradelevel.store');
    Route::put('/admin/gradelevel/{gradelevel}', [GradeLevelController::class, 'update'])->name('admin.gradelevel.update');
    Route::delete('/admin/gradelevel/{gradelevel}', [GradeLevelController::class, 'destroy'])->name('admin.gradelevel.destroy');
    Route::patch('/admin/gradelevel/{gradelevel}/toggle-status', [GradeLevelController::class, 'toggleStatus'])->name('admin.gradelevel.toggleStatus');

    // Section Routes
   // Section Routes - Make sure these are correctly defined
    Route::get('/admin/sections/{gradeLevelId}', [SectionController::class, 'index'])->name('admin.sections.index');
    Route::post('/admin/sections', [SectionController::class, 'store'])->name('admin.sections.store');
    Route::put('/admin/sections/{section}', [SectionController::class, 'update'])->name('admin.sections.update');
    Route::delete('/admin/sections/{section}', [SectionController::class, 'destroy'])->name('admin.sections.destroy');
    Route::patch('/admin/sections/{section}/toggle-status', [SectionController::class, 'toggleStatus'])->name('admin.sections.toggleStatus');

    // Adviser Assignment Routes
    Route::get('/assignadviser', [AdviserAssignmentController::class, 'index'])->name('admin.assignadviser');
    Route::post('/advisers/assign', [AdviserAssignmentController::class, 'assign'])->name('admin.advisers.assign.store');
    Route::get('/admin/core-values/{id}/edit', [CoreValueController::class, 'edit'])->name('admin.editcorevalue');
    Route::put('/admin/core-values/{id}', [CoreValueController::class, 'update'])->name('admin.coreValues.update');
    Route::delete('/advisers/{section}', [AdviserAssignmentController::class, 'removeAdviser'])->name('admin.advisers.remove');
    Route::get('/sections/{gradeLevelId}', [AdviserAssignmentController::class, 'getSectionsByGradeLevel']);

   // Core Values Management
    Route::get('/admin/coreValues', [CoreValueController::class, 'index'])->name('admin.coreValues');
    Route::post('/admin/coreValues', [CoreValueController::class, 'store'])->name('admin.coreValues.store');
    Route::put('/admin/coreValues/{id}', [CoreValueController::class, 'update'])->name('admin.coreValues.update');
    Route::delete('/admin/coreValues/{id}', [CoreValueController::class, 'destroy'])->name('admin.coreValues.destroy');


    // Track Management
    Route::get('/admin/tracks', [TrackController::class, 'index'])->name('admin.tracks');
    Route::post('/admin/tracks', [TrackController::class, 'store'])->name('admin.tracks.store');
    Route::put('/admin/tracks/{track}', [TrackController::class, 'update'])->name('admin.tracks.update');
    Route::delete('/admin/tracks/{track}', [TrackController::class, 'destroy'])->name('admin.tracks.destroy');
    Route::patch('/admin/tracks/{track}/toggle-status', [TrackController::class, 'toggleStatus'])->name('admin.tracks.toggleStatus');

    // Strand Management
    Route::post('/admin/strands', [TrackController::class, 'storeStrand'])->name('admin.strands.store');
    Route::put('/admin/strands/{strand}', [TrackController::class, 'updateStrand'])->name('admin.strands.update');
    Route::delete('/admin/strands/{strand}', [TrackController::class, 'destroyStrand'])->name('admin.strands.destroy');

    // API routes for Tracks & Strands - CORRECTED: Use /admin prefix
    Route::get('/admin/tracks/{track}/strands', [TrackController::class, 'getStrands'])->name('admin.tracks.strands');
    Route::get('/admin/tracks-list', [TrackController::class, 'getTracks'])->name('admin.tracks.list');
    Route::get('/admin/tracks/{track}/active-strands', [TrackController::class, 'getActiveStrands'])->name('admin.tracks.activeStrands');
});

// =============================================
// TEACHER ROUTES
// =============================================
Route::middleware(['auth', 'verified', 'Teacher'])->group(function () {
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'dashboard'])
        ->name('teacher.dashboard');

    Route::get('/teacher/subjects', [TeacherDashboardController::class, 'subjects'])
        ->name('teacher.t-subjects');

    Route::get('/teacher/enrolled-students', [TeacherDashboardController::class, 'enrolledStudents'])
    ->name('teacher.enrolled-students');

    Route::get('/teacher/grades', [TeacherDashboardController::class, 'grades'])->name('teacher.t-grades');
    Route::post('/teacher/grades', [TeacherDashboardController::class, 'storeGrades'])->name('teacher.grades.store');
    Route::post('/teacher/grades/clear', [TeacherDashboardController::class, 'clearGrades'])->name('teacher.grades.clear');

    Route::get('/teacher/grades-report/{subject_id}/{period}', [TeacherDashboardController::class, 'gradesReport'])->name('teacher.grades.report');
    Route::get('/teacher/advisory', [TeacherDashboardController::class, 'advisory'])->name('teacher.t-advisory');

    Route::get('/teacher/t-report-card/{studentId}', [TeacherDashboardController::class, 'getStudentReportCard'])
    ->name('teacher.t-report-card');

    Route::get('/teacher/print_card/{student}', [TeacherDashboardController::class, 'printCard'])
    ->name('teacher.print_card');
    Route::post('/teacher/core-values', [TeacherDashboardController::class, 'storeCoreValues'])
    ->name('teacher.core-values.store');

    Route::match(['get', 'post'], '/teacher/reports', [TeacherDashboardController::class, 'reports'])->name('teacher.t-reports');

    Route::get('/teacher/print-advisory', [TeacherDashboardController::class, 'printAdvisory'])
    ->name('teacher.print-advisory');

    Route::get('/teacher/print-advisory-grades', [TeacherDashboardController::class, 'printAdvisoryWithGrades'])
    ->name('teacher.print-advisory-grades');



    // Teacher search route - UPDATED FOR CASE-INSENSITIVE
        Route::post('/teacher/dashboard/search', function (Illuminate\Http\Request $request) {
            $query = $request->input('query');
            $type = $request->input('type', 'all');
            $teacher = auth()->user()->teacher;

            $results = [];

            if ($type === 'all' || $type === 'my_students') {
                $studentQuery = App\Models\Student::with(['gradeLevel', 'section', 'track', 'strand'])
                    ->where(function($q) use ($query) {
                        $q->where('name', 'ILIKE', "%{$query}%")  // Changed to ILIKE for case-insensitive
                        ->orWhere('lrn_number', 'ILIKE', "%{$query}%")
                        ->orWhere('email', 'ILIKE', "%{$query}%");
                    });

                // If searching only my students, filter by teacher's subjects
                if ($type === 'my_students' && $teacher) {
                    $studentQuery->whereHas('subjects.teachers', function($q) use ($teacher) {
                        $q->where('teachers.id', $teacher->id);
                    });
                }

                $students = $studentQuery->limit(10)
                    ->get()
                    ->map(function($student) {
                        return [
                            'id' => $student->id,
                            'name' => $student->name,
                            'email' => $student->email,
                            'lrn_number' => $student->lrn_number,
                            'grade_level' => $student->gradeLevel->name ?? 'N/A',
                            'section' => $student->section->name ?? 'N/A',
                            'type' => 'student'
                        ];
                    });

                $results = array_merge($results, $students->toArray());
            }

            return response()->json([
                'success' => true,
                'results' => $results
            ]);
        })->name('teacher.dashboard.search');

// Route for fetching individual student data for teacher
Route::get('/teacher/students/{id}', function ($id) {
    $student = App\Models\Student::with(['gradeLevel', 'section', 'track', 'strand'])->find($id);

    if (!$student) {
        return response()->json(['error' => 'Student not found'], 404);
    }

    return response()->json([
        'id' => $student->id,
        'name' => $student->name,
        'email' => $student->email,
        'lrn_number' => $student->lrn_number,
        'bdate' => $student->bdate,
        'sex' => $student->sex,
        'phone_number' => $student->phone_number,
        'address' => $student->address,
        'school_year' => $student->school_year,
        'semester' => $student->semester,
        'grade_level_id' => $student->grade_level_id,
        'grade_level_name' => $student->gradeLevel->name ?? null,
        'section_id' => $student->section_id,
        'section_name' => $student->section->name ?? null,
        'track_id' => $student->track_id,
        'track_name' => $student->track->name ?? null,
        'strand_id' => $student->strand_id,
        'strand_name' => $student->strand->name ?? null,
        'created_at' => $student->created_at,
    ]);
});
});

// =============================================
// STUDENT ROUTES
// =============================================
Route::middleware(['auth', 'verified', 'Student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'dashboard'])
        ->name('student.dashboard');

    Route::get('/student/grades', [StudentDashboardController::class, 'grades'])
        ->name('student.s-grades');

    Route::get('/student/subjects', [StudentDashboardController::class, 'subjects'])
        ->name('student.s-subjects');
});

// =============================================
// PROFILE ROUTES (ALL AUTHENTICATED USERS)
// =============================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =============================================
// AUTH ROUTES
// =============================================
require __DIR__ . '/auth.php';
