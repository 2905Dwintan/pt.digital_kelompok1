@extends('layouts.app')

@section('title', 'Sejarah Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Sejarah Management</h5>
        <a href="{{ route('history.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Add New History
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($histories as $history)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($history->photo)
                                <img src="{{ Storage::url($history->photo) }}" alt="{{ $history->title }}" class="w-px-50 h-auto rounded" />
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>{{ $history->title }}</td>
                        <td>{{ Str::limit($history->description, 50) }}</td>
                        <td>
                            <div class="form-switch">
                                <input class="form-check-input" type="checkbox" id="status-{{ $history->id }}"
                                    {{ $history->active ? 'checked' : '' }}
                                    onclick="toggleStatus({{ $history->id }})">
                                <label class="form-check-label" for="status-{{ $history->id }}"></label>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('history.edit', $history) }}" class="btn btn-sm btn-warning">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <form action="{{ route('history.destroy', $history) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this history item?')">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No history items found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleStatus(id) {
    if (confirm('Are you sure you want to change the status of this history item?')) {
        fetch(`/history/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating status.');
        });
    }
}
</script>
@endsection
