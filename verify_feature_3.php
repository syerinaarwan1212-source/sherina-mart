<?php

use App\Models\Product;
use App\Models\Category;
use App\Models\Variety;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFYING STOCK RESTOCK FEATURE ===\n";

// 1. Create Product
$initialStock = 5;
$product = new Product();
$product->code = rand(10000, 99999);
$product->name = 'Barang Restock Test';
$product->price = 1000;
$product->stock = $initialStock;
$product->category_id = Category::first()->id ?? 1;
$product->variety_id = Variety::first()->id ?? 1;
$product->save();

echo "Step 1: Product created. Initial Stock: {$initialStock}\n";

// 2. Simulate Restock Action
$restockQty = 10;
echo "Step 2: Restocking {$restockQty} items...\n";

$product->increment('stock', $restockQty);

// 3. Verify Result
$finalStock = $product->fresh()->stock;
echo "Step 3: Final Stock: {$finalStock} (Expected: " . ($initialStock + $restockQty) . ")\n";

if ($finalStock == ($initialStock + $restockQty)) {
    echo "SUCCESS: Stock updated correctly.\n";
} else {
    echo "FAILED: Stock mismatch.\n";
}

// Cleanup
$product->forceDelete();
echo "Cleanup: Dummy product deleted.\n";
