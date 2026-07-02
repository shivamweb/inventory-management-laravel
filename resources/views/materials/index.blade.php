@extends('layout')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Materials</h2>
        <a href="{{ route('materials.create') }}" class="btn btn-primary">+ Add Material</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:120px;">Material ID</th>
                <th>Category</th>
                <th>Name</th>
                <th>Opening Balance</th>
                <th style="width:220px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materials as $material)
                <tr>
                    <td>{{ $material->id }}</td>
                    <td>{{ $material->category?->name ?? '—' }}</td>
                    <td>{{ $material->name }}</td>
                    <td>{{ number_format($material->opening_balance, 2) }}</td>
                    <td class="row-actions actions">
                        <a href="{{ route('materials.edit', $material) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Delete this material? This is a soft delete.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No materials yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
