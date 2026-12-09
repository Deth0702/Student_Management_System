<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::with('classroom')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('class_name', 'like', "%{$search}%")
                        ->orWhere('grade_level', 'like', "%{$search}%")
                        ->orWhere('academic_year', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalClasses = SchoolClass::count();
        $activeClasses = SchoolClass::where('status', 'Active')->count();
        $inactiveClasses = SchoolClass::where('status', 'Inactive')->count();

        return view('classes.index', compact(
            'classes',
            'totalClasses',
            'activeClasses',
            'inactiveClasses'
        ));
    }

    public function create()
    {
        $classrooms = Classroom::where('status', 'Available')
            ->orWhereHas('schoolClasses')
            ->orderBy('room_number')
            ->get();

        return view('classes.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => [
                'required', 'string', 'max:255',
                Rule::unique('school_classes', 'class_name')
                    ->where('academic_year', $request->input('academic_year')),
            ],
            'grade_level' => 'required|string|max:100',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'academic_year' => 'required|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => Rule::in([
                'Monday', 'Tuesday', 'Wednesday',
                'Thursday', 'Friday', 'Saturday', 'Sunday'
            ]),
            'max_students' => 'required|integer|min:1',
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class)
{
    $class->load([
        'classroom',
        'enrollments.student',
    ]);

    return view('classes.show', compact('class'));
}

    public function edit(SchoolClass $class)
    {
        $classrooms = Classroom::orderBy('room_number')->get();

        return view('classes.edit', compact('class', 'classrooms'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'class_name' => [
                'required', 'string', 'max:255',
                Rule::unique('school_classes', 'class_name')
                    ->where('academic_year', $request->input('academic_year'))
                    ->ignore($class->id),
            ],
            'grade_level' => 'required|string|max:100',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'academic_year' => 'required|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => Rule::in([
                'Monday', 'Tuesday', 'Wednesday',
                'Thursday', 'Friday', 'Saturday', 'Sunday'
            ]),
            'max_students' => 'required|integer|min:1',
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->enrollments()->exists()) {
            return redirect()->route('classes.index')
                ->with('error', 'This class has enrolled students and cannot be deleted.');
        }

        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
