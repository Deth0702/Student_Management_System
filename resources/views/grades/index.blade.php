<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades | StudentHub</title>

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
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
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

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            align-items: center;
        }

        .filters input,
        .filters select {
            padding: 11px 13px;
            border: 1px solid #e1e5ed;
            border-radius: 7px;
            background: white;
            min-width: 160px;
        }

        .filter-btn {
            padding: 11px 18px;
            background: #315bea;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .reset-btn {
            padding: 11px 18px;
            background: #eef1f6;
            color: #475569;
            border-radius: 7px;
            text-decoration: none;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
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
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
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

        .score {
            font-weight: bold;
            color: #315bea;
        }

        .grade-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: #dcfce7;
            color: #15803d;
        }

        .action-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            margin-right: 3px;
        }

        .view {
            background: #e0e7ff;
            color: #4338ca;
        }

        .edit {
            background: #fef3c7;
            color: #b45309;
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

        @media(max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }
        }

        @media(max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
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

    <a href="{{ route('class-subjects.index') }}">
        <i class="fas fa-link"></i> Class Subjects
    </a>

    <a href="{{ route('attendances.index') }}">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="active">
        <i class="fas fa-award"></i> Grades
    </a>

    <a href="{{ route('payments.index') }}" class="nav-link">
    <i class="fas fa-credit-card"></i> Payments
</a>
    <div class="menu-title">SYSTEM</div>

   <a href="{{ route('reports.payments') }}" class="nav-link">
    <i class="fas fa-chart-line"></i>
    <span>Payment Reports</span>
</a>

    <a href="#">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>


<main class="main">

    <div class="topbar">

        <div>
            <h1>Grade Management</h1>
            <p>Manage student examination scores and academic performance</p>
        </div>

        <a href="{{ route('grades.create') }}" class="add-btn">
            <i class="fas fa-plus"></i>
            Add New Grade
        </a>

    </div>


    @if(session('success'))
        <div class="alert success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif


    <div class="stats">

        <div class="stat-card">
            <p>Total Grade Records</p>
            <h2>{{ number_format($totalGrades) }}</h2>
        </div>

        <div class="stat-card">
            <p>Average Score (%)</p>
            <h2>{{ number_format($averageScore, 2) }}%</h2>
        </div>

        <div class="stat-card">
            <p>Total Students</p>
            <h2>{{ number_format($totalStudents) }}</h2>
        </div>

    </div>


    <div class="content-card">

        <form action="{{ route('grades.index') }}"
              method="GET"
              class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search student ID or name..."
                value="{{ request('search') }}"
            >

            <select name="school_class_id">
                <option value="">All Classes</option>

                @foreach($classes as $class)
                    <option value="{{ $class->id }}"
                        {{ request('school_class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->class_name }}
                    </option>
                @endforeach
            </select>

            <select name="subject_id">
                <option value="">All Subjects</option>

                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}"
                        {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                        {{ $subject->subject_name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="filter-btn">
                <i class="fas fa-filter"></i> Filter
            </button>

            <a href="{{ route('grades.index') }}" class="reset-btn">
                Reset
            </a>

        </form>


        <div class="table-header">
            <h2>Grade Records</h2>
        </div>


        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Exam</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Exam Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($grades as $grade)

                        <tr>

                            <td>
                                {{ $grades->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $grade->student->student_id ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $grade->student->first_name ?? '' }}
                                {{ $grade->student->last_name ?? '' }}
                            </td>

                            <td>
                                {{ $grade->schoolClass->class_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $grade->subject->subject_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $grade->exam_name }}
                            </td>

                            <td class="score">
                                {{ number_format((float) $grade->score, 2) }}
                                /
                                {{ number_format((float) $grade->max_score, 2) }}
                            </td>

                            <td>
                                @if((float) $grade->max_score > 0)
                                    <span class="grade-badge">
                                        {{ number_format(((float) $grade->score / (float) $grade->max_score) * 100, 2) }}%
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $grade->exam_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>

                                <a href="{{ route('grades.show', $grade) }}"
                                   class="action-btn view"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('grades.edit', $grade) }}"
                                   class="action-btn edit"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('grades.destroy', $grade) }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this grade?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="empty">
                                <i class="fas fa-award"></i>
                                <p style="margin-top:10px;">
                                    No grade records found.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="pagination">
            {{ $grades->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
