<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Teacher | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            color: white;
            position: fixed;
            padding: 25px 15px;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 35px;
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

        .brand h2 {
            font-size: 21px;
        }

        .section-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 12px 12px;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2563eb;
            color: white;
        }

        .menu-link i {
            width: 20px;
            text-align: center;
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
            font-size: 25px;
            font-weight: 700;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-back {
            background: white;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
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
            gap: 9px;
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
            padding: 12px 13px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            background: white;
            color: #334155;
            font-family: Arial, sans-serif;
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

        .current-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 10px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 20px;
        }

        .alert {
            padding: 13px 16px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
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
                padding: 20px 15px;
            }
        }

        @media(max-width: 550px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .form-group.full {
                grid-column: auto;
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

    <p class="section-title">MAIN MENU</p>

    <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="fas fa-house"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('students.index') }}" class="menu-link">
        <i class="fas fa-user-graduate"></i>
        <span class="menu-text">Students</span>
    </a>

    <a href="{{ route('teachers.index') }}"
       class="menu-link active">
        <i class="fas fa-chalkboard-teacher"></i>
        <span class="menu-text">Teachers</span>
    </a>

    <a href="#" class="menu-link">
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

    <p class="section-title">ACADEMIC</p>

    <a href="#" class="menu-link">
        <i class="fas fa-calendar-check"></i>
        <span class="menu-text">Attendance</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-chart-bar"></i>
        <span class="menu-text">Grades</span>
    </a>

    <a href="#" class="menu-link">
        <i class="fas fa-money-bill"></i>
        <span class="menu-text">Payments</span>
    </a>

    <p class="section-title">SYSTEM</p>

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
            <h1>Edit Teacher</h1>
            <p>Update teacher information and professional details.</p>
        </div>

        <a href="{{ route('teachers.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left"></i>
            Back to Teachers
        </a>

    </div>


    @if($errors->any())
        <div class="alert">
            <strong>Please fix the following errors:</strong>

            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('teachers.update', $teacher) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        <!-- PERSONAL INFORMATION -->
        <div class="card">

            <h3 class="section-heading">
                <i class="fas fa-user"></i>
                Personal Information
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Teacher ID <span>*</span></label>
                    <input type="text"
                           name="teacher_id"
                           value="{{ old('teacher_id', $teacher->teacher_id) }}"
                           required>
                    @error('teacher_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Gender <span>*</span></label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" @selected(old('gender', $teacher->gender) == 'Male')>Male</option>
                        <option value="Female" @selected(old('gender', $teacher->gender) == 'Female')>Female</option>
                        <option value="Other" @selected(old('gender', $teacher->gender) == 'Other')>Other</option>
                    </select>
                    @error('gender')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>First Name <span>*</span></label>
                    <input type="text"
                           name="first_name"
                           value="{{ old('first_name', $teacher->first_name) }}"
                           required>
                    @error('first_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Last Name <span>*</span></label>
                    <input type="text"
                           name="last_name"
                           value="{{ old('last_name', $teacher->last_name) }}"
                           required>
                    @error('last_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date"
                           name="date_of_birth"
                           value="{{ old('date_of_birth', $teacher->date_of_birth?->format('Y-m-d')) }}">
                    @error('date_of_birth')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $teacher->phone) }}">
                    @error('phone')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $teacher->email) }}">
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

        </div>


        <!-- PROFESSIONAL INFORMATION -->
        <div class="card">

            <h3 class="section-heading">
                <i class="fas fa-briefcase"></i>
                Professional Information
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Qualification</label>
                    <input type="text"
                           name="qualification"
                           value="{{ old('qualification', $teacher->qualification) }}"
                           placeholder="e.g. Bachelor's Degree">
                    @error('qualification')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text"
                           name="specialization"
                           value="{{ old('specialization', $teacher->specialization) }}"
                           placeholder="e.g. Mathematics">
                    @error('specialization')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Hire Date</label>
                    <input type="date"
                           name="hire_date"
                           value="{{ old('hire_date', $teacher->hire_date?->format('Y-m-d')) }}">
                    @error('hire_date')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status <span>*</span></label>
                    <select name="status" required>
                        <option value="Active" @selected(old('status', $teacher->status) == 'Active')>Active</option>
                        <option value="Inactive" @selected(old('status', $teacher->status) == 'Inactive')>Inactive</option>
                    </select>
                    @error('status')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

        </div>


        <!-- ADDRESS -->
        <div class="card">

            <h3 class="section-heading">
                <i class="fas fa-location-dot"></i>
                Address Information
            </h3>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address"
                              placeholder="Enter teacher address">{{ old('address', $teacher->address) }}</textarea>
                    @error('address')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

        </div>


        <!-- PHOTO -->
        <div class="card">

            <h3 class="section-heading">
                <i class="fas fa-image"></i>
                Teacher Photo
            </h3>

            <div class="form-grid">

                <div class="form-group full">

                    @if($teacher->photo)
                        <label>Current Photo</label>
                        <img
                            src="{{ asset('storage/' . $teacher->photo) }}"
                            alt="Teacher Photo"
                            class="current-photo"
                        >
                    @endif

                    <label>Upload New Photo</label>

                    <input type="file"
                           name="photo"
                           accept="image/png,image/jpeg,image/webp">

                    <small style="color:#94a3b8;">
                        JPG, JPEG, PNG or WEBP. Maximum size 2MB.
                        Leave empty to keep the current photo.
                    </small>

                    @error('photo')
                        <span class="error">{{ $message }}</span>
                    @enderror

                </div>

            </div>

        </div>


        <!-- ACTION BUTTONS -->
        <div class="form-actions">

            <a href="{{ route('teachers.index') }}"
               class="btn btn-back">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                Update Teacher
            </button>

        </div>

    </form>

</main>

@include('partials.user-badge')
</body>
</html>
