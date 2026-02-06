<?php

use App\Models\SaleTransaction;
use App\Models\Product;
use App\Models\Category;
use App\Models\Variety;
use Illuminate\Support\Str;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFYING DELETE TRANSACTION & STOCK RESTORE ===\n";

// 1. Create Product
$initialStock = 10;
$product = new Product();
$product->code = rand(10000, 99999);
$product->name = 'Test Restore Stock';
$product->price = 5000;
$product->stock = $initialStock;
$product->category_id = Category::first()->id ?? 1; // Assuming exists
$product->variety_id = Variety::first()->id ?? 1;   // Assuming exists
$product->save();

echo "Step 1: Product created. Initial Stock: {$product->stock}\n";

// 2. Create Sale
$qty = 2;
$sale = new SaleTransaction();
$sale->sale_id = (string) Str::uuid();
$sale->product_id = $product->id;
$sale->price = $product->price;
$sale->quantity = $qty;
$sale->save();

// Simulate stock deduction (normally done by menu)
$product->decrement('stock', $qty);

echo "Step 2: Sale created for {$qty} items. Current Stock: " . $product->fresh()->stock . " (Should be " . ($initialStock - $qty) . ")\n";

// 3. Simulate Delete Action (Logic copied from MenuCommand)
echo "Step 3: Simulating Delete Transaction...\n";

if ($sale->product) {
    $sale->product->increment('stock', $sale->quantity);
    echo " > Stock restored.\n";
}

$sale->delete();
echo " > Transaction soft-deleted.\n";

// 4. Verify Result
$finalStock = $product->fresh()->stock;
echo "Step 4: Final Stock: {$finalStock} (Expected: {$initialStock})\n";

if ($finalStock == $initialStock) {
    echo "SUCCESS: Stock restored correctly.\n";
} else {
    echo "FAILED: Stock mismatch.\n";
}

$isDeleted = SaleTransaction::onlyTrashed()->find($sale->id);
if ($isDeleted) {
    echo "SUCCESS: Transaction is in trash.\n";
} else {
    echo "FAILED: Transaction not found in trash.\n";
}
