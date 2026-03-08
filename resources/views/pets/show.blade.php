@extends('layouts.app')

@section('title', $pet['name'] ?? 'Pet')

@section('content')
<p class="mb-3"><a href="{{ route('pets.index') }}" class="text-decoration-none">← Back to list</a></p>
<h1 class="mb-4">{{ $pet['name'] ?? '—' }}</h1>
<div class="card mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Status:</strong> {{ $pet['status'] ?? '—' }}</p>
        @if (!empty($pet['category']['name']))
            <p class="mb-0"><strong>Category:</strong> {{ $pet['category']['name'] }}</p>
        @endif
    </div>
</div>
@if (!empty($photos))
    <h2 class="h5 mb-3">Photos</h2>
    <div class="d-flex flex-wrap gap-3 mb-4">
        @foreach ($photos as $photo)
            <img src="{{ $photo['url'] }}" alt="" class="img-fluid rounded" style="max-width: 200px; display: block;" onerror="this.onerror=null; this.style.display='none';">
        @endforeach
    </div>
@else
    <p class="text-muted mb-4">No photos yet. Add one when <a href="{{ route('pets.edit', $pet['id']) }}">editing</a> the pet.</p>
@endif
<p><a href="{{ route('pets.edit', $pet['id']) }}" class="btn btn-outline-secondary">Edit</a></p>
@endsection
