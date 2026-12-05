@extends('layouts.app')

@section('title', 'My Invoices')
@section('page-heading', 'My Invoices')

@section('content')

<div class="mb-4">
    <h4>My Invoices</h4>
    <p class="text-muted">View your invoices and outstanding balances.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Total</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->issue_date?->format('d M Y') }}</td>
                            <td>{{ $invoice->due_date?->format('d M Y') ?? 'Not set' }}</td>
                            <td>{{ number_format($invoice->total_amount, 2) }}</td>
                            <td>{{ number_format($invoice->balance, 2) }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('client.invoices.show', $invoice->id) }}"
                                   class="btn btn-sm btn-outline-success">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                You have no invoices yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $invoices->links() }}

    </div>
</div>

@endsection