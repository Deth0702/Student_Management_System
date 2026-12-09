<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Classroom | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            margin-bottom: 25px;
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

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .form-card {
            background: white;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
            max-width: 1050px;
        }

        .form-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .form-header-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #dbeafe;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .form-header h2 {
            color: #172554;
            font-size: 19px;
        }

        .form-header p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 5px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #172554;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .section-heading i {
            color: #2563eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 28px;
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
            font-size: 13px;
            color: #334155;
            font-weight: 600;
        }

        label span {
            color: #ef4444;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 13px;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .10);
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 13px;
            top: 14px;
            color: #94a3b8;
            font-size: 13px;
        }

        .input-icon input {
            padding-left: 38px;
        }

        .error-text {
            color: #dc2626;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #edf0f5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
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

            .main {
                margin-left: 75px;
                padding: 20px 14px;
            }
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 18px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .admin-info {
                display: none;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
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
       class="menu-link active">
        <i class="fas fa-door-open"></i>
        <span class="menu-text">Classrooms</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-school"></i>
        <span class="menu-text">Classes</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-book"></i>
        <span class="menu-text">Subjects</span>
    </a>

    <div class="section-title">Academic</div>

    <a href="#" class="menu-link">
        <i class="fas fa-calendar-check"></i>
        <span class="menu-text">Attendance</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-line"></i>
        <span class="menu-text">Grades</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-money-bill"></i>
        <span class="menu-text">Payments</span>
    </a>

    <div class="section-title">System</div>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-pie"></i>
        <span class="menu-text">Reports</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-gear"></i>
        <span class="menu-text">Settings</span>
    </a>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Add New Classroom</h1>
            <p>Create and register a new classroom.</p>
        </div>

        <div class="admin">
            <div class="admin-avatar">A</div>
            <div class="admin-info">
                <strong>Administrator</strong>
                <span>System Admin</span>
            </div>
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('classrooms.index') }}">Classrooms</a>
        <i class="fas fa-chevron-right"></i>
        <span>Add Classroom</span>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <strong><i class="fas fa-exclamation-circle"></i> Please fix the following errors:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="fas fa-door-open"></i>
            </div>

            <div>
                <h2>Classroom Information</h2>
                <p>Enter the classroom details below.</p>
            </div>
        </div>

        <form action="{{ route('classrooms.store') }}" method="POST">
            @csrf

            <div class="section-heading">
                <i class="fas fa-info-circle"></i>
                Basic Information
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="room_number">Room Number <span>*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-hashtag"></i>
                        <input
                            type="text"
                            id="room_number"
                            name="room_number"
                            value="{{ old('room_number') }}"
                            placeholder="e.g. R101"
                            required
                        >
                    </div>
                    @error('room_number')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="room_name">Room Name</label>
                    <div class="input-icon">
                        <i class="fas fa-door-open"></i>
                        <input
                            type="text"
                            id="room_name"
                            name="room_name"
                            value="{{ old('room_name') }}"
                            placeholder="e.g. Computer Laboratory"
                        >
                    </div>
                    @error('room_name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capacity">Capacity <span>*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-users"></i>
                        <input
                            type="number"
                            id="capacity"
                            name="capacity"
                            value="{{ old('capacity') }}"
                            min="1"
                            placeholder="e.g. 40"
                            required
                        >
                    </div>
                    @error('capacity')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="building">Building</label>
                    <div class="input-icon">
                        <i class="fas fa-building"></i>
                        <input
                            type="text"
                            id="building"
                            name="building"
                            value="{{ old('building') }}"
                            placeholder="e.g. Building A"
                        >
                    </div>
                    @error('building')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="floor">Floor</label>
                    <div class="input-icon">
                        <i class="fas fa-layer-group"></i>
                        <input
                            type="text"
                            id="floor"
                            name="floor"
                            value="{{ old('floor') }}"
                            placeholder="e.g. 1st Floor"
                        >
                    </div>
                    @error('floor')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Classroom Status <span>*</span></label>
                    <select name="status" id="status" required>
                        <option value="">Select Status</option>
                        <option value="Available" {{ old('status', 'Available') == 'Available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="Occupied" {{ old('status') == 'Occupied' ? 'selected' : '' }}>
                            Occupied
                        </option>
                        <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>
                            Maintenance
                        </option>
                    </select>
                    @error('status')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Enter classroom description..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('classrooms.index') }}" class="btn btn-cancel">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-save"></i>
                    Save Classroom
                </button>

            </div>

        </form>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
