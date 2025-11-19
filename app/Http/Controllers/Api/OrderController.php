<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\Order::with(['user', 'shippingAddress', 'items', 'payment'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|string|exists:users,id',
            'order_number' => 'required|string|unique:orders,order_number',
            'total_amount' => 'required|numeric',
            'shipping_cost' => 'required|numeric',
            'status' => 'in:pending,paid,packed,shipped,delivered,canceled',
            'payment_method' => 'required|in:qris,bank_transfer,ewallet',
            'shipping_address_id' => 'nullable|string|exists:shipping_addresses,id',
        ]);
        $order = \App\Models\Order::create($validated);
        return response()->json($order, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = \App\Models\Order::with(['user', 'shippingAddress', 'items', 'payment'])->findOrFail($id);
        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'sometimes|required|string|exists:users,id',
            'order_number' => 'sometimes|required|string|unique:orders,order_number,' . $id,
            'total_amount' => 'sometimes|required|numeric',
            'shipping_cost' => 'sometimes|required|numeric',
            'status' => 'sometimes|in:pending,paid,packed,shipped,delivered,canceled',
            'payment_method' => 'sometimes|in:qris,bank_transfer,ewallet',
            'shipping_address_id' => 'nullable|string|exists:shipping_addresses,id',
        ]);
        $order->update($validated);
        return response()->json($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->delete();
        return response()->json(['message' => 'Order deleted']);
    }
}
