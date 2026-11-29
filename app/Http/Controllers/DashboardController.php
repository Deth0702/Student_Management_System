<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Enrollment;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        // =====================================
        // DASHBOARD STATISTICS
        // =====================================

        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalClasses = SchoolClass::count();
        $totalSubjects = Subject::count();


        // =====================================
        // RECENT STUDENTS
        // =====================================

        $recentStudents = Student::with('enrollments.schoolClass')
            ->latest()
            ->take(5)
            ->get();


        // =====================================
        // STUDENT ENROLLMENT OVERVIEW
        // LAST 6 MONTHS
        // =====================================

        $enrollmentLabels = [];
        $newStudentsData = [];
        $graduatedData = [];

        $months = collect(range(5, 0))->map(function ($i) {
            return now()->subMonths($i);
        });

        foreach ($months as $month) {

            $enrollmentLabels[] = $month->format('M');

            // New Students
            $newStudentsData[] = Student::whereYear(
                'created_at',
                $month->year
            )
                ->whereMonth('created_at', $month->month)
                ->count();

            // Graduated Students
            $graduatedData[] = Student::where('status', 'Graduated')
                ->whereYear('updated_at', $month->year)
                ->whereMonth('updated_at', $month->month)
                ->count();
        }


        // =====================================
        // ATTENDANCE OVERVIEW
        // TODAY
        // =====================================

        $todayAttendance = Attendance::whereDate(
            'attendance_date',
            today()
        )
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $attendanceTotal = $todayAttendance->sum();

        $attendancePercentages = [];

        foreach (['Present', 'Absent', 'Late', 'Excused'] as $status) {

            $count = (int) ($todayAttendance[$status] ?? 0);

            $attendancePercentages[$status] = $attendanceTotal > 0
                ? round(($count / $attendanceTotal) * 100)
                : 0;
        }


        // =====================================
        // RETURN DASHBOARD
        // =====================================

        return view('dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',

            'recentStudents',

            'enrollmentLabels',
            'newStudentsData',
            'graduatedData',

            'attendanceTotal',
            'attendancePercentages'
        ));
    }
}
