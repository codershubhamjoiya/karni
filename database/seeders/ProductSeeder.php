<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Fashion', 'slug' => 'fashion', 'status' => true],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Get vendor users
        $vendors = User::where('role', 'vendor')->get();
        if ($vendors->isEmpty()) {
            $vendors = User::where('role', 'seller')->get();
        }

        // Fashion products only
        $products = [
            [
                'name' => 'Premium Stainless Steel Watch',
                'description' => 'Elegant stainless steel watch with leather strap, water resistant up to 50m, perfect for daily wear.',
                'price' => 3499,
                'stock' => 30,
                'category_slug' => 'fashion',
                'image' => 'fashion-watch.jpg',
            ],
            [
                'name' => 'Cotton T-Shirt Pack',
                'description' => 'Pack of 3 premium quality 100% cotton t-shirts in various colors. Comfortable and durable.',
                'price' => 999,
                'stock' => 150,
                'category_slug' => 'fashion',
                'image' => 'fashion-tshirt.jpg',
            ],
            [
                'name' => 'Classic Blue Denim Jeans',
                'description' => 'High-quality denim jeans with comfortable fit, perfect for casual wear. Available in multiple sizes.',
                'price' => 1499,
                'stock' => 75,
                'category_slug' => 'fashion',
                'image' => 'fashion-jeans.jpg',
            ],
            [
                'name' => 'Leather Crossbody Bag',
                'description' => 'Stylish genuine leather crossbody bag with adjustable strap, perfect for travel and everyday use.',
                'price' => 2999,
                'stock' => 40,
                'category_slug' => 'fashion',
                'image' => 'fashion-bag.jpg',
            ],
            [
                'name' => 'Sports Running Shoes',
                'description' => 'Comfortable and durable running shoes with cushioned sole, perfect for gym and outdoor activities.',
                'price' => 2499,
                'stock' => 60,
                'category_slug' => 'fashion',
                'image' => 'fashion-shoes.jpg',
            ],
            [
                'name' => 'Woolen Winter Sweater',
                'description' => 'Cozy 100% wool sweater perfect for winter, available in multiple colors and sizes.',
                'price' => 1799,
                'stock' => 50,
                'category_slug' => 'fashion',
                'image' => 'fashion-sweater.jpg',
            ],
            [
                'name' => 'Silk Scarves Collection',
                'description' => 'Beautiful silk scarves with premium quality, perfect for adding style to any outfit.',
                'price' => 1299,
                'stock' => 100,
                'category_slug' => 'fashion',
                'image' => 'fashion-scarf.jpg',
            ],
            [
                'name' => 'Sunglasses UV Protection',
                'description' => 'Stylish sunglasses with 100% UV protection, perfect for summer and outdoor activities.',
                'price' => 1899,
                'stock' => 85,
                'category_slug' => 'fashion',
                'image' => 'fashion-sunglasses.jpg',
            ],
        ];

        // Create products
        foreach ($products as $productData) {
            $categorySlug = $productData['category_slug'];
            $category = Category::where('slug', $categorySlug)->first();
            
            if (!$category) {
                continue;
            }

            $vendor = $vendors->random() ?? User::first();

            Product::firstOrCreate(
                ['name' => $productData['name'], 'vendor_id' => $vendor->id],
                [
                    'category_id' => $category->id,
                    'vendor_id' => $vendor->id,
                    'slug' => Str::slug($productData['name']),
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'image' => $productData['image'],
                    'status' => true,
                ]
            );
        }

        $this->command->info('Fashion products seeded successfully!');
    }
}
