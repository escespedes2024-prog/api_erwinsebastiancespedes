<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Product::with('category');

        // Búsqueda por título
        if ($request->has('title') && !empty($request->input('title'))) {
            $query->where('title', 'like', '%' . $request->input('title') . '%');
        }

        // Filtrado por categoría
        if ($request->has('category_id') && $request->input('category_id') !== 'all') {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filtrado por precio máximo
        if ($request->has('price_max') && !empty($request->input('price_max'))) {
            $query->where('price', '<=', $request->input('price_max'));
        }

        $products = $query->latest()->get();
        $categories = \App\Models\Category::all();

        return view('productos.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('productos.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
            'image' => 'required|url',
        ], [
            'title.required' => 'El título del producto es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un valor numérico.',
            'price.min' => 'El precio no puede ser negativo.',
            'description.required' => 'La descripción es obligatoria.',
            'category_id.required' => 'Debe seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'image.required' => 'La URL de la imagen es obligatoria.',
            'image.url' => 'Debe ingresar una URL de imagen válida (ej: https://ejemplo.com/foto.jpg).',
        ]);

        // Convertir imagen simple a array
        $validated['images'] = [$validated['image']];
        unset($validated['image']);

        \App\Models\Product::create($validated);

        return redirect()->route('productos.index')->with('success', '¡Producto creado exitosamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = \App\Models\Product::with('category')->findOrFail($id);
        return view('productos.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('productos.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, string $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
            'image' => 'required|url',
        ], [
            'title.required' => 'El título del producto es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un valor numérico.',
            'price.min' => 'El precio no puede ser negativo.',
            'description.required' => 'La descripción es obligatoria.',
            'category_id.required' => 'Debe seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'image.required' => 'La URL de la imagen es obligatoria.',
            'image.url' => 'Debe ingresar una URL de imagen válida.',
        ]);

        $validated['images'] = [$validated['image']];
        unset($validated['image']);

        $product->update($validated);

        return redirect()->route('productos.index')->with('success', '¡Producto actualizado exitosamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();

        return redirect()->route('productos.index')->with('success', '¡Producto eliminado exitosamente!');
    }
}
