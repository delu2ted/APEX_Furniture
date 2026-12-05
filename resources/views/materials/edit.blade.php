@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Edit Material</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('materials.update',$material) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Material Name</label>
                    <input name="name" class="form-control"
                           value="{{ old('name',$material->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit</label>
                    <input name="unit" class="form-control"
                           value="{{ old('unit',$material->unit) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reorder Level</label>
                    <input type="number" step="0.01" min="0"
                           name="reorder_level" class="form-control"
                           value="{{ old('reorder_level',$material->reorder_level) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unit Cost</label>
                    <input type="number" step="0.01" min="0"
                           name="unit_cost" class="form-control"
                           value="{{ old('unit_cost',$material->unit_cost) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <input name="supplier" class="form-control"
                           value="{{ old('supplier',$material->supplier) }}">
                </div>

                <button class="btn btn-success">Update Material</button>
                <a href="{{ route('materials.show',$material) }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection