<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Details | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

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
            padding: 0 10px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #3b82f6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 21px;
        }

        .section-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 12px 12px;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2563eb;
            color: white;
        }

        .menu-link i {
            width: 20px;
            text-align: center;
        }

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
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 700;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 6px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-back {
            background: white;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .profile-photo {
            width: 105px;
            height: 105px;
            border-radius: 18px;
            object-fit: cover;
            background: #dbeafe;
        }

        .profile-initial {
            width: 105px;
            height: 105px;
            border-radius: 18px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
        }

        .profile-info h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .profile-info p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-active {
            color: #15803d;
            background: #dcfce7;
        }

        .status-inactive {
            color: #b91c1c;
            background: #fee2e2;
        }

        .status-graduated {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .section-heading {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-heading i {
            color: #2563eb;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .detail-item {
            min-width: 0;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            overflow-wrap: anywhere;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            text-align: left;
            padding: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #475569;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .green {
            background: #dcfce7;
            color: #16a34a;
        }

        .stat-info p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .stat-info h3 {
            font-size: 23px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            padding: 20px;
        }

        @media(max-width: 1000px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand h2,
            .section-title,
            .menu-text {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .menu-link i {
                font-size: 18px;
            }

            .main {
                margin-left: 75px;
                padding: 20px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .top-actions {
                width: 100%;
            }

            .btn {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>StudentHub</h2>
    </div>

    <p class="section-title">MAIN MENU</p>

    <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="fas fa-house"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('students.index') }}"
       class="menu-link active">
        <i class="fas fa-user-graduate"></i>
        <span class="menu-text">Students</span>
    </a>

    <a href="{{ route('teachers.index') }}" class="menu-link">
        <i class="fas fa-chalkboard-teacher"></i>
        <span class="menu-text">Teachers</span>
    </a>

    <a href="#" class="menu-link">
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

    <p class="section-title">ACADEMIC</p>

    <a href="#" class="menu-link">
        <i class="fas fa-calendar-check"></i>
        <span class="menu-text">Attendance</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-bar"></i>
        <span class="menu-text">Grades</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-money-bill"></i>
        <span class="menu-text">Payments</span>
    </a>

    <p class="section-title">SYSTEM</p>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-pie"></i>
        <span class="menu-text">Reports</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-gear"></i>
        <span class="menu-text">Settings</span>
    </a>

</aside>


<!-- MAIN CONTENT -->
<main class="main">

    <!-- HEADER -->
    <div class="topbar">

        <div>
            <h1>Student Details</h1>
            <p>View complete student information and academic records.</p>
        </div>

        <div class="top-actions">

            <a href="{{ route('students.index') }}"
               class="btn btn-back">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="btn btn-edit">
                <i class="fas fa-pen"></i>
                Edit Student
            </a>

        </div>

    </div>


    <!-- PROFILE -->
    <div class="card">

        <div class="profile-card">

            <div>
                @if($student->photo)
                    <img
                        src="{{ asset('storage/' . $student->photo) }}"
                        alt="Student Photo"
                        class="profile-photo"
                    >
                @else
                    <div class="profile-initial">
                        {{ strtoupper(substr($student->first_name ?? 'S', 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="profile-info">

                <h2>
                    {{ $student->first_name }}
                    {{ $student->last_name }}
                </h2>

                <p>
                    <i class="fas fa-id-card"></i>
                    Student ID: {{ $student->student_id }}
                </p>

                <p>
                    <i class="fas fa-calendar"></i>
                    Registered:
                    {{ $student->created_at?->format('d M Y') ?? 'N/A' }}
                </p>

                @php
                    $statusClass = match($student->status) {
                        'Active' => 'status-active',
                        'Graduated' => 'status-graduated',
                        default => 'status-inactive',
                    };
                @endphp

                <span class="status {{ $statusClass }}">
                    {{ $student->status }}
                </span>

            </div>

        </div>

    </div>


    <!-- PERSONAL INFORMATION -->
    <div class="card">

        <h3 class="section-heading">
            <i class="fas fa-user"></i>
            Personal Information
        </h3>

        <div class="info-grid">

            <div class="detail-item">
                <p class="detail-label">First Name</p>
                <p class="detail-value">{{ $student->first_name }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Last Name</p>
                <p class="detail-value">{{ $student->last_name }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Gender</p>
                <p class="detail-value">{{ $student->gender ?? 'N/A' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Date of Birth</p>
                <p class="detail-value">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Phone Number</p>
                <p class="detail-value">{{ $student->phone ?? 'N/A' }}</p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Email Address</p>
                <p class="detail-value">{{ $student->email ?? 'N/A' }}</p>
            </div>

            <div class="detail-item full-width">
                <p class="detail-label">Address</p>
                <p class="detail-value">{{ $student->address ?? 'N/A' }}</p>
            </div>

        </div>

    </div>


    <!-- PARENT INFORMATION -->
    <div class="card">

        <h3 class="section-heading">
            <i class="fas fa-users"></i>
            Parent / Guardian Information
        </h3>

        <div class="info-grid">

            <div class="detail-item">
                <p class="detail-label">Parent / Guardian Name</p>
                <p class="detail-value">
                    {{ $student->parent_name ?? 'N/A' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Phone Number</p>
                <p class="detail-value">
                    {{ $student->parent_phone ?? 'N/A' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Email Address</p>
                <p class="detail-value">
                    {{ $student->parent_email ?? 'N/A' }}
                </p>
            </div>

            <div class="detail-item">
                <p class="detail-label">Relationship</p>
                <p class="detail-value">
                    {{ $student->relationship ?? 'N/A' }}
                </p>
            </div>

        </div>

    </div>


    <!-- ENROLLMENT HISTORY -->
    <div class="card">

        <h3 class="section-heading">
            <i class="fas fa-school"></i>
            Enrollment History
        </h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Academic Year</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($student->enrollments as $enrollment)

                        <tr>

                            <td>
                                {{ $enrollment->schoolClass?->class_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $enrollment->academic_year ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $enrollment->enrollment_date
                                    ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d M Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <span class="status status-active">
                                    {{ $enrollment->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty">
                                <i class="fas fa-folder-open"></i>
                                No enrollment records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- ACADEMIC RECORDS -->
    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-icon blue">
                <i class="fas fa-calendar-check"></i>
            </div>

            <div class="stat-info">
                <p>Attendance Records</p>
                <h3>{{ $student->attendances->count() }}</h3>
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-icon purple">
                <i class="fas fa-chart-line"></i>
            </div>

            <div class="stat-info">
                <p>Grade Records</p>
                <h3>{{ $student->grades->count() }}</h3>
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-icon green">
                <i class="fas fa-money-bill-wave"></i>
            </div>

            <div class="stat-info">
                <p>Payment Records</p>
                <h3>{{ $student->payments->count() }}</h3>
            </div>

        </div>

    </div>


    <!-- FOOTER -->
    <div class="footer">
        © {{ date('Y') }} StudentHub. All rights reserved.
    </div>

</main>

@include('partials.user-badge')
</body>
</html>
