<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classrooms | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        .brand i {
            font-size: 28px;
            color: #60a5fa;
        }

        .brand h2 {
            font-size: 21px;
        }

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
            transition: .2s;
        }

        .menu-link i {
            width: 20px;
            font-size: 16px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #263858;
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #60a5fa;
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
        }

        .topbar h1 {
            font-size: 26px;
            color: #172554;
        }

        .topbar p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 12px;
        }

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

        .admin-info strong {
            display: block;
            font-size: 14px;
        }

        .admin-info span {
            color: #64748b;
            font-size: 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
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
        .red { background: #fee2e2; color: #dc2626; }

        .stat-info p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .stat-info h2 {
            font-size: 24px;
            color: #172554;
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .card-header h2 {
            font-size: 19px;
            color: #172554;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filters input,
        .filters select {
            padding: 11px 13px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        .filters input {
            flex: 1;
            min-width: 150px;
        }

        .filters input:focus,
        .filters select:focus {
            border-color: #60a5fa;
        }

        .search-btn {
            padding: 10px 17px;
            border: none;
            border-radius: 8px;
            background: #172554;
            color: white;
            cursor: pointer;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
            color: #475569;
        }

        td strong {
            color: #1e293b;
        }

        .room-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #2563eb;
            font-size: 16px;
        }

        .room-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .room-info strong {
            display: block;
            margin-bottom: 4px;
        }

        .room-info span {
            color: #94a3b8;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-available {
            background: #dcfce7;
            color: #15803d;
        }

        .status-occupied {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-maintenance {
            background: #fee2e2;
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            border-radius: 7px;
            display: grid;
            place-items: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .view { background: #dbeafe; color: #2563eb; }
        .edit { background: #fef3c7; color: #d97706; }
        .delete { background: #fee2e2; color: #dc2626; }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #94a3b8;
        }

        .empty i {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 1100px) {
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
                padding: 0 0 30px;
            }

            .brand h2,
            .section-title,
            .menu-text {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 14px 8px;
            }

            .menu-link i {
                font-size: 18px;
            }

            .main {
                margin-left: 75px;
                padding: 20px 14px;
            }
        }

        @media(max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 14px 10px;
                gap: 9px;
            }

            .stat-icon {
                width: 38px;
                height: 38px;
                font-size: 16px;
            }

            .stat-info h2 {
                font-size: 20px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .admin-info {
                display: none;
            }

            .filters {
                flex-wrap: wrap;
            }

            .filters input {
                flex-basis: 100%;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }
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

    <a href="{{ route('classrooms.index') }}"
       class="menu-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
        <i class="fas fa-door-open"></i>
        <span class="menu-text">Classrooms</span>
    </a>

    <a href="{{ route('classes.index') }}" class="menu-link">
            <i class="fas fa-school"></i>
            <span>Classes</span>
        </a>
   <a href="{{ route('subjects.index') }}" class="menu-link">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="section-title">Academic</div>

    <a href="{{ route('attendances.index') }}" class="menu-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="menu-link">
    <i class="fas fa-award"></i> Grades
</a>
<a href="{{ route('payments.index') }}" class="menu-link">
    <i class="fas fa-credit-card"></i> Payments
</a>

    <div class="section-title">System</div>

    <a href="{{ route('reports.payments') }}" class="nav-link">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

    <a href="#" class="menu-link">
        <i class="fas fa-gear"></i>
        <span class="menu-text">Settings</span>
    </a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Classroom Management</h1>
            <p>Manage your school's classrooms and learning spaces.</p>
        </div>

        <div class="admin">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Administrator</strong>
                <span>System Admin</span>
            </div>
        </div>
    </div>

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

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="stat-info">
                <p>Total Classrooms</p>
                <h2>{{ number_format($totalClassrooms) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <p>Available</p>
                <h2>{{ number_format($availableClassrooms) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p>Occupied</p>
                <h2>{{ number_format($occupiedClassrooms) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <i class="fas fa-tools"></i>
            </div>
            <div class="stat-info">
                <p>Maintenance</p>
                <h2>{{ number_format($maintenanceClassrooms) }}</h2>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="card-header">
            <h2><i class="fas fa-list"></i> Classroom List</h2>

            <a href="{{ route('classrooms.create') }}" class="btn">
                <i class="fas fa-plus"></i>
                Add Classroom
            </a>
        </div>

        <form action="{{ route('classrooms.index') }}" method="GET" class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search room number, name or building..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Status</option>
                <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>
                    Available
                </option>
                <option value="Occupied" {{ request('status') == 'Occupied' ? 'selected' : '' }}>
                    Occupied
                </option>
                <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>

            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i> Search
            </button>

        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Classroom</th>
                        <th>Room Number</th>
                        <th>Building</th>
                        <th>Floor</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classrooms as $classroom)

                        <tr>
                            <td>
                                <div class="room-info">
                                    <div class="room-icon">
                                        <i class="fas fa-door-open"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $classroom->room_name ?: 'Unnamed Room' }}</strong>
                                        <span>Classroom</span>
                                    </div>
                                </div>
                            </td>

                            <td><strong>{{ $classroom->room_number }}</strong></td>

                            <td>{{ $classroom->building ?: 'N/A' }}</td>

                            <td>{{ $classroom->floor ?: 'N/A' }}</td>

                            <td>{{ number_format($classroom->capacity) }} Students</td>

                            <td>
                                <span class="status status-{{ strtolower($classroom->status) }}">
                                    {{ $classroom->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('classrooms.show', $classroom) }}"
                                       class="action-btn view"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('classrooms.edit', $classroom) }}"
                                       class="action-btn edit"
                                       title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('classrooms.destroy', $classroom) }}"
                                        method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this classroom?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <i class="fas fa-door-open"></i>
                                    <h3>No Classrooms Found</h3>
                                    <p>Add your first classroom to get started.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $classrooms->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
