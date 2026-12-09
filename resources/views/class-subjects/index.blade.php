<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Subjects | StudentHub</title>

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
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8490a0;
            margin-top: 6px;
            font-size: 13px;
        }

        .add-btn {
            background: #315bea;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .add-btn:hover {
            background: #2449c8;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card,
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-card p {
            color: #8490a0;
            font-size: 13px;
        }

        .stat-card h2 {
            margin-top: 10px;
            font-size: 27px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #8490a0;
            background: #f8f9fc;
            font-size: 11px;
            text-transform: uppercase;
        }

        .badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            border: none;
            padding: 8px 10px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }

        .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .empty {
            text-align: center;
            color: #8490a0;
            padding: 35px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .table-wrap {
                overflow-x: auto;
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
    <a href="{{ route('class-subjects.index') }}" class="active">
        <i class="fas fa-link"></i> Class Subjects
    </a>
   <a href="{{ route('attendances.index') }}" class="active">
    <i class="fas fa-calendar-check"></i> Attendance
</a>
   <a href="{{ route('grades.index') }}" class="active">
    <i class="fas fa-award"></i> Grades
</a>
    <a href="{{ route('payments.index') }}" class="active">
    <i class="fas fa-credit-card"></i> Payments
</a>

    <div class="menu-title">SYSTEM</div>
    <a href="{{ route('reports.payments') }}" class="nav-link">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Class Subjects</h1>
            <p>Manage subjects assigned to each class</p>
        </div>

        <a href="{{ route('class-subjects.create') }}" class="add-btn">
            <i class="fas fa-plus"></i> Assign Subject
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <p>Total Subject Assignments</p>
            <h2>{{ number_format($totalAssignments) }}</h2>
        </div>

        <div class="stat-card">
            <p>Current Page Assignments</p>
            <h2>{{ $assignments->count() }}</h2>
        </div>
    </div>

    <div class="content-card">
        <div class="table-header">
            <h2>Assignment List</h2>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class</th>
                        <th>Grade Level</th>
                        <th>Academic Year</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Credit Hours</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($assignments as $assignment)
                        <tr>
                            <td>{{ $assignments->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $assignment->schoolClass->class_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $assignment->schoolClass->grade_level ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $assignment->schoolClass->academic_year ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $assignment->subject->subject_code ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $assignment->subject->subject_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $assignment->subject->credit_hours ?? 'N/A' }}
                            </td>

                            <td>
                                <form action="{{ route('class-subjects.destroy', $assignment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove this subject assignment?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn delete">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                <i class="fas fa-book-open"></i>
                                <p style="margin-top:10px;">
                                    No subjects assigned to classes yet.
                                </p>
                                <p style="margin-top:6px;">
                                    Click "Assign Subject" to get started.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $assignments->links() }}
        </div>
    </div>

</main>
@include('partials.user-badge')
</body>
</html>
