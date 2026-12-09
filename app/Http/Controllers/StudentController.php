<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display all students.
     */
   public function index(Request $request)
    {
        $totalStudents = Student::count();

        $activeStudents = Student::where('status', 'Active')->count();

        $graduatedStudents = Student::where('status', 'Graduated')->count();

        $students = Student::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('student_id', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact(
            'students',
            'totalStudents',
            'activeStudents',
            'graduatedStudents'
        ));
    }

    /**
     * Show create student form.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store new student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:students,student_id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:students,email',
            'parent_name' => 'nullable|string|max:150',
            'parent_phone' => 'nullable|string|max:30',
            'parent_email' => 'nullable|email|max:255',
            'relationship' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Active,Inactive,Graduated',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('students', 'public');
        }

        $validated['graduated_at'] = $validated['status'] === 'Graduated' ? now() : null;

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Display student details.
     */
    public function show(Student $student)
{
    $student->load([
        'enrollments.schoolClass',
        'attendances',
        'grades.subject',
        'payments',
    ]);

    return view('students.show', [
        'student' => $student,
    ]);
}

    /**
     * Show edit student form.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update student.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_id')->ignore($student->id),
            ],

            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:30',

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],

            'parent_name' => 'nullable|string|max:150',
            'parent_phone' => 'nullable|string|max:30',
            'parent_email' => 'nullable|email|max:255',
            'relationship' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Active,Inactive,Graduated',
        ]);

        if ($request->hasFile('photo')) {

            // Delete old photo
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            // Upload new photo
            $validated['photo'] = $request->file('photo')
                ->store('students', 'public');
        }

        // Remember when the student graduated (used by the dashboard)
        $validated['graduated_at'] = $validated['status'] === 'Graduated'
            ? ($student->graduated_at ?? now())
            : null;

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Delete student.
     */
    public function destroy(Student $student)
    {
        // Soft delete student (the photo is kept so the record can be restored)
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
