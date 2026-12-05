@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Design Management</h2>
            <p class="text-muted">Manage furniture designs and revisions.</p>
        </div>
        <a href="{{ route('designs.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Upload Design
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('designs.index') }}" class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search designs or order numbers..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Design Statuses</option>
                        @foreach(['pending', 'approved', 'revision_requested', 'rejected'] as $status)
                            <option value="{{ $status }}" @selected(request('status') == $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success">Search</button>
                    <a href="{{ route('designs.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Uploaded Designs</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Design</th>
                        <th>Order</th>
                        <th>Version</th>
                        <th>Uploaded By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($designs as $design)
                    <tr>
                        <td>{{ $design->design_name }}</td>
                        <td>{{ $design->order->order_number ?? '—' }}</td>
                        <td>V{{ $design->version }}</td>
                        <td>{{ $design->uploader->name ?? '—' }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst(str_replace('_', ' ', $design->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('designs.show', $design) }}"
                               class="btn btn-sm btn-outline-success">View</a>
                            <a href="{{ route('designs.edit', $design) }}"
                               class="btn btn-sm btn-outline-primary">Update</a>
                            <form action="{{ route('designs.destroy', $design) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this design?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No designs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $designs->links() }}
        </div>
    </div>
</div>
@endsection