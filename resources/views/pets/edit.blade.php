@extends('layouts.app')

@section('title', 'Edit ' . ($pet['name'] ?? 'pet'))

@section('content')
<p class="mb-3"><a href="{{ route('pets.index') }}" class="text-decoration-none">← Back to list</a></p>
<h1 class="mb-4">Edit: {{ $pet['name'] ?? '—' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('pets.update', $pet['id']) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $pet['name'] ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">—</option>
                    @foreach (['available', 'pending', 'sold'] as $s)
                        <option value="{{ $s }}" {{ old('status', $pet['status'] ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="category_name" class="form-label">Category name</label>
                <input type="text" id="category_name" name="category[name]" class="form-control" value="{{ old('category.name', $pet['category']['name'] ?? '') }}">
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <h2 class="h5 mb-3">Photos</h2>
        @if (!empty($photos))
            <p class="text-muted small mb-2">Current photos</p>
            <div class="d-flex flex-wrap gap-3 mb-4">
                @foreach ($photos as $photo)
                    <div>
                        <img src="{{ $photo['url'] }}" alt="" class="img-fluid rounded" style="max-width: 120px; display: block;" onerror="this.onerror=null; this.style.display='none';">
                        <form action="{{ route('pets.photos.destroy', $pet['id']) }}" method="POST" class="mt-1">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="path" value="{{ $photo['path'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this photo?');">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted small mb-3">No photos yet.</p>
        @endif
        <form action="{{ route('pets.photos.store', $pet['id']) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-end gap-2">
            @csrf
            <div class="flex-grow-1" style="min-width: 200px;">
                <label for="image" class="form-label small mb-0">Add photo</label>
                <input type="file" id="image" name="image" class="form-control form-control-sm" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Upload</button>
        </form>
    </div>
</div>
@endsection
