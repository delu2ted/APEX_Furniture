@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Client Details</h2>
            <p class="text-muted">View client information and order history.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                Back
            </a>

            <a href="{{ route('clients.edit', $client) }}" class="btn btn-success">
                <i class="bi bi-pencil me-2"></i> Edit Client
            </a>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card h-100">

                <div class="card-header py-3">
                    <h5 class="mb-0">Client Information</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted">Client Code</small>
                        <h5>{{ $client->client_code }}</h5>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Contact Person</small>
                        <p class="fw-semibold">{{ $client->contact_person }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Company Name</small>
                        <p>{{ $client->company_name ?? 'Not provided' }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Client Type</small>
                        <p>{{ ucfirst($client->client_type) }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <p>{{ $client->email ?? 'Not provided' }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Phone</small>
                        <p>{{ $client->phone }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Address</small>
                        <p>{{ $client->address ?? 'Not provided' }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">City and Country</small>
                        <p>
                            {{ $client->city ?? '' }}
                            {{ $client->country ? ', '.$client->country : '' }}
                        </p>
                    </div>

                    <div>
                        <small class="text-muted">Notes</small>
                        <p>{{ $client->notes ?? 'No additional notes.' }}</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">

                <div class="card-header py-3">
                    <h5 class="mb-0">Client Order History</h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Order Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($client->orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>

                                        <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>

                                        <td>{{ number_format($order->total_amount, 2) }}</td>

                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('orders.show', $order) }}"
                                               class="btn btn-sm btn-outline-success">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            This client has no orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection