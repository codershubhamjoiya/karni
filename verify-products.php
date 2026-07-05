<?php

// Quick verification of seeded products
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\Product;
use App\Models\Category;

echo "\n";
echo "════════════════════════════════════════════════════════════════\n";
echo "                    PRODUCTS ADDED TO DATABASE                 \n";
echo "════════════════════════════════════════════════════════════════\n\n";

$categories = Category::all();
foreach ($categories as $category) {
    $products = $category->products()->get();
    
    if ($products->count() > 0) {
        echo "📦 Category: {$category->name}\n";
        echo str_repeat("─", 60) . "\n";
        
        foreach ($products as $product) {
            echo sprintf(
                "  ├─ %-35s | ₹%7.2f | Stock: %3d\n",
                substr($product->name, 0, 33),
                $product->price,
                $product->stock
            );
            echo sprintf("  │  └─ Vendor: %s\n", $product->vendor->name);
        }
        echo "\n";
    }
}

$totalProducts = Product::count();
$totalCategories = Category::count();

echo "════════════════════════════════════════════════════════════════\n";
echo sprintf("  Total Products: %d | Total Categories: %d\n", $totalProducts, $totalCategories);
echo "════════════════════════════════════════════════════════════════\n\n";
