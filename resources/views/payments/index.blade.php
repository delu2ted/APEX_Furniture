@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Payment Management</h2>
            <p class="text-muted">Track and manage customer payments.</p>
        </div>

        <a href="{{ route('payments.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i> Record Payment
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('payments.index') }}">
                <div class="row g-3">

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search payment or invoice reference..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="payment_method" class="form-select">
                            <option value="">All Payment Methods</option>
                            <option value="cash" @selected(request('payment_method') == 'cash')>Cash</option>
                            <option value="bank_transfer" @selected(request('payment_method') == 'bank_transfer')>Bank Transfer</option>
                            <option value="mobile_money" @selected(request('payment_method') == 'mobile_money')>Mobile Money</option>
                            <option value="cheque" @selected(request('payment_method') == 'cheque')>Cheque</option>
                            <option value="other" @selected(request('payment_method') == 'other')>Other</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-success w-100">
                            Search
                        </button>

                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="card">

        <div class="card-header py-3">
            <h5 class="mb-0">Recorded Payments</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Payment Reference</th>
                            <th>Invoice</th>
                            <th>Client</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Recorded By</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $payment->payment_reference }}
                                </td>

                                <td>
                                    {{ $payment->invoice->invoice_number ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $payment->invoice->client->contact_person ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $payment->payment_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>

                                <td class="fw-semibold text-success">
                                    {{ number_format($payment->amount, 2) }}
                                </td>

                                <td>
                                    {{ $payment->recorder->name ?? 'N/A' }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('payments.show', $payment) }}"
                                        class="btn btn-sm btn-outline-success"
                                    >
                                        View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No payment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $payments->links() }}
            </div>

        </div>
    </div>

</div>

@endsection