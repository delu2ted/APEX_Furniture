@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Order Details</h2>
            <p class="text-muted">{{ $order->order_number }}</p>
        </div>

        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-success">Edit Order</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Order Information</div>
        <div class="card-body row">
            <div class="col-md-4 mb-3">
                <strong>Client</strong>
                <p>{{ $order->client->contact_person }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Order Date</strong>
                <p>{{ $order->order_date }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Delivery Date</strong>
                <p>{{ $order->required_delivery_date ?? 'Not specified' }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Status</strong>
                <p>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Priority</strong>
                <p>{{ ucfirst($order->priority) }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <strong>Total Amount</strong>
                <p class="fw-bold text-success">{{ number_format($order->total_amount, 2) }}</p>
            </div>

            <div class="col-12">
                <strong>Special Instructions</strong>
                <p>{{ $order->special_instructions ?? 'None' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Furniture Items</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->category->name ?? '—' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection