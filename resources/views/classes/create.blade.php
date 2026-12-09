<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Class | StudentHub</title>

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
            color: white;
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
            color: white;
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
            margin-bottom: 28px;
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

        .breadcrumb {
            margin-bottom: 20px;
            font-size: 12px;
            color: #94a3b8;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .form-card {
            background: white;
            border-radius: 13px;
            padding: 28px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
            max-width: 1050px;
        }

        .form-header {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .form-header h2 {
            font-size: 18px;
            font-weight: 800;
        }

        .form-header p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 18px;
            color: #1e293b;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 27px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
        }

        label span {
            color: #ef4444;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 13px;
            outline: none;
            font-size: 12px;
            color: #334155;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.08);
        }

        textarea {
            resize: vertical;
            min-height: 95px;
        }

        .days-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .day-option {
            display: flex;
            align-items: center;
            gap: 7px;
            border: 1px solid #e2e8f0;
            padding: 10px 13px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
        }

        .day-option input {
            width: auto;
            accent-color: #2563eb;
        }

        .error {
            color: #dc2626;
            font-size: 11px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f1f5f9;
            padding-top: 22px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: none;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 20px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-card {
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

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

    <a href="#" class="nav-link">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="menu-label">ACADEMIC</div>

    <a href="#" class="nav-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-chart-line"></i> Grades
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-money-bill-wave"></i> Payments
    </a>

    <div class="menu-label">SYSTEM</div>

    <a href="#" class="nav-link">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>

<main class="main">

    <div class="topbar">
        <div class="page-title">
            <h1>Add New Class</h1>
            <p>Create a new school class and configure its schedule.</p>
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

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('classes.index') }}">Classes</a>
        / Add New Class
    </div>

    <div class="form-card">

        <div class="form-header">
            <h2>Class Information</h2>
            <p>Enter the details below to register a new class.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:10px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            <h3 class="section-title">
                <i class="fas fa-info-circle" style="color:#2563eb;"></i>
                General Information
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Class Name <span>*</span></label>
                    <input type="text" name="class_name"
                           value="{{ old('class_name') }}"
                           placeholder="e.g. Class A" required>
                    @error('class_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Grade Level <span>*</span></label>
                    <select name="grade_level" required>
                        <option value="">Select Grade Level</option>
                        @foreach(['Kindergarten','Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12'] as $grade)
                            <option value="{{ $grade }}" {{ old('grade_level') == $grade ? 'selected' : '' }}>
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>
                    @error('grade_level')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Academic Year <span>*</span></label>
                    <input type="text" name="academic_year"
                           value="{{ old('academic_year') }}"
                           placeholder="e.g. 2026-2027" required>
                    @error('academic_year')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Classroom</label>
                    <select name="classroom_id">
                        <option value="">No Classroom Assigned</option>
                        @foreach($classrooms as $classroom)
                            <option value="{{ $classroom->id }}"
                                {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                                {{ $classroom->room_number }}
                                {{ $classroom->room_name ? '- '.$classroom->room_name : '' }}
                                ({{ $classroom->status }})
                            </option>
                        @endforeach
                    </select>
                    @error('classroom_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Maximum Students <span>*</span></label>
                    <input type="number" name="max_students"
                           value="{{ old('max_students', 30) }}"
                           min="1" placeholder="30" required>
                    @error('max_students')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status <span>*</span></label>
                    <select name="status" required>
                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <h3 class="section-title">
                <i class="fas fa-clock" style="color:#2563eb;"></i>
                Class Schedule
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Start Time</label>
                    <input type="time" name="start_time"
                           value="{{ old('start_time') }}">
                    @error('start_time')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>End Time</label>
                    <input type="time" name="end_time"
                           value="{{ old('end_time') }}">
                    @error('end_time')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Days of Week</label>

                    <div class="days-grid">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <label class="day-option">
                                <input type="checkbox"
                                       name="days_of_week[]"
                                       value="{{ $day }}"
                                       {{ in_array($day, old('days_of_week', [])) ? 'checked' : '' }}>
                                {{ $day }}
                            </label>
                        @endforeach
                    </div>

                    @error('days_of_week')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description"
                              placeholder="Enter class description (optional)">{{ old('description') }}</textarea>
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('classes.index') }}" class="btn btn-cancel">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-save"></i>
                    Save Class
                </button>

            </div>

        </form>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
