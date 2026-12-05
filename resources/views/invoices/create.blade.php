@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Generate Invoice</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Customer Order *</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">Select Order</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}">
                                {{ $order->order_number }} -
                                {{ $order->client->contact_person ?? 'Client' }}
                                ({{ number_format($order->total_amount,2) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Issue Date *</label>
                        <input type="date" name="issue_date" class="form-control"
                               value="{{ today()->format('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tax Amount *</label>
                        <input type="number" name="tax_amount" class="form-control"
                               min="0" step="0.01" value="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount Amount *</label>
                        <input type="number" name="discount_amount" class="form-control"
                               min="0" step="0.01" value="0" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>
                </div>

                <button class="btn btn-success">Generate Invoice</button>
                <a href="{{ route('invoices.index') }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection