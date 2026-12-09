<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentReportController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Protected routes
|--------------------------------------------------------------------------
| admin      : everything
| teacher    : students (read only), attendance, grades
| accountant : students (read only), payments, payment reports
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ---------------- Admin only ----------------
    Route::middleware('role:admin')->group(function () {

        // NOTE: must be registered BEFORE the read-only students routes below,
        // otherwise /students/create would be captured by /students/{student}.
        Route::resource('students', StudentController::class)
            ->except(['index', 'show']);

        Route::resource('teachers', TeacherController::class);
        Route::resource('classrooms', ClassroomController::class);
        Route::resource('classes', SchoolClassController::class);
        Route::resource('subjects', SubjectController::class);

        // Subjects assigned to classes
        Route::get('/class-subjects', [ClassSubjectController::class, 'index'])
            ->name('class-subjects.index');
        Route::get('/class-subjects/create', [ClassSubjectController::class, 'create'])
            ->name('class-subjects.create');
        Route::post('/class-subjects', [ClassSubjectController::class, 'store'])
            ->name('class-subjects.store');
        Route::delete('/class-subjects/{classSubject}', [ClassSubjectController::class, 'destroy'])
            ->name('class-subjects.destroy');

        // Teachers assigned to class + subject
        Route::get('/teacher-assignments', [TeacherAssignmentController::class, 'index'])
            ->name('teacher-assignments.index');
        Route::get('/teacher-assignments/create', [TeacherAssignmentController::class, 'create'])
            ->name('teacher-assignments.create');
        Route::post('/teacher-assignments', [TeacherAssignmentController::class, 'store'])
            ->name('teacher-assignments.store');
        Route::delete('/teacher-assignments/{teacherAssignment}', [TeacherAssignmentController::class, 'destroy'])
            ->name('teacher-assignments.destroy');

        // Enrollments
        Route::get('/classes/{class}/enrollments/create', [EnrollmentController::class, 'create'])
            ->name('enrollments.create');
        Route::post('/classes/{class}/enrollments', [EnrollmentController::class, 'store'])
            ->name('enrollments.store');
        Route::patch('/enrollments/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])
            ->name('enrollments.status');

        // Student report
        Route::get('/reports/students', [StudentReportController::class, 'index'])
            ->name('reports.students');
    });

    // ---------------- All logged-in users (read only) ----------------
    Route::resource('students', StudentController::class)
        ->only(['index', 'show']);

    // ---------------- Teacher (+ admin) ----------------
    Route::middleware('role:teacher')->group(function () {
        Route::get('/attendances', [AttendanceController::class, 'index'])
            ->name('attendances.index');
        Route::get('/attendances/create', [AttendanceController::class, 'create'])
            ->name('attendances.create');
        Route::get('/attendances/students', [AttendanceController::class, 'getStudents'])
            ->name('attendances.students');
        Route::post('/attendances', [AttendanceController::class, 'store'])
            ->name('attendances.store');
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])
            ->name('attendances.destroy');

        Route::resource('grades', GradeController::class);
    });

    // ---------------- Accountant (+ admin) ----------------
    Route::middleware('role:accountant')->group(function () {
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
            ->name('payments.receipt');
        Route::resource('payments', PaymentController::class);

        Route::get('/reports/payments', [PaymentReportController::class, 'index'])
            ->name('reports.payments');
    });
});
