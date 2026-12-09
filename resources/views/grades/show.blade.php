<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Details | StudentHub</title>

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
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8490a0;
            margin-top: 6px;
            font-size: 13px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .back-btn {
            background: white;
            color: #475569;
            border: 1px solid #e1e5ed;
        }

        .edit-btn {
            background: #315bea;
            color: white;
        }

        .hero-card {
            background: linear-gradient(120deg, #263f91, #315bea);
            color: white;
            padding: 30px;
            border-radius: 13px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-card .label {
            font-size: 12px;
            color: #dbe5ff;
            margin-bottom: 9px;
        }

        .hero-card h2 {
            font-size: 29px;
            margin-bottom: 9px;
        }

        .hero-card p {
            font-size: 13px;
            color: #dbe5ff;
        }

        .hero-score {
            text-align: right;
        }

        .hero-score h2 {
            font-size: 38px;
        }

        .hero-score span {
            font-size: 13px;
            color: #dbe5ff;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f2f6;
            font-size: 13px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #8490a0;
        }

        .info-value {
            color: #263247;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .score-box {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .score-item {
            background: #f8f9fc;
            border: 1px solid #edf0f5;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .score-item p {
            font-size: 12px;
            color: #8490a0;
        }

        .score-item h2 {
            margin-top: 10px;
            font-size: 25px;
            color: #315bea;
        }

        .percentage-track {
            width: 100%;
            height: 12px;
            background: #e8edf7;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 12px;
        }

        .percentage-fill {
            height: 100%;
            background: #315bea;
            border-radius: 20px;
        }

        .remarks {
            background: #f8f9fc;
            padding: 17px;
            border-radius: 9px;
            color: #475569;
            font-size: 13px;
            line-height: 1.7;
            min-height: 65px;
        }

        @media(max-width: 950px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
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
        }

        @media(max-width: 600px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .score-box {
                grid-template-columns: 1fr;
            }

            .hero-score {
                text-align: left;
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

    <a href="{{ route('attendances.index') }}">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="active">
        <i class="fas fa-award"></i> Grades
    </a>

    <a href="#">
        <i class="fas fa-money-bill"></i> Payments
    </a>

    <div class="menu-title">SYSTEM</div>

    <a href="#">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="#">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>


<main class="main">

    <div class="topbar">

        <div>
            <h1>Grade Details</h1>
            <p>View complete examination and student grade information</p>
        </div>

        <div class="header-actions">

            <a href="{{ route('grades.index') }}" class="btn back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('grades.edit', $grade) }}" class="btn edit-btn">
                <i class="fas fa-edit"></i>
                Edit Grade
            </a>

        </div>

    </div>


    <!-- GRADE SUMMARY -->

    @php
        $percentage = (float) $grade->max_score > 0
            ? ((float) $grade->score / (float) $grade->max_score) * 100
            : 0;
    @endphp

    <div class="hero-card">

        <div>
            <div class="label">EXAMINATION RESULT</div>

            <h2>{{ $grade->exam_name }}</h2>

            <p>
                {{ $grade->subject->subject_name ?? 'N/A' }}
                &nbsp; | &nbsp;
                {{ $grade->schoolClass->class_name ?? 'N/A' }}
            </p>
        </div>

        <div class="hero-score">
            <div class="label">TOTAL SCORE</div>

            <h2>
                {{ number_format((float) $grade->score, 2) }}
                / {{ number_format((float) $grade->max_score, 2) }}
            </h2>

            <span>{{ number_format($percentage, 2) }}%</span>
        </div>

    </div>


    <div class="content-grid">

        <!-- STUDENT INFORMATION -->

        <div class="content-card">

            <div class="card-title">
                <i class="fas fa-user-graduate"></i>
                Student Information
            </div>

            <div class="info-row">
                <span class="info-label">Student ID</span>
                <span class="info-value">
                    {{ $grade->student->student_id ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Student Name</span>
                <span class="info-value">
                    {{ $grade->student->first_name ?? '' }}
                    {{ $grade->student->last_name ?? '' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Gender</span>
                <span class="info-value">
                    {{ $grade->student->gender ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">
                    {{ $grade->student->email ?? 'N/A' }}
                </span>
            </div>

        </div>


        <!-- ACADEMIC INFORMATION -->

        <div class="content-card">

            <div class="card-title">
                <i class="fas fa-book"></i>
                Academic Information
            </div>

            <div class="info-row">
                <span class="info-label">Class</span>
                <span class="info-value">
                    {{ $grade->schoolClass->class_name ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Academic Year</span>
                <span class="info-value">
                    {{ $grade->schoolClass->academic_year ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Subject Code</span>
                <span class="info-value">
                    {{ $grade->subject->subject_code ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Subject Name</span>
                <span class="info-value">
                    {{ $grade->subject->subject_name ?? 'N/A' }}
                </span>
            </div>

        </div>


        <!-- SCORE INFORMATION -->

        <div class="content-card full-width">

            <div class="card-title">
                <i class="fas fa-chart-line"></i>
                Score Information
            </div>

            <div class="score-box">

                <div class="score-item">
                    <p>Obtained Score</p>
                    <h2>
                        {{ number_format((float) $grade->score, 2) }}
                    </h2>
                </div>

                <div class="score-item">
                    <p>Maximum Score</p>
                    <h2>
                        {{ number_format((float) $grade->max_score, 2) }}
                    </h2>
                </div>

                <div class="score-item">
                    <p>Percentage</p>
                    <h2>
                        {{ number_format($percentage, 2) }}%
                    </h2>
                </div>

            </div>

            <div class="info-row">
                <span class="info-label">Exam Date</span>
                <span class="info-value">
                    {{ $grade->exam_date?->format('d M Y') ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Created At</span>
                <span class="info-value">
                    {{ $grade->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </span>
            </div>

            <div style="margin-top:20px;">

                <div style="display:flex; justify-content:space-between; font-size:13px;">
                    <strong>Score Progress</strong>
                    <strong>{{ number_format($percentage, 2) }}%</strong>
                </div>

                <div class="percentage-track">
                    <div class="percentage-fill"
                         style="width: {{ min(100, max(0, $percentage)) }}%;">
                    </div>
                </div>

            </div>

        </div>


        <!-- REMARKS -->

        <div class="content-card full-width">

            <div class="card-title">
                <i class="fas fa-comment-alt"></i>
                Remarks
            </div>

            <div class="remarks">
                {{ $grade->remarks ?: 'No remarks available for this grade.' }}
            </div>

        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
