@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Production Task Details</h2>
        <a href="{{ route('production-tasks.index') }}"
           class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">

            <h4>{{ $task->task_name }}</h4>
            <hr>

            <p><strong>Order:</strong> {{ $task->order->order_number ?? '—' }}</p>
            <p><strong>Assigned To:</strong> {{ $task->assignedUser->name ?? 'Unassigned' }}</p>
            <p><strong>Status:</strong> {{ ucfirst(str_replace('_',' ',$task->status)) }}</p>
            <p><strong>Scheduled Start:</strong> {{ $task->scheduled_start ?? '—' }}</p>
            <p><strong>Scheduled End:</strong> {{ $task->scheduled_end ?? '—' }}</p>
            <p><strong>Actual Start:</strong> {{ $task->actual_start ?? '—' }}</p>
            <p><strong>Actual End:</strong> {{ $task->actual_end ?? '—' }}</p>
            <p><strong>Estimated Hours:</strong> {{ $task->estimated_hours ?? '—' }}</p>
            <p><strong>Description:</strong> {{ $task->description ?? '—' }}</p>
            <p><strong>Notes:</strong> {{ $task->notes ?? '—' }}</p>

            <a href="{{ route('production-tasks.edit',$task) }}"
               class="btn btn-success">Update Task</a>

        </div>
    </div>
</div>
@endsection