@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Order Management</h2>
            <p class="text-muted">Manage customer orders and furniture production requests.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Create Order
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2">

                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search order number or client..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'approved', 'in_production', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') == $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>
                        @foreach(['low', 'normal', 'high', 'urgent'] as $priority)
                            <option value="{{ $priority }}" @selected(request('priority') == $priority)>
                                {{ ucfirst($priority) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success">Search</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>

            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <h5 class="mb-0">Customer Orders</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Client</th>
                        <th>Order Date</th>
                        <th>Delivery Date</th>
                        <th>Amount</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->client->contact_person ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                        <td>
                            {{ $order->required_delivery_date
                                ? \Carbon\Carbon::parse($order->required_delivery_date)->format('d M Y')
                                : '—' }}
                        </td>
                        <td>{{ number_format($order->total_amount, 2) }}</td>
                        <td>{{ ucfirst($order->priority) }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}"
                               class="btn btn-sm btn-outline-success">View</a>

                            <a href="{{ route('orders.edit', $order) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('orders.destroy', $order) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this order?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No orders found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection