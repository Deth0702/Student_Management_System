<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->input('from');
        $to = $request->input('to');

        $query = Payment::query();

        // YEAR()/MONTH() only exist in MySQL; pick an expression per driver.
        $driver = DB::connection()->getDriverName();

        $yearExpr = match ($driver) {
            'sqlite' => "CAST(strftime('%Y', payment_date) AS INTEGER)",
            'pgsql' => 'EXTRACT(YEAR FROM payment_date)',
            default => 'YEAR(payment_date)',
        };

        $monthExpr = match ($driver) {
            'sqlite' => "CAST(strftime('%m', payment_date) AS INTEGER)",
            'pgsql' => 'EXTRACT(MONTH FROM payment_date)',
            default => 'MONTH(payment_date)',
        };

        if ($from) {
            $query->whereDate('payment_date', '>=', $from);
        }

        if ($to) {
            $query->whereDate('payment_date', '<=', $to);
        }

        // Payment Statistics
        $totalPayments = (clone $query)->count();

        $totalRevenue = (clone $query)
            ->where('status', 'Paid')
            ->sum('amount');

        $pendingAmount = (clone $query)
            ->where('status', 'Pending')
            ->sum('amount');

        $cancelledPayments = (clone $query)
            ->where('status', 'Cancelled')
            ->count();

        $paidPayments = (clone $query)
            ->where('status', 'Paid')
            ->count();

        // Daily Revenue
        $dailyRevenue = (clone $query)
            ->selectRaw('DATE(payment_date) as report_date')
            ->selectRaw('SUM(amount) as total')
            ->where('status', 'Paid')
            ->groupBy(DB::raw('DATE(payment_date)'))
            ->orderBy('report_date', 'desc')
            ->limit(7)
            ->get()
            ->reverse()
            ->values();

        // Monthly Revenue
        $monthlyRevenue = (clone $query)
            ->selectRaw("{$yearExpr} as report_year")
            ->selectRaw("{$monthExpr} as report_month")
            ->selectRaw('SUM(amount) as total')
            ->where('status', 'Paid')
            ->groupBy(
                DB::raw($yearExpr),
                DB::raw($monthExpr)
            )
            ->orderBy('report_year', 'desc')
            ->orderBy('report_month', 'desc')
            ->limit(12)
            ->get()
            ->reverse()
            ->values();

        // Yearly Revenue
        $yearlyRevenue = (clone $query)
            ->selectRaw("{$yearExpr} as report_year")
            ->selectRaw('SUM(amount) as total')
            ->where('status', 'Paid')
            ->groupBy(DB::raw($yearExpr))
            ->orderBy('report_year', 'desc')
            ->get();

        // Recent Payments
        $payments = (clone $query)
            ->with('student')
            ->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('reports.payments', compact(
            'from',
            'to',
            'totalPayments',
            'totalRevenue',
            'pendingAmount',
            'cancelledPayments',
            'paidPayments',
            'dailyRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'payments'
        ));
    }
}
