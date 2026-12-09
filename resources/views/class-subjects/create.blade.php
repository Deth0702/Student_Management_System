<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Subject | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: Arial, sans-serif;
            background:#f4f7fb;
            color:#1e293b;
        }

        .sidebar {
            width:250px;
            height:100vh;
            background:#111c36;
            position:fixed;
            padding:25px 16px;
            color:white;
        }

        .brand {
            font-size:23px;
            font-weight:bold;
            padding:0 12px 30px;
        }

        .brand i { color:#60a5fa; margin-right:8px; }

        .menu-title {
            color:#8492ad;
            font-size:11px;
            font-weight:bold;
            margin:22px 12px 10px;
        }

        .sidebar a {
            display:flex;
            align-items:center;
            gap:13px;
            padding:12px;
            margin-bottom:5px;
            color:#b8c3d8;
            text-decoration:none;
            border-radius:8px;
            font-size:14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background:#263b62;
            color:white;
        }

        .sidebar a i { width:18px; text-align:center; }

        .main {
            margin-left:250px;
            padding:30px;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .topbar h1 { font-size:24px; }

        .user {
            background:white;
            padding:10px 16px;
            border-radius:9px;
            font-size:14px;
        }

        .breadcrumb {
            color:#94a3b8;
            font-size:13px;
            margin-top:8px;
        }

        .breadcrumb a {
            color:#64748b;
            text-decoration:none;
        }

        .form-card {
            max-width:850px;
            background:white;
            border-radius:13px;
            padding:28px;
            box-shadow:0 2px 8px rgba(0,0,0,.04);
        }

        .form-heading {
            border-bottom:1px solid #e5e7eb;
            padding-bottom:20px;
            margin-bottom:25px;
        }

        .form-heading h2 {
            font-size:19px;
            margin-bottom:7px;
        }

        .form-heading p {
            color:#64748b;
            font-size:13px;
        }

        .form-group {
            margin-bottom:22px;
        }

        label {
            display:block;
            font-size:13px;
            font-weight:bold;
            margin-bottom:9px;
        }

        select {
            width:100%;
            padding:13px;
            border:1px solid #dbe2ea;
            border-radius:8px;
            font-size:14px;
            background:white;
            outline:none;
        }

        select:focus {
            border-color:#2563eb;
            box-shadow:0 0 0 3px rgba(37,99,235,.1);
        }

        .hint {
            color:#94a3b8;
            font-size:12px;
            margin-top:8px;
        }

        .error {
            color:#dc2626;
            font-size:12px;
            margin-top:7px;
        }

        .alert {
            padding:13px 16px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:13px;
        }

        .alert-error {
            background:#fee2e2;
            color:#991b1b;
        }

        .form-actions {
            display:flex;
            justify-content:flex-end;
            gap:12px;
            border-top:1px solid #e5e7eb;
            padding-top:22px;
            margin-top:28px;
        }

        .btn {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:11px 19px;
            border:none;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-cancel {
            background:#f1f5f9;
            color:#475569;
        }

        .btn-submit {
            background:#2563eb;
            color:white;
        }

        .btn-submit:hover { background:#1d4ed8; }

        @media(max-width:900px) {
            .sidebar { width:210px; }
            .main { margin-left:210px; padding:20px; }
        }

        @media(max-width:650px) {
            .sidebar { width:65px; padding:20px 8px; }
            .brand { font-size:0; padding:10px; }
            .brand i { font-size:22px; }
            .sidebar a { justify-content:center; font-size:0; }
            .sidebar a i { font-size:17px; }
            .menu-title { display:none; }
            .main { margin-left:65px; padding:15px; }
            .topbar { align-items:flex-start; gap:12px; flex-direction:column; }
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
        <i class="fas fa-chart-pie"></i> Dashboard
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

    <a href="{{ route('subjects.index') }}" class="active">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="menu-title">ACADEMIC</div>

    <a href="{{ route('class-subjects.index') }}">
        <i class="fas fa-link"></i> Class Subjects
    </a>

    <a href="#">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="#">
        <i class="fas fa-award"></i> Grades
    </a>

    <a href="#">
        <i class="fas fa-money-bill"></i> Payments
    </a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Assign Subject</h1>

            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                /
                <a href="{{ route('class-subjects.index') }}">Class Subjects</a>
                / Assign Subject
            </div>
        </div>

        <div class="user">
            <i class="fas fa-user-circle"></i> Administrator
        </div>
    </div>

    <div class="form-card">

        <div class="form-heading">
            <h2><i class="fas fa-link"></i> Assign Subject to Class</h2>
            <p>Select a class and a subject to create an assignment.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('class-subjects.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="school_class_id">Select Class *</label>

                <select name="school_class_id" id="school_class_id" required>
                    <option value="">-- Choose Class --</option>

                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                            - {{ $class->grade_level }}
                            ({{ $class->academic_year }})
                        </option>
                    @endforeach
                </select>

                @error('school_class_id')
                    <div class="error">{{ $message }}</div>
                @enderror

                <p class="hint">Choose the class that will study this subject.</p>
            </div>

            <div class="form-group">
                <label for="subject_id">Select Subject *</label>

                <select name="subject_id" id="subject_id" required>
                    <option value="">-- Choose Subject --</option>

                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_code }}
                            - {{ $subject->subject_name }}
                            ({{ $subject->credit_hours }} Credits)
                        </option>
                    @endforeach
                </select>

                @error('subject_id')
                    <div class="error">{{ $message }}</div>
                @enderror

                <p class="hint">Only active subjects are available for assignment.</p>
            </div>

            <div class="form-actions">
                <a href="{{ route('class-subjects.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-link"></i> Assign Subject
                </button>
            </div>

        </form>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
