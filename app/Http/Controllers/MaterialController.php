<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    /**
     * Display inventory.
     */
    public function index(Request $request)
    {
        $query = Material::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('material_code', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('quantity_on_hand', '<=', 'reorder_level');
        }

        $materials = $query->latest()->paginate(10)->withQueryString();

        $totalMaterials = Material::count();

        $lowStockCount = Material::whereColumn(
            'quantity_on_hand',
            '<=',
            'reorder_level'
        )->count();

        return view('materials.index', compact(
            'materials',
            'totalMaterials',
            'lowStockCount'
        ));
    }

    /**
     * Display material registration form.
     */
    public function create()
    {
        return view('materials.create');
    }

    /**
     * Register a new material.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'unit' => 'required|string|max:50',

            'quantity_on_hand' => 'required|numeric|min:0',

            'reorder_level' => 'required|numeric|min:0',

            'unit_cost' => 'required|numeric|min:0',

            'supplier' => 'nullable|string|max:255',
        ]);

        do {
            $materialCode = 'MAT-' . strtoupper(Str::random(6));
        } while (Material::where('material_code', $materialCode)->exists());

        $validated['material_code'] = $materialCode;

        Material::create($validated);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material registered successfully.');
    }

    /**
     * Display material details.
     */
    public function show(Material $material)
    {
        $material->load('usages.order');

        return view('materials.show', compact('material'));
    }

    /**
     * Display material editing form.
     */
    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    /**
     * Update material information.
     */
    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'unit' => 'required|string|max:50',

            'reorder_level' => 'required|numeric|min:0',

            'unit_cost' => 'required|numeric|min:0',

            'supplier' => 'nullable|string|max:255',
        ]);

        // Stock changes must be recorded through inventory adjustments,
        // not by editing the material information form.
        $material->update($validated);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material information updated successfully.');
    }

    /**
     * Delete a material.
     */
    public function destroy(Material $material)
    {
        if ($material->usages()->exists()) {
            return redirect()
                ->route('materials.index')
                ->with('error', 'This material cannot be deleted because it has usage records.');
        }

        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material deleted successfully.');
    }
}