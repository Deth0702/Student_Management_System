<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Subject | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .brand i {
            color: #60a5fa;
            margin-right: 8px;
        }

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

        .sidebar a i {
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

        .topbar h2 {
            font-size: 24px;
        }

        .user {
            background: white;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 14px;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .breadcrumb {
            margin-bottom: 18px;
            font-size: 13px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            max-width: 1000px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: bold;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid #edf0f4;
        }

        .section-title i {
            color: #2563eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #334155;
        }

        label span {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            font-family: Arial, sans-serif;
            background: white;
            color: #1e293b;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.08);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error-text {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .input-error {
            border-color: #dc2626;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #edf0f4;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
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
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                padding: 10px;
            }

            .brand i {
                font-size: 22px;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
            }

            .sidebar a i {
                font-size: 17px;
            }

            .menu-title {
                display: none;
            }

            .main {
                margin-left: 65px;
                padding: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }

            .topbar {
                gap: 10px;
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

    <a href="#"><i class="fas fa-calendar-check"></i> Attendance</a>
    <a href="#"><i class="fas fa-award"></i> Grades</a>
    <a href="#"><i class="fas fa-money-bill"></i> Payments</a>

    <div class="menu-title">SYSTEM</div>

    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>

</aside>

<main class="main">

    <div class="topbar">
        <h2>Subject Management</h2>

        <div class="user">
            <i class="fas fa-user-circle"></i> Administrator
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('subjects.index') }}">Subjects</a>
        <i class="fas fa-chevron-right" style="font-size:10px; margin:0 8px;"></i>
        Add New Subject
    </div>

    <div class="page-heading">
        <h1>Add New Subject</h1>
        <p>Enter the academic subject information below.</p>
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

    <div class="form-card">

        <form action="{{ route('subjects.store') }}" method="POST">
            @csrf

            <div class="section-title">
                <i class="fas fa-book-open"></i>
                Subject Information
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Subject Code <span>*</span></label>
                    <input
                        type="text"
                        name="subject_code"
                        value="{{ old('subject_code') }}"
                        placeholder="e.g. MATH101"
                        class="{{ $errors->has('subject_code') ? 'input-error' : '' }}"
                        required
                    >
                    @error('subject_code')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Subject Name <span>*</span></label>
                    <input
                        type="text"
                        name="subject_name"
                        value="{{ old('subject_name') }}"
                        placeholder="e.g. Mathematics"
                        class="{{ $errors->has('subject_name') ? 'input-error' : '' }}"
                        required
                    >
                    @error('subject_name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Credit Hours <span>*</span></label>
                    <input
                        type="number"
                        name="credit_hours"
                        value="{{ old('credit_hours', 3) }}"
                        min="1"
                        max="100"
                        placeholder="e.g. 3"
                        class="{{ $errors->has('credit_hours') ? 'input-error' : '' }}"
                        required
                    >
                    @error('credit_hours')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status <span>*</span></label>
                    <select
                        name="status"
                        class="{{ $errors->has('status') ? 'input-error' : '' }}"
                        required
                    >
                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                    @error('status')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea
                        name="description"
                        placeholder="Enter subject description..."
                        class="{{ $errors->has('description') ? 'input-error' : '' }}"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-footer">

                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Subject
                </button>

            </div>

        </form>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
