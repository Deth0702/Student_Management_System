<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{

    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        $query = Attendance::with([
            'student',
            'schoolClass'
        ])->latest('attendance_date');

        if ($request->filled('school_class_id')) {
            $query->where(
                'school_class_id',
                $request->school_class_id
            );
        }

        if ($request->filled('attendance_date')) {
            $query->whereDate(
                'attendance_date',
                $request->attendance_date
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $attendances = $query
            ->paginate(10)
            ->withQueryString();

        // Statistics
        $totalRecords = Attendance::count();

        $presentCount = Attendance::where(
            'status',
            'Present'
        )->count();

        $absentCount = Attendance::where(
            'status',
            'Absent'
        )->count();

        $lateCount = Attendance::where(
            'status',
            'Late'
        )->count();

        $excusedCount = Attendance::where(
            'status',
            'Excused'
        )->count();

        return view('attendances.index', compact(
            'classes',
            'attendances',
            'totalRecords',
            'presentCount',
            'absentCount',
            'lateCount',
            'excusedCount'
        ));
    }


    
   

    public function create(Request $request)
    {
        $classes = SchoolClass::where('status', 'Active')
            ->orderBy('class_name')
            ->get();

        $selectedClass = null;
        $students = collect();

        if ($request->filled('school_class_id')) {

            $selectedClass = SchoolClass::findOrFail(
                $request->school_class_id
            );

            $students = $selectedClass->enrollments()
                ->where('status', 'Enrolled')
                ->with('student')
                ->get()
                ->pluck('student')
                ->filter()
                ->values();
        }

        return view('attendances.create', compact(
            'classes',
            'selectedClass',
            'students'
        ));
    }


    

    public function getStudents(Request $request)
    {
        $request->validate([
            'school_class_id' => [
                'required',
                'exists:school_classes,id'
            ],
        ]);

        $class = SchoolClass::findOrFail(
            $request->school_class_id
        );

        $students = $class->enrollments()
            ->where('status', 'Enrolled')
            ->with('student')
            ->get()
            ->pluck('student')
            ->filter()
            ->values()
            ->map(function ($student) {

                return [
                    'id' => $student->id,
                    'student_id' => $student->student_id,
                    'first_name' => $student->first_name,
                    'last_name' => $student->last_name,
                ];

            });

        return response()->json($students);
    }


   

    public function store(Request $request)
    {
        $validated = $request->validate([

            'school_class_id' => [
                'required',
                'exists:school_classes,id',
            ],

            'attendance_date' => [
                'required',
                'date',
            ],

            'attendance' => [
                'required',
                'array',
                'min:1',
            ],

            'attendance.*.student_id' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id',
            ],

            'attendance.*.status' => [
                'required',
                Rule::in([
                    'Present',
                    'Absent',
                    'Late',
                    'Excused'
                ]),
            ],

            'attendance.*.remarks' => [
                'nullable',
                'string',
                'max:500',
            ],

        ]);

        $class = SchoolClass::findOrFail(
            $validated['school_class_id']
        );

       
        $enrolledStudentIds = $class->enrollments()
            ->where('status', 'Enrolled')
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        
        $submittedStudentIds = collect(
            $validated['attendance']
        )
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id);

       
        if (
            $submittedStudentIds->diff(
                $enrolledStudentIds
            )->isNotEmpty()
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Some students are not enrolled in this class.'
                );
        }

       
        foreach ($validated['attendance'] as $record) {

            Attendance::updateOrCreate(
                [
                    'student_id' => $record['student_id'],
                    'school_class_id' => $class->id,
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'status' => $record['status'],
                    'remarks' => $record['remarks'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('attendances.index')
            ->with(
                'success',
                'Attendance saved successfully.'
            );
    }


    

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with(
                'success',
                'Attendance record deleted successfully.'
            );
    }
}
