<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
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
            color: #fff;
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
            letter-spacing: 1px;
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
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #263653;
            color: #fff;
        }

        .nav-link.active {
            border-left: 3px solid #3b82f6;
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
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .page-title p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile-info strong {
            font-size: 13px;
        }

        .profile-info small {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 4px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            padding: 22px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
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

        .blue { background: #dbeafe; color: #2563eb; }
        .green { background: #dcfce7; color: #16a34a; }
        .orange { background: #ffedd5; color: #ea580c; }

        .stat-info p {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .stat-info h2 {
            font-size: 23px;
            font-weight: 800;
        }

        .content-card {
            background: #fff;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .card-header h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .card-header p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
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
        }

        .search-box {
            flex: 1;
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
            height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0 13px;
            outline: none;
            font-size: 12px;
            color: #475569;
            background: #fff;
        }

        .search-box input {
            padding-left: 39px;
        }

        .search-box input:focus,
        .filters select:focus {
            border-color: #3b82f6;
        }

        .filters select {
            width: 160px;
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
            text-align: left;
            padding: 14px 12px;
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
            color: #475569;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .class-name {
            font-weight: 700;
            color: #1e293b;
        }

        .class-code {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-inactive {
            background: #fee2e2;
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 11px;
        }

        .view { background: #dbeafe; color: #2563eb; }
        .edit { background: #fef3c7; color: #d97706; }
        .delete { background: #fee2e2; color: #dc2626; }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 12px;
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
            font-size: 35px;
            margin-bottom: 15px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filters {
                flex-direction: column;
            }

            .filters select {
                width: 100%;
            }

            .card-header {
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

   <a href="{{ route('attendances.index') }}" class="nav-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="nav-link">
    <i class="fas fa-award"></i> Grades
</a>

   <a href="{{ route('payments.index') }}" class="nav-link">
    <i class="fas fa-credit-card"></i> Payments
</a>
    <div class="menu-label">SYSTEM</div>

   <a href="{{ route('reports.payments') }}" class="nav-link">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

    <a href="#" class="nav-link">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <div class="topbar">

        <div class="page-title">
            <h1>Class Management</h1>
            <p>Manage school classes and academic schedules.</p>
        </div>

        <div class="profile">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Administrator</small>
            </div>
        </div>

    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success">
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

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-school"></i>
            </div>

            <div class="stat-info">
                <p>Total Classes</p>
                <h2>{{ number_format($totalClasses) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="stat-info">
                <p>Active Classes</p>
                <h2>{{ number_format($activeClasses) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-pause-circle"></i>
            </div>

            <div class="stat-info">
                <p>Inactive Classes</p>
                <h2>{{ number_format($inactiveClasses) }}</h2>
            </div>
        </div>

    </div>

    <!-- CLASS TABLE -->
    <section class="content-card">

        <div class="card-header">

            <div>
                <h2>All Classes</h2>
                <p>View and manage all registered classes.</p>
            </div>

            <a href="{{ route('classes.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                Add New Class
            </a>

        </div>

        <!-- FILTERS -->
        <form action="{{ route('classes.index') }}" method="GET" class="filters">

            <div class="search-box">
                <i class="fas fa-search"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Search class name, grade or academic year..."
                    value="{{ request('search') }}"
                >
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

            <a href="{{ route('classes.index') }}" class="btn-primary"
               style="background:#64748b;">
                Reset
            </a>

        </form>

        <!-- TABLE -->
        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Class Name</th>
                        <th>Grade Level</th>
                        <th>Classroom</th>
                        <th>Academic Year</th>
                        <th>Schedule</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($classes as $class)

                        <tr>

                            <td>
                                <div class="class-name">
                                    {{ $class->class_name }}
                                </div>

                                <div class="class-code">
                                    Class ID: #{{ $class->id }}
                                </div>
                            </td>

                            <td>{{ $class->grade_level }}</td>

                            <td>
                                @if($class->classroom)
                                    {{ $class->classroom->room_number }}
                                    @if($class->classroom->room_name)
                                        <div class="class-code">
                                            {{ $class->classroom->room_name }}
                                        </div>
                                    @endif
                                @else
                                    <span style="color:#94a3b8;">Not Assigned</span>
                                @endif
                            </td>

                            <td>{{ $class->academic_year }}</td>

                            <td>
                                {{ $class->start_time ? \Carbon\Carbon::parse($class->start_time)->format('h:i A') : '--' }}
                                -
                                {{ $class->end_time ? \Carbon\Carbon::parse($class->end_time)->format('h:i A') : '--' }}
                            </td>

                            <td>
                                {{ $class->max_students }} Students
                            </td>

                            <td>
                                <span class="status {{ $class->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                    {{ $class->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('classes.show', $class) }}"
                                       class="action-btn view"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('classes.edit', $class) }}"
                                       class="action-btn edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('classes.destroy', $class) }}"
                                          method="POST"
                                          style="display:inline-block;"
                                          onsubmit="return confirm('Are you sure you want to delete this class?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn delete"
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
                                    <i class="fas fa-school"></i>
                                    <h3>No Classes Found</h3>
                                    <p>Start by adding your first class.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $classes->links() }}
        </div>

    </section>

</main>

@include('partials.user-badge')
</body>
</html>
