<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index()
    {
        $assignments = ClassSubject::with([
            'schoolClass',
            'subject'
        ])->latest()->paginate(10);

        $totalAssignments = ClassSubject::count();

        return view('class-subjects.index', compact(
            'assignments',
            'totalAssignments'
        ));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::where('status', 'Active')
            ->orderBy('subject_name')
            ->get();

        return view('class-subjects.create', compact(
            'classes',
            'subjects'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $exists = ClassSubject::where(
            'school_class_id',
            $validated['school_class_id']
        )->where(
            'subject_id',
            $validated['subject_id']
        )->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'This subject is already assigned to this class.');
        }

        ClassSubject::create($validated);

        return redirect()
            ->route('class-subjects.index')
            ->with('success', 'Subject assigned successfully.');
    }

    public function destroy(ClassSubject $classSubject)
    {
        $classSubject->delete();

        return redirect()
            ->route('class-subjects.index')
            ->with('success', 'Subject assignment removed successfully.');
    }
}
