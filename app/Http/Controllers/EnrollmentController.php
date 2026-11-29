<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function create(SchoolClass $class)
    {
        $students = Student::whereDoesntHave('enrollments', function ($query) use ($class) {
            $query->where('school_class_id', $class->id)
                  ->where('academic_year', $class->academic_year);
        })->orderBy('first_name')->get();

        return view('enrollments.create', compact(
            'class',
            'students'
        ));
    }

    public function store(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'enrollment_date' => 'required|date',
        ]);

        $exists = Enrollment::where('student_id', $validated['student_id'])
            ->where('school_class_id', $class->id)
            ->where('academic_year', $class->academic_year)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'This student is already enrolled in this class.');
        }

        Enrollment::create([
            'student_id' => $validated['student_id'],
            'school_class_id' => $class->id,
            'academic_year' => $class->academic_year,
            'enrollment_date' => $validated['enrollment_date'],
            'status' => 'Enrolled',
        ]);

        return redirect()
            ->route('classes.show', $class)
            ->with('success', 'Student enrolled successfully.');
    }
}
