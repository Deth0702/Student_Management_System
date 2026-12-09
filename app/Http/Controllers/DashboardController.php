<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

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
        // LAST 6 MONTHS (2 queries instead of 12)
        // =====================================

        $months = collect(range(5, 0))->map(function ($i) {
            return now()->startOfMonth()->subMonths($i);
        });

        $periodStart = $months->first()->copy()->startOfMonth();

        $createdByMonth = Student::where('created_at', '>=', $periodStart)
            ->get(['created_at'])
            ->groupBy(fn ($student) => $student->created_at->format('Y-m'))
            ->map->count();

        $graduatedByMonth = Student::whereNotNull('graduated_at')
            ->where('graduated_at', '>=', $periodStart)
            ->get(['graduated_at'])
            ->groupBy(fn ($student) => $student->graduated_at->format('Y-m'))
            ->map->count();

        $enrollmentLabels = [];
        $newStudentsData = [];
        $graduatedData = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');

            $enrollmentLabels[] = $month->format('M');
            $newStudentsData[] = (int) ($createdByMonth[$key] ?? 0);
            $graduatedData[] = (int) ($graduatedByMonth[$key] ?? 0);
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
