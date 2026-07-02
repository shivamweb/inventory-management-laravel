<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\View\View;

// Step 3: manage page. Lists every (non-soft-deleted) material with
// category, opening balance, current balance (opening +/- inwards), and
// edit / delete controls.
class ManageController extends Controller
{
    public function index(): View
    {
        // Eager load the category and precompute the summed inward quantity per
        // material via withSum so the current balance can be shown without an
        // N+1 query pattern.
        $materials = Material::with('category')
            ->withSum('inwards as inwards_total', 'quantity')
            ->orderBy('name')
            ->get();

        return view('manage.index', compact('materials'));
    }
}
