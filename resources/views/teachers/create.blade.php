<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher | StudentHub</title>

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
            position: fixed;
            top: 0;
            left: 0;
            background: #111c36;
            color: white;
            padding: 25px 15px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h2 {
            font-size: 21px;
        }

        .section-title {
            color: #8290aa;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 12px 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #bdc8dc;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu-link i {
            width: 20px;
            text-align: center;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #263b62;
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
            gap: 15px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #172554;
        }

        .topbar p {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .breadcrumb {
            margin-bottom: 22px;
            color: #94a3b8;
            font-size: 13px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(15,23,42,.04);
            max-width: 1100px;
        }

        .form-header {
            border-bottom: 1px solid #edf1f5;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .form-header h2 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 13px;
            color: #94a3b8;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 20px;
        }

        .section-heading i {
            color: #2563eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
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
            font-weight: 600;
            color: #475569;
        }

        label span {
            color: #ef4444;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #334155;
            font-size: 13px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
        }

        .photo-upload {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            background: #f8fafc;
        }

        .photo-upload i {
            font-size: 30px;
            color: #3b82f6;
            margin-bottom: 10px;
        }

        .photo-upload p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .photo-upload input {
            border: none;
            background: transparent;
            padding: 5px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #edf1f5;
            padding-top: 22px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
            color: #475569;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 9px;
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
                padding: 0 0 25px;
            }

            .brand h2,
            .section-title,
            .menu-text {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 75px;
                padding: 20px;
            }
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-card {
                padding: 18px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>StudentHub</h2>
    </div>

    <div class="section-title">Main Menu</div>

    <a href="{{ route('dashboard') }}"
       class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-house"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('students.index') }}"
       class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate"></i>
        <span class="menu-text">Students</span>
    </a>

    <a href="{{ route('teachers.index') }}"
       class="menu-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
        <i class="fas fa-chalkboard-teacher"></i>
        <span class="menu-text">Teachers</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-school"></i>
        <span class="menu-text">Classrooms</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chalkboard"></i>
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

<!-- MAIN CONTENT -->
<main class="main">

    <div class="topbar">
        <div>
            <h1>Add New Teacher</h1>
            <p>Create and register a new teacher profile</p>
        </div>

        <div class="admin-profile">
            <div class="admin-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <p style="font-size:11px;color:#94a3b8;">Administrator</p>
            </div>
        </div>
    </div>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('teachers.index') }}">Teachers</a>
        / Add New Teacher
    </div>

    @if($errors->any())
        <div class="alert-error">
            <strong>Please check the following errors:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <div class="form-header">
            <h2>Teacher Information</h2>
            <p>Fill in the information below to register a teacher.</p>
        </div>

        <form action="{{ route('teachers.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- PERSONAL INFORMATION -->
            <div class="form-section">

                <div class="section-heading">
                    <i class="fas fa-user"></i>
                    Personal Information
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Teacher ID <span>*</span></label>
                        <input type="text"
                               name="teacher_id"
                               value="{{ old('teacher_id') }}"
                               placeholder="e.g. TCH001"
                               required>
                        @error('teacher_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Gender <span>*</span></label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>First Name <span>*</span></label>
                        <input type="text"
                               name="first_name"
                               value="{{ old('first_name') }}"
                               placeholder="Enter first name"
                               required>
                        @error('first_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Last Name <span>*</span></label>
                        <input type="text"
                               name="last_name"
                               value="{{ old('last_name') }}"
                               placeholder="Enter last name"
                               required>
                        @error('last_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date"
                               name="date_of_birth"
                               value="{{ old('date_of_birth') }}">
                        @error('date_of_birth')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="Enter phone number">
                        @error('phone')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Email Address</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="example@email.com">
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- PROFESSIONAL INFORMATION -->
            <div class="form-section">

                <div class="section-heading">
                    <i class="fas fa-briefcase"></i>
                    Professional Information
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text"
                               name="qualification"
                               value="{{ old('qualification') }}"
                               placeholder="e.g. Bachelor's Degree">
                        @error('qualification')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text"
                               name="specialization"
                               value="{{ old('specialization') }}"
                               placeholder="e.g. Mathematics">
                        @error('specialization')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Hire Date</label>
                        <input type="date"
                               name="hire_date"
                               value="{{ old('hire_date') }}">
                        @error('hire_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Status <span>*</span></label>
                        <select name="status" required>
                            <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- ADDRESS -->
            <div class="form-section">

                <div class="section-heading">
                    <i class="fas fa-location-dot"></i>
                    Address Information
                </div>

                <div class="form-grid">
                    <div class="form-group full">
                        <label>Address</label>
                        <textarea name="address"
                                  placeholder="Enter full address">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

            </div>

            <!-- PHOTO -->
            <div class="form-section">

                <div class="section-heading">
                    <i class="fas fa-camera"></i>
                    Teacher Photo
                </div>

                <div class="photo-upload">
                    <i class="fas fa-cloud-arrow-up"></i>
                    <p>Upload teacher profile photo (JPG, PNG, WEBP - Max 2MB)</p>
                    <input type="file"
                           name="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    @error('photo')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <!-- BUTTONS -->
            <div class="form-actions">

                <a href="{{ route('teachers.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Cancel
                </a>

                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-rotate-left"></i>
                    Reset
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Teacher
                </button>

            </div>

        </form>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
