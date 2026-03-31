<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): Response|\Illuminate\Http\JsonResponse
    {
        $products = Product::with('supplier', 'inventory')->paginate(10);

        if ($request->expectsJson() || str_starts_with($request->path(), 'api/')) {
            return response()->json($products);
        }

        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    public function create(): Response
    {
        $suppliers = Supplier::select('id', 'name')->get();

        return Inertia::render('Products/Create', [
            'suppliers' => $suppliers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sku' => 'required|string|max:100|unique:products',
        ]);

        Product::create($validated);

        return redirect()->route('products.index');
    }

    public function show(Request $request, Product $product): Response|\Illuminate\Http\JsonResponse
    {
        $product->load('supplier', 'inventory');

        if ($request->expectsJson() || str_starts_with($request->path(), 'api/')) {
            return response()->json($product);
        }

        return Inertia::render('Products/Show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product): Response
    {
        $suppliers = Supplier::select('id', 'name')->get();

        return Inertia::render('Products/Edit', [
            'product' => $product,
            'suppliers' => $suppliers,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
        ]);

        $product->update($validated);

        return redirect()->route('products.index');
    }

    public function publicApi(){
        $products = Product::with('supplier:id,name')->latest()->take(12)->get([
            'id',
            'name',
            'sku',
            'price',
        ]);
        return response()->json([
            'success' => true,
            'data' => $products,
            'count' => $products->count()
        ]);
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}

