<?php

use App\Models\SaleTransaction;
use App\Models\Product;
use Illuminate\Support\Str;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Creating dummy sale...\n";

// Ensure a product exists
$product = Product::first();
if (!$product) {
    die("Error: No products found. Please add a product first via the menu.\n");
}

$saleId = (string) Str::uuid();

$sale = new SaleTransaction();
$sale->sale_id = $saleId;
$sale->product_id = $product->id;
$sale->price = $product->price;
$sale->quantity = 1;
$sale->save();

echo "Sale created with ID: {$sale->id}\n";
echo "Deleting sale...\n";

$sale->delete();

echo "Sale deleted. Please check Option 13 (Option 14 for Admin) in the menu to see the deleted sales table.\n";
