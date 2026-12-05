@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Welcome to Apex Furniture</h4>
    <p class="text-muted">
        Overview of your business operations and performance.
    </p>
</div>

<!-- Main Statistics -->
<div class="row g-3 mb-4">

    @php
        $statistics = [
            ['label' => 'Total Clients', 'value' => $totalClients ?? 0, 'icon' => 'bi-people'],
            ['label' => 'Total Orders', 'value' => $totalOrders ?? 0, 'icon' => 'bi-cart'],
            ['label' => 'Pending Orders', 'value' => $pendingOrders ?? 0, 'icon' => 'bi-clock-history'],
            ['label' => 'In Production', 'value' => $inProductionOrders ?? 0, 'icon' => 'bi-tools'],
        ];
    @endphp

    @foreach($statistics as $stat)
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">{{ $stat['label'] }}</small>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($stat['value']) }}
                        </h3>
                    </div>

                    <i class="bi {{ $stat['icon'] }} fs-2 text-success"></i>
                </div>
            </div>
        </div>
    @endforeach

</div>

<!-- Financial and Inventory Summary -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-muted">Outstanding Payments</small>
                <h3 class="fw-bold text-danger">
                    {{ number_format($outstandingPayments ?? 0, 2) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-muted">Low Stock Materials</small>
                <h3 class="fw-bold text-warning">
                    {{ number_format($lowStockMaterials ?? 0) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-muted">Total Inventory Value</small>
                <h3 class="fw-bold text-success">
                    {{ number_format($totalInventoryValue ?? 0, 2) }}
                </h3>
            </div>
        </div>
    </div>

</div>

<!-- Recent Orders -->
<div class="card">

    <div class="card-header py-3">
        <h6 class="fw-bold mb-0">Recent Orders</h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Client</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(($recentOrders ?? collect()) as $order)

                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}">
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <td>
                                {{ $order->client->contact_person ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $order->order_date
                                    ? \Carbon\Carbon::parse($order->order_date)->format('d M Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                {{ number_format($order->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No recent orders available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <a href="{{ route('orders.index') }}" class="btn btn-outline-success btn-sm">
            View All Orders
        </a>

    </div>
</div>

@endsection