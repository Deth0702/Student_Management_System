<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $averageScore = $totalGrades
            ? round(Grade::avg(DB::raw('(score / NULLIF(max_score, 0)) * 100')), 2)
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
        return view('grades.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($errors = $this->businessErrors($validated)) {
            return back()->withInput()->withErrors($errors);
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
        return view('grades.edit', array_merge(
            $this->formData(),
            ['grade' => $grade]
        ));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate($this->rules());

        if ($errors = $this->businessErrors($validated)) {
            return back()->withInput()->withErrors($errors);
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

    private function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|gt:0',
            'exam_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
        ];
    }

    private function formData(): array
    {
        return [
            'students' => Student::orderBy('first_name')
                ->get(['id', 'student_id', 'first_name', 'last_name']),
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'subjects' => Subject::orderBy('subject_name')->get(),
        ];
    }

    /**
     * Rules that depend on the database:
     *  - score must not exceed the maximum
     *  - the student must belong to the class
     *  - the subject must be assigned to the class
     */
    private function businessErrors(array $data): array
    {
        $errors = [];

        if ($data['score'] > $data['max_score']) {
            $errors['score'] = 'Score cannot be greater than maximum score.';
        }

        $isMember = Enrollment::where('student_id', $data['student_id'])
            ->where('school_class_id', $data['school_class_id'])
            ->whereIn('status', ['Enrolled', 'Completed'])
            ->exists();

        if (! $isMember) {
            $errors['student_id'] = 'This student is not enrolled in the selected class.';
        }

        $isAssigned = ClassSubject::where('school_class_id', $data['school_class_id'])
            ->where('subject_id', $data['subject_id'])
            ->exists();

        if (! $isAssigned) {
            $errors['subject_id'] = 'This subject is not assigned to the selected class.';
        }

        return $errors;
    }
}
