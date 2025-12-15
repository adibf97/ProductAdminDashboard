<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default admin user (password: password)
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Ensure the three main categories exist
        $categories = [
            'Accessories',
            'Electronics',
            'Sports',
        ];

        $categoryIds = [];

        foreach ($categories as $categoryName) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $categoryIds[$categoryName] = $category->id;
        }

        // Dummy products for each category (10 each)
        $productsByCategory = [
            'Accessories' => [
                ['name' => 'Leather Wallet',               'price' => 89.90,  'stock' => 120],
                ['name' => 'Stainless Steel Watch',        'price' => 249.00, 'stock' => 45],
                ['name' => 'Bluetooth Earbuds Case',       'price' => 39.90,  'stock' => 200],
                ['name' => 'Travel Backpack 25L',          'price' => 159.00, 'stock' => 60],
                ['name' => 'Sunglasses Polarized',         'price' => 129.00, 'stock' => 80],
                ['name' => 'Leather Belt',                 'price' => 59.90,  'stock' => 150],
                ['name' => 'Laptop Sleeve 15-inch',        'price' => 79.00,  'stock' => 75],
                ['name' => 'Portable Key Organizer',       'price' => 29.90,  'stock' => 180],
                ['name' => 'Reusable Water Bottle 1L',     'price' => 49.00,  'stock' => 140],
                ['name' => 'Mini Travel Umbrella',         'price' => 35.00,  'stock' => 100],
            ],
            'Electronics' => [
                ['name' => 'Wireless Noise-Cancelling Headphones', 'price' => 599.00, 'stock' => 35],
                ['name' => '4K Action Camera',                     'price' => 429.00, 'stock' => 25],
                ['name' => 'Bluetooth Soundbar',                   'price' => 349.00, 'stock' => 40],
                ['name' => 'Portable Power Bank 20,000mAh',        'price' => 129.00, 'stock' => 90],
                ['name' => 'Smart Home Plug (2-Pack)',             'price' => 99.00,  'stock' => 110],
                ['name' => 'USB-C Hub 7-in-1',                     'price' => 159.00, 'stock' => 70],
                ['name' => 'Wireless Charging Pad',                'price' => 89.00,  'stock' => 85],
                ['name' => 'Mechanical Keyboard RGB',              'price' => 289.00, 'stock' => 50],
                ['name' => '1080p Webcam',                         'price' => 179.00, 'stock' => 55],
                ['name' => 'External SSD 1TB',                     'price' => 449.00, 'stock' => 30],
            ],
            'Sports' => [
                ['name' => 'Running Shoes Men',          'price' => 299.00, 'stock' => 60],
                ['name' => 'Yoga Mat Non-Slip',          'price' => 89.90,  'stock' => 100],
                ['name' => 'Adjustable Dumbbell Set',    'price' => 399.00, 'stock' => 25],
                ['name' => 'Football Size 5',            'price' => 79.00,  'stock' => 80],
                ['name' => 'Cycling Helmet',             'price' => 189.00, 'stock' => 40],
                ['name' => 'Fitness Resistance Bands',   'price' => 59.90,  'stock' => 150],
                ['name' => 'Tennis Racket',              'price' => 219.00, 'stock' => 35],
                ['name' => 'Basketball Outdoor',         'price' => 99.00,  'stock' => 70],
                ['name' => 'Fitness Tracker Wristband',  'price' => 159.00, 'stock' => 45],
                ['name' => 'Sports Duffel Bag',          'price' => 129.00, 'stock' => 55],
            ],
        ];

        foreach ($productsByCategory as $categoryName => $products) {
            $categoryId = $categoryIds[$categoryName] ?? null;

            if (! $categoryId) {
                continue;
            }

            foreach ($products as $productData) {
                Product::updateOrCreate(
                    [
                        'name'        => $productData['name'],
                        'category_id' => $categoryId,
                    ],
                    [
                        'description' => $productData['name'],
                        'price'       => $productData['price'],
                        'stock'       => $productData['stock'],
                        'enabled'     => true,
                    ]
                );
            }
        }
    }
}
