<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Product::with('category');

        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->input('title') . '%');
        }

        if ($request->has('price')) {
            $query->where('price', $request->input('price'));
        }

        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }

        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }

        if ($request->has('categoryId')) {
            $query->where('category_id', $request->input('categoryId'));
        }

        if ($request->has('offset')) {
            $query->skip((int) $request->input('offset'));
        }

        if ($request->has('limit')) {
            $query->take((int) $request->input('limit'));
        }

        return \App\Http\Resources\ProductResource::collection($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'categoryId' => 'required|integer|exists:categories,id',
            'images' => 'required|array',
            'images.*' => 'required|url',
        ]);

        $validated['category_id'] = $validated['categoryId'];
        unset($validated['categoryId']);

        $product = \App\Models\Product::create($validated);
        $product->load('category');

        return new \App\Http\Resources\ProductResource($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = \App\Models\Product::with('category')->findOrFail($id);
        return new \App\Http\Resources\ProductResource($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'sometimes|required|string',
            'categoryId' => 'sometimes|required|integer|exists:categories,id',
            'images' => 'sometimes|required|array',
            'images.*' => 'sometimes|required|url',
        ]);

        if (isset($validated['categoryId'])) {
            $validated['category_id'] = $validated['categoryId'];
            unset($validated['categoryId']);
        }

        $product->update($validated);
        $product->load('category');

        return new \App\Http\Resources\ProductResource($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();

        return response()->json(true);
    }
}
