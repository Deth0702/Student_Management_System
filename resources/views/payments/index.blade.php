<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment List | StudentHub</title>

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
            top: 0;
            left: 0;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 35px 10px;
        }

        .menu-title {
            color: #8995ad;
            font-size: 11px;
            margin: 25px 10px 10px;
            text-transform: uppercase;
        }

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

        .nav-link:hover,
        .nav-link.active {
            background: #263958;
            color: white;
        }

        .nav-link i { width: 18px; }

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

        h1 { font-size: 26px; margin: 0 0 7px; }

        .subtitle {
            color: #8490a5;
            font-size: 13px;
        }

        .btn {
            background: #4f46e5;
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat, .panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(20,35,70,.04);
        }

        .stat-label {
            color: #8994a8;
            font-size: 13px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 12px;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select {
            padding: 11px 13px;
            border: 1px solid #e1e6ef;
            border-radius: 8px;
            background: white;
            outline: none;
        }

        input { min-width: 230px; }

        .panel {
            padding: 0;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #8792a6;
            background: #fafbfe;
            font-size: 11px;
            text-transform: uppercase;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 7px 9px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .view {
            background: #e0e7ff;
            color: #4338ca;
        }

        .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .receipt {
            background: #dcfce7;
            color: #15803d;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .action:hover {
            opacity: .8;
        }

        .pagination {
            padding: 18px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 210px; }
            .main {
                margin-left: 210px;
                padding: 20px;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand { font-size: 0; }

            .brand:first-letter { font-size: 20px; }

            .nav-link { justify-content: center; }

            .nav-link span,
            .menu-title { display: none; }

            .main {
                margin-left: 65px;
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
                flex-wrap: wrap;
            }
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

    <a href="{{ route('classrooms.index') }}" class="nav-link">
        <i class="fas fa-door-open"></i>
        <span>Classrooms</span>
    </a>

    <a href="{{ route('classes.index') }}" class="nav-link">
        <i class="fas fa-school"></i>
        <span>Classes</span>
    </a>

    <a href="{{ route('subjects.index') }}" class="nav-link">
        <i class="fas fa-book"></i>
        <span>Subjects</span>
    </a>

    <div class="menu-title">Academic</div>

    <a href="{{ route('attendances.index') }}" class="nav-link">
        <i class="fas fa-calendar-check"></i>
        <span>Attendance</span>
    </a>

    <a href="{{ route('grades.index') }}" class="nav-link">
        <i class="fas fa-award"></i>
        <span>Grades</span>
    </a>

    <a href="{{ route('payments.index') }}" class="nav-link active">
        <i class="fas fa-credit-card"></i>
        <span>Payments</span>
    </a>

</aside>

<main class="main">

    <!-- Header -->
    <div class="topbar">
        <div>
            <h1>Payment List</h1>
            <div class="subtitle">
                Manage and track all student payments
            </div>
        </div>

        <a href="{{ route('payments.create') }}" class="btn">
            <i class="fas fa-plus"></i> Add Payment
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div style="background:#dcfce7;color:#15803d;padding:13px;border-radius:8px;margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div style="background:#fee2e2;color:#b91c1c;padding:13px;border-radius:8px;margin-bottom:18px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="stats">

        <div class="stat">
            <div class="stat-label">Total Payments</div>
            <div class="stat-value">
                {{ $totalPayments }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Total Paid</div>
            <div class="stat-value">
                ${{ number_format($totalPaid, 2) }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Pending Amount</div>
            <div class="stat-value">
                ${{ number_format($totalPending, 2) }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Cancelled</div>
            <div class="stat-value">
                {{ $totalCancelled }}
            </div>
        </div>

    </div>

    <!-- Search and Filters -->
    <form action="{{ route('payments.index') }}"
          method="GET"
          class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search invoice or student..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Status</option>

            <option value="Paid" @selected(request('status') == 'Paid')>
                Paid
            </option>

            <option value="Pending" @selected(request('status') == 'Pending')>
                Pending
            </option>

            <option value="Cancelled" @selected(request('status') == 'Cancelled')>
                Cancelled
            </option>
        </select>

        <select name="payment_method">
            <option value="">All Methods</option>

            @foreach(['Cash', 'Bank Transfer', 'Card', 'Other'] as $method)
                <option value="{{ $method }}"
                    @selected(request('payment_method') == $method)>
                    {{ $method }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('payments.index') }}"
           class="btn"
           style="background:#64748b;">
            Reset
        </a>

    </form>

    <!-- Payment Table -->
    <div class="panel">

        <table>
            <thead>
                <tr>
                    <th>Invoice Number</th>
                    <th>Student</th>
                    <th>Payment Type</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>
                            <strong>{{ $payment->invoice_number }}</strong>
                        </td>

                        <td>
                            {{ $payment->student?->first_name }}
                            {{ $payment->student?->last_name }}
                        </td>

                        <td>
                            {{ $payment->payment_type }}
                        </td>

                        <td>
                            <strong>
                                ${{ number_format($payment->amount, 2) }}
                            </strong>
                        </td>

                        <td>
                            {{ $payment->payment_date?->format('d M Y') }}
                        </td>

                        <td>
                            {{ $payment->payment_method }}
                        </td>

                        <td>
                            <span class="status {{ strtolower($payment->status) }}">
                                {{ $payment->status }}
                            </span>
                        </td>

                        <td>

                            <div class="actions">

                                <!-- View -->
                                <a href="{{ route('payments.show', $payment) }}"
                                   class="action view"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Print Receipt -->
                                <a href="{{ route('payments.receipt', $payment) }}"
                                   class="action receipt"
                                   title="Print Receipt">
                                    <i class="fas fa-print"></i>
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('payments.edit', $payment) }}"
                                   class="action edit"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('payments.destroy', $payment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this payment?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action delete"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            style="text-align:center;padding:40px;color:#8994a8;">

                            <i class="fas fa-receipt"
                               style="font-size:30px;display:block;margin-bottom:12px;"></i>

                            No payments found. Click Add Payment to create your first payment.

                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            {{ $payments->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
