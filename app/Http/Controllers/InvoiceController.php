<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    /**
     * Display all invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'order'])
            ->withSum('payments', 'amount');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function ($clientQuery) use ($search) {
                        $clientQuery->where('contact_person', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(10)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Display invoice creation form.
     */
    public function create()
    {
        $orders = Order::with('client')
            ->whereNotIn('status', ['cancelled'])
            ->whereDoesntHave('invoices')
            ->latest()
            ->get();

        return view('invoices.create', compact('orders'));
    }

    /**
     * Generate an invoice from an existing order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',

            'issue_date' => 'required|date',

            'due_date' => 'nullable|date|after_or_equal:issue_date',

            'tax_amount' => 'required|numeric|min:0',

            'discount_amount' => 'required|numeric|min:0',

            'notes' => 'nullable|string',
        ]);

        $invoice = DB::transaction(function () use ($validated) {

            // Lock the order while generating its invoice.
            $order = Order::with('client')
                ->whereKey($validated['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate invoices for the same order.
            if ($order->invoices()->exists()) {
                throw ValidationException::withMessages([
                    'order_id' => 'An invoice already exists for this order.',
                ]);
            }

            $subtotal = round((float) $order->total_amount, 2);

            $taxAmount = round((float) $validated['tax_amount'], 2);

            $discountAmount = round((float) $validated['discount_amount'], 2);

            if ($discountAmount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'The discount cannot exceed the order subtotal.',
                ]);
            }

            $totalAmount = round(
                $subtotal + $taxAmount - $discountAmount,
                2
            );

            if ($totalAmount <= 0) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'The invoice total must be greater than zero.',
                ]);
            }

            do {
                $invoiceNumber = 'INV-' . now()->format('Y') . '-' .
                    strtoupper(Str::random(6));
            } while (
                Invoice::where('invoice_number', $invoiceNumber)->exists()
            );

            return Invoice::create([
                'invoice_number' => $invoiceNumber,
                'order_id' => $order->id,
                'client_id' => $order->client_id,
                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }

    /**
     * Display invoice details.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load([
            'client',
            'order',
            'payments.recorder'
        ]);

        $amountPaid = (float) $invoice->payments()->sum('amount');

        $balance = round(
            (float) $invoice->total_amount - $amountPaid,
            2
        );

        return view('invoices.show', compact(
            'invoice',
            'amountPaid',
            'balance'
        ));
    }

    /**
     * Display invoice editing form.
     */
    public function edit(Invoice $invoice)
    {
        if ($invoice->payments()->exists()) {
            return redirect()
                ->route('invoices.show', $invoice)
                ->with('error', 'An invoice with recorded payments cannot be edited.');
        }

        return view('invoices.edit', compact('invoice'));
    }

    /**
     * Update invoice information.
     */
    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->payments()->exists()) {
            return back()->with(
                'error',
                'An invoice with recorded payments cannot be modified.'
            );
        }

        $validated = $request->validate([
            'issue_date' => 'required|date',

            'due_date' => 'nullable|date|after_or_equal:issue_date',

            'tax_amount' => 'required|numeric|min:0',

            'discount_amount' => 'required|numeric|min:0',

            'notes' => 'nullable|string',
        ]);

        $subtotal = (float) $invoice->subtotal;

        $taxAmount = round((float) $validated['tax_amount'], 2);

        $discountAmount = round((float) $validated['discount_amount'], 2);

        if ($discountAmount > $subtotal) {
            throw ValidationException::withMessages([
                'discount_amount' => 'The discount cannot exceed the invoice subtotal.',
            ]);
        }

        $totalAmount = round(
            $subtotal + $taxAmount - $discountAmount,
            2
        );

        if ($totalAmount <= 0) {
            throw ValidationException::withMessages([
                'discount_amount' => 'The invoice total must be greater than zero.',
            ]);
        }

        $invoice->update([
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'] ?? null,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    /**
     * Delete an invoice without payment records.
     */
    public function destroy(Invoice $invoice)
    {
        if ($invoice->payments()->exists()) {
            return redirect()
                ->route('invoices.index')
                ->with('error', 'An invoice with payment records cannot be deleted.');
        }

        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}