@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Record Payment</h2>
        <p class="text-muted">Record a customer payment against an outstanding invoice.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">

        <div class="card-header py-3">
            <h5 class="mb-0">Payment Information</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('payments.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-12">

                        <label class="form-label">Select Invoice *</label>

                        <select
                            name="invoice_id"
                            id="invoice_id"
                            class="form-select"
                            required
                        >

                            <option value="">Choose an outstanding invoice</option>

                            @foreach($invoices as $invoice)

                                <option
                                    value="{{ $invoice->id }}"
                                    data-total="{{ $invoice->total_amount }}"
                                    data-paid="{{ $invoice->payments->sum('amount') }}"
                                    @selected(old('invoice_id') == $invoice->id)
                                >
                                    {{ $invoice->invoice_number }}
                                    -
                                    {{ $invoice->client->contact_person ?? 'Unknown Client' }}
                                </option>

                            @endforeach

                        </select>

                        @error('invoice_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <small class="text-muted">Invoice Total</small>
                                <h5 id="invoice_total">0.00</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <small class="text-muted">Amount Already Paid</small>
                                <h5 id="amount_paid">0.00</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <small class="text-muted">Outstanding Balance</small>
                                <h5 class="text-danger" id="balance">0.00</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Payment Amount *</label>

                        <input
                            type="number"
                            name="amount"
                            class="form-control"
                            min="0.01"
                            step="0.01"
                            value="{{ old('amount') }}"
                            required
                        >

                        @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Payment Method *</label>

                        <select name="payment_method" class="form-select" required>

                            <option value="">Select payment method</option>

                            <option value="cash" @selected(old('payment_method') == 'cash')>Cash</option>

                            <option value="bank_transfer" @selected(old('payment_method') == 'bank_transfer')>Bank Transfer</option>

                            <option value="mobile_money" @selected(old('payment_method') == 'mobile_money')>Mobile Money</option>

                            <option value="cheque" @selected(old('payment_method') == 'cheque')>Cheque</option>

                            <option value="other" @selected(old('payment_method') == 'other')>Other</option>

                        </select>

                        @error('payment_method')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Transaction Reference</label>

                        <input
                            type="text"
                            name="transaction_reference"
                            class="form-control"
                            value="{{ old('transaction_reference') }}"
                            placeholder="Optional transaction ID"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Payment Date *</label>

                        <input
                            type="datetime-local"
                            name="payment_date"
                            class="form-control"
                            value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}"
                            required
                        >

                    </div>

                    <div class="col-md-12">

                        <label class="form-label">Notes</label>

                        <textarea
                            name="notes"
                            class="form-control"
                            rows="3"
                            placeholder="Additional payment information..."
                        >{{ old('notes') }}</textarea>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Record Payment
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const invoiceSelect = document.getElementById('invoice_id');

    const invoiceTotal = document.getElementById('invoice_total');
    const amountPaid = document.getElementById('amount_paid');
    const balance = document.getElementById('balance');

    function updateInvoiceDetails() {

        const selectedOption = invoiceSelect.options[invoiceSelect.selectedIndex];

        const total = parseFloat(selectedOption.dataset.total || 0);
        const paid = parseFloat(selectedOption.dataset.paid || 0);
        const outstanding = total - paid;

        invoiceTotal.textContent = total.toFixed(2);
        amountPaid.textContent = paid.toFixed(2);
        balance.textContent = outstanding.toFixed(2);
    }

    invoiceSelect.addEventListener('change', updateInvoiceDetails);

    updateInvoiceDetails();

});
</script>

@endsection