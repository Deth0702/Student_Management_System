<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Details | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 16px;
            overflow-y: auto;
            color: white;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            padding: 0 12px 30px;
        }

        .brand i { color: #60a5fa; margin-right: 8px; }

        .menu-title {
            color: #8492ad;
            font-size: 11px;
            font-weight: bold;
            margin: 22px 12px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            color: #b8c3d8;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #263b62;
            color: white;
        }

        .sidebar a i { width: 18px; text-align: center; }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 { font-size: 24px; }

        .user {
            background: white;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 14px;
        }

        .breadcrumb {
            margin-bottom: 18px;
            font-size: 13px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            border: none;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #e2e8f0; color: #334155; }

        .subject-banner {
            background: linear-gradient(120deg, #1d4ed8, #3b82f6);
            border-radius: 14px;
            padding: 28px;
            color: white;
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 24px;
            box-shadow: 0 5px 15px rgba(37,99,235,.15);
        }

        .subject-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,.17);
            border-radius: 15px;
            display: grid;
            place-items: center;
            font-size: 30px;
        }

        .subject-banner h1 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .subject-banner p {
            color: #dbeafe;
            font-size: 13px;
        }

        .banner-code {
            display: inline-block;
            background: rgba(255,255,255,.18);
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            margin-top: 10px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        .status-active { background: #dcfce7; color: #15803d; }
        .status-inactive { background: #fee2e2; color: #dc2626; }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf0f4;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .card-title i { color: #2563eb; }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .info-row:last-child { border-bottom: none; }

        .info-label { color: #64748b; }
        .info-value { font-weight: bold; text-align: right; }

        .description {
            color: #475569;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .class-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .class-table th {
            background: #f8fafc;
            color: #64748b;
            text-align: left;
            font-size: 12px;
            padding: 13px;
        }

        .class-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .table-wrap { overflow-x: auto; }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px !important;
        }

        .empty i {
            display: block;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .bottom-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; padding: 20px; }
        }

        @media(max-width: 650px) {
            .sidebar { width: 65px; padding: 20px 8px; }
            .brand { font-size: 0; padding: 10px; }
            .brand i { font-size: 22px; }
            .sidebar a { justify-content: center; font-size: 0; }
            .sidebar a i { font-size: 17px; }
            .menu-title { display: none; }
            .main { margin-left: 65px; padding: 15px; }
            .details-grid { grid-template-columns: 1fr; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .subject-banner { padding: 20px; }
            .subject-banner h1 { font-size: 20px; }
            .bottom-actions { flex-wrap: wrap; }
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
        <i class="fas fa-chart-pie"></i> Dashboard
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

    <a href="{{ route('subjects.index') }}" class="active">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="menu-title">ACADEMIC</div>

    <a href="#"><i class="fas fa-calendar-check"></i> Attendance</a>
    <a href="#"><i class="fas fa-award"></i> Grades</a>
    <a href="#"><i class="fas fa-money-bill"></i> Payments</a>

    <div class="menu-title">SYSTEM</div>

    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>

</aside>

<main class="main">

    <div class="topbar">
        <h2>Subject Management</h2>

        <div class="user">
            <i class="fas fa-user-circle"></i> Administrator
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('subjects.index') }}">Subjects</a>
        <i class="fas fa-chevron-right" style="font-size:10px; margin:0 8px;"></i>
        Subject Details
    </div>

    <div class="page-heading">
        <div>
            <h1>Subject Details</h1>
            <p>View complete academic subject information.</p>
        </div>
    </div>

    <div class="subject-banner">
        <div class="subject-icon">
            <i class="fas fa-book-open"></i>
        </div>

        <div>
            <h1>{{ $subject->subject_name }}</h1>
            <p>Academic Subject Information</p>

            <span class="banner-code">
                {{ $subject->subject_code }}
            </span>

            <br>

            <span class="status {{ $subject->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                {{ $subject->status }}
            </span>
        </div>
    </div>

    <div class="details-grid">

        <div class="card">

            <div class="card-title">
                <i class="fas fa-info-circle"></i>
                General Information
            </div>

            <div class="info-row">
                <span class="info-label">Subject Code</span>
                <span class="info-value">{{ $subject->subject_code }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Subject Name</span>
                <span class="info-value">{{ $subject->subject_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Credit Hours</span>
                <span class="info-value">{{ $subject->credit_hours }} Hours</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">{{ $subject->status }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Created At</span>
                <span class="info-value">
                    {{ $subject->created_at?->format('d M Y') ?? 'N/A' }}
                </span>
            </div>

        </div>

        <div class="card">

            <div class="card-title">
                <i class="fas fa-align-left"></i>
                Description
            </div>

            <p class="description">
                {{ $subject->description ?: 'No description provided for this subject.' }}
            </p>

        </div>

    </div>

    <div class="card">

        <div class="card-title">
            <i class="fas fa-school"></i>
            Assigned Classes
        </div>

        <div class="table-wrap">

            <table class="class-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class Name</th>
                        <th>Grade Level</th>
                        <th>Academic Year</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subject->classes as $class)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $class->class_name }}</strong></td>
                            <td>{{ $class->grade_level }}</td>
                            <td>{{ $class->academic_year }}</td>
                            <td>{{ $class->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                <i class="fas fa-school"></i>
                                No classes assigned to this subject yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="bottom-actions">

        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Subjects
        </a>

        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-primary">
            <i class="fas fa-pen"></i> Edit Subject
        </a>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
