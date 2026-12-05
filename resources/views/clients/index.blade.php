@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Client Management</h2>
            <p class="text-muted">Manage your individual and business clients.</p>
        </div>

        <a href="{{ route('clients.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i> Add New Client
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('clients.index') }}">
                <div class="row g-3">

                    <div class="col-md-7">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by client name, email or phone..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <select name="client_type" class="form-select">
                            <option value="">All Client Types</option>
                            <option value="individual" @selected(request('client_type') == 'individual')>
                                Individual
                            </option>
                            <option value="business" @selected(request('client_type') == 'business')>
                                Business
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100">
                            Search
                        </button>

                        <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <h5 class="mb-0">Registered Clients</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Client Code</th>
                            <th>Client Name</th>
                            <th>Company</th>
                            <th>Client Type</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $client->client_code }}
                                </td>

                                <td>
                                    {{ $client->contact_person }}
                                </td>

                                <td>
                                    {{ $client->company_name ?? '—' }}
                                </td>

                                <td>
                                    <span class="badge bg-success-subtle text-success">
                                        {{ ucfirst($client->client_type) }}
                                    </span>
                                </td>

                                <td>{{ $client->email ?? '—' }}</td>

                                <td>{{ $client->phone }}</td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('clients.show', $client) }}"
                                           class="btn btn-sm btn-outline-success">
                                            View
                                        </a>

                                        <a href="{{ route('clients.edit', $client) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('clients.destroy', $client) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this client?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No clients found. Add your first client to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $clients->links() }}
            </div>
        </div>
    </div>

</div>
@endsection