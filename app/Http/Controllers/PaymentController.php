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
     * Display all recorded payments.
     */
    public function index(Request $request)
    {
        $query = Payment::with([
            'invoice.client',
            'recorder'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhere('transaction_reference', 'like', "%{$search}%")
                    ->orWhereHas('invoice', function ($invoiceQuery) use ($search) {
                        $invoiceQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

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
     * Show the payment recording form.
     */
    public function create()
    {
        $invoices = Invoice::with([
            'client',
            'payments'
        ])
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->latest()
            ->get()
            ->filter(function ($invoice) {
                return $invoice->balance > 0;
            });

        return view('payments.create', compact('invoices'));
    }

    /**
     * Record a new payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',

            'amount' => 'required|numeric|gt:0',

            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque,other',

            'transaction_reference' => 'nullable|string|max:255',

            'payment_date' => 'required|date',

            'notes' => 'nullable|string',
        ]);

        $payment = DB::transaction(function () use ($validated) {

            $invoice = Invoice::whereKey($validated['invoice_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $amountPaid = (float) $invoice->payments()->sum('amount');

            $balance = round(
                (float) $invoice->total_amount - $amountPaid,
                2
            );

            $paymentAmount = round((float) $validated['amount'], 2);

            if ($balance <= 0) {
                throw ValidationException::withMessages([
                    'invoice_id' => 'This invoice has already been fully paid.',
                ]);
            }

            if ($paymentAmount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment cannot exceed the outstanding invoice balance.',
                ]);
            }

            $recordedBy = auth()->id() ?? User::query()->value('id');

            if (!$recordedBy) {
                throw ValidationException::withMessages([
                    'invoice_id' => 'A system user must exist before payments can be recorded.',
                ]);
            }

            do {
                $paymentReference = 'PAY-' .
                    now()->format('Y') . '-' .
                    strtoupper(Str::random(6));

            } while (
                Payment::where('payment_reference', $paymentReference)->exists()
            );

            $payment = Payment::create([
                'payment_reference' => $paymentReference,
                'invoice_id' => $invoice->id,
                'recorded_by' => $recordedBy,
                'amount' => $paymentAmount,
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Recalculate the invoice balance.
            $newAmountPaid = $amountPaid + $paymentAmount;

            if ($newAmountPaid >= (float) $invoice->total_amount) {
                $invoice->update([
                    'status' => 'paid',
                ]);
            } else {
                $invoice->update([
                    'status' => 'partially_paid',
                ]);
            }

            return $payment;
        });

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Display payment details.
     */
    public function show(Payment $payment)
    {
        $payment->load([
            'invoice.client',
            'invoice.order',
            'recorder'
        ]);

        return view('payments.show', compact('payment'));
    }

    /**
     * Payment records cannot be edited.
     */
    public function edit(Payment $payment)
    {
        return redirect()
            ->route('payments.show', $payment)
            ->with('error', 'Recorded payments cannot be edited.');
    }

    /**
     * Payment records cannot be modified.
     */
    public function update(Request $request, Payment $payment)
    {
        return redirect()
            ->route('payments.show', $payment)
            ->with('error', 'Recorded payments cannot be modified.');
    }

    /**
     * Payment records cannot be deleted.
     */
    public function destroy(Payment $payment)
    {
        return redirect()
            ->route('payments.show', $payment)
            ->with('error', 'Recorded payments cannot be deleted. Use a reversal process instead.');
    }
}