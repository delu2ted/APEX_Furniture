@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

@if(auth()->user()->hasRole('client'))

    <div class="mb-4">
        <h4>Welcome, {{ auth()->user()->name }}!</h4>
        <p class="text-muted">Welcome to your Apex Furniture client portal.</p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">My Orders</div>
                    <h2 class="text-success">{{ $orders->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">My Invoices</div>
                    <h2 class="text-success">{{ $invoices->count() }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">My Recent Orders</div>

        <div class="card-body">
            @forelse($orders as $order)
                <div class="d-flex justify-content-between border-bottom py-3">
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <div class="small text-muted">
                            {{ $order->order_date }}
                        </div>
                    </div>

                    <span class="badge bg-success align-self-center">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>
            @empty
                <p class="text-muted mb-0">You currently have no orders.</p>
            @endforelse
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white fw-bold">My Invoices</div>

        <div class="card-body">
            @forelse($invoices as $invoice)
                <div class="d-flex justify-content-between border-bottom py-3">
                    <div>
                        <strong>{{ $invoice->invoice_number }}</strong>
                        <div class="small text-muted">
                            {{ number_format($invoice->total_amount, 2) }}
                        </div>
                    </div>

                    <span class="badge bg-warning text-dark align-self-center">
                        {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}
                    </span>
                </div>
            @empty
                <p class="text-muted mb-0">You currently have no invoices.</p>
            @endforelse
        </div>
    </div>

@else

    <div class="mb-4">
        <h4>Welcome, {{ auth()->user()->name }}!</h4>
        <p class="text-muted">
            Here's an overview of Apex Furniture's operations.
        </p>
    </div>

    <div class="row g-4">

        @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('sales_manager'))

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Total Clients</div>
                        <h2 class="text-success">{{ $totalClients }}</h2>
                        <i class="bi bi-people fs-3 text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Total Orders</div>
                        <h2 class="text-success">{{ $totalOrders }}</h2>
                        <i class="bi bi-cart fs-3 text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Pending Orders</div>
                        <h2 class="text-warning">{{ $pendingOrders }}</h2>
                        <i class="bi bi-clock fs-3 text-warning"></i>
                    </div>
                </div>
            </div>

        @endif

        @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('craftsman'))

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Pending Tasks</div>
                        <h2 class="text-warning">{{ $pendingTasks }}</h2>
                        <i class="bi bi-list-task fs-3 text-warning"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Tasks In Progress</div>
                        <h2 class="text-primary">{{ $inProgressTasks }}</h2>
                        <i class="bi bi-tools fs-3 text-primary"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Overdue Tasks</div>
                        <h2 class="text-danger">{{ $overdueTasks }}</h2>
                        <i class="bi bi-exclamation-circle fs-3 text-danger"></i>
                    </div>
                </div>
            </div>

        @endif

        @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('accountant'))

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Outstanding Payments</div>
                        <h2 class="text-danger">
                            {{ number_format($outstandingPayments, 2) }}
                        </h2>
                        <i class="bi bi-cash-stack fs-3 text-danger"></i>
                    </div>
                </div>
            </div>

        @endif

        @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('craftsman'))

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Total Materials</div>
                        <h2 class="text-success">{{ $totalMaterials }}</h2>
                        <i class="bi bi-box-seam fs-3 text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Low Stock Materials</div>
                        <h2 class="text-danger">{{ $lowStockMaterials }}</h2>
                        <i class="bi bi-exclamation-triangle fs-3 text-danger"></i>
                    </div>
                </div>
            </div>

        @endif

        @if(auth()->user()->hasRole('administrator'))

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Inventory Value</div>
                        <h2 class="text-success">
                            {{ number_format($totalInventoryValue, 2) }}
                        </h2>
                        <i class="bi bi-graph-up fs-3 text-success"></i>
                    </div>
                </div>
            </div>

        @endif

    </div>

    @if(auth()->user()->hasRole('administrator') || auth()->user()->hasRole('sales_manager'))

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white fw-bold">Recent Orders</div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->client->contact_person ?? 'N/A' }}</td>
                                    <td>{{ $order->order_date }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                                    <td>{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No orders available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    @endif

@endif

@endsection