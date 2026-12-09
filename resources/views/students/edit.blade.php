<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        a { text-decoration: none; }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            padding: 25px 18px;
            background: #111c36;
            color: white;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding: 0 8px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #3b82f6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand h2 { font-size: 21px; }

        .section-title {
            color: #71809d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 25px 10px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border-radius: 9px;
            color: #aebbd2;
            font-size: 14px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .menu-link i { width: 20px; }

        .menu-link:hover,
        .menu-link.active {
            background: #263b65;
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #4f8cff;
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
            gap: 20px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 750;
            color: #17233d;
        }

        .page-description {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 7px;
        }

        .avatar-admin {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .alert {
            padding: 16px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error {
            color: #b91c1c;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .alert-error ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .form-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 25px;
        }

        .section-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-purple { background: #f3e8ff; color: #9333ea; }
        .icon-green { background: #dcfce7; color: #16a34a; }

        .section-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: #17233d;
        }

        .section-header p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 21px;
        }

        .form-grid.two-columns {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .field.full-width {
            grid-column: span 2;
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }

        .required { color: #ef4444; }

        .input {
            width: 100%;
            height: 44px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 0 13px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 13px;
        }

        .input:focus {
            border-color: #4778e6;
            box-shadow: 0 0 0 3px #4778e61a;
        }

        input[type="file"].input {
            padding: 9px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .hint {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 7px;
        }

        .current-photo {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border-radius: 13px;
            margin-bottom: 14px;
            border: 1px solid #e2e8f0;
        }

        .photo-placeholder {
            width: 85px;
            height: 85px;
            border-radius: 13px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-cancel {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-save {
            background: #2563eb;
            color: white;
        }

        .btn-save:hover { background: #1d4ed8; }
        .btn-cancel:hover { background: #f8fafc; }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 30px;
        }

        @media(max-width: 1000px) {
            .form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand h2,
            .section-title,
            .menu-text {
                display: none;
            }

            .brand {
                justify-content: center;
                padding: 0;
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
            .main { padding: 15px; }

            .form-grid,
            .form-grid.two-columns {
                grid-template-columns: 1fr;
            }

            .field.full-width {
                grid-column: span 1;
            }

            .form-card { padding: 18px; }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn { width: 100%; }

            .page-title { font-size: 22px; }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2>StudentHub</h2>
    </div>

    <p class="section-title">MAIN MENU</p>

    <nav>
        <a href="{{ route('dashboard') }}"
           class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('students.index') }}"
           class="menu-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span class="menu-text">Students</span>
        </a>

        <a href="#" class="menu-link">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span class="menu-text">Teachers</span>
        </a>

        <a href="#" class="menu-link">
            <i class="fa-solid fa-door-open"></i>
            <span class="menu-text">Classrooms</span>
        </a>

        <a href="#" class="menu-link">
            <i class="fa-solid fa-users"></i>
            <span class="menu-text">Classes</span>
        </a>

        <a href="#" class="menu-link">
            <i class="fa-solid fa-book"></i>
            <span class="menu-text">Subjects</span>
        </a>
    </nav>

    <p class="section-title">ACADEMIC</p>

    <a href="#" class="menu-link">
        <i class="fa-solid fa-calendar-check"></i>
        <span class="menu-text">Attendance</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fa-solid fa-award"></i>
        <span class="menu-text">Grades</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fa-solid fa-wallet"></i>
        <span class="menu-text">Payments</span>
    </a>

</div>

<main class="main">

    <header class="topbar">
        <div>
            <p class="breadcrumb">Students / Edit Student</p>
            <h1 class="page-title">Edit Student</h1>
            <p class="page-description">
                Update student information and profile details.
            </p>
        </div>

        <div class="avatar-admin">A</div>
    </header>

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- PERSONAL INFORMATION -->

        <section class="form-card">

            <div class="section-header">
                <div class="section-icon icon-blue">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <h2>Personal Information</h2>
                    <p>Update basic student details</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label class="field-label">
                        Student ID <span class="required">*</span>
                    </label>
                    <input type="text" name="student_id"
                           value="{{ old('student_id', $student->student_id) }}"
                           class="input" required>
                    @error('student_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">
                        First Name <span class="required">*</span>
                    </label>
                    <input type="text" name="first_name"
                           value="{{ old('first_name', $student->first_name) }}"
                           class="input" required>
                    @error('first_name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">
                        Last Name <span class="required">*</span>
                    </label>
                    <input type="text" name="last_name"
                           value="{{ old('last_name', $student->last_name) }}"
                           class="input" required>
                    @error('last_name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">
                        Gender <span class="required">*</span>
                    </label>
                    <select name="gender" class="input" required>
                        <option value="Male"
                            @selected(old('gender', $student->gender) == 'Male')>
                            Male
                        </option>
                        <option value="Female"
                            @selected(old('gender', $student->gender) == 'Female')>
                            Female
                        </option>
                        <option value="Other"
                            @selected(old('gender', $student->gender) == 'Other')>
                            Other
                        </option>
                    </select>
                    @error('gender')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">Date of Birth</label>
                    <input type="date" name="date_of_birth"
                           value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                           class="input">
                    @error('date_of_birth')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">Phone Number</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $student->phone) }}"
                           class="input">
                    @error('phone')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">Email Address</label>
                    <input type="email" name="email"
                           value="{{ old('email', $student->email) }}"
                           class="input">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field full-width">
                    <label class="field-label">Home Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $student->address) }}"
                           class="input">
                    @error('address')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        <!-- PARENT INFORMATION -->

        <section class="form-card">

            <div class="section-header">
                <div class="section-icon icon-purple">
                    <i class="fa-solid fa-people-roof"></i>
                </div>
                <div>
                    <h2>Parent / Guardian Information</h2>
                    <p>Parent contact details</p>
                </div>
            </div>

            <div class="form-grid two-columns">

                <div class="field">
                    <label class="field-label">Parent / Guardian Name</label>
                    <input type="text" name="parent_name"
                           value="{{ old('parent_name', $student->parent_name) }}"
                           class="input">
                </div>

                <div class="field">
                    <label class="field-label">Relationship</label>
                    <select name="relationship" class="input">
                        <option value="">Select Relationship</option>
                        @foreach(['Father','Mother','Guardian','Other'] as $relation)
                            <option value="{{ $relation }}"
                                @selected(old('relationship', $student->relationship) == $relation)>
                                {{ $relation }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label class="field-label">Parent Phone</label>
                    <input type="text" name="parent_phone"
                           value="{{ old('parent_phone', $student->parent_phone) }}"
                           class="input">
                </div>

                <div class="field">
                    <label class="field-label">Parent Email</label>
                    <input type="email" name="parent_email"
                           value="{{ old('parent_email', $student->parent_email) }}"
                           class="input">
                </div>

            </div>
        </section>

        <!-- PROFILE AND STATUS -->

        <section class="form-card">

            <div class="section-header">
                <div class="section-icon icon-green">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <div>
                    <h2>Profile & Status</h2>
                    <p>Update photo and student status</p>
                </div>
            </div>

            <div class="form-grid two-columns">

                <div class="field">
                    <label class="field-label">Current Photo</label>

                    @if($student->photo)
                        <img src="{{ asset('storage/'.$student->photo) }}"
                             alt="Student Photo"
                             class="current-photo">
                    @else
                        <div class="photo-placeholder">
                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                        </div>
                    @endif

                    <label class="field-label">Upload New Photo</label>
                    <input type="file" name="photo"
                           accept="image/jpeg,image/png,image/webp"
                           class="input">

                    <p class="hint">JPG, PNG or WEBP. Maximum 2MB.</p>

                    @error('photo')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label">
                        Student Status <span class="required">*</span>
                    </label>

                    <select name="status" class="input" required>
                        <option value="Active"
                            @selected(old('status', $student->status) == 'Active')>
                            Active
                        </option>
                        <option value="Inactive"
                            @selected(old('status', $student->status) == 'Inactive')>
                            Inactive
                        </option>
                        <option value="Graduated"
                            @selected(old('status', $student->status) == 'Graduated')>
                            Graduated
                        </option>
                    </select>

                    @error('status')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </section>

        <!-- ACTIONS -->

        <div class="form-actions">

            <a href="{{ route('students.index') }}" class="btn btn-cancel">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-save">
                <i class="fa-solid fa-floppy-disk"></i>
                Update Student
            </button>

        </div>

    </form>

    <footer class="footer">
        © {{ date('Y') }} StudentHub. All rights reserved.
    </footer>

</main>

@include('partials.user-badge')
</body>
</html>
