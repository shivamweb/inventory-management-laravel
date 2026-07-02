@extends('layout')

@section('content')
<div class="card">
    <h2>Add Inward / Outward Entry</h2>
    <p class="muted">Use a negative quantity (e.g. -3) to record outward (removal).</p>
    <form action="{{ route('inwards.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <label for="category_id">Material Category <span class="required">*</span></label>
            {{-- Dropdown populated from the categories master. --}}
            <select id="category_id" name="category_id" required>
                <option value="">-- Select a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <label for="material_id">Material Name <span class="required">*</span></label>
            {{-- Materials load dynamically once a category is chosen (see script below). --}}
            <select id="material_id" name="material_id" required>
                <option value="">-- Select a category first --</option>
            </select>
        </div>

        <div class="form-row">
            <label for="date">Date <span class="required">*</span></label>
            {{-- HTML5 date input renders a native calendar in modern browsers. --}}
            <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
        </div>

        <div class="form-row">
            <label for="quantity">Quantity <span class="required">*</span></label>
            {{-- No min attribute: negative values are allowed. step=0.01 caps decimals. --}}
            <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" required step="0.01">
        </div>

        <div class="actions" style="margin-top:16px;">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('inwards.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // Load the material list for the selected category via the JSON endpoint,
    // then repopulate the material dropdown. Preserves the previously chosen
    // material (from "old" input) if it still belongs to the new category.
    const categorySelect = document.getElementById('category_id');
    const materialSelect = document.getElementById('material_id');
    const previousMaterialId = @json(old('material_id'));

    async function refreshMaterials() {
        const catId = categorySelect.value;
        materialSelect.innerHTML = '<option value="">-- Select a material --</option>';
        if (!catId) return;

        const url = "{{ url('/api/categories') }}" + "/" + catId + "/materials";
        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            const materials = await response.json();
            for (const m of materials) {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = m.name;
                if (previousMaterialId && String(previousMaterialId) === String(m.id)) {
                    opt.selected = true;
                }
                materialSelect.appendChild(opt);
            }
        } catch (e) {
            // Fail silently; the user can retry by re-selecting the category.
        }
    }

    categorySelect.addEventListener('change', refreshMaterials);
    // If the form was re-rendered with an old category, load its materials now.
    if (categorySelect.value) { refreshMaterials(); }
</script>
@endsection
