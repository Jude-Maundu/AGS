<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Part;
use App\Models\PartCategory;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PartController extends Controller
{
    public function index(): View
    {
        $parts = Part::with(['category', 'supplier'])->paginate(15);
        return view('admin.parts.index', compact('parts'));
    }

    public function create(): View
    {
        $categories = PartCategory::all();
        $suppliers = Supplier::all();
        return view('admin.parts.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'part_number' => 'required|string|unique:parts',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:part_categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'manufacturer' => 'nullable|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'reorder_point' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        Part::create($validated);

        return redirect()->route('admin.parts.index')->with('success', 'Part added successfully');
    }

    public function show(Part $part): View
    {
        $part->load('category', 'supplier');
        return view('admin.parts.show', compact('part'));
    }

    public function edit(Part $part): View
    {
        $categories = PartCategory::all();
        $suppliers = Supplier::all();
        return view('admin.parts.edit', compact('part', 'categories', 'suppliers'));
    }

    public function update(Request $request, Part $part): RedirectResponse
    {
        $validated = $request->validate([
            'part_number' => 'required|string|unique:parts,part_number,' . $part->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:part_categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'manufacturer' => 'nullable|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'nullable|integer|min:0',
            'reorder_point' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $part->update($validated);

        return redirect()->route('admin.parts.index')->with('success', 'Part updated successfully');
    }

    public function destroy(Part $part): RedirectResponse
    {
        $part->delete();
        return redirect()->route('admin.parts.index')->with('success', 'Part deleted successfully');
    }
}
