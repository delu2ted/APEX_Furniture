<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Display all payment records.
     */
    public function index(Request $request)
    {
        $query = Payment::with([
            'invoice.client',
            'recorder',
        ]);

        // Search payments by reference, transaction reference or invoice number.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhere('transaction_reference', 'like', "%{$search}%")
                    ->orWhereHas('invoice', function ($invoiceQuery) use ($search) {
                        $invoiceQuery->where(
                            'invoice_number',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter by payment method.
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query
            ->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    /**
     * Display the form for recording a payment.
     */
    public function create()
    {
        $invoices = Invoice::with('client')
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->latest()
            ->get()
            ->filter(function ($invoice) {
                $amountPaid = (float) $invoice->payments()->sum('amount');

                return (float) $invoice->total_amount > $amountPaid;
            });

        return view('payments.create', compact('invoices'));
    }

    /**
     * Store a new payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|gt:0|decimal:0,2',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque,other',
            'transaction_reference' => 'nullable|string|max:255',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $payment = DB::transaction(function () use ($validated) {

            // Lock the invoice to prevent simultaneous overpayments.
            $invoice = Invoice::whereKey($validated['invoice_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Calculate the existing payments for the invoice.
            $amountPaid = (float) $invoice->payments()->sum('amount');
        
});
    }
}