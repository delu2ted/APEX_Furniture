@extends('layouts.app')

@section('title', 'Management Reports')

@section('page-heading', 'Management Reports')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Business Performance Overview</h4>
    <p class="text-muted">
        Monitor sales, finances, production and inventory performance.
    </p>
</div>

<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">

        <form method="GET" action="{{ route('reports.index') }}"
              class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date"
                       name="start_date"
                       class="form-control"
                       value="{{ $startDate->format('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date"
                       name="end_date"
                       class="form-control"
                       value="{{ $endDate->format('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <button class="btn btn-success">
                    <i class="bi bi-funnel me-1"></i> Generate Report
                </button>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

    </div>
</div>

<!-- Sales Reports -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-graph-up-arrow me-2 text-success"></i>
    Sales Performance
</h5>

<!-- Sales Charts -->
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="card h-100">

            <div class="card-header py-3">
                Monthly Sales Performance
            </div>

            <div class="card-body">
                <canvas id="salesChart" height="110"></canvas>
            </div>

        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">

            <div class="card-header py-3">
                Orders by Status
            </div>

            <div class="card-body">
                <canvas id="ordersStatusChart"></canvas>
            </div>

        </div>
    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Orders</small>
                <h3 class="fw-bold">{{ number_format($totalOrders) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Sales Value</small>
                <h3 class="fw-bold text-success">
                    {{ number_format($totalSales, 2) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Average Order Value</small>
                <h3 class="fw-bold">
                    {{ number_format($averageOrderValue, 2) }}
                </h3>
            </div>
        </div>
    </div>

</div>

<!-- Financial Reports -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-cash-stack me-2 text-success"></i>
    Financial Performance
</h5>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Invoices Issued</small>
                <h3>{{ number_format($totalInvoices) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Invoiced</small>
                <h3>{{ number_format($totalInvoiced, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Payments Received</small>
                <h3 class="text-success">
                    {{ number_format($totalPaymentsReceived, 2) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Outstanding Balance</small>
                <h3 class="text-danger">
                    {{ number_format($outstandingBalance, 2) }}
                </h3>
            </div>
        </div>
    </div>

    <!-- Payment Chart -->
<div class="row mb-4">

    <div class="col-lg-6">
        <div class="card">

            <div class="card-header py-3">
                Payments by Method
            </div>

            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>

        </div>
    </div>

</div>
</div>

<!-- Production Reports -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-tools me-2 text-success"></i>
    Production Performance
</h5>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Tasks</small>
                <h3>{{ number_format($totalProductionTasks) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Pending Tasks</small>
                <h3>{{ number_format($pendingTasks) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">In Progress</small>
                <h3 class="text-primary">
                    {{ number_format($inProgressTasks) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Completed Tasks</small>
                <h3 class="text-success">
                    {{ number_format($completedTasks) }}
                </h3>
            </div>
        </div>
    </div>

    <!-- Production Chart -->
<div class="row mb-4">

    <div class="col-lg-6">
        <div class="card">

            <div class="card-header py-3">
                Production Tasks by Status
            </div>

            <div class="card-body">
                <canvas id="productionChart"></canvas>
            </div>

        </div>
    </div>

</div>
</div>

<div class="alert alert-warning mb-4">
    <strong>Overdue Production Tasks:</strong>
    {{ number_format($overdueTasks) }}
</div>

<!-- Inventory Reports -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-box-seam me-2 text-success"></i>
    Inventory Performance
</h5>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Total Materials</small>
                <h3>{{ number_format($totalMaterials) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Low Stock Materials</small>
                <h3 class="text-danger">
                    {{ number_format($lowStockMaterials) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <small class="text-muted">Inventory Value</small>
                <h3 class="text-success">
                    {{ number_format($totalInventoryValue, 2) }}
                </h3>
            </div>
        </div>
    </div>

</div>

<!-- Low Stock Materials -->
<div class="card">

    <div class="card-header py-3">
        <h6 class="mb-0 fw-bold">Materials Requiring Restocking</h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Material Code</th>
                        <th>Material</th>
                        <th>Available Quantity</th>
                        <th>Reorder Level</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($lowStockItems as $material)

                        <tr>
                            <td>{{ $material->material_code }}</td>

                            <td>{{ $material->name }}</td>

                            <td>
                                {{ number_format($material->quantity_on_hand, 2) }}
                                {{ $material->unit }}
                            </td>

                            <td>
                                {{ number_format($material->reorder_level, 2) }}
                                {{ $material->unit }}
                            </td>

                            <td>
                                <span class="badge bg-danger">
                                    Low Stock
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No materials currently require restocking.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

<div class="mt-4 text-end">
    <button onclick="window.print()" class="btn btn-outline-success">
        <i class="bi bi-printer me-1"></i> Print Report
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Monthly Sales Chart
    const salesData = @json($ordersByMonth);

    new Chart(document.getElementById('salesChart'), {
        type: 'line',

        data: {
            labels: salesData.map(item => item.month),

            datasets: [{
                label: 'Sales Value',

                data: salesData.map(item => Number(item.total)),

                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.12)',
                fill: true,
                tension: 0.35
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: true,

            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });


    // Orders by Status
    const orderStatuses = @json($ordersByStatus);

    new Chart(document.getElementById('ordersStatusChart'), {
        type: 'doughnut',

        data: {
            labels: Object.keys(orderStatuses),

            datasets: [{
                data: Object.values(orderStatuses),

                backgroundColor: [
                    '#198754',
                    '#C5A45D',
                    '#0D6EFD',
                    '#DC3545',
                    '#6C757D'
                ]
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });


    // Payments by Method
    const paymentData = @json($paymentsByMethod);

    new Chart(document.getElementById('paymentChart'), {
        type: 'pie',

        data: {
            labels: paymentData.map(item => item.payment_method),

            datasets: [{
                data: paymentData.map(item => Number(item.amount)),

                backgroundColor: [
                    '#198754',
                    '#C5A45D',
                    '#0D6EFD',
                    '#DC3545',
                    '#6C757D'
                ]
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });


    // Production Tasks
    const productionData = @json($tasksByStatus);

    new Chart(document.getElementById('productionChart'), {
        type: 'bar',

        data: {
            labels: Object.keys(productionData),

            datasets: [{
                label: 'Number of Tasks',

                data: Object.values(productionData),

                backgroundColor: '#198754'
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>

@endsection