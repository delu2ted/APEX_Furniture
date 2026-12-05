@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Invoice Management</h2>
            <p class="text-muted">Manage customer invoices and outstanding balances.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn btn-success">
            Generate Invoice
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-7">
                    <input name="search" class="form-control"
                           placeholder="Search invoice or client..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['unpaid','partially_paid','paid'] as $status)
                            <option value="{{ $status }}" @selected(request('status') == $status)>
                                {{ ucfirst(str_replace('_',' ',$status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Client</th>
                        <th>Issue Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->client->contact_person ?? '—' }}</td>
                        <td>{{ $invoice->issue_date }}</td>
                        <td>{{ number_format($invoice->total_amount,2) }}</td>
                        <td>{{ number_format($invoice->payments_sum_amount ?? 0,2) }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst(str_replace('_',' ',$invoice->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show',$invoice) }}"
                               class="btn btn-sm btn-outline-success">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $invoices->links() }}
        </div>
    </div>

</div>
@endsection