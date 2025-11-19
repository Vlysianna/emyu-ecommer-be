<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\CartItem::with(['cart', 'productVariant'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cart_id' => 'required|string|exists:carts,id',
            'product_variant_id' => 'required|string|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'custom_name' => 'nullable|string|max:50',
            'custom_number' => 'nullable|string|max:5',
        ]);
        $item = \App\Models\CartItem::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = \App\Models\CartItem::with(['cart', 'productVariant'])->findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = \App\Models\CartItem::findOrFail($id);
        $validated = $request->validate([
            'cart_id' => 'sometimes|required|string|exists:carts,id',
            'product_variant_id' => 'sometimes|required|string|exists:product_variants,id',
            'quantity' => 'sometimes|required|integer|min:1',
            'custom_name' => 'nullable|string|max:50',
            'custom_number' => 'nullable|string|max:5',
        ]);
        $item->update($validated);
        return response()->json($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = \App\Models\CartItem::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Cart item deleted']);
    }
}
