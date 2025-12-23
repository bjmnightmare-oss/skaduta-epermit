<?php

use App\Http\Controllers\PermitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route Public
Route::get('/', function () {
    // Jika user sudah login, redirect ke dashboard
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('welcome');
});

// Auth Routes Manual
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Protected Routes (harus login)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Student Permits Routes
    Route::resource('permits', PermitController::class);

    //show
    Route::get('/permits/{permit}', [PermitController::class, 'show'])->name('permits.show');
    
    // Generate tiket izin
    Route::get('/permits/{permit}/ticket', [PermitController::class, 'generateTicket'])->name('permits.ticket');
    Route::get('/permits/{permit}/ticket/generate', [PermitController::class, 'generateTicketForWhatsApp'])->name('permits.ticket.generate');
    
    // Teacher Approval Routes
    Route::prefix('teacher')->group(function () {
        Route::get('/permits', [PermitController::class, 'teacherIndex'])->name('teacher.permits');
        Route::post('/permits/{id}/approve', [PermitController::class, 'approve'])->name('permits.approve');
        Route::post('/permits/{id}/reject', [PermitController::class, 'reject'])->name('permits.reject');
        Route::get('/dashboard', [PermitController::class, 'teacherDashboard'])->name('teacher.dashboard');
    });
    
    // Debug Route - HAPUS SETELAH SELESAI DEBUGGING
    Route::get('/debug-data', function () {
        $data = [];
        
        // Cek guru
        $teachers = \App\Models\User::where('role', 'teacher')->get();
        $data['teachers'] = [];
        foreach ($teachers as $teacher) {
            $class = $teacher->teachingClass;
            $data['teachers'][] = [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'has_class' => $class ? true : false,
                'class_name' => $class ? $class->name : 'TIDAK ADA',
                'class_id' => $class ? $class->id : null,
                'students_count' => $class ? $class->students()->count() : 0,
            ];
        }
        
        // Cek siswa
        $students = \App\Models\User::where('role', 'student')->get();
        $data['students'] = [];
        foreach ($students as $student) {
            $class = $student->class;
            $data['students'][] = [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'class_id' => $student->class_id,
                'has_class' => $class ? true : false,
                'class_name' => $class ? $class->name : 'TIDAK ADA',
            ];
        }
        
        // Cek kelas
        $classes = \App\Models\Classes::with('teacher', 'students')->get();
        $data['classes'] = [];
        foreach ($classes as $class) {
            $data['classes'][] = [
                'id' => $class->id,
                'name' => $class->name,
                'teacher_id' => $class->teacher_id,
                'teacher_name' => $class->teacher ? $class->teacher->name : 'TIDAK ADA',
                'students_count' => $class->students()->count(),
            ];
        }
        
        // Cek permits
        $permits = \App\Models\Permit::with('student', 'type')->get();
        $data['permits'] = [];
        foreach ($permits as $permit) {
            $data['permits'][] = [
                'id' => $permit->id,
                'student_id' => $permit->student_id,
                'student_name' => $permit->student->name,
                'student_class_id' => $permit->student->class_id,
                'status' => $permit->status,
                'created_at' => $permit->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        return response()->json($data, JSON_PRETTY_PRINT);
    });
});