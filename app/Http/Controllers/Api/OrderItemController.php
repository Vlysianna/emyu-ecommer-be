<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\OrderItem::with(['order', 'productVariant'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string|exists:orders,id',
            'product_variant_id' => 'required|string|exists:product_variants,id',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'custom_name' => 'nullable|string|max:50',
            'custom_number' => 'nullable|string|max:5',
        ]);
        $item = \App\Models\OrderItem::create($validated);
        return response()->json($item, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = \App\Models\OrderItem::with(['order', 'productVariant'])->findOrFail($id);
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = \App\Models\OrderItem::findOrFail($id);
        $validated = $request->validate([
            'order_id' => 'sometimes|required|string|exists:orders,id',
            'product_variant_id' => 'sometimes|required|string|exists:product_variants,id',
            'price' => 'sometimes|required|numeric',
            'quantity' => 'sometimes|required|integer',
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
        $item = \App\Models\OrderItem::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Order item deleted']);
    }
}
