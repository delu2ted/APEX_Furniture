@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Add Material</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('materials.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Material Name *</label>
                    <input name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit *</label>
                    <input name="unit" class="form-control"
                           placeholder="e.g. pieces, metres, kg" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity on Hand *</label>
                    <input type="number" step="0.01" min="0"
                           name="quantity_on_hand" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reorder Level *</label>
                    <input type="number" step="0.01" min="0"
                           name="reorder_level" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit Cost *</label>
                    <input type="number" step="0.01" min="0"
                           name="unit_cost" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <input name="supplier" class="form-control">
                </div>

                <button class="btn btn-success">Save Material</button>
                <a href="{{ route('materials.index') }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection