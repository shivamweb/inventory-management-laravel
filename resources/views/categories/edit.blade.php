@extends('layout')

@section('content')
<div class="card">
    <h2>Edit Category</h2>
    {{-- Update form: PUTs to categories.update, pre-filled with current values. --}}
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100">
        </div>
        <div class="actions" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
