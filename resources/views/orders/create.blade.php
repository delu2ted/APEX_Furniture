@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h2 class="fw-bold">Create Customer Order</h2>
    <p class="text-muted">Enter customer details and the furniture products requested.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct these errors:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div class="card mb-4">
            <div class="card-header">Order Information</div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Select Client *</label>
                        <select name="client_id" class="form-select" required>
                            <option value="">Choose Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}"
                                    @selected(old('client_id') == $client->id)>
                                    {{ $client->contact_person }}
                                    {{ $client->company_name ? ' - '.$client->company_name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Order Date *</label>
                        <input type="date" name="order_date" class="form-control"
                               value="{{ old('order_date', today()->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Required Delivery Date</label>
                        <input type="date" name="required_delivery_date" class="form-control"
                               value="{{ old('required_delivery_date') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Priority *</label>
                        <select name="priority" class="form-select" required>
                            @foreach(['low', 'normal', 'high', 'urgent'] as $priority)
                                <option value="{{ $priority }}"
                                    @selected(old('priority', 'normal') == $priority)>
                                    {{ ucfirst($priority) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Special Instructions</label>
                        <textarea name="special_instructions" class="form-control"
                                  rows="3">{{ old('special_instructions') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Furniture Items</h5>
                <button type="button" class="btn btn-sm btn-success" id="addItem">
                    + Add Item
                </button>
            </div>

            <div class="card-body">
                <div id="itemsContainer">

                    <div class="row g-2 mb-3 item-row">
                        <div class="col-md-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="items[0][product_name]"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Category</label>
                            <select name="items[0][category_id]" class="form-select">
                                <option value="">Select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Quantity *</label>
                            <input type="number" name="items[0][quantity]"
                                   class="form-control" min="1" value="1" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Unit Price *</label>
                            <input type="number" name="items[0][unit_price]"
                                   class="form-control" min="0" step="0.01" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Description</label>
                            <input type="text" name="items[0][description]" class="form-control">
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger remove-item">X</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Save Order</button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let itemIndex = 1;

    document.getElementById('addItem').addEventListener('click', function () {
        const container = document.getElementById('itemsContainer');

        const row = document.createElement('div');
        row.className = 'row g-2 mb-3 item-row';

        row.innerHTML = `
            <div class="col-md-3">
                <input type="text" name="items[${itemIndex}][product_name]"
                       class="form-control" placeholder="Product name" required>
            </div>
            <div class="col-md-2">
                <select name="items[${itemIndex}][category_id]" class="form-select">
                    <option value="">Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="items[${itemIndex}][quantity]"
                       class="form-control" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="items[${itemIndex}][unit_price]"
                       class="form-control" min="0" step="0.01" placeholder="Unit price" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="items[${itemIndex}][description]"
                       class="form-control" placeholder="Description">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger remove-item">X</button>
            </div>
        `;

        container.appendChild(row);
        itemIndex++;
    });

    document.getElementById('itemsContainer').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-item')) {
            const rows = document.querySelectorAll('.item-row');

            if (rows.length > 1) {
                event.target.closest('.item-row').remove();
            }
        }
    });
});
</script>
@endsection