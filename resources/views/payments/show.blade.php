<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details | StudentHub</title>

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
            position: fixed;
            left: 0;
            top: 0;
            background: #111c36;
            color: white;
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
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8490a0;
            margin-top: 7px;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 13px;
            padding: 28px;
            max-width: 950px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding-bottom: 23px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .invoice-header h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .invoice-header p {
            color: #8490a0;
            font-size: 13px;
        }

        .status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #263247;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 28px;
        }

        .info-item label {
            display: block;
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .info-item p {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .amount-box {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .amount-box label {
            color: #64748b;
            font-size: 13px;
        }

        .amount-box h2 {
            color: #1d4ed8;
            font-size: 30px;
            margin-top: 9px;
        }

        .notes-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 17px;
            margin-bottom: 25px;
        }

        .notes-box p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid #edf0f5;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 12px 19px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #315bea;
            color: white;
        }

        .btn-secondary {
            background: #eef1f6;
            color: #475569;
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 18px;
            }

            .info-grid {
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

    <a href="{{ route('grades.index') }}">
        <i class="fas fa-award"></i> Grades
    </a>

    <a href="{{ route('payments.index') }}" class="active">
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
            <h1><i class="fas fa-file-invoice-dollar"></i> Payment Details</h1>
            <p>View complete payment information</p>
        </div>

        <a href="{{ route('payments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Payments
        </a>
    </div>

    <div class="card">

        <div class="invoice-header">
            <div>
                <h2>Invoice #{{ $payment->invoice_number }}</h2>
                <p>
                    Created:
                    {{ $payment->created_at?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

            <span class="status status-{{ strtolower($payment->status) }}">
                {{ $payment->status }}
            </span>
        </div>

        <div class="amount-box">
            <label>Payment Amount</label>
            <h2>
                ${{ number_format((float) $payment->amount, 2) }}
            </h2>
        </div>

        <h3 class="section-title">
            <i class="fas fa-user-graduate"></i>
            Student Information
        </h3>

        <div class="info-grid">

            <div class="info-item">
                <label>Student ID</label>
                <p>{{ $payment->student->student_id ?? 'N/A' }}</p>
            </div>

            <div class="info-item">
                <label>Student Name</label>
                <p>
                    {{ $payment->student
                        ? $payment->student->first_name . ' ' . $payment->student->last_name
                        : 'N/A' }}
                </p>
            </div>

            <div class="info-item">
                <label>Student Email</label>
                <p>{{ $payment->student->email ?? 'N/A' }}</p>
            </div>

            <div class="info-item">
                <label>Student Phone</label>
                <p>{{ $payment->student->phone ?? 'N/A' }}</p>
            </div>

        </div>

        <h3 class="section-title">
            <i class="fas fa-money-check-alt"></i>
            Payment Information
        </h3>

        <div class="info-grid">

            <div class="info-item">
                <label>Invoice Number</label>
                <p>{{ $payment->invoice_number }}</p>
            </div>

            <div class="info-item">
                <label>Payment Type</label>
                <p>{{ $payment->payment_type }}</p>
            </div>

            <div class="info-item">
                <label>Payment Date</label>
                <p>
                    {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

            <div class="info-item">
                <label>Payment Method</label>
                <p>{{ $payment->payment_method }}</p>
            </div>

            <div class="info-item">
                <label>Payment Status</label>
                <p>{{ $payment->status }}</p>
            </div>

        </div>

        <h3 class="section-title">
            <i class="fas fa-sticky-note"></i>
            Additional Notes
        </h3>

        <div class="notes-box">
            <p>{{ $payment->notes ?: 'No additional notes.' }}</p>
        </div>

        <div class="buttons">

            <a href="{{ route('payments.edit', $payment) }}"
               class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Payment
            </a>

            <a href="{{ route('payments.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-list"></i> Payment List
            </a>

            <form action="{{ route('payments.destroy', $payment) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this payment?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Payment
                </button>

            </form>

        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
