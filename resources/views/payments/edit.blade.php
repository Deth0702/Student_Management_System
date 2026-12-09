<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment | StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #26334d;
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

        .brand { font-size: 23px; font-weight: 800; margin: 0 0 35px 10px; }
        .menu-title { color: #8995ad; font-size: 11px; margin: 25px 10px 10px; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            color: #b9c4d9;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .nav-link:hover, .nav-link.active {
            background: #263958;
            color: white;
        }

        .nav-link i { width: 18px; }

        .main { margin-left: 250px; padding: 35px; }
        h1 { margin: 0 0 8px; font-size: 26px; }
        .subtitle { color: #8490a5; font-size: 13px; margin-bottom: 25px; }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            max-width: 950px;
            box-shadow: 0 3px 15px rgba(20,35,70,.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e1e6ef;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #4f46e5;
        }

        textarea { min-height: 100px; resize: vertical; }

        .error { color: #dc2626; font-size: 12px; margin-top: 5px; }

        .buttons { display: flex; gap: 10px; margin-top: 10px; }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-back { background: #64748b; }

        @media(max-width: 750px) {
            .sidebar { width: 65px; padding: 20px 8px; }
            .brand { font-size: 0; }
            .brand:first-letter { font-size: 20px; }
            .nav-link { justify-content: center; }
            .nav-link span, .menu-title { display: none; }
            .main { margin-left: 65px; padding: 18px; }
            .form-grid { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="fas fa-graduation-cap"></i> StudentHub
    </div>

    <div class="menu-title">Main Menu</div>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fas fa-chart-pie"></i><span>Dashboard</span>
    </a>

    <a href="{{ route('students.index') }}" class="nav-link">
        <i class="fas fa-user-graduate"></i><span>Students</span>
    </a>

    <a href="{{ route('teachers.index') }}" class="nav-link">
        <i class="fas fa-chalkboard-teacher"></i><span>Teachers</span>
    </a>

    <a href="{{ route('classrooms.index') }}" class="nav-link">
        <i class="fas fa-door-open"></i><span>Classrooms</span>
    </a>

    <a href="{{ route('classes.index') }}" class="nav-link">
        <i class="fas fa-school"></i><span>Classes</span>
    </a>

    <a href="{{ route('subjects.index') }}" class="nav-link">
        <i class="fas fa-book"></i><span>Subjects</span>
    </a>

    <div class="menu-title">Academic</div>

    <a href="{{ route('attendances.index') }}" class="nav-link">
        <i class="fas fa-calendar-check"></i><span>Attendance</span>
    </a>

    <a href="{{ route('grades.index') }}" class="nav-link">
        <i class="fas fa-award"></i><span>Grades</span>
    </a>

    <a href="{{ route('payments.index') }}" class="nav-link active">
        <i class="fas fa-credit-card"></i><span>Payments</span>
    </a>
</aside>

<main class="main">

    <h1>
        <i class="fas fa-edit" style="color:#4f46e5;"></i>
        Edit Payment
    </h1>

    <div class="subtitle">Update student payment information</div>

    <div class="card">

        @if($errors->any())
            <div style="background:#fee2e2;color:#b91c1c;padding:14px;border-radius:8px;margin-bottom:20px;">
                Please correct the errors below.
            </div>
        @endif

        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="field">
                    <label>Invoice Number *</label>
                    <input type="text"
                           name="invoice_number"
                           value="{{ old('invoice_number', $payment->invoice_number) }}"
                           required>
                    @error('invoice_number')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Select Student *</label>
                    <select name="student_id" required>
                        <option value="">-- Select Student --</option>

                        @foreach($students as $student)
                            <option value="{{ $student->id }}"
                                @selected(old('student_id', $payment->student_id) == $student->id)>
                                {{ $student->student_id }} -
                                {{ $student->first_name }} {{ $student->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Amount *</label>
                    <input type="number"
                           name="amount"
                           step="0.01"
                           min="0.01"
                           value="{{ old('amount', $payment->amount) }}"
                           required>
                    @error('amount')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Payment Type *</label>
                    <select name="payment_type" required>
                        @foreach(['Tuition Fee', 'Registration Fee', 'Exam Fee', 'Other'] as $type)
                            <option value="{{ $type }}"
                                @selected(old('payment_type', $payment->payment_type) == $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_type')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Payment Date *</label>
                    <input type="date"
                           name="payment_date"
                           value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}"
                           required>
                    @error('payment_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Payment Method *</label>
                    <select name="payment_method" required>
                        @foreach(['Cash', 'Bank Transfer', 'Card', 'Other'] as $method)
                            <option value="{{ $method }}"
                                @selected(old('payment_method', $payment->payment_method) == $method)>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_method')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Payment Status *</label>
                    <select name="status" required>
                        @foreach(['Paid', 'Pending', 'Cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected(old('status', $payment->status) == $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Enter additional notes...">{{ old('notes', $payment->notes) }}</textarea>
                    @error('notes')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Update Payment
                </button>

                <a href="{{ route('payments.index') }}" class="btn btn-back">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</main>

@include('partials.user-badge')
</body>
</html>
