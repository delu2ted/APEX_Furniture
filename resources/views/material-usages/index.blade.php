@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Material Usage</h2>
            <p class="text-muted">Track materials consumed during production.</p>
        </div>
        <a href="{{ route('material-usages.create') }}" class="btn btn-success">
            Record Usage
        </a>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Material</th>
                        <th>Quantity Used</th>
                        <th>Total Cost</th>
                        <th>Usage Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usages as $usage)
                    <tr>
                        <td>{{ $usage->order->order_number ?? '—' }}</td>
                        <td>{{ $usage->material->name ?? '—' }}</td>
                        <td>{{ $usage->quantity_used }}</td>
                        <td>{{ number_format($usage->total_cost,2) }}</td>
                        <td>{{ $usage->usage_date }}</td>
                        <td>
                            <a href="{{ route('material-usages.show',$usage) }}"
                               class="btn btn-sm btn-outline-success">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">No usage records found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $usages->links() }}
        </div>
    </div>

</div>
@endsection