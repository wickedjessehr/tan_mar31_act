<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    public function index(): Response
    {
        $inventories = Inventory::with('product.supplier')->paginate(10);

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
        ]);
    }

    public function create(): Response
    {
        $products = Product::select('id', 'name', 'sku')->get();

        return Inertia::render('Inventories/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id|unique:inventories',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'reorder_level' => 'required|integer|min:0',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index');
    }

    public function edit(Inventory $inventory): Response
    {
        $products = Product::select('id', 'name', 'sku')->get();

        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
            'products' => $products,
        ]);
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id|unique:inventories,product_id,' . $inventory->id,
            'quantity' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'reorder_level' => 'required|integer|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index');
    }

    public function publicApi(){
        $inventories = Inventory::with('product:id,name,sku')->latest()->take(12)->get([
            'id',
            'product_id',
            'quantity',
            'location',
            'reorder_level',
        ]);
        return response()->json([
            'success' => true,
            'data' => $inventories,
            'count' => $inventories->count()
        ]);
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()->route('inventories.index');
    }
}

