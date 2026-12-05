@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Invoice Details</h2>
        <button onclick="window.print()" class="btn btn-outline-success">Print</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Apex Custom Furniture & Commercial Interiors Ltd</h4>
            <strong>Invoice: {{ $invoice->invoice_number }}</strong>
        </div>

        <div class="card-body">

            <h5>Client Information</h5>
            <p>{{ $invoice->client->contact_person }}</p>
            <p>{{ $invoice->client->company_name }}</p>
            <p>{{ $invoice->client->email }}</p>

            <hr>

            <p><strong>Order:</strong> {{ $invoice->order->order_number }}</p>
            <p><strong>Issue Date:</strong> {{ $invoice->issue_date }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date ?? '—' }}</p>

            <hr>

            <table class="table">
                <tr>
                    <th>Subtotal</th>
                    <td>{{ number_format($invoice->subtotal,2) }}</td>
                </tr>
                <tr>
                    <th>Tax</th>
                    <td>{{ number_format($invoice->tax_amount,2) }}</td>
                </tr>
                <tr>
                    <th>Discount</th>
                    <td>{{ number_format($invoice->discount_amount,2) }}</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td>{{ number_format($invoice->total_amount,2) }}</td>
                </tr>
                <tr>
                    <th>Amount Paid</th>
                    <td class="text-success">{{ number_format($amountPaid,2) }}</td>
                </tr>
                <tr>
                    <th>Outstanding Balance</th>
                    <td class="text-danger">{{ number_format($balance,2) }}</td>
                </tr>
            </table>

            <p><strong>Status:</strong> {{ ucfirst(str_replace('_',' ',$invoice->status)) }}</p>

            <h5 class="mt-4">Payment History</h5>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_reference }}</td>
                        <td>{{ $payment->payment_date }}</td>
                        <td>{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}</td>
                        <td>{{ number_format($payment->amount,2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Back</a>

        </div>
    </div>
</div>
@endsection