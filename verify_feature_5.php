<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== VERIFYING DATABASE LOGIN FEATURE ===\n";

// 1. Verify Admin
echo "Checking Admin user...\n";
$admin = User::where('username', 'admin')->first();
if ($admin) {
    echo "Found Admin: {$admin->name}\n";
    if (password_verify('admin123', $admin->password)) {
        echo "SUCCESS: Admin password verified.\n";
    } else {
        echo "FAILED: Admin password incorrect.\n";
    }
} else {
    echo "FAILED: Admin user not found.\n";
}

// 2. Verify Kasir
echo "\nChecking Kasir user...\n";
$kasir = User::where('username', 'kasir')->first();
if ($kasir) {
    echo "Found Kasir: {$kasir->name}\n";
    if (password_verify('kasir123', $kasir->password)) {
        echo "SUCCESS: Kasir password verified.\n";
    } else {
        echo "FAILED: Kasir password incorrect.\n";
    }
} else {
    echo "FAILED: Kasir user not found.\n";
}
