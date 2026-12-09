<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

       
        $studentQuery = Student::query();

      
        $enrollmentQuery = Enrollment::query();

        if (!empty($validated['from'])) {
            $enrollmentQuery->whereDate(
                'enrollment_date',
                '>=',
                $validated['from']
            );
        }

        if (!empty($validated['to'])) {
            $enrollmentQuery->whereDate(
                'enrollment_date',
                '<=',
                $validated['to']
            );
        }

       
        $totalStudents = (clone $studentQuery)->count();

        $studentsByStatus = (clone $studentQuery)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $studentsByGender = (clone $studentQuery)
            ->select('gender')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('gender')
            ->get();

        
        $totalEnrollments = (clone $enrollmentQuery)->count();

        $activeEnrollments = (clone $enrollmentQuery)
            ->where('status', 'Enrolled')
            ->count();

        $completedEnrollments = (clone $enrollmentQuery)
            ->where('status', 'Completed')
            ->count();

      
        $studentsByClass = (clone $enrollmentQuery)
            ->with('schoolClass')
            ->select('school_class_id')
            ->selectRaw('COUNT(*) as total')
            ->where('status', 'Enrolled')
            ->groupBy('school_class_id')
            ->orderByDesc('total')
            ->get();

       
        $recentEnrollments = (clone $enrollmentQuery)
            ->with(['student', 'schoolClass'])
            ->latest('enrollment_date')
            ->paginate(10)
            ->withQueryString();

        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;

        return view('reports.students', compact(
            'from',
            'to',
            'totalStudents',
            'studentsByStatus',
            'studentsByGender',
            'totalEnrollments',
            'activeEnrollments',
            'completedEnrollments',
            'studentsByClass',
            'recentEnrollments'
        ));
    }
}
