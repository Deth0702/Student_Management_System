<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px 15px;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #26334d;
        }

        .receipt {
            max-width: 750px;
            margin: auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e8edf5;
            padding-bottom: 25px;
        }

        .brand {
            color: #4f46e5;
            font-size: 25px;
            font-weight: 800;
        }

        .brand i { margin-right: 8px; }

        .receipt-title {
            text-align: right;
        }

        .receipt-title h1 {
            margin: 0 0 6px;
            font-size: 25px;
        }

        .receipt-title p {
            color: #8994a8;
            margin: 0;
            font-size: 12px;
        }

        .success {
            margin: 25px 0;
            padding: 14px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            margin: 25px 0 15px;
            color: #4f46e5;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-label {
            color: #8994a8;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
        }

        .amount-box {
            background: #f5f6ff;
            border: 1px solid #e0e7ff;
            border-radius: 10px;
            padding: 25px;
            margin-top: 25px;
            text-align: center;
        }

        .amount-box p {
            color: #8994a8;
            font-size: 13px;
            margin: 0 0 10px;
        }

        .amount {
            color: #4f46e5;
            font-size: 32px;
            font-weight: 800;
        }

        .footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px dashed #d9dfeb;
            text-align: center;
            color: #8994a8;
            font-size: 12px;
            line-height: 1.8;
        }

        .actions {
            max-width: 750px;
            margin: 20px auto 0;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-back { background: #64748b; }

        @media(max-width: 550px) {
            .receipt { padding: 22px; }
            .header { gap: 15px; flex-wrap: wrap; }
            .receipt-title { text-align: left; }
            .details { grid-template-columns: 1fr; gap: 15px; }
        }

        @media print {
            body { background: white; padding: 0; }
            .receipt {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
            }
            .actions { display: none; }
            @page { size: A4; margin: 15mm; }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <div class="brand">
            <i class="fas fa-graduation-cap"></i> StudentHub
        </div>

        <div class="receipt-title">
            <h1>PAYMENT RECEIPT</h1>
            <p>Official Payment Record</p>
        </div>
    </div>

    @if($payment->status === 'Paid')
        <div class="success">
            <i class="fas fa-check-circle"></i>
            PAYMENT SUCCESSFUL
        </div>
    @else
        <div style="margin:25px 0;padding:14px;background:#fef3c7;color:#b45309;border-radius:8px;text-align:center;font-weight:700;">
            PAYMENT STATUS: {{ strtoupper($payment->status) }}
        </div>
    @endif

    <div class="section-title">INVOICE INFORMATION</div>

    <div class="details">
        <div>
            <div class="detail-label">Invoice Number</div>
            <div class="detail-value">{{ $payment->invoice_number }}</div>
        </div>

        <div>
            <div class="detail-label">Payment Date</div>
            <div class="detail-value">
                {{ $payment->payment_date?->format('d M Y') }}
            </div>
        </div>

        <div>
            <div class="detail-label">Payment Type</div>
            <div class="detail-value">{{ $payment->payment_type }}</div>
        </div>

        <div>
            <div class="detail-label">Payment Method</div>
            <div class="detail-value">{{ $payment->payment_method }}</div>
        </div>
    </div>

    <div class="section-title">STUDENT INFORMATION</div>

    <div class="details">
        <div>
            <div class="detail-label">Student ID</div>
            <div class="detail-value">
                {{ $payment->student?->student_id ?? 'N/A' }}
            </div>
        </div>

        <div>
            <div class="detail-label">Student Name</div>
            <div class="detail-value">
                {{ $payment->student?->first_name }}
                {{ $payment->student?->last_name }}
            </div>
        </div>

        <div>
            <div class="detail-label">Student Email</div>
            <div class="detail-value">
                {{ $payment->student?->email ?? 'N/A' }}
            </div>
        </div>

        <div>
            <div class="detail-label">Payment Status</div>
            <div class="detail-value">{{ $payment->status }}</div>
        </div>
    </div>

    <div class="amount-box">
        <p>TOTAL PAYMENT AMOUNT</p>
        <div class="amount">
            ${{ number_format((float) $payment->amount, 2) }}
        </div>
    </div>

    @if($payment->notes)
        <div class="section-title">NOTES</div>
        <p>{{ $payment->notes }}</p>
    @endif

    <div class="footer">
        <strong>Thank You!</strong><br>
        This is a computer-generated payment receipt.<br>
        StudentHub - Student Management System
    </div>

</div>

<div class="actions">
    <a href="{{ route('payments.index') }}" class="btn btn-back">
        <i class="fas fa-arrow-left"></i> Back to Payments
    </a>

    <button onclick="window.print()" class="btn">
        <i class="fas fa-print"></i> Print Receipt
    </button>
</div>

@include('partials.user-badge')
</body>
</html>
