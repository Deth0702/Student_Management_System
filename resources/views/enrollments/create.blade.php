<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Student | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

        body { background: #f4f6fb; color: #263247; }

        .sidebar {
            width: 250px; height: 100vh; position: fixed;
            left: 0; top: 0; background: #111c36;
            color: white; padding: 25px 16px; overflow-y: auto;
        }

        .brand { font-size: 23px; font-weight: 800; padding: 0 12px 30px; }

        .menu-title {
            color: #8490a8; font-size: 11px; font-weight: bold;
            margin: 22px 12px 10px; letter-spacing: 1px;
        }

        .sidebar a {
            display: flex; align-items: center; gap: 13px;
            color: #c4ccdc; text-decoration: none;
            padding: 12px; border-radius: 8px; margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #263858; color: white;
        }

        .sidebar a i { width: 20px; }

        .main { margin-left: 250px; padding: 30px; }

        .topbar { margin-bottom: 25px; }
        .topbar h1 { font-size: 25px; }
        .topbar p { color: #8490a0; margin-top: 7px; font-size: 13px; }

        .card {
            background: white; border-radius: 13px; padding: 28px;
            max-width: 850px; box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .class-info {
            background: #eff6ff; border: 1px solid #dbeafe;
            border-radius: 9px; padding: 17px; margin-bottom: 25px;
        }

        .class-info h3 { color: #1d4ed8; margin-bottom: 7px; }

        .class-info p { color: #52627a; font-size: 13px; }

        .form-group { margin-bottom: 20px; }

        label {
            display: block; font-size: 13px; font-weight: 600;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%; padding: 12px 14px;
            border: 1px solid #dce2eb; border-radius: 8px;
            outline: none; font-size: 14px; background: white;
        }

        input:focus, select:focus { border-color: #315bea; }

        .error-text { color: #dc2626; font-size: 12px; margin-top: 6px; }

        .alert {
            padding: 13px 16px; border-radius: 8px;
            margin-bottom: 18px; font-size: 14px;
        }

        .alert-error { background: #fee2e2; color: #991b1b; }

        .buttons { display: flex; gap: 10px; margin-top: 25px; }

        .btn {
            border: none; border-radius: 8px; padding: 12px 19px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: 8px;
        }

        .btn-primary { background: #315bea; color: white; }
        .btn-secondary { background: #eef1f6; color: #475569; }

        @media(max-width: 800px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; padding: 18px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <i class="fas fa-graduation-cap"></i> StudentHub
    </div>

    <div class="menu-title">MAIN MENU</div>
    <a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a>
    <a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
    <a href="{{ route('classrooms.index') }}"><i class="fas fa-door-open"></i> Classrooms</a>
    <a href="{{ route('classes.index') }}"><i class="fas fa-school"></i> Classes</a>
    <a href="{{ route('subjects.index') }}"><i class="fas fa-book"></i> Subjects</a>

    <div class="menu-title">ACADEMIC</div>
    <a href="{{ route('class-subjects.index') }}"><i class="fas fa-link"></i> Class Subjects</a>
    <a href="{{ route('attendances.index') }}">
    <i class="fas fa-calendar-check"></i> Attendance
</a>

<a href="{{ route('grades.index') }}">
    <i class="fas fa-award"></i> Grades
</a>

<a href="{{ route('payments.index') }}">
    <i class="fas fa-money-bill"></i> Payments
</a>

    <div class="menu-title">SYSTEM</div>
    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>
</aside>

<main class="main">

    <div class="topbar">
        <h1><i class="fas fa-user-plus"></i> Enroll Student</h1>
        <p>Add a student to this class</p>
    </div>

    <div class="card">

        <div class="class-info">
            <h3>{{ $class->class_name }}</h3>
            <p>
                Grade: {{ $class->grade_level }}
                &nbsp; | &nbsp;
                Academic Year: {{ $class->academic_year }}
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('enrollments.store', $class) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="student_id">Select Student *</label>

                <select name="student_id" id="student_id" required>
                    <option value="">-- Select Student --</option>

                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->student_id }} -
                            {{ $student->first_name }} {{ $student->last_name }}
                        </option>
                    @endforeach
                </select>

                @error('student_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                @if($students->isEmpty())
                    <div class="error-text">
                        No available students to enroll.
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label for="enrollment_date">Enrollment Date *</label>

                <input type="date"
                       name="enrollment_date"
                       id="enrollment_date"
                       value="{{ old('enrollment_date', date('Y-m-d')) }}"
                       required>

                @error('enrollment_date')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit"
                        class="btn btn-primary"
                        {{ $students->isEmpty() ? 'disabled' : '' }}>
                    <i class="fas fa-check"></i> Enroll Student
                </button>

                <a href="{{ route('classes.show', $class) }}"
                   class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</main>

@include('partials.user-badge')
</body>
</html>
