@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h2>Edit Order</h2>
    <p class="text-muted">Update order information.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">Order Information</div>
            <div class="card-body row g-3">

                <div class="col-md-6">
                    <label class="form-label">Client *</label>
                    <select name="client_id" class="form-select" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                @selected(old('client_id', $order->client_id) == $client->id)>
                                {{ $client->contact_person }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order Date *</label>
                    <input type="date" name="order_date" class="form-control"
                           value="{{ old('order_date', \Carbon\Carbon::parse($order->order_date)->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Required Delivery Date</label>
                    <input type="date" name="required_delivery_date" class="form-control"
                           value="{{ old('required_delivery_date', $order->required_delivery_date ? \Carbon\Carbon::parse($order->required_delivery_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        @foreach(['low', 'normal', 'high', 'urgent'] as $priority)
                            <option value="{{ $priority }}"
                                @selected(old('priority', $order->priority) == $priority)>
                                {{ ucfirst($priority) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Special Instructions</label>
                    <textarea name="special_instructions" class="form-control"
                              rows="3">{{ old('special_instructions', $order->special_instructions) }}</textarea>
                </div>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Furniture Items</div>
            <div class="card-body">

                @foreach($order->items as $index => $item)
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Product</label>
                            <input type="text" name="items[{{ $index }}][product_name]"
                                   class="form-control" value="{{ $item->product_name }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Category</label>
                            <select name="items[{{ $index }}][category_id]" class="form-select">
                                <option value="">Select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected($item->category_id == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="items[{{ $index }}][quantity]"
                                   class="form-control" min="1"
                                   value="{{ $item->quantity }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Unit Price</label>
                            <input type="number" name="items[{{ $index }}][unit_price]"
                                   class="form-control" min="0" step="0.01"
                                   value="{{ $item->unit_price }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Description</label>
                            <input type="text" name="items[{{ $index }}][description]"
                                   class="form-control" value="{{ $item->description }}">
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        <button class="btn btn-success">Update Order</button>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>
    </form>

</div>
@endsection