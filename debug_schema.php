<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;

try {
    echo "Checking 'products' table...\n";
    if (Schema::hasTable('products')) {
        $columns = Schema::getColumnListing('products');
        echo "Columns: " . implode(', ', $columns) . "\n";
    } else {
        echo "Table 'products' does not exist.\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
