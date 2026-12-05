@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <h2>Category Details</h2>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h4>{{ $category->name }}</h4>
            <hr>
            <p><strong>Slug:</strong> {{ $category->slug }}</p>
            <p><strong>Description:</strong> {{ $category->description ?? 'No description' }}</p>
            <p><strong>Status:</strong> {{ $category->is_active ? 'Active' : 'Inactive' }}</p>

            <a href="{{ route('categories.edit', $category) }}" class="btn btn-success">Edit Category</a>
        </div>
    </div>
</div>
@endsection