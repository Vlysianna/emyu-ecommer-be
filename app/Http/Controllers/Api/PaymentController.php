<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\Payment::with('order')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string|exists:orders,id',
            'payment_status' => 'in:unpaid,paid,expired',
            'payment_code' => 'nullable|string|max:100',
            'paid_at' => 'nullable|date',
        ]);
        $payment = \App\Models\Payment::create($validated);
        return response()->json($payment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = \App\Models\Payment::with('order')->findOrFail($id);
        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        $validated = $request->validate([
            'order_id' => 'sometimes|required|string|exists:orders,id',
            'payment_status' => 'sometimes|in:unpaid,paid,expired',
            'payment_code' => 'nullable|string|max:100',
            'paid_at' => 'nullable|date',
        ]);
        $payment->update($validated);
        return response()->json($payment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        $payment->delete();
        return response()->json(['message' => 'Payment deleted']);
    }
}
