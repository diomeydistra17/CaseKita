<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Minimalist Beige',
                'slug' => 'minimalist-beige',
                'description' => 'Case HP minimalis dengan warna beige elegan.',
                'category' => 'Minimalist',
                'image_url' => 'https://images.unsplash.com/photo-1603313011108-4b4f2e160e7e',
                'price' => 75000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Floral Garden',
                'slug' => 'floral-garden',
                'description' => 'Case HP dengan motif bunga yang cantik.',
                'category' => 'Floral',
                'image_url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f',
                'price' => 85000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Cute Pastel',
                'slug' => 'cute-pastel',
                'description' => 'Case HP bernuansa pastel yang lucu.',
                'category' => 'Cute',
                'image_url' => 'https://images.unsplash.com/photo-1512499617640-c74ae3a79d37',
                'price' => 80000,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Dark Elegance',
                'slug' => 'dark-elegance',
                'description' => 'Case HP dengan tampilan gelap dan elegan.',
                'category' => 'Elegant',
                'image_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9',
                'price' => 90000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Custom Your Name',
                'slug' => 'custom-your-name',
                'description' => 'Case HP yang dapat ditambahkan nama sendiri.',
                'category' => 'Custom',
                'image_url' => 'https://images.unsplash.com/photo-1512499617640-c74ae3a79d37',
                'price' => 100000,
                'stock' => 20,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
