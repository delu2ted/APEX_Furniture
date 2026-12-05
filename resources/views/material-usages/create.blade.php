@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Record Material Usage</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('material-usages.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Production Order *</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">Select Order</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}">
                                {{ $order->order_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Material *</label>
                    <select name="material_id" class="form-select" required>
                        <option value="">Select Material</option>
                        @foreach($materials as $material)
                            <option value="{{ $material->id }}">
                                {{ $material->name }} (Available: {{ $material->quantity_on_hand }} {{ $material->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity Used *</label>
                    <input type="number" name="quantity_used"
                           step="0.01" min="0.01" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Usage Date *</label>
                    <input type="date" name="usage_date"
                           class="form-control" value="{{ today()->format('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">Record Usage</button>
                <a href="{{ route('material-usages.index') }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection