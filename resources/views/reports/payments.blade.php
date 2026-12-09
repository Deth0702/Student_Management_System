<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Reports | StudentHub</title>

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

        h1 {
            font-size: 26px;
            margin: 0 0 7px;
        }

        .subtitle {
            color: #8490a5;
            font-size: 13px;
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

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .purple { background: #ede9fe; color: #6d28d9; }
        .green { background: #dcfce7; color: #15803d; }
        .yellow { background: #fef3c7; color: #b45309; }
        .red { background: #fee2e2; color: #b91c1c; }

        .filter-panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(20,35,70,.04);
        }

        .filters {
            display: flex;
            align-items: end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        input {
            padding: 11px 13px;
            border: 1px solid #e1e6ef;
            border-radius: 8px;
            outline: none;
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

        .btn-secondary {
            background: #64748b;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 18px;
        }

        .report-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .report-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .report-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
            gap: 15px;
        }

        .report-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .report-label {
            color: #64748b;
            font-size: 13px;
        }

        .report-amount {
            font-weight: 700;
            font-size: 14px;
        }

        .table-panel {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(20,35,70,.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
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

        .pagination {
            padding: 18px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            .sidebar { width: 210px; }

            .main {
                margin-left: 210px;
                padding: 20px;
            }

            .report-grid {
                grid-template-columns: 1fr;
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
                flex-wrap: wrap;
                gap: 12px;
            }
        }

        @media print {
            .sidebar,
            .filter-panel,
            .no-print {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 10px;
            }

            body {
                background: white;
            }

            .stat, .panel, .table-panel {
                box-shadow: none;
                border: 1px solid #ddd;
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

    <a href="{{ route('payments.index') }}" class="nav-link">
        <i class="fas fa-credit-card"></i><span>Payments</span>
    </a>

    <div class="menu-title">Reports</div>

    <a href="{{ route('reports.payments') }}" class="nav-link active">
        <i class="fas fa-chart-line"></i><span>Payment Reports</span>
    </a>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Payment Reports</h1>
            <div class="subtitle">
                Financial overview and student payment analytics
            </div>
        </div>

        <button onclick="window.print()" class="btn no-print">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>

    <!-- Date Filter -->
    <div class="filter-panel no-print">

        <form action="{{ route('reports.payments') }}"
              method="GET"
              class="filters">

            <div class="field">
                <label>From Date</label>
                <input type="date" name="from" value="{{ $from }}">
            </div>

            <div class="field">
                <label>To Date</label>
                <input type="date" name="to" value="{{ $to }}">
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-filter"></i> Apply Filter
            </button>

            <a href="{{ route('reports.payments') }}"
               class="btn btn-secondary">
                Reset
            </a>

        </form>

        @error('to')
            <div style="color:#dc2626;margin-top:10px;font-size:13px;">
                {{ $message }}
            </div>
        @enderror

        @error('from')
            <div style="color:#dc2626;margin-top:10px;font-size:13px;">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Statistics -->
    <div class="stats">

        <div class="stat">
            <div class="stat-icon purple">
                <i class="fas fa-receipt"></i>
            </div>

            <div class="stat-label">Total Payments</div>

            <div class="stat-value">
                {{ number_format($totalPayments) }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon green">
                <i class="fas fa-dollar-sign"></i>
            </div>

            <div class="stat-label">Total Revenue</div>

            <div class="stat-value" style="color:#15803d;">
                ${{ number_format($totalRevenue, 2) }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon yellow">
                <i class="fas fa-clock"></i>
            </div>

            <div class="stat-label">Pending Amount</div>

            <div class="stat-value" style="color:#b45309;">
                ${{ number_format($pendingAmount, 2) }}
            </div>
        </div>

        <div class="stat">
            <div class="stat-icon red">
                <i class="fas fa-ban"></i>
            </div>

            <div class="stat-label">Cancelled Payments</div>

            <div class="stat-value" style="color:#b91c1c;">
                {{ number_format($cancelledPayments) }}
            </div>
        </div>

    </div>

    <!-- Revenue Reports -->
    <div class="report-grid">

        <div class="stat">

            <h3 class="section-title">
                <i class="fas fa-calendar-day" style="color:#4f46e5;"></i>
                Daily Revenue
            </h3>

            <div class="report-list">

                @forelse($dailyRevenue as $item)

                    <div class="report-row">

                        <span class="report-label">
                            {{ \Carbon\Carbon::parse($item->report_date)->format('d M Y') }}
                        </span>

                        <span class="report-amount" style="color:#15803d;">
                            ${{ number_format($item->total, 2) }}
                        </span>

                    </div>

                @empty

                    <div class="empty">No daily revenue data found.</div>

                @endforelse

            </div>

        </div>

        <div class="stat">

            <h3 class="section-title">
                <i class="fas fa-calendar-alt" style="color:#4f46e5;"></i>
                Monthly Revenue
            </h3>

            <div class="report-list">

                @forelse($monthlyRevenue as $item)

                    <div class="report-row">

                        <span class="report-label">
                            {{ \Carbon\Carbon::create(
                                $item->report_year,
                                $item->report_month,
                                1
                            )->format('F Y') }}
                        </span>

                        <span class="report-amount" style="color:#15803d;">
                            ${{ number_format($item->total, 2) }}
                        </span>

                    </div>

                @empty

                    <div class="empty">No monthly revenue data found.</div>

                @endforelse

            </div>

        </div>

    </div>

    <!-- Yearly Revenue -->
    <div class="stat" style="margin-bottom:25px;">

        <h3 class="section-title">
            <i class="fas fa-chart-line" style="color:#4f46e5;"></i>
            Yearly Revenue
        </h3>

        <div class="report-list">

            @forelse($yearlyRevenue as $item)

                <div class="report-row">

                    <span class="report-label">
                        {{ $item->report_year }}
                    </span>

                    <span class="report-amount" style="color:#15803d;">
                        ${{ number_format($item->total, 2) }}
                    </span>

                </div>

            @empty

                <div class="empty">No yearly revenue data found.</div>

            @endforelse

        </div>

    </div>

    <!-- Payment Statistics -->
    <div class="stat" style="margin-bottom:25px;">

        <h3 class="section-title">
            <i class="fas fa-chart-pie" style="color:#4f46e5;"></i>
            Payment Statistics
        </h3>

        <div class="report-grid" style="margin-bottom:0;">

            <div class="report-row">
                <span class="report-label">Paid Payments</span>
                <strong style="color:#15803d;">
                    {{ number_format($paidPayments) }}
                </strong>
            </div>

            <div class="report-row">
                <span class="report-label">Cancelled Payments</span>
                <strong style="color:#b91c1c;">
                    {{ number_format($cancelledPayments) }}
                </strong>
            </div>

        </div>

    </div>

    <!-- Recent Payment Transactions -->
    <h3 class="section-title">
        Recent Payment Transactions
    </h3>

    <div class="table-panel">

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

                        <td>{{ $payment->payment_type }}</td>

                        <td>
                            <strong>
                                ${{ number_format($payment->amount, 2) }}
                            </strong>
                        </td>

                        <td>
                            {{ $payment->payment_date?->format('d M Y') }}
                        </td>

                        <td>{{ $payment->payment_method }}</td>

                        <td>
                            <span class="status {{ strtolower($payment->status) }}">
                                {{ $payment->status }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            No payment transactions found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="pagination no-print">
            {{ $payments->links() }}
        </div>

    </div>

</main>

@include('partials.user-badge')
</body>
</html>
