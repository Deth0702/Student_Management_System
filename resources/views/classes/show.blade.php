<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Details | StudentHub</title>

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
            background: #f5f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #111c36;
            color: white;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-label {
            color: #8490a8;
            font-size: 11px;
            font-weight: 700;
            padding: 15px 12px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            color: #aeb9ce;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #263653;
            color: white;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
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
            font-weight: 800;
        }

        .topbar p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile strong {
            font-size: 13px;
        }

        .profile small {
            display: block;
            color: #94a3b8;
            margin-top: 4px;
            font-size: 11px;
        }

        .breadcrumb {
            margin-bottom: 20px;
            color: #94a3b8;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .header-card {
            background: linear-gradient(120deg, #1e40af, #3b82f6);
            color: white;
            padding: 28px;
            border-radius: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 20px;
        }

        .class-icon {
            width: 55px;
            height: 55px;
            background: rgba(255,255,255,.18);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .header-card h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .header-card p {
            font-size: 12px;
            opacity: .85;
        }

        .header-actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: none;
            cursor: pointer;
        }

        .btn-white {
            background: white;
            color: #1d4ed8;
        }

        .btn-light {
            background: rgba(255,255,255,.15);
            color: white;
            border: 1px solid rgba(255,255,255,.3);
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(255,255,255,.18);
            margin-top: 12px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .card h3 {
            font-size: 15px;
            margin-bottom: 22px;
            font-weight: 800;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #94a3b8;
        }

        .detail-value {
            font-weight: 700;
            text-align: right;
            color: #334155;
        }

        .schedule-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }

        .day {
            background: #eff6ff;
            color: #2563eb;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .empty {
            color: #94a3b8;
            font-size: 12px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 12px;
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .student-count {
            background: #eff6ff;
            color: #2563eb;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table th,
        .student-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
            white-space: nowrap;
        }

        .student-table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
        }

        .student-name {
            font-weight: 700;
            color: #334155;
        }

        .student-id {
            color: #64748b;
        }

        .enrollment-status {
            padding: 6px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
        }

        .empty-students {
            text-align: center;
            padding: 40px 15px;
            color: #94a3b8;
        }

        .empty-students i {
            font-size: 35px;
            margin-bottom: 12px;
            color: #cbd5e1;
        }

        .empty-students p {
            font-size: 13px;
        }

        .student-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .student-heading h3 {
            margin-bottom: 0;
        }

        .btn-add {
            background: #2563eb;
            color: white;
        }

        .btn-add:hover {
            background: #1d4ed8;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 20px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .header-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar {
                align-items: flex-start;
            }

            .profile {
                display: none;
            }

            .student-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        StudentHub
    </div>

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>

    <a href="{{ route('students.index') }}" class="nav-link">
        <i class="fas fa-user-graduate"></i> Students
    </a>

    <a href="{{ route('teachers.index') }}" class="nav-link">
        <i class="fas fa-chalkboard-teacher"></i> Teachers
    </a>

    <a href="{{ route('classrooms.index') }}" class="nav-link">
        <i class="fas fa-door-open"></i> Classrooms
    </a>

    <a href="{{ route('classes.index') }}" class="nav-link active">
        <i class="fas fa-school"></i> Classes
    </a>

    <a href="{{ route('subjects.index') }}" class="nav-link">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="menu-label">ACADEMIC</div>

    <a href="{{ route('class-subjects.index') }}" class="nav-link">
        <i class="fas fa-link"></i> Class Subjects
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-chart-line"></i> Grades
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-money-bill-wave"></i> Payments
    </a>

    <div class="menu-label">SYSTEM</div>

    <a href="#" class="nav-link">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Class Details</h1>
            <p>View complete class information and schedule.</p>
        </div>

        <div class="profile">
            <div class="avatar">
                <i class="fas fa-user"></i>
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Administrator</small>
            </div>
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('classes.index') }}">Classes</a>
        / Class Details
    </div>

    @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <section class="header-card">

        <div>
            <div class="class-icon">
                <i class="fas fa-school"></i>
            </div>

            <h2>{{ $class->class_name }}</h2>

            <p>
                {{ $class->grade_level }}
                &nbsp; | &nbsp;
                Academic Year: {{ $class->academic_year }}
            </p>

            <span class="status">{{ $class->status }}</span>
        </div>

        <div class="header-actions">

            <a href="{{ route('classes.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('enrollments.create', $class) }}"
               class="btn btn-white">
                <i class="fas fa-user-plus"></i>
                Add Student
            </a>

            <a href="{{ route('classes.edit', $class) }}" class="btn btn-white">
                <i class="fas fa-edit"></i>
                Edit Class
            </a>

        </div>

    </section>

    <div class="details-grid">

        <!-- GENERAL INFORMATION -->
        <section class="card">

            <h3>
                <i class="fas fa-info-circle" style="color:#2563eb;"></i>
                General Information
            </h3>

            <div class="detail-row">
                <span class="detail-label">Class ID</span>
                <span class="detail-value">#{{ $class->id }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Class Name</span>
                <span class="detail-value">{{ $class->class_name }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Grade Level</span>
                <span class="detail-value">{{ $class->grade_level }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Academic Year</span>
                <span class="detail-value">{{ $class->academic_year }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Maximum Students</span>
                <span class="detail-value">{{ $class->max_students }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Enrolled Students</span>
                <span class="detail-value">
                    {{ $class->enrollments->where('status', 'Enrolled')->count() }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">{{ $class->status }}</span>
            </div>

        </section>

        <!-- CLASSROOM INFORMATION -->
        <section class="card">

            <h3>
                <i class="fas fa-door-open" style="color:#16a34a;"></i>
                Classroom Information
            </h3>

            @if($class->classroom)

                <div class="detail-row">
                    <span class="detail-label">Room Number</span>
                    <span class="detail-value">
                        {{ $class->classroom->room_number }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Room Name</span>
                    <span class="detail-value">
                        {{ $class->classroom->room_name ?? '--' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Building</span>
                    <span class="detail-value">
                        {{ $class->classroom->building ?? '--' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Floor</span>
                    <span class="detail-value">
                        {{ $class->classroom->floor ?? '--' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Room Capacity</span>
                    <span class="detail-value">
                        {{ $class->classroom->capacity }} Students
                    </span>
                </div>

            @else

                <p class="empty">No classroom has been assigned to this class.</p>

            @endif

        </section>

        <!-- CLASS SCHEDULE -->
        <section class="card full-width">

            <h3>
                <i class="fas fa-calendar-alt" style="color:#d97706;"></i>
                Class Schedule
            </h3>

            <div class="detail-row">
                <span class="detail-label">Start Time</span>
                <span class="detail-value">
                    {{ $class->start_time ? \Carbon\Carbon::parse($class->start_time)->format('h:i A') : '--' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">End Time</span>
                <span class="detail-value">
                    {{ $class->end_time ? \Carbon\Carbon::parse($class->end_time)->format('h:i A') : '--' }}
                </span>
            </div>

            <div style="margin-top:20px;">
                <p class="detail-label" style="font-size:12px;">Days of Week</p>

                <div class="schedule-list">
                    @forelse($class->days_of_week ?? [] as $day)
                        <span class="day">{{ $day }}</span>
                    @empty
                        <span class="empty">No schedule days assigned.</span>
                    @endforelse
                </div>
            </div>

        </section>

        <!-- ENROLLED STUDENTS -->
        <section class="card full-width">

            <div class="student-heading">

                <h3>
                    <i class="fas fa-user-graduate" style="color:#2563eb;"></i>
                    Enrolled Students
                </h3>

                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">

                    <span class="student-count">
                        {{ $class->enrollments->where('status', 'Enrolled')->count() }}
                        Students
                    </span>

                    <a href="{{ route('enrollments.create', $class) }}"
                       class="btn btn-add">
                        <i class="fas fa-plus"></i>
                        Add Student
                    </a>

                </div>

            </div>

            <div class="table-wrap">

                <table class="student-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Gender</th>
                            <th>Enrollment Date</th>
                            <th>Academic Year</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($class->enrollments as $enrollment)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="student-id">
                                    {{ $enrollment->student->student_id ?? 'N/A' }}
                                </td>

                                <td class="student-name">
                                    {{ $enrollment->student->first_name ?? '' }}
                                    {{ $enrollment->student->last_name ?? '' }}
                                </td>

                                <td>
                                    {{ $enrollment->student->gender ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $enrollment->enrollment_date
                                        ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d M Y')
                                        : '--' }}
                                </td>

                                <td>{{ $enrollment->academic_year }}</td>

                                <td>
                                    <form action="{{ route('enrollments.status', $enrollment) }}"
                                          method="POST"
                                          style="display:flex; gap:6px; align-items:center;">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                style="padding:6px 8px; border:1px solid #dbe2ea; border-radius:6px; font-size:12px;">
                                            @foreach(['Enrolled', 'Transferred', 'Completed', 'Cancelled'] as $enrollmentStatus)
                                                <option value="{{ $enrollmentStatus }}"
                                                    {{ $enrollment->status === $enrollmentStatus ? 'selected' : '' }}>
                                                    {{ $enrollmentStatus }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                                style="padding:6px 10px; border:none; border-radius:6px; background:#2563eb; color:white; font-size:12px; cursor:pointer;">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    <div class="empty-students">
                                        <i class="fas fa-user-graduate"></i>
                                        <p>No students enrolled in this class yet.</p>
                                        <p style="margin-top:7px;">
                                            Click Add Student to enroll your first student.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
