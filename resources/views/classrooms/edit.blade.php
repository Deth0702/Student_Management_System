<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Classroom | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #111c36;
            padding: 25px 16px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            padding: 0 14px 35px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            color: #8290aa;
            font-size: 11px;
            font-weight: 700;
            padding: 15px 14px 10px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #b8c3d8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #25395f;
            color: white;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: #8490a5;
            font-size: 13px;
            margin-top: 7px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            background: white;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .back-btn:hover {
            background: #f1f5f9;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 15px;
            border: 1px solid #e8edf5;
            padding: 30px;
            max-width: 1000px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .03);
        }

        .card-heading {
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .card-heading h2 {
            font-size: 17px;
            font-weight: 700;
        }

        .card-heading h2 i {
            color: #2563eb;
            margin-right: 8px;
        }

        .card-heading p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full {
            grid-column: span 2;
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
            padding: 12px 14px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
            color: #334155;
            background: white;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .error {
            color: #dc2626;
            font-size: 11px;
        }

        /* ERROR ALERT */
        .alert {
            padding: 14px 17px;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .alert ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        /* BUTTONS */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #edf0f5;
            margin-top: 28px;
            padding-top: 22px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        .btn-save {
            background: #2563eb;
            color: white;
        }

        .btn-save:hover {
            background: #1d4ed8;
        }

        /* RESPONSIVE */
        @media(max-width: 850px) {
            .sidebar {
                width: 70px;
            }

            .brand {
                font-size: 0;
                padding-left: 10px;
            }

            .brand span {
                font-size: 20px;
            }

            .nav-link span,
            .menu-title {
                display: none;
            }

            .nav-link {
                justify-content: center;
            }

            .main {
                margin-left: 70px;
                padding: 20px;
            }
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: span 1;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .form-card {
                padding: 20px;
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

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            Student<span>Hub</span>
        </div>

        <div class="menu-title">Main Menu</div>

        <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('students.index') }}" class="nav-link">
            <i class="fas fa-user-graduate"></i>
            <span>Students</span>
        </a>

        <a href="{{ route('teachers.index') }}" class="nav-link">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Teachers</span>
        </a>

        <a href="{{ route('classrooms.index') }}"
           class="nav-link active">
            <i class="fas fa-door-open"></i>
            <span>Classrooms</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fas fa-school"></i>
            <span>Classes</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fas fa-book"></i>
            <span>Subjects</span>
        </a>

        <div class="menu-title">Academic</div>

        <a href="#" class="nav-link">
            <i class="fas fa-calendar-check"></i>
            <span>Attendance</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fas fa-graduation-cap"></i>
            <span>Grades</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fas fa-money-bill-wave"></i>
            <span>Payments</span>
        </a>

        <div class="menu-title">System</div>

        <a href="#" class="nav-link">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>

        <a href="#" class="nav-link">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h1>Edit Classroom</h1>
                <p>Update classroom information and settings.</p>
            </div>

            <a href="{{ route('classrooms.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Classrooms
            </a>

        </div>


        <!-- FORM CARD -->
        <div class="form-card">

            <div class="card-heading">
                <h2>
                    <i class="fas fa-door-open"></i>
                    Classroom Information
                </h2>

                <p>Update the details below and save your changes.</p>
            </div>


            <!-- VALIDATION ERRORS -->
            @if ($errors->any())

                <div class="alert">

                    <strong>Please fix the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            <!-- EDIT FORM -->
            <form action="{{ route('classrooms.update', $classroom) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <!-- ROOM NUMBER -->
                    <div class="form-group">

                        <label>
                            Room Number <span>*</span>
                        </label>

                        <input type="text"
                               name="room_number"
                               value="{{ old('room_number', $classroom->room_number) }}"
                               placeholder="e.g. RM-101"
                               required>

                        @error('room_number')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- ROOM NAME -->
                    <div class="form-group">

                        <label>Room Name</label>

                        <input type="text"
                               name="room_name"
                               value="{{ old('room_name', $classroom->room_name) }}"
                               placeholder="e.g. Computer Laboratory">

                        @error('room_name')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- CAPACITY -->
                    <div class="form-group">

                        <label>
                            Capacity <span>*</span>
                        </label>

                        <input type="number"
                               name="capacity"
                               min="1"
                               value="{{ old('capacity', $classroom->capacity) }}"
                               placeholder="Enter room capacity"
                               required>

                        @error('capacity')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- BUILDING -->
                    <div class="form-group">

                        <label>Building</label>

                        <input type="text"
                               name="building"
                               value="{{ old('building', $classroom->building) }}"
                               placeholder="e.g. Building A">

                        @error('building')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- FLOOR -->
                    <div class="form-group">

                        <label>Floor</label>

                        <input type="text"
                               name="floor"
                               value="{{ old('floor', $classroom->floor) }}"
                               placeholder="e.g. 1st Floor">

                        @error('floor')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- STATUS -->
                    <div class="form-group">

                        <label>
                            Status <span>*</span>
                        </label>

                        <select name="status" required>

                            <option value="Available"
                                {{ old('status', $classroom->status) == 'Available' ? 'selected' : '' }}>
                                Available
                            </option>

                            <option value="Occupied"
                                {{ old('status', $classroom->status) == 'Occupied' ? 'selected' : '' }}>
                                Occupied
                            </option>

                            <option value="Maintenance"
                                {{ old('status', $classroom->status) == 'Maintenance' ? 'selected' : '' }}>
                                Maintenance
                            </option>

                        </select>

                        @error('status')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>


                    <!-- DESCRIPTION -->
                    <div class="form-group full">

                        <label>Description</label>

                        <textarea name="description"
                                  placeholder="Enter classroom description...">{{ old('description', $classroom->description) }}</textarea>

                        @error('description')
                            <small class="error">{{ $message }}</small>
                        @enderror

                    </div>

                </div>


                <!-- FORM ACTIONS -->
                <div class="form-actions">

                    <a href="{{ route('classrooms.index') }}"
                       class="btn btn-cancel">

                        <i class="fas fa-times"></i>
                        Cancel

                    </a>

                    <button type="submit" class="btn btn-save">

                        <i class="fas fa-save"></i>
                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </main>

@include('partials.user-badge')
</body>
</html>
