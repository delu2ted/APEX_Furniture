@extends('layouts.app')

@section('title', 'Invoice Details')
@section('page-heading', 'Invoice Details')

@section('content')

<div class="mb-3">
    <a href="{{ route('client.invoices') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Invoices
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between">
            <div>
                <h4>APEX FURNITURE</h4>
                <p class="text-muted">Custom Furniture & Commercial Interiors</p>
            </div>

            <div class="text-end">
                <h4>INVOICE</h4>
                <strong>{{ $invoice->invoice_number }}</strong>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Invoice Date</strong>
                <p>{{ $invoice->issue_date?->format('d M Y') }}</p>
            </div>

            <div class="col-md-6">
                <strong>Due Date</strong>
                <p>{{ $invoice->due_date?->format('d M Y') ?? 'Not specified' }}</p>
            </div>
        </div>

        <h5>Order Information</h5>
        <p>
            Order Number:
            {{ $invoice->order?->order_number ?? 'N/A' }}
        </p>

        <hr>

        <div class="row mb-3">
            <div class="col-md-6">Subtotal</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->subtotal, 2) }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">Tax</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->tax_amount, 2) }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">Discount</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->discount_amount, 2) }}
            </div>
        </div>

        <div class="row mb-3 fw-bold fs-5">
            <div class="col-md-6">Total Amount</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->total_amount, 2) }}
            </div>
        </div>

        <div class="row mb-3 text-success fw-bold">
            <div class="col-md-6">Amount Paid</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->amount_paid, 2) }}
            </div>
        </div>

        <div class="row mb-3 text-danger fw-bold">
            <div class="col-md-6">Outstanding Balance</div>
            <div class="col-md-6 text-end">
                {{ number_format($invoice->balance, 2) }}
            </div>
        </div>

        <hr>

        <h5>Payment History</h5>

        <div class="table-responsive">
            <table class="table">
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
                            <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No payments recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoice->notes)
            <hr>
            <strong>Notes</strong>
            <p>{{ $invoice->notes }}</p>
        @endif

    </div>
</div>

@endsection