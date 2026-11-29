<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with([
            'student',
            'schoolClass',
            'subject'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $grades = $query->latest('exam_date')
            ->paginate(10)
            ->withQueryString();

        $totalGrades = Grade::count();
        $averageScore = Grade::count()
            ? round(Grade::avg(\DB::raw('(score / NULLIF(max_score, 0)) * 100')), 2)
            : 0;
        $totalStudents = Student::count();

        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('subject_name')->get();

        return view('grades.index', compact(
            'grades',
            'totalGrades',
            'averageScore',
            'totalStudents',
            'classes',
            'subjects'
        ));
    }

    public function create()
    {
        $students = Student::orderBy('first_name')->get();
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('subject_name')->get();

        return view('grades.create', compact(
            'students',
            'classes',
            'subjects'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|gt:0',
            'exam_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
        ]);

        if ($validated['score'] > $validated['max_score']) {
            return back()
                ->withInput()
                ->withErrors([
                    'score' => 'Score cannot be greater than maximum score.'
                ]);
        }

        Grade::create($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade created successfully.');
    }

    public function show(Grade $grade)
    {
        $grade->load([
            'student',
            'schoolClass',
            'subject'
        ]);

        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $students = Student::orderBy('first_name')->get();
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('subject_name')->get();

        return view('grades.edit', compact(
            'grade',
            'students',
            'classes',
            'subjects'
        ));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|gt:0',
            'exam_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
        ]);

        if ($validated['score'] > $validated['max_score']) {
            return back()
                ->withInput()
                ->withErrors([
                    'score' => 'Score cannot be greater than maximum score.'
                ]);
        }

        $grade->update($validated);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade deleted successfully.');
    }
}
