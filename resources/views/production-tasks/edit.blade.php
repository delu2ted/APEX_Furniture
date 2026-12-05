@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Update Production Task</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('production-tasks.update',$task) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Task Name</label>
                    <input name="task_name" class="form-control"
                           value="{{ old('task_name',$task->task_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assign To</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected(old('assigned_to',$task->assigned_to) == $employee->id)>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending','in_progress','completed','on_hold','cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected(old('status',$task->status) == $status)>
                                {{ ucfirst(str_replace('_',' ',$status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Scheduled Start</label>
                    <input type="datetime-local" name="scheduled_start"
                           class="form-control"
                           value="{{ old('scheduled_start',$task->scheduled_start ? \Carbon\Carbon::parse($task->scheduled_start)->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Scheduled End</label>
                    <input type="datetime-local" name="scheduled_end"
                           class="form-control"
                           value="{{ old('scheduled_end',$task->scheduled_end ? \Carbon\Carbon::parse($task->scheduled_end)->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ old('description',$task->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control">{{ old('notes',$task->notes) }}</textarea>
                </div>

                <button class="btn btn-success">Save Changes</button>
                <a href="{{ route('production-tasks.show',$task) }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection