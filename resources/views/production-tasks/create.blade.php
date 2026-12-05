@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Create Production Task</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('production-tasks.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Customer Order *</label>
                        <select name="order_id" class="form-select" required>
                            <option value="">Select Order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}">
                                    {{ $order->order_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Task Name *</label>
                        <input name="task_name" class="form-control"
                               value="{{ old('task_name') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Unassigned</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Estimated Hours</label>
                        <input type="number" step="0.01" min="0"
                               name="estimated_hours" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Scheduled Start *</label>
                        <input type="datetime-local" name="scheduled_start"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Scheduled End *</label>
                        <input type="datetime-local" name="scheduled_end"
                               class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>

                </div>

                <button class="btn btn-success mt-3">Create Task</button>
                <a href="{{ route('production-tasks.index') }}"
                   class="btn btn-outline-secondary mt-3">Cancel</a>
            </form>

        </div>
    </div>
</div>
@endsection
