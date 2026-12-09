<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Details | StudentHub</title>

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
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #111c36;
            padding: 25px 15px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 38px;
        }

        .brand i {
            background: #3b82f6;
            padding: 12px;
            border-radius: 10px;
        }

        .brand h2 {
            font-size: 21px;
        }

        .section-title {
            font-size: 11px;
            color: #8290aa;
            margin: 25px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            margin-bottom: 5px;
            color: #aab5ca;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #263b62;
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
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #172554;
        }

        .breadcrumb {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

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

        .btn-back {
            background: white;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .profile-card {
            background: white;
            border-radius: 14px;
            padding: 28px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 3px 15px rgba(15, 23, 42, .04);
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .profile-photo {
            width: 105px;
            height: 105px;
            border-radius: 18px;
            object-fit: cover;
            background: #e2e8f0;
            border: 4px solid #eff6ff;
        }

        .profile-placeholder {
            width: 105px;
            height: 105px;
            border-radius: 18px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .profile-info {
            flex: 1;
        }

        .profile-info h2 {
            font-size: 23px;
            color: #172554;
            margin-bottom: 9px;
        }

        .profile-info p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 8px;
        }

        .status.Active {
            background: #dcfce7;
            color: #15803d;
        }

        .status.Inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(15, 23, 42, .04);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #172554;
            padding-bottom: 17px;
            border-bottom: 1px solid #eef2f7;
            margin-bottom: 18px;
        }

        .card-title i {
            color: #3b82f6;
            margin-right: 9px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #94a3b8;
        }

        .info-value {
            color: #334155;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 13px;
        }

        .assignment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .assignment-table th,
        .assignment-table td {
            text-align: left;
            padding: 13px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .assignment-table th {
            color: #64748b;
            background: #f8fafc;
        }

        @media(max-width: 1000px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand h2,
            .section-title,
            .menu-text {
                display: none;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .menu-link {
                justify-content: center;
            }

            .main {
                margin-left: 75px;
                padding: 20px;
            }
        }

        @media(max-width: 500px) {
            .main {
                padding: 15px;
            }

            .profile-card {
                padding: 18px;
            }

            .info-card {
                padding: 17px;
            }

            .assignment-table {
                min-width: 550px;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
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

    <a href="{{ route('students.index') }}"
       class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate"></i>
        <span class="menu-text">Students</span>
    </a>

    <a href="{{ route('teachers.index') }}"
       class="menu-link active">
        <i class="fas fa-chalkboard-teacher"></i>
        <span class="menu-text">Teachers</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-school"></i>
        <span class="menu-text">Classrooms</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chalkboard"></i>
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

<!-- MAIN -->
<main class="main">

    <div class="topbar">
        <div>
            <h1>Teacher Details</h1>
            <div class="breadcrumb">Dashboard / Teachers / Details</div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('teachers.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-edit">
                <i class="fas fa-pen"></i> Edit Teacher
            </a>

            <a href="{{ route('teacher-assignments.create', ['teacher_id' => $teacher->id]) }}" class="btn btn-edit">
                <i class="fas fa-user-tie"></i> Assign Class
            </a>
        </div>
    </div>

    <!-- PROFILE -->
    <section class="profile-card">

        @if($teacher->photo)
            <img
                src="{{ asset('storage/' . $teacher->photo) }}"
                alt="Teacher Photo"
                class="profile-photo">
        @else
            <div class="profile-placeholder">
                <i class="fas fa-user-tie"></i>
            </div>
        @endif

        <div class="profile-info">
            <h2>{{ $teacher->full_name }}</h2>

            <p>
                <i class="fas fa-id-card"></i>
                Teacher ID: {{ $teacher->teacher_id }}
            </p>

            <p>
                <i class="fas fa-briefcase"></i>
                {{ $teacher->specialization ?: 'No specialization provided' }}
            </p>

            <span class="status {{ $teacher->status }}">
                {{ $teacher->status }}
            </span>
        </div>

    </section>

    <div class="content-grid">

        <!-- PERSONAL INFORMATION -->
        <section class="info-card">

            <h3 class="card-title">
                <i class="fas fa-user"></i>
                Personal Information
            </h3>

            <div class="info-row">
                <span class="info-label">First Name</span>
                <span class="info-value">{{ $teacher->first_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Last Name</span>
                <span class="info-value">{{ $teacher->last_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Gender</span>
                <span class="info-value">{{ $teacher->gender ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Date of Birth</span>
                <span class="info-value">
                    {{ $teacher->date_of_birth?->format('d M Y') ?? 'N/A' }}
                </span>
            </div>

        </section>

        <!-- CONTACT INFORMATION -->
        <section class="info-card">

            <h3 class="card-title">
                <i class="fas fa-address-book"></i>
                Contact Information
            </h3>

            <div class="info-row">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $teacher->phone ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $teacher->email ?: 'N/A' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Address</span>
                <span class="info-value">{{ $teacher->address ?: 'N/A' }}</span>
            </div>

        </section>

        <!-- PROFESSIONAL INFORMATION -->
        <section class="info-card">

            <h3 class="card-title">
                <i class="fas fa-briefcase"></i>
                Professional Information
            </h3>

            <div class="info-row">
                <span class="info-label">Qualification</span>
                <span class="info-value">
                    {{ $teacher->qualification ?: 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Specialization</span>
                <span class="info-value">
                    {{ $teacher->specialization ?: 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Hire Date</span>
                <span class="info-value">
                    {{ $teacher->hire_date?->format('d M Y') ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">{{ $teacher->status }}</span>
            </div>

        </section>

        <!-- SYSTEM INFORMATION -->
        <section class="info-card">

            <h3 class="card-title">
                <i class="fas fa-database"></i>
                System Information
            </h3>

            <div class="info-row">
                <span class="info-label">Teacher Record ID</span>
                <span class="info-value">#{{ $teacher->id }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Created At</span>
                <span class="info-value">
                    {{ $teacher->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Last Updated</span>
                <span class="info-value">
                    {{ $teacher->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </span>
            </div>

        </section>

        <!-- TEACHING ASSIGNMENTS -->
        <section class="info-card full-width">

            <h3 class="card-title">
                <i class="fas fa-book-open"></i>
                Teaching Assignments
            </h3>

            @if($teacher->assignments->count() > 0)

                <div class="table-wrapper">
                    <table class="assignment-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Class</th>
                                <th>Subject</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($teacher->assignments as $index => $assignment)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $assignment->schoolClass?->class_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $assignment->subject?->subject_name ?? 'N/A' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="empty-state">
                    <i class="fas fa-folder-open"
                       style="font-size:30px; margin-bottom:12px;"></i>

                    <p>No teaching assignments found.</p>
                </div>

            @endif

        </section>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
