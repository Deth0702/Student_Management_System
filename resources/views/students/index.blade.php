<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Students | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        a {
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #111c36;
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding: 0 8px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #3b82f6;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: 700;
        }

        .section-title {
            color: #71809d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 25px 10px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border-radius: 9px;
            color: #aebbd2;
            font-size: 14px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .menu-link i {
            width: 20px;
            font-size: 16px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #263b65;
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #4f8cff;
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
            margin-bottom: 30px;
            gap: 20px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 750;
            color: #17233d;
        }

        .page-description {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification {
            width: 42px;
            height: 42px;
            border: 1px solid #e5eaf2;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            color: #64748b;
        }

        .avatar-admin {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #edf0f5;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 750;
            margin-top: 12px;
            color: #17233d;
        }

        .stat-note {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 13px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .green {
            background: #dcfce7;
            color: #16a34a;
        }

        .purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .content-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
        }

        .content-header h2 {
            font-size: 18px;
            color: #17233d;
        }

        .content-header p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #94a3b8;
        }

        .form-control {
            width: 100%;
            height: 45px;
            padding: 0 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 13px;
        }

        .search-box input {
            padding-left: 42px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }

        .btn-search {
            background: #17233d;
            color: white;
            padding: 0 22px;
            height: 45px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-reset {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 45px;
            padding: 0 18px;
            border: 1px solid #e2e8f0;
            color: #64748b;
            border-radius: 9px;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #f8fafc;
        }

        th {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 16px 14px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #475569;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 180px;
        }

        .student-photo {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            background: #eff6ff;
        }

        .student-initial {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }

        .student-name {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .student-parent {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-inactive {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-graduated {
            background: #f3e8ff;
            color: #9333ea;
        }

        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .action-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
        }

        .view {
            color: #2563eb;
        }

        .edit {
            color: #d97706;
        }

        .delete {
            color: #ef4444;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 15px;
            color: #475569;
            margin-bottom: 7px;
        }

        .pagination {
            margin-top: 23px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 30px;
        }

        @media(max-width: 1000px) {
            .stats-grid {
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
                text-align: center;
            }

            .main {
                margin-left: 75px;
                padding: 20px;
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .profile > div:not(.avatar-admin),
            .notification {
                display: none;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form {
                flex-direction: column;
            }

            .btn-search,
            .btn-reset {
                height: 43px;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2>StudentHub</h2>
    </div>

    <p class="section-title">MAIN MENU</p>

    <nav>
        <a href="{{ route('dashboard') }}"
           class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('students.index') }}"
           class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span class="menu-text">Students</span>
        </a>

       <a href="{{ route('teachers.index') }}"
            class="menu-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">

                <i class="fa-solid fa-chalkboard-teacher"></i>
                <span class="menu-text">Teachers</span>

         </a>
       <a href="{{ route('classrooms.index') }}"
            class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
                <i class="fas fa-door-open"></i>
                <span class="menu-text">Classrooms</span>
            </a>

       <a href="{{ route('classes.index') }}"  
            class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
            <i class="fas fa-school"></i>
            <span>Classes</span>
        </a>

        <a href="{{ route('subjects.index') }}" 
            class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Subjects</span>
        </a>
    </nav>

    <p class="section-title">ACADEMIC</p>

    <a href="{{ route('attendances.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-award"></i> Grades
</a>

    <a href="{{ route('payments.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-credit-card"></i> Payments
</a>

    <p class="section-title">SYSTEM</p>

   <a href="{{ route('reports.payments') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>
    <a href="#" class="menu-link">
        <i class="fa-solid fa-gear"></i>
        <span class="menu-text">Settings</span>
    </a>

</div>

<main class="main">

    <header class="topbar">

        <div>
            <p class="breadcrumb">Main Menu / Students</p>

            <h1 class="page-title">Student Management</h1>

            <p class="page-description">
                Manage and organize all student records.
            </p>
        </div>

        <div class="profile">

            <button class="notification" type="button">
                <i class="fa-regular fa-bell"></i>
            </button>

            <div class="avatar-admin">A</div>

            <div>
                <p class="admin-name">Administrator</p>
                <p class="admin-role">Admin Account</p>
            </div>

        </div>

    </header>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            Please check the form information and try again.

            <ul style="margin:10px 0 0 25px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTICS -->
    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <p class="stat-label">Total Students</p>
                    <h2 class="stat-number">
                        {{ number_format($totalStudents) }}
                    </h2>
                </div>

                <div class="stat-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <p class="stat-note">All registered students</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <p class="stat-label">Active Students</p>
                    <h2 class="stat-number">
                        {{ number_format($activeStudents) }}
                    </h2>
                </div>

                <div class="stat-icon green">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <p class="stat-note">Currently active students</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div>
                    <p class="stat-label">Graduated Students</p>
                    <h2 class="stat-number">
                        {{ number_format($graduatedStudents) }}
                    </h2>
                </div>

                <div class="stat-icon purple">
                    <i class="fa-solid fa-award"></i>
                </div>
            </div>

            <p class="stat-note">Successfully completed studies</p>
        </div>

    </section>

    <!-- ALL STUDENTS -->
    <section class="content-card">

        <div class="content-header">

            <div>
                <h2>All Students</h2>
                <p>View and manage student information.</p>
            </div>

            <a href="{{ route('students.create') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i>
                Add New Student
            </a>

        </div>

        <!-- SEARCH AND FILTER -->
        <form method="GET"
              action="{{ route('students.index') }}"
              class="filter-form">

            <div class="search-box">
                <i class="fa-solid fa-search"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by ID, name, email or phone..."
                    class="form-control">
            </div>

            <select name="status"
                    class="form-control"
                    style="max-width:180px;">

                <option value="">All Status</option>

                <option value="Active"
                    @selected(request('status') == 'Active')>
                    Active
                </option>

                <option value="Inactive"
                    @selected(request('status') == 'Inactive')>
                    Inactive
                </option>

                <option value="Graduated"
                    @selected(request('status') == 'Graduated')>
                    Graduated
                </option>

            </select>

            <button type="submit" class="btn-search">
                <i class="fa-solid fa-search"></i>
                Search
            </button>

            <a href="{{ route('students.index') }}" class="btn-reset">
                Reset
            </a>

        </form>

        <!-- STUDENT TABLE -->
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th style="text-align:center;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <!-- STUDENT PHOTO AND NAME -->
                            <td>
                                <div class="student-info">

                                    @php
                                        $photoExists = $student->photo
                                            && \Illuminate\Support\Facades\Storage::disk('public')->exists($student->photo);

                                        $photoUrl = $photoExists
                                            ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo)
                                            : null;
                                    @endphp

                                    @if($photoUrl)

                                        <img
                                            src="{{ $photoUrl }}"
                                            alt="{{ $student->first_name }}"
                                            class="student-photo"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div class="student-initial"
                                             style="display:none;">
                                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                        </div>

                                    @else

                                        <div class="student-initial">
                                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                        </div>

                                    @endif

                                    <div>
                                        <p class="student-name">
                                            {{ $student->first_name }}
                                            {{ $student->last_name }}
                                        </p>

                                        <p class="student-parent">
                                            {{ $student->parent_name ?? 'No parent information' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $student->student_id }}
                            </td>

                            <td>
                                {{ $student->gender }}
                            </td>

                            <td>
                                {{ $student->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $student->email ?? '-' }}
                            </td>

                            <!-- STATUS -->
                            <td>

                                @php
                                    $statusClass = match($student->status) {
                                        'Active' => 'status-active',
                                        'Inactive' => 'status-inactive',
                                        'Graduated' => 'status-graduated',
                                        default => 'status-inactive',
                                    };
                                @endphp

                                <span class="status {{ $statusClass }}">
                                    {{ $student->status }}
                                </span>

                            </td>

                            <!-- ACTIONS -->
                            <td>

                                <div class="actions">

                                   <a href="{{ route('students.show', $student) }}"
                                        title="View Student">
                                            <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('students.edit', $student) }}"
                                       class="action-btn edit"
                                       title="Edit Student">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>

                                    <form
                                        action="{{ route('students.destroy', $student) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Delete Student">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="empty-state">

                                    <i class="fa-solid fa-user-graduate"></i>

                                    <h3>No students found</h3>

                                    <p>
                                        Add a new student or change your search filters.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $students->links() }}
        </div>

    </section>

    <footer class="footer">
        © {{ date('Y') }} StudentHub. All rights reserved.
    </footer>

</main>

@include('partials.user-badge')
</body>
</html>
