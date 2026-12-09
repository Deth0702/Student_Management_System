<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $assignments = TeacherAssignment::with(['teacher', 'schoolClass', 'subject'])
            ->when($request->filled('teacher_id'), fn ($q) => $q->where('teacher_id', $request->teacher_id))
            ->when($request->filled('school_class_id'), fn ($q) => $q->where('school_class_id', $request->school_class_id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalAssignments = TeacherAssignment::count();

        $teachers = Teacher::orderBy('first_name')->get();
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('teacher-assignments.index', compact(
            'assignments',
            'totalAssignments',
            'teachers',
            'classes'
        ));
    }

    public function create(Request $request)
    {
        $teachers = Teacher::where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        $classes = SchoolClass::where('status', 'Active')
            ->orderBy('class_name')
            ->get();

        $subjects = Subject::where('status', 'Active')
            ->orderBy('subject_name')
            ->get();

        // class id => [subject ids]  (a class can only be taught its own subjects)
        $classSubjectMap = ClassSubject::get(['school_class_id', 'subject_id'])
            ->groupBy('school_class_id')
            ->map(fn ($rows) => $rows->pluck('subject_id')->values());

        $selectedTeacher = $request->input('teacher_id');

        return view('teacher-assignments.create', compact(
            'teachers',
            'classes',
            'subjects',
            'classSubjectMap',
            'selectedTeacher'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => [
                'required',
                Rule::exists('teachers', 'id')->whereNull('deleted_at'),
            ],
            'school_class_id' => [
                'required',
                Rule::exists('school_classes', 'id')->whereNull('deleted_at'),
            ],
            'subject_id' => ['required', 'exists:subjects,id'],
        ]);

        $subjectInClass = ClassSubject::where('school_class_id', $validated['school_class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if (! $subjectInClass) {
            return back()
                ->withInput()
                ->with('error', 'This subject is not assigned to the selected class. Assign it first in Class Subjects.');
        }

        $exists = TeacherAssignment::where($validated)->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'This teacher is already assigned to this class and subject.');
        }

        TeacherAssignment::create($validated);

        return redirect()
            ->route('teacher-assignments.index')
            ->with('success', 'Teacher assigned successfully.');
    }

    public function destroy(TeacherAssignment $teacherAssignment)
    {
        $teacherAssignment->delete();

        return redirect()
            ->route('teacher-assignments.index')
            ->with('success', 'Teacher assignment removed successfully.');
    }
}
