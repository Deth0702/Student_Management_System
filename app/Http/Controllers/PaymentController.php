<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    /**
     * Display all payments.
     */
    public function index(Request $request)
    {
        $query = Payment::with('student');

        // Search by invoice number or student information
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('student_id', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment type
        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Get payments
        $payments = $query->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        // Get students for the view
        $students = $this->studentOptions();

        // Payment statistics
        $totalPayments = Payment::count();

        $totalPaid = Payment::where('status', 'Paid')
            ->sum('amount');

        $totalPending = Payment::where('status', 'Pending')
            ->sum('amount');

        $totalCancelled = Payment::where('status', 'Cancelled')
            ->count();

        return view('payments.index', compact(
            'payments',
            'students',
            'totalPayments',
            'totalPaid',
            'totalPending',
            'totalCancelled'
        ));
    }

    /**
     * Show create payment form.
     */
    public function create()
    {
        $students = $this->studentOptions();

        return view('payments.create', compact('students'));
    }

    /**
     * Store a new payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => [
                'nullable',
                'string',
                'max:255',
                'unique:payments,invoice_number',
            ],

            'student_id' => [
                'required',
                'exists:students,id',
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'payment_type' => [
                'required',
                'string',
                'max:255',
            ],

            'payment_date' => [
                'required',
                'date',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'Cash',
                    'Bank Transfer',
                    'Card',
                    'Other',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'Paid',
                    'Pending',
                    'Cancelled',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        if (empty($validated['invoice_number'])) {
            $validated['invoice_number'] = $this->generateInvoiceNumber();
        }

        Payment::create($validated);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment created successfully.');
    }

    /**
     * Display payment details.
     */
    public function show(Payment $payment)
    {
        $payment->load('student');

        return view('payments.show', compact('payment'));
    }

    /**
     * Show edit payment form.
     */
    public function edit(Payment $payment)
    {
        $students = $this->studentOptions();

        return view('payments.edit', compact(
            'payment',
            'students'
        ));
    }

    /**
     * Update payment information.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'invoice_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payments', 'invoice_number')
                    ->ignore($payment->id),
            ],

            'student_id' => [
                'required',
                'exists:students,id',
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'payment_type' => [
                'required',
                'string',
                'max:255',
            ],

            'payment_date' => [
                'required',
                'date',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'Cash',
                    'Bank Transfer',
                    'Card',
                    'Other',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'Paid',
                    'Pending',
                    'Cancelled',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $payment->update($validated);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    /**
     * Delete payment.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
        /**
     * Display payment receipt.
     */
    public function receipt(Payment $payment)
    {
        $payment->load('student');

        return view('payments.receipt', compact('payment'));
    }

    /**
     * Students that can be selected in the payment form.
     * (Edit form keeps its current student even if no longer active.)
     */
    private function studentOptions()
    {
        return Student::orderBy('first_name')
            ->get(['id', 'student_id', 'first_name', 'last_name']);
    }

    /**
     * INV-YYYYMMDD-0001 style invoice number.
     * Soft-deleted payments are counted so numbers are never reused.
     */
    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        $next = Payment::withTrashed()
            ->where('invoice_number', 'like', $prefix.'%')
            ->count() + 1;

        do {
            $number = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Payment::withTrashed()->where('invoice_number', $number)->exists());

        return $number;
    }
}
