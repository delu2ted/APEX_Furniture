@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Update Design</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('designs.update', $design) }}" method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Design Name</label>
                    <input type="text" class="form-control"
                           value="{{ $design->design_name }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Design Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending', 'approved', 'revision_requested', 'rejected'] as $status)
                            <option value="{{ $status }}"
                                @selected(old('status', $design->status) == $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Revision Notes</label>
                    <textarea name="revision_notes" class="form-control"
                              rows="4">{{ old('revision_notes', $design->revision_notes) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Replace Design File (Optional)</label>
                    <input type="file" name="design_file" class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png,.dwg,.dxf">
                </div>

                <button class="btn btn-success">Save Changes</button>
                <a href="{{ route('designs.show', $design) }}"
                   class="btn btn-outline-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>
@endsection