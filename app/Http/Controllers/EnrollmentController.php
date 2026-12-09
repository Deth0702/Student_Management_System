<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public const STATUSES = ['Enrolled', 'Transferred', 'Completed', 'Cancelled'];

    public function create(SchoolClass $class)
    {
        $students = Student::where('status', 'Active')
            ->whereDoesntHave('enrollments', function ($query) use ($class) {
                $query->where('school_class_id', $class->id)
                    ->where('academic_year', $class->academic_year);
            })
            ->orderBy('first_name')
            ->get();

        return view('enrollments.create', compact(
            'class',
            'students'
        ));
    }

    public function store(Request $request, SchoolClass $class)
    {
        if ($class->status !== 'Active') {
            return back()
                ->withInput()
                ->with('error', 'This class is inactive. Students cannot be enrolled.');
        }

        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('students', 'id')
                    ->whereNull('deleted_at')
                    ->where('status', 'Active'),
            ],
            'enrollment_date' => 'required|date',
        ]);

        // Lock the class row so two requests cannot both take the last seat.
        $result = DB::transaction(function () use ($class, $validated) {
            $lockedClass = SchoolClass::whereKey($class->id)
                ->lockForUpdate()
                ->first();

            $exists = Enrollment::where('student_id', $validated['student_id'])
                ->where('school_class_id', $lockedClass->id)
                ->where('academic_year', $lockedClass->academic_year)
                ->exists();

            if ($exists) {
                return 'duplicate';
            }

            if ($this->seatsTaken($lockedClass) >= $lockedClass->max_students) {
                return 'full';
            }

            Enrollment::create([
                'student_id' => $validated['student_id'],
                'school_class_id' => $lockedClass->id,
                'academic_year' => $lockedClass->academic_year,
                'enrollment_date' => $validated['enrollment_date'],
                'status' => 'Enrolled',
            ]);

            return 'ok';
        });

        if ($result === 'duplicate') {
            return back()
                ->withInput()
                ->with('error', 'This student is already enrolled in this class.');
        }

        if ($result === 'full') {
            return back()
                ->withInput()
                ->with('error', 'This class is full (maximum '.$class->max_students.' students).');
        }

        return redirect()
            ->route('classes.show', $class)
            ->with('success', 'Student enrolled successfully.');
    }

    /**
     * Change an enrollment status (Enrolled / Transferred / Completed / Cancelled).
     */
    public function updateStatus(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        // Moving a student back to "Enrolled" takes a seat again.
        if ($validated['status'] === 'Enrolled' && $enrollment->status !== 'Enrolled') {
            $class = $enrollment->schoolClass;

            if ($class && $this->seatsTaken($class) >= $class->max_students) {
                return back()->with('error', 'This class is full. The student cannot be re-enrolled.');
            }
        }

        $enrollment->update(['status' => $validated['status']]);

        return back()->with('success', 'Enrollment status updated successfully.');
    }

    /**
     * Number of seats in use. Soft-deleted students do not take a seat.
     */
    private function seatsTaken(SchoolClass $class): int
    {
        return Enrollment::where('school_class_id', $class->id)
            ->where('status', 'Enrolled')
            ->whereHas('student')
            ->count();
    }
}
