<?php

use App\Commands\MenuCommand;
use Illuminate\Support\Str;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFYING SAVE RECEIPT FEATURE ===\n";

// We need to test the private method showReceipt. 
// Use Reflection to access it.

$command = new MenuCommand();
$input = new \Symfony\Component\Console\Input\ArrayInput([]);
$output = new \Symfony\Component\Console\Output\ConsoleOutput();
$style = new \Illuminate\Console\OutputStyle($input, $output);
$command->setOutput($style);
$reflection = new ReflectionClass($command);
$method = $reflection->getMethod('showReceipt');
$method->setAccessible(true);

// Dummy Data
$cartItems = [
    [
        'product_name' => 'Barang Test Receipt',
        'quantity' => 2,
        'subtotal' => 10000,
    ]
];
$total = 10000;
$pay = 15000;
$change = 5000;
$saleId = (string) Str::uuid();

echo "Step 1: Invoking showReceipt via Reflection...\n";

// Invoke the method. logic should write to console AND file.
$method->invoke($command, $cartItems, $total, $pay, $change, $saleId);

echo "Step 2: Checking if file exists...\n";

$folderPath = base_path('receipts');
$displayId = substr($saleId, 0, 8);
$expectedFilenamePattern = "receipt_*" . $displayId . ".txt";

$files = glob($folderPath . '/' . $expectedFilenamePattern);

if (count($files) > 0) {
    echo "SUCCESS: File found: " . basename($files[0]) . "\n";
    echo "Deleting test file...\n";
    unlink($files[0]);
} else {
    echo "FAILED: Receipt file not found.\n";
}
