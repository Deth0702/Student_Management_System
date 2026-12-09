<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

        body { background: #f4f6fb; color: #263247; }

        .sidebar {
            width: 250px; height: 100vh; background: #111c36; color: white;
            position: fixed; left: 0; top: 0; padding: 25px 16px; overflow-y: auto;
        }

        .brand { font-size: 23px; font-weight: 800; padding: 0 12px 30px; }

        .menu-title {
            color: #8490a8; font-size: 11px; font-weight: bold;
            margin: 22px 12px 10px; letter-spacing: 1px;
        }

        .sidebar a {
            display: flex; align-items: center; gap: 13px; color: #c4ccdc;
            text-decoration: none; padding: 12px; border-radius: 8px;
            margin-bottom: 5px; font-size: 14px;
        }

        .sidebar a:hover, .sidebar a.active { background: #263858; color: white; }
        .sidebar a i { width: 20px; }

        .main { margin-left: 250px; padding: 30px; }

        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; gap: 15px;
        }

        .topbar h1 { font-size: 25px; }
        .topbar p { color: #8490a0; margin-top: 6px; font-size: 13px; }

        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 16px; border-radius: 8px; text-decoration: none;
            font-size: 13px; font-weight: 600; border: none; cursor: pointer;
        }

        .back-btn { background: white; color: #475569; border: 1px solid #e1e5ed; }
        .save-btn { background: #315bea; color: white; }

        .form-card {
            background: white; border-radius: 12px; padding: 28px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            max-width: 1000px;
        }

        .section-title {
            font-size: 16px; font-weight: bold; margin-bottom: 20px;
            padding-bottom: 14px; border-bottom: 1px solid #edf0f5;
        }

        .form-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 20px; margin-bottom: 25px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: 1 / -1; }

        label { font-size: 13px; font-weight: 600; color: #475569; }

        input, select, textarea {
            width: 100%; padding: 12px 13px; border: 1px solid #dce2eb;
            border-radius: 8px; font-size: 13px; color: #263247;
            background: white; outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #315bea;
            box-shadow: 0 0 0 3px rgba(49,91,234,.08);
        }

        textarea { resize: vertical; min-height: 100px; }

        .error { color: #dc2626; font-size: 12px; }

        .alert {
            padding: 13px 16px; border-radius: 8px; margin-bottom: 20px;
            background: #fff1f2; color: #be123c; font-size: 13px;
        }

        .form-actions {
            display: flex; justify-content: flex-end; gap: 10px;
            border-top: 1px solid #edf0f5; padding-top: 20px;
        }

        .cancel-btn { background: #f1f3f7; color: #475569; }

        .score-preview {
            background: #f1f5ff; color: #315bea; padding: 14px;
            border-radius: 8px; font-size: 13px; margin-top: 5px;
        }

        @media(max-width: 850px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; padding: 18px; }
        }

        @media(max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .topbar { align-items: flex-start; flex-direction: column; }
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
    <a href="{{ route('attendances.index') }}"><i class="fas fa-calendar-check"></i> Attendance</a>
    <a href="{{ route('grades.index') }}" class="active"><i class="fas fa-award"></i> Grades</a>
    <a href="#"><i class="fas fa-money-bill"></i> Payments</a>

    <div class="menu-title">SYSTEM</div>

    <a href="#"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="#"><i class="fas fa-cog"></i> Settings</a>

</aside>


<main class="main">

    <div class="topbar">
        <div>
            <h1>Edit Grade</h1>
            <p>Update student examination result information</p>
        </div>

        <a href="{{ route('grades.index') }}" class="btn back-btn">
            <i class="fas fa-arrow-left"></i> Back to Grades
        </a>
    </div>


    @if ($errors->any())
        <div class="alert">
            <strong>Please fix the following errors:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="form-card">

        <form action="{{ route('grades.update', $grade) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="section-title">
                <i class="fas fa-user-graduate"></i>
                Student & Academic Information
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Student <span style="color:red;">*</span></label>
                    <select name="student_id" required>
                        <option value="">Select Student</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id', $grade->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->student_id }} -
                                {{ $student->first_name }} {{ $student->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group">
                    <label>Class <span style="color:red;">*</span></label>
                    <select name="school_class_id" required>
                        <option value="">Select Class</option>

                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('school_class_id', $grade->school_class_id) == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }} - {{ $class->academic_year }}
                            </option>
                        @endforeach
                    </select>
                    @error('school_class_id') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group full">
                    <label>Subject <span style="color:red;">*</span></label>
                    <select name="subject_id" required>
                        <option value="">Select Subject</option>

                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ old('subject_id', $grade->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->subject_code }} -
                                {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>


            <div class="section-title">
                <i class="fas fa-clipboard-list"></i>
                Examination Information
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Exam Name <span style="color:red;">*</span></label>
                    <input type="text"
                           name="exam_name"
                           value="{{ old('exam_name', $grade->exam_name) }}"
                           placeholder="e.g. Midterm Examination"
                           required>
                    @error('exam_name') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group">
                    <label>Obtained Score <span style="color:red;">*</span></label>
                    <input type="number"
                           name="score"
                           id="score"
                           value="{{ old('score', $grade->score) }}"
                           min="0"
                           step="0.01"
                           required>
                    @error('score') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group">
                    <label>Maximum Score <span style="color:red;">*</span></label>
                    <input type="number"
                           name="max_score"
                           id="max_score"
                           value="{{ old('max_score', $grade->max_score) }}"
                           min="0.01"
                           step="0.01"
                           required>
                    @error('max_score') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group">
                    <label>Exam Date <span style="color:red;">*</span></label>
                    <input type="date"
                           name="exam_date"
                           value="{{ old('exam_date', $grade->exam_date?->format('Y-m-d')) }}"
                           required>
                    @error('exam_date') <span class="error">{{ $message }}</span> @enderror
                </div>


                <div class="form-group">
                    <label>Score Percentage</label>
                    <div class="score-preview" id="percentagePreview">
                        0.00%
                    </div>
                </div>


                <div class="form-group full">
                    <label>Remarks</label>
                    <textarea name="remarks"
                              placeholder="Enter additional remarks...">{{ old('remarks', $grade->remarks) }}</textarea>
                    @error('remarks') <span class="error">{{ $message }}</span> @enderror
                </div>

            </div>


            <div class="form-actions">

                <a href="{{ route('grades.index') }}" class="btn cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="btn save-btn">
                    <i class="fas fa-save"></i>
                    Update Grade
                </button>

            </div>

        </form>

    </div>

</main>


<script>
    const scoreInput = document.getElementById('score');
    const maxInput = document.getElementById('max_score');
    const preview = document.getElementById('percentagePreview');

    function updatePercentage() {
        const score = parseFloat(scoreInput.value) || 0;
        const max = parseFloat(maxInput.value) || 0;

        const percentage = max > 0 ? (score / max) * 100 : 0;

        preview.textContent = percentage.toFixed(2) + '%';
    }

    scoreInput.addEventListener('input', updatePercentage);
    maxInput.addEventListener('input', updatePercentage);

    updatePercentage();
</script>

@include('partials.user-badge')
</body>
</html>
