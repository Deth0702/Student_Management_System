<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects | StudentHub</title>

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

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .page-heading h1 { font-size: 25px; margin-bottom: 7px; }
        .page-heading p { color: #64748b; font-size: 14px; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .blue { background: #dbeafe; color: #2563eb; }
        .green { background: #dcfce7; color: #16a34a; }
        .red { background: #fee2e2; color: #dc2626; }

        .stat-card p { color: #64748b; font-size: 13px; margin-bottom: 7px; }
        .stat-card h2 { font-size: 24px; }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filters input,
        .filters select {
            padding: 11px 13px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        .filters input { width: 280px; }
        .filters input:focus,
        .filters select:focus { border-color: #2563eb; }

        .btn-search { background: #111c36; color: white; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-align: left;
            padding: 14px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        tr:hover td { background: #fbfdff; }

        .code {
            background: #eff6ff;
            color: #2563eb;
            padding: 6px 9px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 12px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-active { background: #dcfce7; color: #15803d; }
        .status-inactive { background: #fee2e2; color: #dc2626; }

        .actions { display: flex; gap: 7px; }

        .action-btn {
            width: 31px;
            height: 31px;
            display: inline-grid;
            place-items: center;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .view { background: #dbeafe; color: #2563eb; }
        .edit { background: #fef3c7; color: #d97706; }
        .delete { background: #fee2e2; color: #dc2626; }

        .pagination { margin-top: 20px; }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        @media(max-width: 900px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; padding: 20px; }
            .stats { grid-template-columns: 1fr; }
        }

        @media(max-width: 650px) {
            .sidebar { width: 65px; padding: 20px 8px; }
            .brand { font-size: 0; padding: 10px; }
            .brand i { font-size: 22px; }
            .sidebar a { justify-content: center; font-size: 0; }
            .sidebar a i { font-size: 17px; }
            .menu-title { display: none; }
            .main { margin-left: 65px; padding: 15px; }
            .page-heading { align-items: flex-start; gap: 12px; flex-direction: column; }
            .filters { flex-wrap: wrap; }
            .filters input { width: 100%; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand"><i class="fas fa-graduation-cap"></i> StudentHub</div>

    <div class="menu-title">MAIN MENU</div>
    <a href="{{ route('dashboard') }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
    <a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a>
    <a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
    <a href="{{ route('classrooms.index') }}"><i class="fas fa-door-open"></i> Classrooms</a>
    <a href="{{ route('classes.index') }}"><i class="fas fa-school"></i> Classes</a>
    <a href="{{ route('subjects.index') }}" class="active"><i class="fas fa-book"></i> Subjects</a>

  <div class="menu-title">ACADEMIC</div>

    <a href="{{ route('class-subjects.index') }}">
        <i class="fas fa-link"></i> Class Subjects
    </a>

   <a href="{{ route('attendances.index') }}">
    <i class="fas fa-calendar-check"></i> Attendance
</a>
    <a href="{{ route('grades.index') }}" class="nav-link">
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
    <a href="#"><i class="fas fa-cog"></i> Settings</a>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Subject Management</h2>
        <div class="user"><i class="fas fa-user-circle"></i> Administrator</div>
    </div>

    <div class="page-heading">
        <div>
            <h1>Subjects</h1>
            <p>Manage all academic subjects in your school.</p>
        </div>

        <a href="{{ route('subjects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Subject
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-book"></i></div>
            <div>
                <p>Total Subjects</p>
                <h2>{{ number_format($totalSubjects) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <p>Active Subjects</p>
                <h2>{{ number_format($activeSubjects) }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-ban"></i></div>
            <div>
                <p>Inactive Subjects</p>
                <h2>{{ number_format($inactiveSubjects) }}</h2>
            </div>
        </div>
    </div>

    <div class="content-card">

        <form action="{{ route('subjects.index') }}" method="GET" class="filters">
            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Search subject code or name...">

            <select name="status">
                <option value="">All Status</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit" class="btn btn-search">
                <i class="fas fa-search"></i> Search
            </button>

            <a href="{{ route('subjects.index') }}" class="btn btn-search">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Credit Hours</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subjects as $subject)
                        <tr>
                            <td>{{ $subjects->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="code">{{ $subject->subject_code }}</span>
                            </td>

                            <td><strong>{{ $subject->subject_name }}</strong></td>

                            <td>{{ $subject->credit_hours }} Hours</td>

                            <td>
                                <span class="status {{ $subject->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                    {{ $subject->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="{{ route('subjects.show', $subject) }}"
                                       class="action-btn view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('subjects.edit', $subject) }}"
                                       class="action-btn edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('subjects.destroy', $subject) }}"
                                          method="POST"
                                          style="display:inline-block;"
                                          onsubmit="return confirm('Are you sure you want to delete this subject?')">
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
                            <td colspan="6" style="text-align:center; padding:35px; color:#64748b;">
                                <i class="fas fa-book-open" style="font-size:28px; display:block; margin-bottom:12px;"></i>
                                No subjects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $subjects->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
