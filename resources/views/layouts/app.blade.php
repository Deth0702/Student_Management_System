<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StudentHub') | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body { font-family: Arial, sans-serif; background:#f4f7fb; color:#1e293b; }

        .sidebar {
            width:250px; height:100vh; background:#111c36; position:fixed;
            padding:25px 16px; color:white; overflow-y:auto;
        }
        .brand { font-size:23px; font-weight:bold; padding:0 12px 30px; }
        .brand i { color:#60a5fa; margin-right:8px; }
        .menu-title { color:#8492ad; font-size:11px; font-weight:bold; margin:22px 12px 10px; }
        .sidebar a {
            display:flex; align-items:center; gap:13px; padding:12px; margin-bottom:5px;
            color:#b8c3d8; text-decoration:none; border-radius:8px; font-size:14px;
        }
        .sidebar a:hover, .sidebar a.active { background:#263b62; color:white; }
        .sidebar a i { width:18px; text-align:center; }

        .main { margin-left:250px; padding:30px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; gap:15px; }
        .topbar h1 { font-size:24px; }
        .breadcrumb { color:#94a3b8; font-size:13px; margin-top:8px; }
        .breadcrumb a { color:#64748b; text-decoration:none; }

        .user {
            background:white; padding:8px 8px 8px 16px; border-radius:9px; font-size:14px;
            display:flex; align-items:center; gap:12px;
        }
        .user small { color:#94a3b8; text-transform:capitalize; }
        .user button {
            border:none; background:#fee2e2; color:#b91c1c; padding:8px 12px;
            border-radius:7px; cursor:pointer; font-size:12px; font-weight:bold;
        }

        .card { background:white; border-radius:13px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,.04); margin-bottom:24px; }
        .form-card { max-width:850px; }
        .card-title { font-size:18px; margin-bottom:6px; }
        .card-sub { color:#64748b; font-size:13px; margin-bottom:20px; }

        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px; margin-bottom:24px; }
        .stat { background:white; border-radius:13px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,.04); }
        .stat .label { color:#64748b; font-size:12px; margin-bottom:8px; }
        .stat .value { font-size:26px; font-weight:bold; }

        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:24px; }

        .form-group { margin-bottom:22px; }
        label { display:block; font-size:13px; font-weight:bold; margin-bottom:9px; }
        select, input[type=date], input[type=text] {
            width:100%; padding:13px; border:1px solid #dbe2ea; border-radius:8px;
            font-size:14px; background:white; outline:none;
        }
        select:focus, input:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.1); }
        .hint { color:#94a3b8; font-size:12px; margin-top:8px; }
        .error { color:#dc2626; font-size:12px; margin-top:7px; }

        .alert { padding:13px 16px; border-radius:8px; margin-bottom:20px; font-size:13px; }
        .alert-success { background:#dcfce7; color:#166534; }
        .alert-error { background:#fee2e2; color:#991b1b; }

        .filters { display:flex; gap:14px; align-items:flex-end; flex-wrap:wrap; }
        .filters .field { min-width:180px; flex:1; }
        .filters select, .filters input { padding:11px; }

        .form-actions { display:flex; justify-content:flex-end; gap:12px; border-top:1px solid #e5e7eb; padding-top:22px; margin-top:28px; }

        .btn {
            display:inline-flex; align-items:center; gap:8px; padding:11px 19px; border:none;
            border-radius:8px; text-decoration:none; font-size:13px; font-weight:bold; cursor:pointer;
        }
        .btn-primary { background:#2563eb; color:white; }
        .btn-primary:hover { background:#1d4ed8; }
        .btn-cancel { background:#f1f5f9; color:#475569; }
        .btn-danger { background:#fee2e2; color:#b91c1c; padding:8px 12px; }

        .page-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; gap:12px; flex-wrap:wrap; }

        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { text-align:left; font-size:12px; color:#64748b; padding:12px; border-bottom:1px solid #e5e7eb; }
        td { padding:13px 12px; font-size:13px; border-bottom:1px solid #f1f5f9; }
        .empty { text-align:center; color:#94a3b8; padding:35px 10px; }
        .badge { padding:5px 10px; border-radius:20px; font-size:11px; font-weight:bold; background:#e0e7ff; color:#3730a3; }
        .badge-green { background:#dcfce7; color:#15803d; }
        .badge-red { background:#fee2e2; color:#b91c1c; }
        .badge-gray { background:#e2e8f0; color:#475569; }

        .pagination-wrap { margin-top:18px; font-size:13px; }
        .pagination-wrap svg { width:18px; height:18px; display:inline; }

        @media(max-width:900px) {
            .sidebar { width:210px; }
            .main { margin-left:210px; padding:20px; }
            .grid-2 { grid-template-columns:1fr; }
        }
        @media(max-width:650px) {
            .sidebar { width:65px; padding:20px 8px; }
            .brand { font-size:0; padding:10px; }
            .brand i { font-size:22px; }
            .sidebar a { justify-content:center; font-size:0; }
            .sidebar a i { font-size:17px; }
            .menu-title { display:none; }
            .main { margin-left:65px; padding:15px; }
            .topbar { align-items:flex-start; flex-direction:column; }
        }
        @media print { .sidebar, .no-print { display:none !important; } .main { margin-left:0; } }
    </style>

    @stack('styles')
</head>
<body>

@php $authUser = auth()->user(); @endphp

<aside class="sidebar">
    <div class="brand"><i class="fas fa-graduation-cap"></i> StudentHub</div>

    <div class="menu-title">MAIN MENU</div>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>

    <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate"></i> Students
    </a>

    @if($authUser->hasRole('admin'))
        <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">
            <i class="fas fa-chalkboard-teacher"></i> Teachers
        </a>
        <a href="{{ route('classrooms.index') }}" class="{{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
            <i class="fas fa-door-open"></i> Classrooms
        </a>
        <a href="{{ route('classes.index') }}" class="{{ request()->routeIs('classes.*') ? 'active' : '' }}">
            <i class="fas fa-school"></i> Classes
        </a>
        <a href="{{ route('subjects.index') }}" class="{{ request()->routeIs('subjects.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Subjects
        </a>

        <div class="menu-title">ACADEMIC</div>

        <a href="{{ route('class-subjects.index') }}" class="{{ request()->routeIs('class-subjects.*') ? 'active' : '' }}">
            <i class="fas fa-link"></i> Class Subjects
        </a>
        <a href="{{ route('teacher-assignments.index') }}" class="{{ request()->routeIs('teacher-assignments.*') ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i> Teacher Assignments
        </a>
    @else
        <div class="menu-title">ACADEMIC</div>
    @endif

    @if($authUser->hasRole('teacher'))
        <a href="{{ route('attendances.index') }}" class="{{ request()->routeIs('attendances.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Attendance
        </a>
        <a href="{{ route('grades.index') }}" class="{{ request()->routeIs('grades.*') ? 'active' : '' }}">
            <i class="fas fa-award"></i> Grades
        </a>
    @endif

    @if($authUser->hasRole('accountant'))
        <div class="menu-title">FINANCE</div>

        <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="fas fa-credit-card"></i> Payments
        </a>
        <a href="{{ route('reports.payments') }}" class="{{ request()->routeIs('reports.payments') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i> Payment Reports
        </a>
    @endif

    @if($authUser->hasRole('admin'))
        <div class="menu-title">REPORTS</div>

        <a href="{{ route('reports.students') }}" class="{{ request()->routeIs('reports.students') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Student Reports
        </a>
    @endif
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>@yield('heading')</h1>
            <div class="breadcrumb">@yield('breadcrumb')</div>
        </div>

        <div class="user">
            <span><i class="fas fa-user-circle"></i> {{ $authUser->name }} <small>({{ $authUser->role }})</small></span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"><i class="fas fa-right-from-bracket"></i> Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @yield('content')

</main>

@stack('scripts')
</body>
</html>
