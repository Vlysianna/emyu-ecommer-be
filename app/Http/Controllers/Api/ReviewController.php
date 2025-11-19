<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\Review::with(['user', 'product'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|string|exists:users,id',
            'product_id' => 'required|string|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string',
        ]);
        $review = \App\Models\Review::create($validated);
        return response()->json($review, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $review = \App\Models\Review::with(['user', 'product'])->findOrFail($id);
        return response()->json($review);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $review = \App\Models\Review::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'sometimes|required|string|exists:users,id',
            'product_id' => 'sometimes|required|string|exists:products,id',
            'rating' => 'sometimes|required|integer|between:1,5',
            'comment' => 'nullable|string',
        ]);
        $review->update($validated);
        return response()->json($review);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $review = \App\Models\Review::findOrFail($id);
        $review->delete();
        return response()->json(['message' => 'Review deleted']);
    }
}
