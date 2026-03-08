@extends('layouts.app')

@section('title', 'Add pet')

@section('content')
<p class="mb-3"><a href="{{ route('pets.index') }}" class="text-decoration-none">← Back to list</a></p>
<h1 class="mb-4">Add pet</h1>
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
        <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">—</option>
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>available</option>
                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>pending</option>
                    <option value="sold" {{ old('status') === 'sold' ? 'selected' : '' }}>sold</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="category_name" class="form-label">Category name</label>
                <input type="text" id="category_name" name="category[name]" class="form-control" value="{{ old('category.name') }}">
            </div>
            <hr class="my-4">
            <h2 class="h6 mb-2">Photos</h2>
            <p class="text-muted small mb-2">No photos yet. Add one below (optional). After saving you can add or remove more in Edit.</p>
            <div class="mb-3">
                <label for="image" class="form-label">Add photo</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection
