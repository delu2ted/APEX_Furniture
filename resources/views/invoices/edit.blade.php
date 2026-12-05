@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Edit Invoice</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('invoices.update',$invoice) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Invoice Number</label>
                    <input class="form-control" value="{{ $invoice->invoice_number }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Issue Date</label>
                    <input type="date" name="issue_date" class="form-control"
                           value="{{ \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control"
                           value="{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tax Amount</label>
                    <input type="number" name="tax_amount" class="form-control"
                           step="0.01" min="0" value="{{ $invoice->tax_amount }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Discount Amount</label>
                    <input type="number" name="discount_amount" class="form-control"
                           step="0.01" min="0" value="{{ $invoice->discount_amount }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control">{{ $invoice->notes }}</textarea>
                </div>

                <button class="btn btn-success">Update Invoice</button>
                <a href="{{ route('invoices.show',$invoice) }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection