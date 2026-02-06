<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use App\Models\Category;
use App\Models\Variety;
use Illuminate\Support\Str;

try {
    echo "--- MULAI VERIFIKASI ---\n";

    // 1. Pastikan ada Category dan Variety dummy untuk relasi
    $category = Category::firstOrCreate(
        ['code' => 999],
        ['name' => 'Kategori Test']
    );
    
    $variety = Variety::firstOrCreate(
        ['code' => 999],
        ['name' => 'Jenis Test']
    );

    // 2. Test Create Product dengan Stock
    echo "1. Mencoba membuat produk baru dengan stok 50...\n";
    $productCode = 99999;
    
    // Hapus jika ada sisa test sebelumnya
    Product::where('code', $productCode)->delete();

    $product = new Product();
    $product->code = $productCode;
    $product->name = "Produk Test Verifikasi";
    $product->price = 10000;
    $product->stock = 50; // Ini yang sebelumnya error
    $product->category_id = $category->id;
    $product->variety_id = $variety->id;
    
    if ($product->save()) {
        echo "[SUKSES] Produk berhasil disimpan. ID: " . $product->id . "\n";
    } else {
        throw new Exception("Gagal menyimpan produk.");
    }

    // 3. Verifikasi Data di Database
    $savedProduct = Product::find($product->id);
    echo "   DB Check -> Stock: " . $savedProduct->stock . "\n";
    if ($savedProduct->stock !== 50) {
        throw new Exception("Stok tidak tersimpan dengan benar!");
    }

    // 4. Test Update Stock (Simulasi Transaksi)
    echo "2. Mencoba mengurangi stok sebanyak 5 item...\n";
    $savedProduct->decrement('stock', 5);
    
    $updatedProduct = Product::find($product->id);
    echo "   DB Check -> Stock Sisa: " . $updatedProduct->stock . "\n";
    
    if ($updatedProduct->stock !== 45) {
        throw new Exception("Update stok gagal! Seharusnya 45, tapi ditemukan " . $updatedProduct->stock);
    } else {
        echo "[SUKSES] Pengurangan stok berhasil.\n";
    }

    // Cleanup
    echo "3. Membersihkan data test...\n";
    $updatedProduct->delete();
    // Opsional: Hapus category/variety jika murni baru dibuat (skip biar aman utk data eksisting)

    echo "--- VERIFIKASI SELESAI: SEMUA AMAN ---\n";

} catch (\Exception $e) {
    echo "\n[ERROR] Terjadi kesalahan: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}
