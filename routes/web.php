<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentReportController;
use App\Http\Controllers\StudentReportController;

Route::get('/reports/students', [StudentReportController::class, 'index'])
    ->name('reports.students');



Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');




Route::resource('students', StudentController::class);



Route::resource('teachers', TeacherController::class);



Route::resource('classrooms', ClassroomController::class);



Route::resource('classes', SchoolClassController::class);



Route::resource('subjects', SubjectController::class);



Route::get('/class-subjects', [ClassSubjectController::class, 'index'])
    ->name('class-subjects.index');

Route::get('/class-subjects/create', [ClassSubjectController::class, 'create'])
    ->name('class-subjects.create');

Route::post('/class-subjects', [ClassSubjectController::class, 'store'])
    ->name('class-subjects.store');

Route::delete('/class-subjects/{classSubject}', [ClassSubjectController::class, 'destroy'])
    ->name('class-subjects.destroy');



Route::get('/classes/{class}/enrollments/create',
    [EnrollmentController::class, 'create']
)->name('enrollments.create');

Route::post('/classes/{class}/enrollments',
    [EnrollmentController::class, 'store']
)->name('enrollments.store');



Route::get('/attendances', [AttendanceController::class, 'index'])
    ->name('attendances.index');

Route::get('/attendances/create', [AttendanceController::class, 'create'])
    ->name('attendances.create');

Route::post('/attendances', [AttendanceController::class, 'store'])
    ->name('attendances.store');

Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])
    ->name('attendances.destroy');
Route::get('/attendances/students', [AttendanceController::class, 'getStudents'])
    ->name('attendances.students');


Route::resource('grades', GradeController::class);


Route::resource('payments', PaymentController::class);
Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
    ->name('payments.receipt');


Route::get('/reports/payments', [PaymentReportController::class, 'index'])
    ->name('reports.payments');