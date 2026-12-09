<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #263247;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px 30px;
        }

        .menu-title {
            color: #8490a8;
            font-size: 11px;
            font-weight: bold;
            margin: 22px 12px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c4ccdc;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #263858;
            color: white;
        }

        .sidebar a i {
            width: 20px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8490a0;
            margin-top: 6px;
            font-size: 13px;
        }

        .add-btn {
            background: #315bea;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .add-btn:hover {
            background: #2449c8;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card,
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-card p {
            color: #8490a0;
            font-size: 13px;
        }

        .stat-card h2 {
            margin-top: 10px;
            font-size: 27px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            align-items: center;
        }

        .filters select,
        .filters input {
            padding: 11px 13px;
            border: 1px solid #e1e5ed;
            border-radius: 7px;
            background: white;
            min-width: 170px;
        }

        .filter-btn {
            padding: 11px 18px;
            background: #315bea;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .reset-btn {
            padding: 11px 18px;
            background: #eef1f6;
            color: #475569;
            border-radius: 7px;
            text-decoration: none;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-header {
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #8490a0;
            background: #f8f9fc;
            font-size: 11px;
            text-transform: uppercase;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .present {
            background: #dcfce7;
            color: #15803d;
        }

        .absent {
            background: #fee2e2;
            color: #dc2626;
        }

        .late {
            background: #fef3c7;
            color: #b45309;
        }

        .excused {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .empty {
            text-align: center;
            color: #8490a0;
            padding: 35px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <i class="fas fa-graduation-cap"></i> StudentHub
    </div>

    <div class="menu-title">MAIN MENU</div>

    <a href="{{ route('dashboard') }}">
        <i class="fas fa-th-large"></i> Dashboard
    </a>

    <a href="{{ route('students.index') }}">
        <i class="fas fa-user-graduate"></i> Students
    </a>

    <a href="{{ route('teachers.index') }}">
        <i class="fas fa-chalkboard-teacher"></i> Teachers
    </a>

    <a href="{{ route('classrooms.index') }}">
        <i class="fas fa-door-open"></i> Classrooms
    </a>

    <a href="{{ route('classes.index') }}">
        <i class="fas fa-school"></i> Classes
    </a>

    <a href="{{ route('subjects.index') }}">
        <i class="fas fa-book"></i> Subjects
    </a>


    <div class="menu-title">ACADEMIC</div>

    <a href="{{ route('class-subjects.index') }}">
        <i class="fas fa-link"></i> Class Subjects
    </a>

    <a href="{{ route('attendances.index') }}" class="active">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="active">
    <i class="fas fa-award"></i> Grades
</a>
<a href="{{ route('payments.index') }}" class="active">
    <i class="fas fa-credit-card"></i> Payments
</a>

    <div class="menu-title">SYSTEM</div>

   <a href="{{ route('reports.payments') }}" class="active">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

    <a href="#">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>


<main class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>
            <h1>Attendance Management</h1>
            <p>Track and manage student attendance records</p>
        </div>

        <a href="{{ route('attendances.create') }}" class="add-btn">
            <i class="fas fa-plus"></i>
            Take Attendance
        </a>

    </div>


    <!-- ALERTS -->

    @if(session('success'))
        <div class="alert success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif


    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">
            <p>Total Records</p>
            <h2>{{ number_format($totalRecords) }}</h2>
        </div>

        <div class="stat-card">
            <p>Present</p>
            <h2>{{ number_format($presentCount) }}</h2>
        </div>

        <div class="stat-card">
            <p>Absent</p>
            <h2>{{ number_format($absentCount) }}</h2>
        </div>

        <div class="stat-card">
            <p>Late</p>
            <h2>{{ number_format($lateCount) }}</h2>
        </div>

        <div class="stat-card">
            <p>Excused</p>
            <h2>{{ number_format($excusedCount) }}</h2>
        </div>

    </div>


    <!-- ATTENDANCE TABLE -->

    <div class="content-card">

        <!-- FILTERS -->

        <form action="{{ route('attendances.index') }}"
              method="GET"
              class="filters">

            <select name="school_class_id">

                <option value="">All Classes</option>

                @foreach($classes as $class)

                    <option value="{{ $class->id }}"
                        {{ request('school_class_id') == $class->id ? 'selected' : '' }}>

                        {{ $class->class_name }}

                    </option>

                @endforeach

            </select>


            <input
                type="date"
                name="attendance_date"
                value="{{ request('attendance_date') }}"
            >


            <select name="status">

                <option value="">All Status</option>

                @foreach(['Present', 'Absent', 'Late', 'Excused'] as $status)

                    <option value="{{ $status }}"
                        {{ request('status') == $status ? 'selected' : '' }}>

                        {{ $status }}

                    </option>

                @endforeach

            </select>


            <button type="submit" class="filter-btn">
                <i class="fas fa-filter"></i>
                Filter
            </button>


            <a href="{{ route('attendances.index') }}" class="reset-btn">
                Reset
            </a>

        </form>


        <!-- TABLE TITLE -->

        <div class="table-header">
            <h2>Attendance Records</h2>
        </div>


        <!-- TABLE -->

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($attendances as $attendance)

                        <tr>

                            <td>
                                {{ $attendances->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $attendance->student->student_id ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $attendance->student->first_name ?? '' }}
                                {{ $attendance->student->last_name ?? '' }}
                            </td>

                            <td>
                                {{ $attendance->schoolClass->class_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $attendance->attendance_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>
                                <span class="badge {{ strtolower($attendance->status) }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>

                            <td>
                                {{ $attendance->remarks ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">

                                <i class="fas fa-calendar-times"></i>

                                <p style="margin-top:10px;">
                                    No attendance records found.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="pagination">
            {{ $attendances->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
