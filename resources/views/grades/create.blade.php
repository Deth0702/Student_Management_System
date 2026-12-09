<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grade | StudentHub</title>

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
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid #e1e5ed;
            font-size: 13px;
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            max-width: 1000px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #475569;
        }

        label span {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dfe4ec;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #315bea;
            box-shadow: 0 0 0 3px rgba(49,91,234,.08);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error-text {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .score-preview {
            background: #f0f4ff;
            border: 1px solid #dbe5ff;
            padding: 18px;
            border-radius: 9px;
            margin-top: 5px;
        }

        .score-preview p {
            font-size: 12px;
            color: #64748b;
        }

        .score-preview h2 {
            color: #315bea;
            font-size: 25px;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #edf0f5;
        }

        .cancel-btn,
        .save-btn {
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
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

        @media(max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }
        }

        @media(max-width: 600px) {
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

<aside class="sidebar">

    <div class="brand">
        <i class="fas fa-graduation-cap"></i> StudentHub
    </div>

    <div class="menu-title">MAIN MENU</div>

    <a href="{{ route('dashboard') }}">
        <i class="fas fa-th-large"></i> Dashboard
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

    <a href="{{ route('subjects.index') }}">
        <i class="fas fa-book"></i> Subjects
    </a>

    <div class="menu-title">ACADEMIC</div>

    <a href="{{ route('class-subjects.index') }}">
        <i class="fas fa-link"></i> Class Subjects
    </a>

    <a href="{{ route('attendances.index') }}">
        <i class="fas fa-calendar-check"></i> Attendance
    </a>

    <a href="{{ route('grades.index') }}" class="active">
        <i class="fas fa-award"></i> Grades
    </a>

    <a href="#">
        <i class="fas fa-money-bill"></i> Payments
    </a>

    <div class="menu-title">SYSTEM</div>

    <a href="#">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="#">
        <i class="fas fa-cog"></i> Settings
    </a>

</aside>


<main class="main">

    <div class="topbar">

        <div>
            <h1>Add New Grade</h1>
            <p>Enter student examination results and scores</p>
        </div>

        <a href="{{ route('grades.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Grades
        </a>

    </div>


    @if($errors->any())
        <div class="alert">
            <strong>Please fix the following errors:</strong>

            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="form-card">

        <form action="{{ route('grades.store') }}" method="POST">

            @csrf

            <div class="section-title">
                <i class="fas fa-user-graduate"></i>
                Student and Academic Information
            </div>


            <div class="form-grid">

                <div class="form-group">
                    <label>Student <span>*</span></label>

                    <select name="student_id" required>
                        <option value="">Select Student</option>

                        @foreach($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>

                                {{ $student->student_id }}
                                -
                                {{ $student->first_name }}
                                {{ $student->last_name }}

                            </option>
                        @endforeach

                    </select>

                    @error('student_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Class <span>*</span></label>

                    <select name="school_class_id" id="school_class_id" required>
                        <option value="">Select Class</option>

                        @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('school_class_id') == $class->id ? 'selected' : '' }}>

                                {{ $class->class_name }}
                                ({{ $class->academic_year }})

                            </option>
                        @endforeach

                    </select>

                    @error('school_class_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Subject <span>*</span></label>

                    <select name="subject_id" required>
                        <option value="">Select Subject</option>

                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}>

                                {{ $subject->subject_code }}
                                -
                                {{ $subject->subject_name }}

                            </option>
                        @endforeach

                    </select>

                    @error('subject_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Exam Name <span>*</span></label>

                    <input
                        type="text"
                        name="exam_name"
                        value="{{ old('exam_name') }}"
                        placeholder="Example: Midterm Exam"
                        required
                    >

                    @error('exam_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="section-title" style="margin-top:15px;">
                <i class="fas fa-chart-line"></i>
                Examination Score
            </div>


            <div class="form-grid">

                <div class="form-group">
                    <label>Score <span>*</span></label>

                    <input
                        type="number"
                        name="score"
                        id="score"
                        value="{{ old('score') }}"
                        placeholder="Enter obtained score"
                        min="0"
                        step="0.01"
                        required
                    >

                    @error('score')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Maximum Score <span>*</span></label>

                    <input
                        type="number"
                        name="max_score"
                        id="max_score"
                        value="{{ old('max_score', 100) }}"
                        placeholder="Example: 100"
                        min="0.01"
                        step="0.01"
                        required
                    >

                    @error('max_score')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Exam Date <span>*</span></label>

                    <input
                        type="date"
                        name="exam_date"
                        value="{{ old('exam_date', date('Y-m-d')) }}"
                        required
                    >

                    @error('exam_date')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Score Percentage</label>

                    <div class="score-preview">
                        <p>Calculated Result</p>
                        <h2 id="percentage">0.00%</h2>
                    </div>
                </div>


                <div class="form-group full">
                    <label>Remarks</label>

                    <textarea
                        name="remarks"
                        placeholder="Enter additional comments about this examination..."
                    >{{ old('remarks') }}</textarea>

                    @error('remarks')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="form-actions">

                <a href="{{ route('grades.index') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    <i class="fas fa-save"></i>
                    Save Grade
                </button>

            </div>

        </form>

    </div>

</main>


<script>
    const scoreInput = document.getElementById('score');
    const maxScoreInput = document.getElementById('max_score');
    const percentage = document.getElementById('percentage');

    function calculatePercentage() {
        const score = parseFloat(scoreInput.value) || 0;
        const maxScore = parseFloat(maxScoreInput.value) || 0;

        if (maxScore > 0) {
            percentage.textContent =
                ((score / maxScore) * 100).toFixed(2) + '%';
        } else {
            percentage.textContent = '0.00%';
        }
    }

    scoreInput.addEventListener('input', calculatePercentage);
    maxScoreInput.addEventListener('input', calculatePercentage);

    calculatePercentage();
</script>

@include('partials.user-badge')
</body>
</html>
