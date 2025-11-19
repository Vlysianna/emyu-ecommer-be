<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\ProductVariant::with('product')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|string|exists:products,id',
            'size' => 'required|string|max:20',
            'stock' => 'required|integer',
        ]);
        $variant = \App\Models\ProductVariant::create($validated);
        return response()->json($variant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $variant = \App\Models\ProductVariant::with('product')->findOrFail($id);
        return response()->json($variant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $variant = \App\Models\ProductVariant::findOrFail($id);
        $validated = $request->validate([
            'product_id' => 'sometimes|required|string|exists:products,id',
            'size' => 'sometimes|required|string|max:20',
            'stock' => 'sometimes|required|integer',
        ]);
        $variant->update($validated);
        return response()->json($variant);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $variant = \App\Models\ProductVariant::findOrFail($id);
        $variant->delete();
        return response()->json(['message' => 'Product variant deleted']);
    }
}
