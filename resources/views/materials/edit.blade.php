@extends('layout')

@section('content')
<div class="card">
    <h2>Edit Material</h2>
    {{-- Per spec: edit basic material details only; inward rows are not editable here. --}}
    <form action="{{ route('materials.update', $material) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label for="category_id">Category <span class="required">*</span></label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $material->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <label for="name">Material Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $material->name) }}" required maxlength="150"
                   pattern="[A-Za-z0-9 ]+" title="Letters, digits and spaces only">
        </div>

        <div class="form-row">
            <label for="opening_balance">Opening Balance <span class="required">*</span></label>
            <input type="number" id="opening_balance" name="opening_balance"
                   value="{{ old('opening_balance', number_format($material->opening_balance, 2, '.', '')) }}"
                   required step="0.01" min="0">
        </div>

        <div class="actions" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('materials.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
