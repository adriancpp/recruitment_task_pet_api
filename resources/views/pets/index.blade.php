@extends('layouts.app')

@section('title', 'Pets')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0">Pets</h1>
    <a href="{{ route('pets.create') }}" class="btn btn-primary">Add pet</a>
</div>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <span class="text-muted me-1">Status:</span>
    <div class="btn-group btn-group-sm" role="group">
        <a href="{{ route('pets.index', ['status' => 'available']) }}" class="btn {{ ($currentStatus ?? '') === 'available' ? 'btn-primary' : 'btn-outline-primary' }}">available</a>
        <a href="{{ route('pets.index', ['status' => 'pending']) }}" class="btn {{ ($currentStatus ?? '') === 'pending' ? 'btn-primary' : 'btn-outline-primary' }}">pending</a>
        <a href="{{ route('pets.index', ['status' => 'sold']) }}" class="btn {{ ($currentStatus ?? '') === 'sold' ? 'btn-primary' : 'btn-outline-primary' }}">sold</a>
        <a href="{{ route('pets.index', ['status' => 'available,pending,sold']) }}" class="btn {{ ($currentStatus ?? '') === 'available,pending,sold' ? 'btn-primary' : 'btn-outline-primary' }}">all</a>
    </div>
</div>
<div class="mb-3">
    <label for="pet-search" class="form-label">Search by name</label>
    <input type="text" id="pet-search" class="form-control" placeholder="Type to filter..." autocomplete="off">
</div>
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Category</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pets as $pet)
                <tr class="pet-row" data-name="{{ strtolower($pet['name'] ?? '') }}">
                    <td>{{ $pet['name'] ?? '—' }}</td>
                    <td>{{ $pet['status'] ?? '—' }}</td>
                    <td>{{ $pet['category']['name'] ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('pets.show', $pet['id']) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <a href="{{ route('pets.edit', $pet['id']) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('pets.destroy', $pet['id']) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this pet?');">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">No pets found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var search = document.getElementById('pet-search');
    var rows = document.querySelectorAll('.pet-row');
    if (!search || !rows.length) return;
    var tbody = rows[0].closest('tbody');
    var noResults = document.createElement('tr');
    noResults.className = 'd-none table-light';
    noResults.innerHTML = '<td colspan="4" class="text-muted">No matching pets.</td>';
    tbody.appendChild(noResults);
    search.addEventListener('input', function() {
        var q = this.value.trim().toLowerCase();
        var visible = 0;
        rows.forEach(function(row) {
            var name = row.getAttribute('data-name') || '';
            var show = !q || name.indexOf(q) !== -1;
            row.classList.toggle('d-none', !show);
            if (show) visible++;
        });
        noResults.classList.toggle('d-none', visible > 0 || !q);
    });
})();
</script>
@endpush
