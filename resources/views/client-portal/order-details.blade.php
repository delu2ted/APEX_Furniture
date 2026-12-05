@extends('layouts.app')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')

@section('content')

<div class="mb-3">
    <a href="{{ route('client.orders') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <h4>{{ $order->order_number }}</h4>

        <div class="row mt-4">
            <div class="col-md-4">
                <small class="text-muted">Order Date</small>
                <p>{{ $order->order_date?->format('d M Y') }}</p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Expected Delivery</small>
                <p>{{ $order->required_delivery_date?->format('d M Y') ?? 'Not set' }}</p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Status</small>
                <p>
                    <span class="badge bg-success">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </p>
            </div>
        </div>

        <hr>

        <h5>Ordered Furniture</h5>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted text-center">
                                No order items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-end">
            <h5>
                Total: {{ number_format($order->total_amount, 2) }}
            </h5>
        </div>

    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Production Progress</div>

    <div class="card-body">
        @forelse($order->productionTasks as $task)
            <div class="border-bottom py-3">
                <strong>{{ $task->task_name }}</strong>

                <span class="badge bg-success float-end">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>

                @if($task->description)
                    <p class="text-muted mb-0 mt-2">{{ $task->description }}</p>
                @endif
            </div>
        @empty
            <p class="text-muted mb-0">
                Production activities have not been scheduled yet.
            </p>
        @endforelse
    </div>
</div>

@endsection