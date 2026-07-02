<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inward;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Handles Step 2 of the task: adding inward / outward movements for a material.
class InwardController extends Controller
{
    // List every recorded inward/outward row (handy for verifying entries).
    public function index(): View
    {
        $inwards = Inward::with(['category', 'material'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('inwards.index', compact('inwards'));
    }

    // Show the "Add inward/outward" form. The category dropdown is populated
    // from the master; the material dropdown is populated dynamically via JS
    // once a category is chosen (see materialsByCategory below).
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('inwards.create', compact('categories'));
    }

    // Persist a new inward/outward row. Quantity may be negative for outward.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            // Material must belong to the chosen category — enforced below after validation.
            'material_id' => ['required', 'exists:materials,id'],
            'date'        => ['required', 'date'],
            // Quantity: floating point with at most 2 decimal digits; negative values allowed.
            'quantity'    => ['required', 'numeric', 'regex:/^-?\d+(\.\d{1,2})?$/'],
        ], [
            'quantity.regex' => 'Quantity must have at most 2 digits after the decimal point.',
        ]);

        // Extra guard: the chosen material must live under the chosen category
        // (protects against tampered form submissions).
        $material = Material::findOrFail($data['material_id']);
        if ((int) $material->category_id !== (int) $data['category_id']) {
            return back()->withErrors(['material_id' => 'Selected material does not belong to the chosen category.'])->withInput();
        }

        Inward::create($data);

        return redirect()->route('inwards.index')->with('status', 'Inward/outward entry saved.');
    }

    // AJAX endpoint used by the create form to load materials for a category
    // without a full page reload.
    public function materialsByCategory(Category $category): JsonResponse
    {
        $materials = $category->materials()->orderBy('name')->get(['id', 'name']);
        return response()->json($materials);
    }
}
