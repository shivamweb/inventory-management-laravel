@extends('layout')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Categories</h2>
        {{-- Link to the Add form. --}}
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Add Category</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:80px;">ID</th>
                <th>Name</th>
                <th style="width:220px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Iterate over every non-deleted category. --}}
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td class="row-actions actions">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary btn-sm">Edit</a>
                        {{-- Soft-delete via a DELETE request; confirm to avoid accidents. --}}
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
