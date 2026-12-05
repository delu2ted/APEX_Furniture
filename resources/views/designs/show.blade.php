@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Design Details</h2>
        <a href="{{ route('designs.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-header">Design Information</div>
        <div class="card-body">

            <p><strong>Design Name:</strong> {{ $design->design_name }}</p>
            <p><strong>Order:</strong> {{ $design->order->order_number ?? '—' }}</p>
            <p><strong>Version:</strong> V{{ $design->version }}</p>
            <p><strong>Uploaded By:</strong> {{ $design->uploader->name ?? '—' }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $design->status)) }}</p>
            <p><strong>Revision Notes:</strong> {{ $design->revision_notes ?? 'None' }}</p>

            <a href="{{ asset('storage/'.$design->file_path) }}"
               target="_blank" class="btn btn-success">
                View / Download Design
            </a>

            <a href="{{ route('designs.edit', $design) }}"
               class="btn btn-outline-primary">Update Status</a>

        </div>
    </div>
</div>
@endsection