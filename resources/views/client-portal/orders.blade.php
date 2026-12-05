@extends('layouts.app')

@section('title', 'My Orders')
@section('page-heading', 'My Orders')

@section('content')

<div class="mb-4">
    <h4>My Furniture Orders</h4>
    <p class="text-muted">Track your furniture orders and delivery progress.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Order Date</th>
                        <th>Delivery Date</th>
                        <th>Status</th>
                        <th>Total Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->order_date?->format('d M Y') }}</td>
                            <td>{{ $order->required_delivery_date?->format('d M Y') ?? 'Not set' }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td>{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('client.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-success">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                You have no orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $orders->links() }}

    </div>
</div>

@endsection