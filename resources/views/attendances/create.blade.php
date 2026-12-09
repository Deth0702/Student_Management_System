<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Attendance | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #263247;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111c36;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px 30px;
        }

        .menu-title {
            color: #8490a8;
            font-size: 11px;
            font-weight: bold;
            margin: 22px 12px 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c4ccdc;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #263858;
            color: white;
        }

        .sidebar a i {
            width: 20px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8490a0;
            margin-top: 6px;
            font-size: 13px;
        }

        .back-btn {
            background: white;
            color: #475569;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            outline: none;
            background: white;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #315bea;
        }

        .help-text {
            color: #8490a0;
            font-size: 12px;
            margin-top: 7px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8f9fc;
            color: #8490a0;
            font-size: 11px;
            text-transform: uppercase;
        }

        td select,
        td input {
            padding: 9px;
            border: 1px solid #dce2eb;
            border-radius: 6px;
            width: 100%;
        }

        .student-number {
            color: #315bea;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8490a0;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .loading {
            color: #315bea;
            padding: 18px;
            text-align: center;
        }

        .footer-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
        }

        .cancel-btn,
        .save-btn {
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .cancel-btn {
            background: #eef1f6;
            color: #475569;
        }

        .save-btn {
            background: #315bea;
            color: white;
        }

        .save-btn:hover {
            background: #2449c8;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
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
    <a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="{{ route('students.index') }}"><i class="fas fa-user-graduate"></i> Students</a>
    <a href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
    <a href="{{ route('classrooms.index') }}"><i class="fas fa-door-open"></i> Classrooms</a>
    <a href="{{ route('classes.index') }}"><i class="fas fa-school"></i> Classes</a>
    <a href="{{ route('subjects.index') }}"><i class="fas fa-book"></i> Subjects</a>

    <div class="menu-title">ACADEMIC</div>
    <a href="{{ route('class-subjects.index') }}"><i class="fas fa-link"></i> Class Subjects</a>
    <a href="{{ route('attendances.index') }}" class="active">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>
    <a href="#"><i class="fas fa-award"></i> Grades</a>
    <a href="#"><i class="fas fa-money-bill"></i> Payments</a>

    <div class="menu-title">SYSTEM</div>
    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Take Attendance</h1>
            <p>Record student attendance for each class</p>
        </div>

        <a href="{{ route('attendances.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Attendance
        </a>
    </div>

    @if($errors->any())
        <div class="alert error">
            <strong>Please check the following errors:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('attendances.store') }}" method="POST" id="attendanceForm">
        @csrf

        <div class="content-card">
            <h2 class="section-title">
                <i class="fas fa-info-circle"></i> Attendance Information
            </h2>

            <div class="form-grid">
                <div class="form-group">
                    <label>Select Class *</label>

                    <select name="school_class_id" id="school_class_id" required>
                        <option value="">Choose a Class</option>

                        @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }} - {{ $class->grade_level }}
                            </option>
                        @endforeach
                    </select>

                    <p class="help-text">Choose the class for attendance.</p>
                </div>

                <div class="form-group">
                    <label>Attendance Date *</label>

                    <input type="date"
                           name="attendance_date"
                           id="attendance_date"
                           value="{{ old('attendance_date', now()->toDateString()) }}"
                           required>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h2 class="section-title">
                <i class="fas fa-users"></i> Student Attendance
            </h2>

            <div id="studentMessage" class="empty">
                <i class="fas fa-hand-pointer"></i>
                <p style="margin-top:10px;">
                    Please select a class to load students.
                </p>
            </div>

            <div class="table-wrap" id="studentTableWrap" style="display:none;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Attendance Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody id="studentTableBody"></tbody>
                </table>
            </div>

            <div class="footer-actions">
                <a href="{{ route('attendances.index') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn" id="saveButton" disabled>
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </div>
        </div>

    </form>

</main>

<script>
    const classSelect = document.getElementById('school_class_id');
    const studentMessage = document.getElementById('studentMessage');
    const studentTableWrap = document.getElementById('studentTableWrap');
    const studentTableBody = document.getElementById('studentTableBody');
    const saveButton = document.getElementById('saveButton');

    const studentsUrl = "{{ route('attendances.students') }}";

    classSelect.addEventListener('change', loadStudents);

    async function loadStudents() {
        const classId = classSelect.value;

        studentTableBody.replaceChildren();
        studentTableWrap.style.display = 'none';
        saveButton.disabled = true;

        if (!classId) {
            studentMessage.textContent = 'Please select a class to load students.';
            studentMessage.style.display = 'block';
            return;
        }

        studentMessage.textContent = 'Loading students...';
        studentMessage.style.display = 'block';

        try {
            const url = new URL(studentsUrl, window.location.origin);
            url.searchParams.set('school_class_id', classId);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const students = await response.json();

            if (students.length === 0) {
                studentMessage.textContent =
                    'No enrolled students found in this class.';
                return;
            }

            students.forEach((student, index) => {
                const row = document.createElement('tr');

                const numberCell = document.createElement('td');
                numberCell.textContent = index + 1;

                const idCell = document.createElement('td');
                idCell.textContent = student.student_id ?? 'N/A';
                idCell.className = 'student-number';

                const nameCell = document.createElement('td');
                nameCell.textContent =
                    `${student.first_name ?? ''} ${student.last_name ?? ''}`.trim();

                const statusCell = document.createElement('td');
                const statusSelect = document.createElement('select');
                statusSelect.name = `attendance[${index}][status]`;
                statusSelect.required = true;

                ['Present', 'Absent', 'Late', 'Excused'].forEach(status => {
                    const option = document.createElement('option');
                    option.value = status;
                    option.textContent = status;

                    if (status === 'Present') {
                        option.selected = true;
                    }

                    statusSelect.appendChild(option);
                });

                statusCell.appendChild(statusSelect);

                const remarksCell = document.createElement('td');
                const remarksInput = document.createElement('input');
                remarksInput.type = 'text';
                remarksInput.name = `attendance[${index}][remarks]`;
                remarksInput.placeholder = 'Optional remarks';
                remarksCell.appendChild(remarksInput);

                const studentIdInput = document.createElement('input');
                studentIdInput.type = 'hidden';
                studentIdInput.name = `attendance[${index}][student_id]`;
                studentIdInput.value = student.id;

                row.append(
                    numberCell,
                    idCell,
                    nameCell,
                    statusCell,
                    remarksCell
                );

                row.appendChild(studentIdInput);
                studentTableBody.appendChild(row);
            });

            studentMessage.style.display = 'none';
            studentTableWrap.style.display = 'block';
            saveButton.disabled = false;

        } catch (error) {
            studentMessage.textContent =
                'Error loading students. Please try again.';
            studentMessage.style.display = 'block';
            console.error(error);
        }
    }

    // Load students automatically if the form has an old selected class.
    if (classSelect.value) {
        loadStudents();
    }
</script>

@include('partials.user-badge')
</body>
</html>
