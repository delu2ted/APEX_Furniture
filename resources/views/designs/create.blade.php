@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Upload Furniture Design</h2>
    <p class="text-muted">Upload a design document associated with a customer order.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('designs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Customer Order *</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">Select Order</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                                {{ $order->order_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Design Name *</label>
                    <input type="text" name="design_name" class="form-control"
                           value="{{ old('design_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Design File *</label>
                    <input type="file" name="design_file" class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png,.dwg,.dxf" required>
                    <small class="text-muted">Accepted formats: PDF, JPG, PNG, DWG and DXF. Maximum 10MB.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Revision Notes</label>
                    <textarea name="revision_notes" class="form-control" rows="4">{{ old('revision_notes') }}</textarea>
                </div>

                <button class="btn btn-success">Upload Design</button>
                <a href="{{ route('designs.index') }}" class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection