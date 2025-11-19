<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\Cart::with(['user', 'items'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|string|exists:users,id',
        ]);
        $cart = \App\Models\Cart::create($validated);
        return response()->json($cart, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cart = \App\Models\Cart::with(['user', 'items'])->findOrFail($id);
        return response()->json($cart);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cart = \App\Models\Cart::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'sometimes|required|string|exists:users,id',
        ]);
        $cart->update($validated);
        return response()->json($cart);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cart = \App\Models\Cart::findOrFail($id);
        $cart->delete();
        return response()->json(['message' => 'Cart deleted']);
    }
}
