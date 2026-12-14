<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Management System</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fc;
            color: #172554;
        }

        :root {
            --primary: #0866e9;
            --sidebar: #102f5b;
            --sidebar-dark: #0c2549;
            --text: #172554;
            --muted: #64748b;
        }
        .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 22px;
}

.stat-card {
    padding: 21px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 16px;
    border: 1px solid #e2e8f0;
    background: white;
    min-width: 0;
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    font-size: 23px;
    flex-shrink: 0;
}

.blue { background: #e0efff; color: #0875f9; }
.green { background: #dcfce7; color: #16a34a; }
.orange { background: #ffedd5; color: #ea580c; }
.purple { background: #ede9fe; color: #7c3aed; }

.stat-info p {
    color: #64748b;
    font-size: 12px;
    margin-top: 5px;
}

.stat-info h2 {
    font-size: 25px;
    font-weight: 800;
    color: #111827;
}

.stat-info span {
    color: #94a3b8;
    font-size: 11px;
}

@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 225px;
            height: 100vh;
            background: linear-gradient(180deg, #123967, #0c2850);
            color: white;
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding: 5px 10px 35px;
        }

        .brand-icon {
            font-size: 43px;
            color: #facc15;
            margin-bottom: 12px;
        }

        .brand h2 {
            font-size: 20px;
            line-height: 1.35;
            font-weight: 800;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link i {
            width: 22px;
            font-size: 17px;
            text-align: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #0875f9;
            color: white;
        }

        .logout {
            border-top: 1px solid #ffffff30;
            margin-top: auto;
            padding-top: 15px;
        }

        .sidebar-bottom {
            text-align: center;
            padding-top: 25px;
            color: #facc15;
            font-size: 65px;
        }

        .main {
            margin-left: 225px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .top-left, .top-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .menu-toggle {
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 23px;
            cursor: pointer;
        }

        .search-box {
            width: 380px;
            height: 44px;
            background: #f0f3fa;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 0 18px;
            gap: 10px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: var(--text);
            font-size: 14px;
        }

        .top-right {
            gap: 25px;
            font-size: 14px;
        }

        .language {
            color: #1e40af;
            font-weight: 600;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .content {
            padding: 28px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .welcome-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #0875f9;
            color: white;
            display: grid;
            place-items: center;
            font-size: 27px;
        }

        .welcome h1 {
            font-size: 26px;
            font-weight: 800;
            color: #111c42;
        }

        .welcome p {
            color: var(--muted);
            margin-top: 5px;
            font-size: 14px;
        }

        .date-label {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 12px 16px;
            font-size: 13px;
            color: #475569;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 21px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            border: 1px solid #e2e8f0;
            background: white;
            min-width: 0;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .blue { background: #e0efff; color: #0875f9; }
        .green { background: #dcfce7; color: #16a34a; }
        .orange { background: #ffedd5; color: #ea580c; }
        .purple { background: #ede9fe; color: #7c3aed; }

        .stat-card h2 {
            font-size: 25px;
            font-weight: 800;
            color: #111827;
        }

        .stat-card p {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .stat-change {
            font-size: 11px;
            color: #16a34a;
            margin-top: 6px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }

        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 22px;
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            gap: 10px;
        }

        .panel-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #172554;
        }

        .panel-header select {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            color: #475569;
            outline: none;
            background: white;
        }

       
/* STUDENT ENROLLMENT CHART */

.chart {
    height: 210px;
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    gap: 14px;
    border-bottom: 1px solid #e2e8f0;
    padding: 15px 5px 0;

    background: repeating-linear-gradient(
        to bottom,
        transparent 0,
        transparent 48px,
        #f1f5f9 49px
    );

    box-sizing: border-box;
}

.bar-group {
    flex: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
}

.bar-pair {
    height: 170px;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 5px;
}

.bar {
    width: 17px;
    min-height: 2px;
    background: #1680f9;
    border-radius: 5px 5px 0 0;
    transition: height .3s ease;
}

.bar.second {
    background: #a5d0ff;
}

.bar:hover {
    opacity: .75;
}

.bar-label {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 500;
}

.chart-legend {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-top: 20px;
    font-size: 12px;
    color: #64748b;
}

.chart-legend span {
    display: flex;
    align-items: center;
    gap: 7px;
}

.dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    display: inline-block;
}

@media (max-width: 600px) {
    .chart {
        gap: 5px;
    }

    .bar {
        width: 12px;
    }
}


        .bar-group {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: end;
            align-items: center;
            gap: 8px;
            flex: 1;
        }

        .bar {
            width: 25px;
            border-radius: 6px 6px 0 0;
            background: #1680f9;
            min-height: 10px;
        }

        .bar.second {
            background: #a5d0ff;
            margin-left: 3px;
        }

        .bar-pair {
            display: flex;
            align-items: end;
            height: 170px;
        }

        .bar-label {
            font-size: 11px;
            color: #64748b;
            padding-bottom: 9px;
        }

        .chart-legend {
            display: flex;
            gap: 20px;
            margin-top: 17px;
            font-size: 12px;
            color: #64748b;
        }

        .dot {
            width: 9px;
            height: 9px;
            display: inline-block;
            border-radius: 50%;
            margin-right: 6px;
        }

        .attendance-center {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 0 20px;
        }

        .donut {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: conic-gradient(
                #0875f9 0% 75%,
                #16c47f 75% 90%,
                #f59e0b 90% 96%,
                #e2e8f0 96% 100%
            );
            display: grid;
            place-items: center;
        }

        .donut-inner {
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .donut-inner strong {
            font-size: 26px;
        }

        .donut-inner span {
            font-size: 11px;
            color: #64748b;
        }

        .attendance-legend {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            font-size: 12px;
            color: #475569;
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .legend-name {
            display: flex;
            align-items: center;
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            text-align: left;
            padding: 13px 10px;
            color: #64748b;
            background: #f8fafc;
            font-size: 11px;
            font-weight: 600;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
            color: #334155;
        }

        .student-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: #172554;
        }

        .student-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 700;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .status.active {
            background: #dcfce7;
            color: #15803d;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .action-link:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        .action-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: #e0efff;
            color: #0875f9;
            border-radius: 9px;
        }

        .view-all {
            color: #0875f9;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #94a3b8;
            font-size: 11px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 15px;
            }

            .search-box {
                width: 190px;
            }

            .top-right {
                gap: 10px;
            }

            .language span,
            .admin span {
                display: none;
            }

            .content {
                padding: 16px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 13px;
                gap: 9px;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 17px;
            }

            .stat-card h2 {
                font-size: 20px;
            }

            .stat-card p {
                font-size: 10px;
            }
        }

        @media(max-width: 430px) {
            .search-box {
                width: 145px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>Student<br>Management<br>System</h2>
    </div>

    <nav class="nav-menu">

    <a href="{{ route('dashboard') }}"
       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-house"></i> Dashboard
    </a>

    <a href="{{ route('students.index') }}"
       class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate"></i> Students
    </a>

    <a href="{{ route('teachers.index') }}"
    class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">

        <i class="fas fa-chalkboard-teacher"></i>
        <span>Teachers</span>

    </a>

   <a href="{{ route('classrooms.index') }}"
        class="nav-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">

            <i class="fas fa-door-open"></i>
            Classrooms

    </a>

   <a href="{{ route('classes.index') }}" class="nav-link">
        <i class="fas fa-school"></i>
        <span>Classes</span>
    </a>

   <a href="{{ route('subjects.index') }}" class="nav-link">
        <i class="fas fa-book"></i> Subjects
    </a>

    <a href="{{ route('attendances.index') }}" class="nav-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

   <a href="{{ route('grades.index') }}" class="nav-link">
    <i class="fas fa-award"></i> Grades
</a>
   <a href="{{ route('payments.index') }}" class="nav-link">
    <i class="fas fa-credit-card"></i> Payments
</a>

   <a href="{{ route('reports.payments') }}" class="nav-link">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

    <a href="{{ route('teacher-assignments.index') }}" class="nav-link">
        <i class="fas fa-user-tie"></i>
        <span>Teacher Assignments</span>
    </a>

    <a href="{{ route('reports.students') }}" class="nav-link">
        <i class="fas fa-chart-bar"></i>
        <span>Student Reports</span>
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-gear"></i> Settings
    </a>

</nav>

    <div class="logout">
        <a href="#" class="nav-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-right-from-bracket"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

    <div class="sidebar-bottom">
        <i class="fas fa-book-open"></i>
    </div>

</aside>


<!-- MAIN CONTENT -->
<main class="main">

    <!-- HEADER -->
    <header class="topbar">

        <div class="top-left">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search students, classes...">
            </div>
        </div>

        <div class="top-right">

            <div class="language">
                <i class="fas fa-globe"></i>
                <span> English <i class="fas fa-chevron-down"></i></span>
            </div>

            <div class="admin">
                <div class="admin-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span>{{ auth()->user()->name }} <i class="fas fa-chevron-down"></i></span>
            </div>

        </div>

    </header>


    <!-- DASHBOARD -->
    <section class="content">

        <!-- WELCOME -->
        <div class="welcome">

            <div class="welcome-left">
                <div class="welcome-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>

                <div>
                    <h1>Dashboard</h1>
                    <p>Welcome back! Here's what's happening today.</p>
                </div>
            </div>

            <div class="date-label">
                <i class="far fa-calendar"></i>
                <span id="currentDate"></span>
            </div>

        </div>


       
<!-- DASHBOARD STATISTICS -->

<div class="stats-grid">

    <!-- TOTAL STUDENTS -->
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-user-graduate"></i>
        </div>

        <div class="stat-info">
            <p>Total Students</p>
            <h2>{{ number_format($totalStudents) }}</h2>
            <span>Registered students</span>
        </div>
    </div>


    <!-- TOTAL TEACHERS -->
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>

        <div class="stat-info">
            <p>Total Teachers</p>
            <h2>{{ number_format($totalTeachers) }}</h2>
            <span>Registered teachers</span>
        </div>
    </div>


    <!-- TOTAL CLASSES -->
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-school"></i>
        </div>

        <div class="stat-info">
            <p>Total Classes</p>
            <h2>{{ number_format($totalClasses) }}</h2>
            <span>Available classes</span>
        </div>
    </div>


    <!-- TOTAL SUBJECTS -->
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-book-open"></i>
        </div>

        <div class="stat-info">
            <p>Total Subjects</p>
            <h2>{{ number_format($totalSubjects) }}</h2>
            <span>Registered subjects</span>
        </div>
    </div>

</div>



        <!-- CHARTS -->
        <div class="dashboard-grid">

            
<!-- STUDENT ENROLLMENT -->
<div class="panel">

    <div class="panel-header">

        <div>
            <h3>Student Enrollment Overview</h3>
            <p>Student registration statistics</p>
        </div>

        <select>
            <option>Last 6 Months</option>
        </select>

    </div>


    <div class="chart">

        @foreach($enrollmentLabels as $index => $month)

            @php

                $newCount = $newStudentsData[$index];

                $graduatedCount = $graduatedData[$index];

                $maxValue = max(
                    1,
                    ...$newStudentsData,
                    ...$graduatedData
                );

                $newHeight = ($newCount / $maxValue) * 100;

                $graduatedHeight = ($graduatedCount / $maxValue) * 100;

            @endphp


            <div class="bar-group">

                <div class="bar-pair">

                    <!-- NEW STUDENTS -->
                    <div
                        class="bar"
                        style="height: {{ $newHeight }}%;"
                        title="New Students: {{ $newCount }}"
                    ></div>


                    <!-- GRADUATED STUDENTS -->
                    <div
                        class="bar second"
                        style="height: {{ $graduatedHeight }}%;"
                        title="Graduated: {{ $graduatedCount }}"
                    ></div>

                </div>


                <!-- MONTH -->
                <span class="bar-label">
                    {{ $month }}
                </span>

            </div>

        @endforeach

    </div>


    <!-- CHART LEGEND -->
    <div class="chart-legend">

        <span>
            <i class="dot" style="background:#1680f9"></i>
            New Students
        </span>

        <span>
            <i class="dot" style="background:#a5d0ff"></i>
            Graduated
        </span>

    </div>

</div>


            
<!-- ATTENDANCE -->
<div class="panel">

    <div class="panel-header">
        <h3>Attendance Overview</h3>

        <select>
            <option>Today</option>
        </select>
    </div>

    <div class="attendance-center">
        <div class="donut"
            style="
                background: conic-gradient(
                    #0875f9 0% {{ $attendancePercentages['Present'] }}%,
                    #16c47f {{ $attendancePercentages['Present'] }}% {{ $attendancePercentages['Present'] + $attendancePercentages['Late'] }}%,
                    #f59e0b {{ $attendancePercentages['Present'] + $attendancePercentages['Late'] }}% {{ $attendancePercentages['Present'] + $attendancePercentages['Late'] + $attendancePercentages['Absent'] }}%,
                    #e2e8f0 {{ $attendancePercentages['Present'] + $attendancePercentages['Late'] + $attendancePercentages['Absent'] }}% 100%
                );
            ">

            <div class="donut-inner">
                <strong>{{ $attendancePercentages['Present'] }}%</strong>
                <span>Present Today</span>
            </div>

        </div>
    </div>

    <div class="attendance-legend">

        <div class="legend-item">
            <span class="legend-name">
                <i class="dot" style="background:#0875f9"></i>
                Present
            </span>
            <strong>{{ $attendancePercentages['Present'] }}%</strong>
        </div>

        <div class="legend-item">
            <span class="legend-name">
                <i class="dot" style="background:#16c47f"></i>
                Late
            </span>
            <strong>{{ $attendancePercentages['Late'] }}%</strong>
        </div>

        <div class="legend-item">
            <span class="legend-name">
                <i class="dot" style="background:#f59e0b"></i>
                Absent
            </span>
            <strong>{{ $attendancePercentages['Absent'] }}%</strong>
        </div>

        <div class="legend-item">
            <span class="legend-name">
                <i class="dot" style="background:#e2e8f0"></i>
                Excused
            </span>
            <strong>{{ $attendancePercentages['Excused'] }}%</strong>
        </div>

    </div>

    <div style="text-align:center; margin-top:15px; color:#94a3b8; font-size:12px;">
        Total Records: {{ $attendanceTotal }}
    </div>

</div>


        </div>


        <!-- RECENT STUDENTS + QUICK ACTIONS -->
        <div class="bottom-grid">

            <!-- RECENT STUDENTS -->
            
<!-- RECENT STUDENTS -->
<div class="panel">

    <div class="panel-header">
        <h3>Recent Students</h3>

        <a href="{{ route('students.index') }}" class="view-all">
        View All <i class="fas fa-arrow-right"></i>
    </a>
    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>STUDENT</th>
                    <th>STUDENT ID</th>
                    <th>CLASS</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentStudents as $student)

                    <tr>
                        <!-- STUDENT -->
                        <td>
                            <div class="student-name">

                                @if($student->photo)
                                    <img
                                        src="{{ asset('storage/' . $student->photo) }}"
                                        alt="Student Photo"
                                        class="student-avatar"
                                        style="width:40px;height:40px;object-fit:cover;border-radius:50%;"
                                    >
                                @else
                                    <div class="student-avatar">
                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                    </div>
                                @endif

                                <span>
                                    {{ $student->first_name }}
                                    {{ $student->last_name }}
                                </span>

                            </div>
                        </td>

                        <!-- STUDENT ID -->
                        <td>
                            {{ $student->student_id }}
                        </td>

                        <!-- CLASS -->
                        <td>
                            {{ $student->enrollments->first()?->schoolClass?->class_name ?? 'Not Assigned' }}
                        </td>
                        <!-- STATUS -->
                        <td>
                            <span class="status {{ strtolower($student->status) }}">
                                {{ $student->status }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4"
                            style="text-align:center;padding:30px;color:#94a3b8;">
                            <i class="fas fa-user-graduate"></i>
                            <br>
                            No students found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


            
<!-- QUICK ACTIONS -->
<div class="panel">

    <div class="panel-header">
        <h3>Quick Actions</h3>
    </div>

    <div class="actions">

        <!-- Add New Student -->
        <a href="{{ route('students.create') }}" class="action-link">
            <div class="action-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            Add New Student
            <i class="fas fa-chevron-right" style="margin-left:auto"></i>
        </a>

        <!-- Add New Teacher -->
        <a href="#" class="action-link"
           onclick="alert('Teacher module is coming soon.'); return false;">
            <div class="action-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            Add New Teacher
            <i class="fas fa-chevron-right" style="margin-left:auto"></i>
        </a>

        <!-- Create New Class -->
        <a href="#" class="action-link"
           onclick="alert('Class module is coming soon.'); return false;">
            <div class="action-icon">
                <i class="fas fa-users"></i>
            </div>
            Create New Class
            <i class="fas fa-chevron-right" style="margin-left:auto"></i>
        </a>

        <!-- Manage Attendance -->
        <a href="#" class="action-link"
           onclick="alert('Attendance module is coming soon.'); return false;">
            <div class="action-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            Manage Attendance
            <i class="fas fa-chevron-right" style="margin-left:auto"></i>
        </a>

    </div>
</div>


        </div>

        <footer class="footer">
            © 2026 Student Management System. All Rights Reserved.
        </footer>

    </section>

</main>


<script>

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    document.getElementById('currentDate').textContent =
        new Date().toLocaleDateString('en-US', {
            weekday: 'short',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

</script>

@include('partials.user-badge', ['hideBadge' => true])
</body>
</html>
