<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classroom Details | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body { background: #f4f7fb; color: #1e293b; }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
        }

        .brand i { font-size: 28px; color: #60a5fa; }
        .brand h2 { font-size: 21px; }

        .section-title {
            color: #8290aa;
            font-size: 11px;
            font-weight: 700;
            padding: 15px 12px 8px;
            text-transform: uppercase;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #aab6cc;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu-link i { width: 20px; }

        .menu-link:hover,
        .menu-link.active {
            background: #263858;
            color: white;
        }

        .menu-link.active { border-left: 3px solid #60a5fa; }

        .main {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h1 { font-size: 26px; color: #172554; }
        .topbar p { color: #64748b; font-size: 14px; margin-top: 5px; }

        .admin { display: flex; align-items: center; gap: 12px; }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .admin-info strong { display: block; font-size: 14px; }
        .admin-info span { color: #64748b; font-size: 12px; }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .breadcrumb a { color: #2563eb; text-decoration: none; }

        .profile-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15,23,42,.04);
        }

        .profile-left { display: flex; align-items: center; gap: 18px; }

        .profile-icon {
            width: 85px;
            height: 85px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #2563eb;
            font-size: 36px;
        }

        .profile-info h2 { font-size: 22px; color: #172554; margin-bottom: 7px; }
        .profile-info p { font-size: 13px; color: #64748b; margin-bottom: 9px; }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .available { background: #dcfce7; color: #15803d; }
        .occupied { background: #dbeafe; color: #1d4ed8; }
        .maintenance { background: #fee2e2; color: #dc2626; }

        .profile-actions { display: flex; gap: 10px; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-back { background: #f1f5f9; color: #475569; }
        .btn-edit { background: #2563eb; color: white; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 3px 12px rgba(15,23,42,.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .blue { background: #dbeafe; color: #2563eb; }
        .green { background: #dcfce7; color: #16a34a; }
        .orange { background: #ffedd5; color: #ea580c; }

        .stat-info p { font-size: 12px; color: #64748b; margin-bottom: 6px; }
        .stat-info h2 { font-size: 23px; color: #172554; }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .details-card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(15,23,42,.04);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 18px;
            font-size: 16px;
            color: #172554;
        }

        .card-heading i { color: #2563eb; }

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
        .info-value { color: #1e293b; font-weight: 600; text-align: right; }

        .full-width { grid-column: 1 / -1; }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 550px; }

        th {
            background: #f8fafc;
            text-align: left;
            padding: 13px;
            color: #64748b;
            font-size: 11px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
            font-size: 13px;
        }

        .empty i { display: block; font-size: 30px; margin-bottom: 10px; }

        @media(max-width: 1000px) {
            .details-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 800px) {
            .sidebar { width: 75px; padding: 20px 9px; }
            .brand { justify-content: center; padding: 0 0 30px; }
            .brand h2, .section-title, .menu-text { display: none; }
            .menu-link { justify-content: center; padding: 14px 8px; }
            .main { margin-left: 75px; padding: 20px 14px; }
        }

        @media(max-width: 600px) {
            .profile-card { flex-direction: column; align-items: flex-start; }
            .profile-actions { width: 100%; }
            .profile-actions .btn { flex: 1; justify-content: center; }
            .profile-left { align-items: flex-start; }
            .profile-icon { width: 65px; height: 65px; font-size: 27px; }
            .profile-info h2 { font-size: 18px; }
            .stats-grid { grid-template-columns: 1fr; }
            .admin-info { display: none; }
            .topbar h1 { font-size: 20px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <i class="fas fa-graduation-cap"></i>
        <h2>StudentHub</h2>
    </div>

    <div class="section-title">Main Menu</div>

    <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="fas fa-house"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('students.index') }}" class="menu-link">
        <i class="fas fa-user-graduate"></i>
        <span class="menu-text">Students</span>
    </a>

    <a href="{{ route('teachers.index') }}" class="menu-link">
        <i class="fas fa-chalkboard-teacher"></i>
        <span class="menu-text">Teachers</span>
    </a>

    <a href="{{ route('classrooms.index') }}" class="menu-link active">
        <i class="fas fa-door-open"></i>
        <span class="menu-text">Classrooms</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-school"></i>
        <span class="menu-text">Classes</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-book"></i>
        <span class="menu-text">Subjects</span>
    </a>

    <div class="section-title">Academic</div>

    <a href="#" class="menu-link">
        <i class="fas fa-calendar-check"></i>
        <span class="menu-text">Attendance</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-line"></i>
        <span class="menu-text">Grades</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-money-bill"></i>
        <span class="menu-text">Payments</span>
    </a>

    <div class="section-title">System</div>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-pie"></i>
        <span class="menu-text">Reports</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-gear"></i>
        <span class="menu-text">Settings</span>
    </a>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Classroom Details</h1>
            <p>View classroom information and assigned classes.</p>
        </div>

        <div class="admin">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Administrator</strong>
                <span>System Admin</span>
            </div>
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('classrooms.index') }}">Classrooms</a>
        <i class="fas fa-chevron-right"></i>
        <span>Details</span>
    </div>

    <div class="profile-card">

        <div class="profile-left">
            <div class="profile-icon">
                <i class="fas fa-door-open"></i>
            </div>

            <div class="profile-info">
                <h2>{{ $classroom->room_name ?: 'Unnamed Room' }}</h2>
                <p>Room Number: {{ $classroom->room_number }}</p>

                <span class="status {{ strtolower($classroom->status) }}">
                    {{ $classroom->status }}
                </span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="{{ route('classrooms.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            <a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-edit">
                <i class="fas fa-pen"></i> Edit Classroom
            </a>
        </div>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p>Room Capacity</p>
                <h2>{{ number_format($classroom->capacity) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-school"></i>
            </div>
            <div class="stat-info">
                <p>Assigned Classes</p>
                <h2>{{ $classroom->schoolClasses->count() }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-info">
                <p>Building</p>
                <h2 style="font-size:18px;">
                    {{ $classroom->building ?: 'N/A' }}
                </h2>
            </div>
        </div>

    </div>

    <div class="details-grid">

        <div class="details-card">

            <div class="card-heading">
                <i class="fas fa-info-circle"></i>
                Basic Information
            </div>

            <div class="info-row">
                <span class="info-label">Room Number</span>
                <span class="info-value">{{ $classroom->room_number }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Room Name</span>
                <span class="info-value">{{ $classroom->room_name ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Capacity</span>
                <span class="info-value">{{ number_format($classroom->capacity) }} Students</span>
            </div>

            <div class="info-row">
                <span class="info-label">Building</span>
                <span class="info-value">{{ $classroom->building ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Floor</span>
                <span class="info-value">{{ $classroom->floor ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">{{ $classroom->status }}</span>
            </div>

        </div>

        <div class="details-card">

            <div class="card-heading">
                <i class="fas fa-align-left"></i>
                Description
            </div>

            <p style="font-size:13px;line-height:1.8;color:#64748b;">
                {{ $classroom->description ?: 'No description has been provided for this classroom.' }}
            </p>

        </div>

        <div class="details-card full-width">

            <div class="card-heading">
                <i class="fas fa-school"></i>
                Assigned Classes
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>CLASS NAME</th>
                            <th>GRADE LEVEL</th>
                            <th>ACADEMIC YEAR</th>
                            <th>MAX STUDENTS</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($classroom->schoolClasses as $schoolClass)
                            <tr>
                                <td><strong>{{ $schoolClass->class_name }}</strong></td>
                                <td>{{ $schoolClass->grade_level }}</td>
                                <td>{{ $schoolClass->academic_year }}</td>
                                <td>{{ $schoolClass->max_students }}</td>
                                <td>{{ $schoolClass->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty">
                                        <i class="fas fa-school"></i>
                                        No classes assigned to this classroom yet.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
