@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Material Usage Details</h2>

    <div class="card">
        <div class="card-body">

            <p><strong>Order:</strong> {{ $usage->order->order_number }}</p>
            <p><strong>Material:</strong> {{ $usage->material->name }}</p>
            <p><strong>Quantity Used:</strong> {{ $usage->quantity_used }}</p>
            <p><strong>Unit Cost:</strong> {{ number_format($usage->unit_cost,2) }}</p>
            <p><strong>Total Cost:</strong> {{ number_format($usage->total_cost,2) }}</p>
            <p><strong>Usage Date:</strong> {{ $usage->usage_date }}</p>
            <p><strong>Notes:</strong> {{ $usage->notes ?? '—' }}</p>

            <a href="{{ route('material-usages.index') }}"
               class="btn btn-outline-secondary">Back</a>

        </div>
    </div>

</div>
@endsection