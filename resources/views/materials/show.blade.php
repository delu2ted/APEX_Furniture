@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Material Details</h2>

    <div class="card">
        <div class="card-body">

            <p><strong>Material Code:</strong> {{ $material->material_code }}</p>
            <p><strong>Name:</strong> {{ $material->name }}</p>
            <p><strong>Unit:</strong> {{ $material->unit }}</p>
            <p><strong>Available Quantity:</strong> {{ $material->quantity_on_hand }}</p>
            <p><strong>Reorder Level:</strong> {{ $material->reorder_level }}</p>
            <p><strong>Unit Cost:</strong> {{ number_format($material->unit_cost,2) }}</p>
            <p><strong>Supplier:</strong> {{ $material->supplier ?? '—' }}</p>

            <a href="{{ route('materials.edit',$material) }}"
               class="btn btn-success">Edit Material</a>

            <a href="{{ route('material-usages.create') }}"
               class="btn btn-outline-success">Record Material Usage</a>

            <a href="{{ route('materials.index') }}"
               class="btn btn-outline-secondary">Back</a>

        </div>
    </div>

</div>
@endsection