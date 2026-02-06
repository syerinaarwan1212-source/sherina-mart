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

echo "Creating dummy product and sale...\n";

// Create prerequisites if needed
if (Category::count() == 0) {
    Category::create(['code' => 999, 'name' => 'Temp Category']);
}
if (Variety::count() == 0) {
    Variety::create(['code' => 999, 'name' => 'Temp Variety']);
}

$product = new Product();
$product->code = rand(1000, 9999);
$product->name = 'Produk Akan Dihapus';
$product->price = 5000;
$product->stock = 10;
$product->category_id = Category::first()->id;
$product->variety_id = Variety::first()->id;
$product->save();

$saleId = (string) Str::uuid();

$sale = new SaleTransaction();
$sale->sale_id = $saleId;
$sale->product_id = $product->id;
$sale->price = $product->price;
$sale->quantity = 1;
$sale->save();

echo "Sale created with ID: {$sale->id} for Product: {$product->name}\n";
echo "Deleting product (Hard Delete)...\n";

$product->delete();

echo "Product deleted. The sale should now appear in the 'Deleted/Missing' table in Option 13.\n";
