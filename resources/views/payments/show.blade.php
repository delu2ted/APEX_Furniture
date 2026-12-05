@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Payment Details</h2>
            <p class="text-muted">View recorded payment information.</p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                Back to Payments
            </a>

            <button onclick="window.print()" class="btn btn-success">
                <i class="bi bi-printer me-2"></i> Print
            </button>

        </div>

    </div>

    <div class="card">

        <div class="card-header py-3">
            <h5 class="mb-0">Payment Receipt</h5>
        </div>

        <div class="card-body p-4">

            <div class="row mb-4">

                <div class="col-md-6">
                    <small class="text-muted">Payment Reference</small>
                    <h5>{{ $payment->payment_reference }}</h5>
                </div>

                <div class="col-md-6 text-md-end">
                    <small class="text-muted">Payment Date</small>
                    <h5>{{ $payment->payment_date->format('d M Y, h:i A') }}</h5>
                </div>

            </div>

            <hr>

            <h5 class="mb-3">Client Information</h5>

            <div class="row mb-4">

                <div class="col-md-6">
                    <small class="text-muted">Client Name</small>
                    <p class="fw-semibold">
                        {{ $payment->invoice->client->contact_person ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Company</small>
                    <p class="fw-semibold">
                        {{ $payment->invoice->client->company_name ?? 'N/A' }}
                    </p>
                </div>

            </div>

            <h5 class="mb-3">Invoice Information</h5>

            <div class="row mb-4">

                <div class="col-md-4">
                    <small class="text-muted">Invoice Number</small>
                    <p class="fw-semibold">
                        {{ $payment->invoice->invoice_number }}
                    </p>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Invoice Total</small>
                    <p class="fw-semibold">
                        {{ number_format($payment->invoice->total_amount, 2) }}
                    </p>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Order Number</small>
                    <p class="fw-semibold">
                        {{ $payment->invoice->order->order_number ?? 'N/A' }}
                    </p>
                </div>

            </div>

            <hr>

            <h5 class="mb-3">Payment Information</h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Payment Method</small>
                    <p class="fw-semibold">
                        {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Transaction Reference</small>
                    <p class="fw-semibold">
                        {{ $payment->transaction_reference ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Recorded By</small>
                    <p class="fw-semibold">
                        {{ $payment->recorder->name ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Amount Received</small>
                    <h3 class="text-success fw-bold">
                        {{ number_format($payment->amount, 2) }}
                    </h3>
                </div>

                <div class="col-md-12">
                    <small class="text-muted">Notes</small>
                    <p>{{ $payment->notes ?? 'No additional notes.' }}</p>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection