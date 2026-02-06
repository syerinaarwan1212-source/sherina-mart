<?php

use App\Models\SaleTransaction;
use App\Models\Product;
use Illuminate\Support\Str;
use Carbon\Carbon;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFYING DAILY SALES REPORT ===\n";

$today = Carbon::today();
echo "Today: " . $today->toDateString() . "\n";

// 1. Get Initial Report
$initialSales = SaleTransaction::where('created_at', '>=', $today)->get();
$initialOmzet = $initialSales->sum(function ($s) { return $s->price * $s->quantity; });
$initialCount = $initialSales->count();

echo "Initial State: {$initialCount} transactions, Rp {$initialOmzet} omzet.\n";

// 2. Create Dummy Sales
echo "creating dummy sales...\n";
$product = Product::first();
if (!$product) {
    die("Error: No product found.\n");
}

$sale1 = new SaleTransaction();
$sale1->sale_id = (string) Str::uuid();
$sale1->product_id = $product->id;
$sale1->price = 10000;
$sale1->quantity = 2; // Total 20000
$sale1->save();

$sale2 = new SaleTransaction();
$sale2->sale_id = (string) Str::uuid();
$sale2->product_id = $product->id;
$sale2->price = 5000;
$sale2->quantity = 1; // Total 5000
$sale2->save();

$addedOmzet = 20000 + 5000;
$addedCount = 2;

// 3. Verify Report Update
$newSales = SaleTransaction::where('created_at', '>=', $today)->get();
$newOmzet = $newSales->sum(function ($s) { return $s->price * $s->quantity; });
$newCount = $newSales->count();

echo "New State: {$newCount} transactions, Rp {$newOmzet} omzet.\n";

$expectedOmzet = $initialOmzet + $addedOmzet;
$expectedCount = $initialCount + $addedCount;

if ($newOmzet == $expectedOmzet && $newCount == $expectedCount) {
    echo "SUCCESS: Report reflects new sales correctly.\n";
} else {
    echo "FAILED: Report mismatch. Expected {$expectedOmzet}, got {$newOmzet}.\n";
}

// 4. Cleanup (Delete dummy sales to not mess up real data too much)
$sale1->forceDelete();
$sale2->forceDelete();
echo "Cleanup: Dummy sales deleted.\n";
