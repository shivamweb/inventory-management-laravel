@extends('layout')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Manage Materials</h2>
        <div class="actions">
            <a href="{{ route('materials.create') }}" class="btn btn-secondary">+ Add Material</a>
            <a href="{{ route('inwards.create') }}" class="btn btn-primary">+ Add Inward/Outward</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Material</th>
                <th>Opening Balance</th>
                <th>Current Balance</th>
                <th style="width:220px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materials as $material)
                @php
                    // withSum returns null if there are no inward rows; coerce to 0.
                    $current = (float) $material->opening_balance + (float) ($material->inwards_total ?? 0);
                @endphp
                <tr>
                    <td>{{ $material->category?->name ?? '—' }}</td>
                    <td>{{ $material->name }}</td>
                    <td>{{ number_format($material->opening_balance, 2) }}</td>
                    <td class="{{ $current < 0 ? 'neg' : 'pos' }}">{{ number_format($current, 2) }}</td>
                    <td class="row-actions actions">
                        {{-- Edit only touches material basic details, not inward rows (per spec). --}}
                        <a href="{{ route('materials.edit', $material) }}" class="btn btn-secondary btn-sm">Edit</a>
                        {{-- Soft delete (per spec). --}}
                        <form action="{{ route('materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Soft delete this material?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No materials yet. Add a category first, then a material.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
