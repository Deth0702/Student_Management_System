<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #111c36;
            color: white;
            padding: 25px 15px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: 700;
        }

        .section-title {
            color: #8290aa;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 12px 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #bdc8dc;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link i {
            width: 20px;
            text-align: center;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #263b62;
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #60a5fa;
        }

        /* MAIN */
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
            gap: 15px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #172554;
        }

        .topbar p {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 15px rgba(15,23,42,.04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .blue { background: #dbeafe; color: #2563eb; }
        .green { background: #dcfce7; color: #16a34a; }
        .red { background: #fee2e2; color: #dc2626; }

        .stat-info p {
            color: #64748b;
            font-size: 13px;
        }

        .stat-info h2 {
            font-size: 25px;
            margin: 4px 0;
        }

        .stat-info span {
            color: #94a3b8;
            font-size: 12px;
        }

        /* CONTENT */
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(15,23,42,.04);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .content-header h2 {
            font-size: 19px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 220px;
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 14px;
            color: #94a3b8;
        }

        .search-box input,
        .filters select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            outline: none;
            background: white;
            color: #334155;
        }

        .search-box input {
            padding-left: 40px;
        }

        .search-box input:focus,
        .filters select:focus {
            border-color: #3b82f6;
        }

        .filters select {
            width: 160px;
        }

        /* TABLE */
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
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #475569;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .teacher-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .teacher-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: #e2e8f0;
        }

        .teacher-name {
            font-weight: 600;
            color: #1e293b;
        }

        .teacher-email {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .view-btn { background: #dbeafe; color: #2563eb; }
        .edit-btn { background: #fef3c7; color: #d97706; }
        .delete-btn { background: #fee2e2; color: #dc2626; }

        .pagination {
            margin-top: 22px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 12px;
        }

        @media(max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 9px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 25px;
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
                font-size: 17px;
            }

            .main {
                margin-left: 75px;
                padding: 20px;
            }
        }

        @media(max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content-card {
                padding: 16px;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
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

    
<div class="section-title">Main Menu</div>

<a href="{{ route('dashboard') }}"
   class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="fas fa-house"></i>
    <span class="menu-text">Dashboard</span>
</a>

<a href="{{ route('students.index') }}"
   class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
    <i class="fas fa-user-graduate"></i>
    <span class="menu-text">Students</span>
</a>

<a href="{{ route('teachers.index') }}"
   class="menu-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
    <i class="fas fa-chalkboard-teacher"></i>
    <span class="menu-text">Teachers</span>
</a>

<a href="{{ route('classrooms.index') }}"
   class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-door-open"></i>
    <span class="menu-text">Classrooms</span>
</a>

<a href="{{ route('classes.index') }}"  class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-school"></i>
    <span>Classes</span>
</a>

<a href="{{ route('subjects.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-book"></i> Subjects
</a>

<div class="section-title">Academic</div>

<a href="{{ route('attendances.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-calendar-check"></i> Attendance
</a>

<a href="{{ route('grades.index') }}"  class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-award"></i> Grades
</a>

<a href="{{ route('payments.index') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-award"></i> Grades
    <i class="fas fa-credit-card"></i> Payments
</a>
<div class="section-title">System</div>

<a href="{{ route('reports.payments') }}" class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

<a href="#" class="menu-link">
    <i class="fas fa-gear"></i>
    <span class="menu-text">Settings</span>
</a>


</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <div class="topbar">
        <div>
            <h1>Teacher Management</h1>
            <p>Manage and organize your school's teachers</p>
        </div>

        <div class="admin-profile">
            <div class="admin-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <p style="font-size:11px;color:#94a3b8;">Administrator</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-info">
                <p>Total Teachers</p>
                <h2>{{ number_format($totalTeachers) }}</h2>
                <span>Registered teachers</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-info">
                <p>Active Teachers</p>
                <h2>{{ number_format($activeTeachers) }}</h2>
                <span>Currently active</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stat-info">
                <p>Inactive Teachers</p>
                <h2>{{ number_format($inactiveTeachers) }}</h2>
                <span>Currently inactive</span>
            </div>
        </div>

    </div>

    <!-- TEACHER TABLE -->
    <div class="content-card">

        <div class="content-header">
            <div>
                <h2>All Teachers</h2>
                <p style="color:#94a3b8;font-size:13px;margin-top:5px;">
                    View and manage teacher information
                </p>
            </div>

            <a href="{{ route('teachers.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                Add New Teacher
            </a>
        </div>

        <!-- SEARCH AND FILTER -->
        <form action="{{ route('teachers.index') }}" method="GET" class="filters">

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Search teacher name, ID, email..."
                    value="{{ request('search') }}">
            </div>

            <select name="status">
                <option value="">All Status</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            <button type="submit" class="btn-primary">
                <i class="fas fa-filter"></i>
                Filter
            </button>

            <a href="{{ route('teachers.index') }}"
               class="btn-primary"
               style="background:#64748b;">
                <i class="fas fa-rotate-left"></i>
                Reset
            </a>

        </form>

        <!-- TABLE -->
        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Teacher ID</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($teachers as $teacher)

                        <tr>

                            <td>
                                <div class="teacher-info">

                                    @if($teacher->photo)
                                        <img
                                            src="{{ asset('storage/' . $teacher->photo) }}"
                                            class="teacher-avatar"
                                            alt="Teacher photo">
                                    @else
                                        <div class="teacher-avatar"
                                             style="display:flex;align-items:center;justify-content:center;color:#64748b;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="teacher-name">
                                            {{ $teacher->full_name }}
                                        </div>
                                        <div class="teacher-email">
                                            {{ $teacher->email ?: 'No email' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $teacher->teacher_id }}</td>

                            <td>{{ $teacher->gender }}</td>

                            <td>{{ $teacher->phone ?: 'N/A' }}</td>

                            <td>{{ $teacher->qualification ?: 'N/A' }}</td>

                            <td>
                                {{ $teacher->hire_date
                                    ? $teacher->hire_date->format('d M Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <span class="status {{ $teacher->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                    {{ $teacher->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('teachers.show', $teacher->id) }}"
                                       class="action-btn view-btn"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('teachers.edit', $teacher->id) }}"
                                       class="action-btn edit-btn"
                                       title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('teachers.destroy', $teacher->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this teacher?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn delete-btn"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h3>No Teachers Found</h3>
                                    <p>Start by adding your first teacher.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="pagination">
            {{ $teachers->withQueryString()->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
