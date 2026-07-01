<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Keep Test User
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        Log::info("Iniciando la semilla de base de datos...");

        try {
            $response = Http::withoutVerifying()->timeout(10)->get('https://api.escuelajs.co/api/v1/products', [
                'offset' => 0,
                'limit' => 60
            ]);

            if ($response->successful()) {
                $productsData = $response->json();
                Log::info("API consumida con éxito. Obtenidos " . count($productsData) . " productos.");

                foreach ($productsData as $prodData) {
                    if (empty($prodData['id']) || empty($prodData['category']) || empty($prodData['title'])) {
                        continue;
                    }

                    $catData = $prodData['category'];

                    $category = \App\Models\Category::find($catData['id']);
                    if (!$category) {
                        $category = new \App\Models\Category();
                        $category->id = $catData['id'];
                        $category->name = $catData['name'] ?? 'Categoría ' . $catData['id'];
                        
                        $catImage = $catData['image'] ?? '';
                        if (is_string($catImage)) {
                            $catImage = trim($catImage, '[]"\' ');
                        }
                        $category->image = filter_var($catImage, FILTER_VALIDATE_URL) 
                            ? $catImage 
                            : 'https://placehold.co/600x400?text=' . urlencode($catData['name'] ?? 'Categoria');
                        $category->save();
                    }

                    $product = \App\Models\Product::find($prodData['id']);
                    if (!$product) {
                        $product = new \App\Models\Product();
                        $product->id = $prodData['id'];
                        $product->title = $prodData['title'];
                        $product->price = (float) ($prodData['price'] ?? 0);
                        $product->description = $prodData['description'] ?? '';
                        $product->category_id = $category->id;
                        $cleanedImages = [];
                        if (!empty($prodData['images']) && is_array($prodData['images'])) {
                            foreach ($prodData['images'] as $img) {
                                if (is_string($img)) {
                                    $img = trim($img, '[]"\' ');
                                    if (filter_var($img, FILTER_VALIDATE_URL)) {
                                        $cleanedImages[] = $img;
                                    }
                                }
                            }
                        }

                        if (empty($cleanedImages)) {
                            $cleanedImages[] = 'https://placehold.co/600x400?text=' . urlencode($product->title);
                        }

                        $product->images = $cleanedImages;
                        $product->save();
                    }
                }

                Log::info("Base de datos poblada dinámicamente desde Platzi Fake Store API exitosamente.");
                return;
            }
        } catch (\Exception $e) {
            Log::warning("Error al consumir la API " . $e->getMessage());
        }

        Log::warning("No se pudo consumir la API. Usando datos estáticos de respaldo.");

        $clothes = \App\Models\Category::firstOrCreate(
            ['name' => 'Ropa y Accesorios'],
            ['image' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=640']
        );

        $electronics = \App\Models\Category::firstOrCreate(
            ['name' => 'Electrónica'],
            ['image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=640']
        );

        $furniture = \App\Models\Category::firstOrCreate(
            ['name' => 'Muebles y Hogar'],
            ['image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=640']
        );

        \App\Models\Product::firstOrCreate(
            ['title' => 'Chaqueta de Mezclilla Ajustada'],
            [
                'price' => 59.99,
                'description' => 'Chaqueta clásica de mezclilla ligera para hombre, corte ajustado.',
                'category_id' => $clothes->id,
                'images' => ['https://images.unsplash.com/photo-1551028719-00167b16eac5?w=640']
            ]
        );

        \App\Models\Product::firstOrCreate(
            ['title' => 'Auriculares con Cancelación de Ruido'],
            [
                'price' => 199.99,
                'description' => 'Auriculares inalámbricos circumaurales con cancelación activa de ruido.',
                'category_id' => $electronics->id,
                'images' => ['https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=640']
            ]
        );

        \App\Models\Product::firstOrCreate(
            ['title' => 'Silla de Escritorio Ergonómica'],
            [
                'price' => 149.00,
                'description' => 'Silla ergonómica de oficina con soporte lumbar ajustable.',
                'category_id' => $furniture->id,
                'images' => ['https://images.unsplash.com/photo-1505797149-43b0069ec26b?w=640']
            ]
        );
    }
}
