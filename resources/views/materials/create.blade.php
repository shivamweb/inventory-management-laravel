@extends('layout')

@section('content')
<div class="card">
    <h2>Add Material</h2>
    <form action="{{ route('materials.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <label for="category_id">Category <span class="required">*</span></label>
            {{-- Dynamic dropdown populated from the categories master (Step 1.1). --}}
            <select id="category_id" name="category_id" required>
                <option value="">-- Select a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <label for="name">Material Name <span class="required">*</span></label>
            {{-- Pattern in HTML enforces alpha-numeric on the client; server-side regex validates too. --}}
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="150"
                   pattern="[A-Za-z0-9 ]+" title="Letters, digits and spaces only">
        </div>

        <div class="form-row">
            <label for="opening_balance">Opening Balance <span class="required">*</span></label>
            {{-- step=0.01 limits decimal digits to 2 in the browser; server-side regex re-checks. --}}
            <input type="number" id="opening_balance" name="opening_balance" value="{{ old('opening_balance') }}"
                   required step="0.01" min="0">
        </div>

        <div class="actions" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('materials.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
