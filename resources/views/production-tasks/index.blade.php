@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Production Management</h2>
            <p class="text-muted">Monitor production tasks and assignments.</p>
        </div>
        <a href="{{ route('production-tasks.create') }}" class="btn btn-success">
            + Create Production Task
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
                <div class="col-md-6">
                    <input name="search" class="form-control"
                           placeholder="Search tasks or orders..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['pending','in_progress','completed','on_hold','cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') == $status)>
                                {{ ucfirst(str_replace('_',' ',$status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Order</th>
                        <th>Assigned To</th>
                        <th>Scheduled Start</th>
                        <th>Scheduled End</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                    <tr>
                        <td>{{ $task->task_name }}</td>
                        <td>{{ $task->order->order_number ?? '—' }}</td>
                        <td>{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                        <td>{{ $task->scheduled_start ?? '—' }}</td>
                        <td>{{ $task->scheduled_end ?? '—' }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst(str_replace('_',' ',$task->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('production-tasks.show',$task) }}"
                               class="btn btn-sm btn-outline-success">View</a>
                            <a href="{{ route('production-tasks.edit',$task) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">No production tasks found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $tasks->links() }}
        </div>
    </div>
</div>
@endsection