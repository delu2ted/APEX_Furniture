@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Inventory Management</h2>
            <p class="text-muted">Manage materials and stock levels.</p>
        </div>
        <a href="{{ route('materials.create') }}" class="btn btn-success">
            + Add Material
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
            <form method="GET" class="row g-2">
                <div class="col-md-7">
                    <input name="search" class="form-control"
                           placeholder="Search materials..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="stock" class="form-select">
                        <option value="">All Stock Levels</option>
                        <option value="low" @selected(request('stock') == 'low')>Low Stock</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Material</th>
                        <th>Unit</th>
                        <th>Available Stock</th>
                        <th>Reorder Level</th>
                        <th>Unit Cost</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $material)
                    <tr>
                        <td>{{ $material->material_code }}</td>
                        <td>{{ $material->name }}</td>
                        <td>{{ $material->unit }}</td>
                        <td>{{ $material->quantity_on_hand }}</td>
                        <td>{{ $material->reorder_level }}</td>
                        <td>{{ number_format($material->unit_cost,2) }}</td>
                        <td>
                            <a href="{{ route('materials.show',$material) }}"
                               class="btn btn-sm btn-outline-success">View</a>
                            <a href="{{ route('materials.edit',$material) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No materials found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $materials->links() }}
        </div>
    </div>
</div>
@endsection