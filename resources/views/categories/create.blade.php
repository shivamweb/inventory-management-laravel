@extends('layout')

@section('content')
<div class="card">
    <h2>Add Category</h2>
    {{-- Add form: POSTs to categories.store. --}}
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <label for="name">Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100">
        </div>
        <div class="actions" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
