<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Subject | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            color: white;
            position: fixed;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px 30px;
        }

        .nav-title {
            color: #8491aa;
            font-size: 11px;
            font-weight: 700;
            margin: 22px 12px 10px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #263858;
            color: white;
        }

        .nav-link i { width: 18px; }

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

        .topbar h1 { font-size: 25px; }

        .breadcrumb {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        .breadcrumb a {
            color: #64748b;
            text-decoration: none;
        }

        .user {
            background: white;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border-radius: 14px;
            padding: 28px;
            max-width: 950px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .form-header {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .form-header h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .form-header p {
            color: #94a3b8;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .full { grid-column: 1 / -1; }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe1ea;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #4263eb;
            box-shadow: 0 0 0 3px rgba(66,99,235,.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #e5e7eb;
            padding-top: 22px;
            margin-top: 28px;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-save {
            background: #4263eb;
            color: white;
        }

        .btn-save:hover { background: #3451d1; }

        @media(max-width: 900px) {
            .sidebar { width: 70px; }
            .brand { font-size: 0; }
            .nav-link { justify-content: center; font-size: 0; }
            .nav-link i { font-size: 17px; }
            .nav-title { font-size: 0; }
            .main { margin-left: 70px; padding: 20px; }
        }

        @media(max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="fas fa-graduation-cap"></i> StudentHub
    </div>

    <div class="nav-title">Main Menu</div>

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

    <a href="{{ route('classes.index') }}" class="nav-link">
        <i class="fas fa-school"></i> Classes
    </a>

    <a href="{{ route('subjects.index') }}" class="nav-link active">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="nav-title">Academic</div>

    <a href="#" class="nav-link">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-star"></i> Grades
    </a>

    <a href="#" class="nav-link">
        <i class="fas fa-money-bill"></i> Payments
    </a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Edit Subject</h1>
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                /
                <a href="{{ route('subjects.index') }}">Subjects</a>
                / Edit
            </div>
        </div>

        <div class="user">
            <i class="fas fa-user-circle"></i> Administrator
        </div>
    </div>

    <div class="form-card">

        <div class="form-header">
            <h2><i class="fas fa-edit"></i> Subject Information</h2>
            <p>Update the subject details below.</p>
        </div>

        <form action="{{ route('subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Subject Code *</label>
                    <input type="text"
                           name="subject_code"
                           value="{{ old('subject_code', $subject->subject_code) }}"
                           placeholder="e.g. MATH101"
                           required>

                    @error('subject_code')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Subject Name *</label>
                    <input type="text"
                           name="subject_name"
                           value="{{ old('subject_name', $subject->subject_name) }}"
                           placeholder="e.g. Mathematics"
                           required>

                    @error('subject_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Credit Hours *</label>
                    <input type="number"
                           name="credit_hours"
                           min="1"
                           max="100"
                           value="{{ old('credit_hours', $subject->credit_hours) }}"
                           required>

                    @error('credit_hours')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="Active"
                            {{ old('status', $subject->status) == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive"
                            {{ old('status', $subject->status) == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description"
                              placeholder="Enter subject description...">{{ old('description', $subject->description) }}</textarea>

                    @error('description')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('subjects.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Update Subject
                </button>
            </div>

        </form>
    </div>

</main>

@include('partials.user-badge')
</body>
</html>
