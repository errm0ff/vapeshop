<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Создание категорий
        $categories = [
            [
                'name' => 'Starter Kits',
                'slug' => 'starter-kits',
                'description' => 'Complete vaping kits for beginners',
                'image' => '/images/categories/starter-kits.jpg'
            ],
            [
                'name' => 'Disposable Vapes',
                'slug' => 'disposable-vapes',
                'description' => 'Convenient disposable vaping devices',
                'image' => '/images/categories/disposable-vapes.jpg'
            ],
            [
                'name' => 'E-Liquids',
                'slug' => 'e-liquids',
                'description' => 'Premium quality e-liquids in various flavors',
                'image' => '/images/categories/e-liquids.jpg'
            ],
            [
                'name' => 'POD Systems',
                'slug' => 'pod-systems',
                'description' => 'Modern POD vaping systems',
                'image' => '/images/categories/pod-systems.jpg'
            ],
            [
                'name' => 'Mods & Tanks',
                'slug' => 'mods-tanks',
                'description' => 'Advanced mods and tanks for experienced vapers',
                'image' => '/images/categories/mods-tanks.jpg'
            ],
            [
                'name' => 'Coils & Accessories',
                'slug' => 'coils-accessories',
                'description' => 'Replacement coils and vaping accessories',
                'image' => '/images/categories/coils-accessories.jpg'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Создание продуктов
        $products = [
            // Стартовые наборы
            [
                'name' => 'Vaporesso XROS 3 Starter Kit',
                'slug' => 'vaporesso-xros-3-starter-kit',
                'description' => 'Advanced POD system with adjustable airflow and long-lasting battery',
                'price' => 29.99,
                'sale_price' => 24.99,
                'stock' => 50,
                'image' => '/images/products/xros3.jpg',
                'category_id' => 1,
                'is_featured' => true
            ],
            [
                'name' => 'SMOK Nord 5 Kit',
                'slug' => 'smok-nord-5-kit',
                'description' => 'Powerful POD mod with 80W output and 2000mAh battery',
                'price' => 39.99,
                'stock' => 30,
                'image' => '/images/products/nord5.jpg',
                'category_id' => 1
            ],
            // Одноразовые устройства
            [
                'name' => 'Elf Bar 600 Disposable',
                'slug' => 'elf-bar-600-disposable',
                'description' => 'Popular disposable vape with 600 puffs and various flavors',
                'price' => 5.99,
                'stock' => 100,
                'image' => '/images/products/elfbar.jpg',
                'category_id' => 2,
                'is_featured' => true
            ],
            [
                'name' => 'Lost Mary BM600 Disposable',
                'slug' => 'lost-mary-bm600-disposable',
                'description' => 'Compact disposable device with mesh coil technology',
                'price' => 5.99,
                'stock' => 80,
                'image' => '/images/products/lostmary.jpg',
                'category_id' => 2
            ],
            // Жидкости
            [
                'name' => 'Dinner Lady Lemon Tart E-Liquid',
                'slug' => 'dinner-lady-lemon-tart-e-liquid',
                'description' => 'Award-winning lemon tart flavor, 60ml shortfill',
                'price' => 12.99,
                'sale_price' => 10.99,
                'stock' => 60,
                'image' => '/images/products/dinnerlady.jpg',
                'category_id' => 3
            ],
            // ... добавьте остальные 15-25 продуктов по аналогии
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'sku' => 'VAPE-' . strtoupper(uniqid()),
                'is_active' => true
            ]));
        }
    }
}