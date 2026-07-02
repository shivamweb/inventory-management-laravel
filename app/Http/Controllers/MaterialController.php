<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Full CRUD for materials. The manage page lives in a separate controller so
// this file stays focused on Add / Update flows for the basic material record.
class MaterialController extends Controller
{
    // Display: simple list used mostly as a helper; the "manage" page is the
    // richer listing that also shows current balance.
    public function index(): View
    {
        $materials = Material::with('category')->orderBy('name')->get();
        return view('materials.index', compact('materials'));
    }

    // Show the "Add material" form. Categories are passed in for the dropdown.
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('materials.create', compact('categories'));
    }

    // Add: validate + insert. The auto-incrementing id becomes the internal material id.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id'     => ['required', 'exists:categories,id'],
            // Material name must be alpha-numeric (letters, digits, spaces allowed).
            'name'            => ['required', 'string', 'max:150', 'regex:/^[A-Za-z0-9 ]+$/'],
            // Opening balance: floating point with at most 2 decimal digits.
            'opening_balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
        ], [
            'name.regex'            => 'Material name must be alphanumeric (letters, digits and spaces only).',
            'opening_balance.regex' => 'Opening balance must have at most 2 digits after the decimal point.',
        ]);

        Material::create($data);

        return redirect()->route('materials.index')->with('status', 'Material added.');
    }

    // Show the "Edit material" form. As per spec this only edits basic details, not inward rows.
    public function edit(Material $material): View
    {
        $categories = Category::orderBy('name')->get();
        return view('materials.edit', compact('material', 'categories'));
    }

    // Update: validate + save the basic material fields.
    public function update(Request $request, Material $material): RedirectResponse
    {
        $data = $request->validate([
            'category_id'     => ['required', 'exists:categories,id'],
            'name'            => ['required', 'string', 'max:150', 'regex:/^[A-Za-z0-9 ]+$/'],
            'opening_balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
        ], [
            'name.regex'            => 'Material name must be alphanumeric (letters, digits and spaces only).',
            'opening_balance.regex' => 'Opening balance must have at most 2 digits after the decimal point.',
        ]);

        $material->update($data);

        return redirect()->route('materials.index')->with('status', 'Material updated.');
    }

    // Delete: soft delete (per spec, the manage page's delete option is a soft delete).
    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();
        return redirect()->route('materials.index')->with('status', 'Material deleted.');
    }
}
