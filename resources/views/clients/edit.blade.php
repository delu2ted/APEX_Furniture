@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Client</h2>
        <p class="text-muted">Update the client's contact and business information.</p>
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
            <h5 class="mb-0">Client Information</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Client Code</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $client->client_code }}"
                            readonly
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Client Type *</label>
                        <select name="client_type" class="form-select" required>
                            <option value="individual" @selected(old('client_type', $client->client_type) == 'individual')>
                                Individual
                            </option>
                            <option value="business" @selected(old('client_type', $client->client_type) == 'business')>
                                Business
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Person *</label>
                        <input
                            type="text"
                            name="contact_person"
                            class="form-control"
                            value="{{ old('contact_person', $client->contact_person) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company Name</label>
                        <input
                            type="text"
                            name="company_name"
                            class="form-control"
                            value="{{ old('company_name', $client->company_name) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $client->email) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number *</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $client->phone) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input
                            type="text"
                            name="country"
                            class="form-control"
                            value="{{ old('country', $client->country) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            value="{{ old('city', $client->city) }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <input
                            type="text"
                            name="address"
                            class="form-control"
                            value="{{ old('address', $client->address) }}"
                        >
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Additional Notes</label>
                        <textarea
                            name="notes"
                            class="form-control"
                            rows="4"
                        >{{ old('notes', $client->notes) }}</textarea>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('clients.show', $client) }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i> Update Client
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection