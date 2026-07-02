<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Full CRUD for the "category" master table. Supports Display, Add, Update, Delete.
class CategoryController extends Controller
{
    // Display: list all (non-soft-deleted) categories.
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    // Show the "Add" form.
    public function create(): View
    {
        return view('categories.create');
    }

    // Add: validate + insert a new category row.
    public function store(Request $request): RedirectResponse
    {
        // Category name is mandatory and must be unique across the master.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('status', 'Category added.');
    }

    // Show the "Update" form pre-filled with the current values.
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // Update: validate + save.
    public function update(Request $request, Category $category): RedirectResponse
    {
        // Ignore the current row when checking uniqueness so the same name may be resubmitted.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('status', 'Category updated.');
    }

    // Delete: soft delete so historical materials/inwards still resolve their category name.
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return redirect()->route('categories.index')->with('status', 'Category deleted.');
    }
}
