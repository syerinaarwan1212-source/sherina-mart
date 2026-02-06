<?php
declare(strict_types=1);
namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;
use function Laravel\Prompts\select;
use App\Models\Category;
use App\Models\Variety;
use App\Models\Product;
use App\Models\SaleTransaction;
use App\Models\User;
use Illuminate\Support\Str;

class MenuCommand extends Command
{
    public Category $category;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:menu-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'menampilkan Menu pada pengguna';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Konfigurasi Tampilan
        $windowWidth = 100; // Asumsi lebar terminal
        $boxWidth = 60;     // Lebar kotak login
        $leftPaddingCount = (int)floor(($windowWidth - $boxWidth) / 2);
        $leftPadding = str_repeat(' ', $leftPaddingCount);
        
        // Garis Pembatas
        $horizontalLine = str_repeat('=', $boxWidth - 2); // -2 untuk border kiri kanan
        $emptyLine = $leftPadding . '|' . str_repeat(' ', $boxWidth - 2) . '|';
        $borderTop = $leftPadding . '+' . str_repeat('=', $boxWidth - 2) . '+';
        $borderBottom = $leftPadding . '+' . str_repeat('=', $boxWidth - 2) . '+';
        
        $this->line("");
        $this->line("");
        $this->info($borderTop);
        $this->info($emptyLine);
        // Judul di tengah kotak
        $title = "LOGIN APLIKASI SHERINA MART";
        $titlePaddingCount = (int)floor(($boxWidth - 2 - strlen($title)) / 2);
        $titlePadding = str_repeat(' ', $titlePaddingCount);
        // Pastikan panjang baris pas
        $titleLine = $leftPadding . '|' . $titlePadding . $title . str_repeat(' ', $boxWidth - 2 - strlen($title) - $titlePaddingCount) . '|';
        
        $this->info($titleLine);
        $this->info($emptyLine);
        $this->info($borderBottom);
        $this->line("");
        
        // Padding input agar masuk ke dalam kotak (visual trick)
        // Karena input standard Laravel prompt ada di kiri, kita pakai trick manual padding di prompt text
        // Note: Input user tetap akan muncul setelah prompt text.
        $promptPadding = str_repeat(' ', $leftPaddingCount + 4); 

        $role = null;

        while (true) {
            $this->info($leftPadding . "  Silakan Login untuk melanjutkan...");
            $this->line("");

            $this->line($leftPadding . "   Username:"); 
            $username = $this->ask($leftPadding . "   > ");

            $this->line($leftPadding . "   Password:");
            $password = $this->secret($leftPadding . "   > ");

            $user = User::where('username', $username)->first();

            if ($user && password_verify($password, $user->password)) {
                $role = $user->role;
            }

            if ($role) {
                $this->line("");
                $this->info($borderTop);
                $successMsg = "LOGIN BERHASIL SEBAGAI " . strtoupper($role) . "!";
                $msgPadding = (int)floor(($boxWidth - 2 - strlen($successMsg)) / 2);
                $this->info($leftPadding . '|' . str_repeat(' ', $msgPadding) . $successMsg . str_repeat(' ', $boxWidth - 2 - strlen($successMsg) - $msgPadding) . '|');
                $this->info($borderBottom);
                $this->line("");
                sleep(1);
                break;
            } else {
                $this->error($leftPadding . "  Username atau Password salah! Silakan coba lagi.");
                $this->line("");
            }
        }
        while (true) {
        $title = "Selamat Datang di Aplikasi Kami (" . ucfirst($role) . ")\nSilahkan Pilih Menu Berikut :";
        
        // Definisi semua menu dengan index aslinya
        $allOptions = [
            0 => "Pilihan 1: Transaksi Pembelian Barang",
            1 => "Pilihan 2: Daftar Kategori Barang",
            2 => "Pilihan 3: Tambah Kategori Barang",
            3 => "Pilihan 4: Ubah Kategori Barang",
            4 => "Pilihan 5: Hapus Kategori Barang",
            5 => "Pilihan 6: Daftar Jenis Barang",
            6 => "Pilihan 7: Tambah Jenis Barang",
            7 => "Pilihan 8: Ubah Jenis Barang",
            8 => "Pilihan 9: Hapus Jenis Barang",
            9 => "Pilihan 10: Daftar Barang",
            10 => "Pilihan 11: Tambah Barang",
            11 => "Pilihan 12: Ubah Barang",
            12 => "Pilihan 13 : Hapus Barang",
            13 => "Pilihan 14 : Daftar Penjualan Barang",
            14 => "Pilihan 15 : Hapus Transaksi Penjualan",
            15 => "Pilihan 16 : Laporan Penjualan Harian",
            16 => "Pilihan 17 : Tambah Stok Barang (Restock)",
            17 => "Pilihan 18 : Ubah Harga Barang",
        ];

        // Filter menu berdasarkan role
        // Filter menu berdasarkan role
        if ($role === 'kasir') {
            // Kasir: Transaksi (0) dan Daftar Penjualan (13)
            $allowedIndices = [0, 13];
        } else {
            // Admin: Akses menu Manajemen Barang (1-12) + Fitur Baru (14-16) + Ubah Harga (17)
            // TIDAK akses Transaksi (0) dan Daftar Penjualan (13)
            $allowedIndices = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 14, 15, 16, 17];
        }

        $displayOptions = [];
        foreach ($allowedIndices as $index) {
            $displayOptions[] = $allOptions[$index];
        }

        $selectedIndex = $this->menu($title, $displayOptions)
            ->setForegroundColour("green")
            ->setBackgroundColour("black")
            ->setWidth(200)
            ->setPadding(10)
            ->setMargin(5)
            ->setExitButtonText("Abort")
            // remove exit button with
            // ->disableDefaultItems()
            ->setTitleSeparator("*-")
            // ->addLineBreak('<3', 2)
            // ->addStaticItem('AREA 2')
            ->open();

        // $this->info("Anda Memilih Pilihan : {$selectedIndex}");
        if ($selectedIndex === null) {
            $this->info("Anda memilih keluar. Sampai jumpa!");
            return;
        }

        // Map selected index back to original option ID
        $option = $allowedIndices[$selectedIndex];

        if ($option == 0) {
            if (Product::count() == 0) {
                $this->error("Belum ada data barang. Silakan tambah barang terlebih dahulu.");
                continue;
            }

            $cart = [];
            $grandTotal = 0;
            $saleId = (string) Str::uuid(); // Generate satu ID transaksi untuk semua item

            while (true) {
                $this->line("");
                $this->info("--- TAMBAH BARANG KE KERANJANG ---");
                
                $products = Product::all()->mapWithKeys(function ($item) {
                     return [$item->id => "{$item->name} (Stok: {$item->stock})"];
                })->toArray();
                
                // Tambahkan opsi Kembali di paling atas
                $productOptions = ['back' => '<< KEMBALI KE MENU UTAMA'] + $products;

                $productId = select(
                    label: 'Pilih Barang:',
                    options: $productOptions,
                    scroll: 10
                );

                // Logika tombol Kembali
                if ($productId === 'back') {
                    if (count($cart) > 0) {
                        if ($this->confirm("Keranjang tidak kosong. Batalkan transaksi ini?")) {
                            $this->info("Transaksi dibatalkan.");
                            break; 
                        } else {
                            continue; // Kembali pilih barang
                        }
                    } else {
                        break; // Langsung keluar jika cart kosong
                    }
                }
                
                $product = Product::find($productId);
                $price = $product->price;
                
                $this->line("Harga Satuan: Rp " . number_format($price, 0, ',', '.'));
                
                // Validasi Stok
                if ($product->stock <= 0) {
                     $this->error("Stok barang habis! Silakan pilih barang lain.");
                     continue;
                }

                while (true) {
                    $qtyInput = $this->ask("Masukkan Jumlah Barang (Stok Tersedia: {$product->stock}): ");
                    if (is_numeric($qtyInput) && (int)$qtyInput > 0) {
                        $quantity = (int)$qtyInput;
                        if ($quantity > $product->stock) {
                             $this->error("Stok tidak cukup! Stok tersedia hanya {$product->stock}.");
                        } else {
                             break;
                        }
                    } else {
                        $this->error("Jumlah harus berupa angka lebih dari 0.");
                    }
                }

                $subtotal = $price * $quantity;
                
                // Tambahkan ke cart
                $cart[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];

                $grandTotal += $subtotal;
                
                $this->info("Barang berhasil ditambahkan! Subtotal: Rp " . number_format($subtotal, 0, ',', '.'));
                $this->info("Total Belanja Sementara: Rp " . number_format($grandTotal, 0, ',', '.'));

                if (!$this->confirm("Tambah barang lagi?")) {
                    break;
                }
            }

            // Jika cart kosong (misal karena user memilih kembali/batal), kembali ke menu utama
            if (empty($cart)) {
                continue;
            }

            // Proses Pembayaran
            $this->line("");
            $this->info("=== PEMBAYARAN ===");
            $this->info("Total Tagihan: Rp " . number_format($grandTotal, 0, ',', '.'));
            
            while (true) {
                $payInput = $this->ask("Masukkan Uang Bayar : ");
                // Bersihkan input non-numeric jika user iseng ketik "Rp"
                $payClean = preg_replace('/[^0-9]/', '', $payInput);
                
                if (is_numeric($payClean)) {
                    $pay = (int)$payClean;
                    if ($pay >= $grandTotal) {
                        break;
                    }
                    $this->error("Uang bayar kurang! Total belanja: Rp " . number_format($grandTotal, 0, ',', '.'));
                } else {
                     $this->error("Input tidak valid. Masukkan angka.");
                }
            }
            
            $change = $pay - $grandTotal;
            
            // Simpan Transaksi
            $successCount = 0;
            foreach ($cart as $item) {
                $sale = new SaleTransaction();
                $sale->sale_id = $saleId; // ID Transaksi yang sama
                $sale->product_id = $item['product_id'];
                $sale->price = $item['price'];
                $sale->quantity = $item['quantity'];
                
                if ($sale->save()) {
                    // Kurangi Stok Barang
                    $productToUpdate = Product::find($item['product_id']);
                    if ($productToUpdate) {
                        $productToUpdate->decrement('stock', $item['quantity']);
                    }
                    $successCount++;
                }
            }

            if ($successCount == count($cart)) {
                 $this->notify("Success", "Transaksi berhasil disimpan ($successCount item)");
                 // Pastikan $user terdefinisi, fallback ke 'System' jika null (misal testing)
                 $cashierName = isset($user) && $user ? $user->name : 'System';
                 $this->showReceipt($cart, (int)$grandTotal, (int)$pay, (int)$change, (string)$saleId, $cashierName);
            } else {
                 $this->error("Terjadi kesalahan saat menyimpan sebagian data transaksi.");
            }
            
            $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 1) {
            $headers = ['kode', 'nama', 'dibuat', 'diubah'];
            $data = Category::all()->map(function ($item) {
                return [
                    $item->code,
                    Str::limit($item->name, 30),
                    $item->created_at ? $item->created_at->format('Y-m-d H:i') : '-',
                    $item->updated_at ? $item->updated_at->format('Y-m-d H:i') : '-',
                ];
            })->toArray();

            $this->table($headers, $data);
            $this->line("");
            $this->ask("Tekan Enter untuk kembali ke menu...");
        } else if ($option == 2) {
            $this->info("Anda Memilih Pilihan : {$option} Tambah Kategori Barang");

            $action = select(
                label: 'Menu Tambah Kategori',
                options: [
                    'back' => '<< KEMBALI KE MENU UTAMA',
                    'continue' => 'Lanjut Tambah Kategori'
                ],
                default: 'continue'
            );

            if ($action === 'back') {
                continue;
            }

            $category = new Category();
            $code = (int)$this->ask("Masukkan Kode Kategori : ");
            if (Category::where('code', $code)->exists()) {
                $this->error("Gagal: Kode kategori {$code} sudah digunakan.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $category->code = $code;
            $category->code = $code;
            while (true) {
                $name = $this->ask("Masukkan Nama Kategori : ");
                if (!empty(trim($name))) {
                    $category->name = $name;
                    break;
                }
                $this->error("Nama Kategori tidak boleh kosong!");
            }
            if ($category->save()) {
                $this->notify("Success", "data berhasil disimpan");
            } else {
                $this->notify("Failed", "data gagal disimpan");
            }
            $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 3) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Kategori Barang");
            if (Category::count() == 0) {
                $this->error("Belum ada data kategori. Silakan tambah kategori terlebih dahulu.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $options = Category::all()->mapWithKeys(function ($item) {
                $label = $item->name ?: '(Tanpa Nama)';
                return [$item->id => "{$label} (Kode: {$item->code})"];
            })->toArray();
            
            $id = select(
                label: 'Pilih Kategori yang akan diubah:',
                options: $options,
                scroll: 10
            );
            $category = Category::find($id);

            if ($category) {
                $newCode = (int)$this->ask("Masukkan Kode Kategori : ", $category->code);
                if ($newCode != $category->code && Category::where('code', $newCode)->exists()) {
                    $this->error("Gagal: Kode kategori {$newCode} sudah digunakan oleh kategori lain.");
                    $this->ask("Tekan Enter untuk kembali ke menu...");
                    continue;
                }
                $category->code = $newCode;
                while (true) {
                    $name = $this->ask("Masukkan Nama Kategori : ", $category->name);
                    if (!empty(trim($name))) {
                        $category->name = $name;
                        break;
                    }
                    $this->error("Nama Kategori tidak boleh kosong!");
                }
                if ($category->save()) {
                    $this->notify("Success", "data berhasil diubah");
                } else {
                    $this->notify("Failed", "data gagal diubah");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            } else {
                $this->error("Kategori tidak ditemukan.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
            }
        } else if ($option == 4) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Kategori Barang");
            if (Category::count() == 0) {
                $this->error("Belum ada data kategori. Silakan tambah kategori terlebih dahulu.");
                continue;
            }
            $options = Category::all()->mapWithKeys(function ($item) {
                $label = $item->name ?: '(Tanpa Nama)';
                return [$item->id => "{$label} (Kode: {$item->code})"];
            })->toArray();
            
            $options = ['back' => '<< KEMBALI KE MENU UTAMA'] + $options;

            $id = select(
                label: 'Pilih Kategori yang akan dihapus:',
                options: $options,
                scroll: 10
            );

            if ($id === 'back') {
                continue;
            }

            $category = Category::find($id);

            if ($category) {
                if ($category->delete()) {
                    $this->notify("Success", "data berhasil dihapus");
                } else {
                    $this->notify("Failed", "data gagal dihapus");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            }
        } else if ($option == 5) {
            $this->info("Anda Memilih Pilihan : {$option} Daftar Jenis Barang");
            $headers = ['kode', 'nama', 'dibuat', 'diubah'];
            $data = Variety::all()->map(function ($item) {
                return [
                    $item->code,
                    Str::limit($item->name, 30),
                    $item->created_at ? $item->created_at->format('Y-m-d H:i') : '-',
                    $item->updated_at ? $item->updated_at->format('Y-m-d H:i') : '-',
                ];
            })->toArray();

            $this->table($headers, $data);
            $this->line("");
            $this->ask("Tekan Enter untuk kembali ke menu...");
        } else if ($option == 6) {
            $this->info("Anda Memilih Pilihan : {$option} Tambah Jenis Barang");

            $action = select(
                label: 'Menu Tambah Jenis Barang',
                options: [
                    'back' => '<< KEMBALI KE MENU UTAMA',
                    'continue' => 'Lanjut Tambah Jenis Barang'
                ],
                default: 'continue'
            );

            if ($action === 'back') {
                continue;
            }

            $variety = new Variety();
            $code = (int)$this->ask("Masukkan Kode Jenis : ");
            if (Variety::where('code', $code)->exists()) {
                $this->error("Gagal: Kode jenis {$code} sudah digunakan.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $variety->code = $code;
            while (true) {
                $name = $this->ask("Masukkan Nama Jenis : ");
                if (!empty(trim($name))) {
                    $variety->name = $name;
                    break;
                }
                $this->error("Nama Jenis tidak boleh kosong!");
            }
            if ($variety->save()) {
                $this->notify("Success", "data berhasil disimpan");
            } else {
                $this->notify("Failed", "data gagal disimpan");
            }
            $this->ask("Tekan Enter untuk kembali ke menu...");
        } else if ($option == 7) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Jenis Barang");
            if (Variety::count() == 0) {
                $this->error("Belum ada data jenis barang. Silakan tambah jenis barang terlebih dahulu.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $options = Variety::all()->mapWithKeys(function ($item) {
                $label = $item->name ?: '(Tanpa Nama)';
                return [$item->id => "{$label} (Kode: {$item->code})"];
            })->toArray();
            
            $id = select(
                label: 'Pilih Jenis barang yang akan diubah:',
                options: $options,
                scroll: 10
            );
            $variety = Variety::find($id);

            if ($variety) {
                $newCode = (int)$this->ask("Masukkan Kode Jenis : ", $variety->code);
                if ($newCode != $variety->code && Variety::where('code', $newCode)->exists()) {
                    $this->error("Gagal: Kode jenis {$newCode} sudah digunakan oleh jenis lain.");
                    $this->ask("Tekan Enter untuk kembali ke menu...");
                    continue;
                }
                $variety->code = $newCode;
                while (true) {
                    $name = $this->ask("Masukkan Nama Jenis : ", $variety->name);
                    if (!empty(trim($name))) {
                        $variety->name = $name;
                        break;
                    }
                    $this->error("Nama Jenis tidak boleh kosong!");
                }
                if ($variety->save()) {
                    $this->notify("Success", "data berhasil diubah");
                } else {
                    $this->notify("Failed", "data gagal diubah");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            } else {
                $this->error("Jenis barang tidak ditemukan.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
            }
        } else if ($option == 8) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Jenis Barang");
            if (Variety::count() == 0) {
                $this->error("Belum ada data jenis barang. Silakan tambah jenis barang terlebih dahulu.");
                continue;
            }
            $options = Variety::all()->mapWithKeys(function ($item) {
                $label = $item->name ?: '(Tanpa Nama)';
                return [$item->id => "{$label} (Kode: {$item->code})"];
            })->toArray();
            
            $options = ['back' => '<< KEMBALI KE MENU UTAMA'] + $options;

            $id = select(
                label: 'Pilih Jenis barang yang akan dihapus:',
                options: $options,
                scroll: 10
            );

            if ($id === 'back') {
                continue;
            }
            $variety = Variety::find($id);

            if ($variety) {
                if ($variety->delete()) {
                    $this->notify("Success", "data berhasil dihapus");
                } else {
                    $this->notify("Failed", "data gagal dihapus");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            }

        } else if ($option == 9) {
            $this->info("Anda Memilih Pilihan : {$option} Daftar Barang");
            $headers = ['kode', 'nama', 'harga', 'stok', 'kategori', 'jenis','dibuat', 'diubah'];
            $data = Product::all()->map(function ($item) {
                return [
                    $item->code,
                    Str::limit($item->name, 20),
                    $item->price,
                    $item->stock,
                    $item->category ? Str::limit($item->category->name, 15) : '-',
                    $item->variety ? Str::limit($item->variety->name, 15) : '-',
                    $item->created_at ? $item->created_at->format('Y-m-d H:i') : '-',
                    $item->updated_at ? $item->updated_at->format('Y-m-d H:i') : '-',
                ];
            })->toArray();

            $this->table($headers, $data);
            $this->line("");
            $this->ask("Tekan Enter untuk kembali ke menu...");
        } else if ($option == 10) {
            if (Category::count() == 0 || Variety::count() == 0) {
                $this->error("Gagal: Pastikan Kategori dan Jenis Barang sudah tersedia sebelum menambah barang.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $product = new Product();
            $this->info("Anda Memilih Pilihan : {$option} Tambah Barang");
            $categories = Category::all()->mapWithKeys(function ($item) {
                return [$item->id => $item->name ?: '(Tanpa Nama)'];
            })->toArray();

            $catOptions = ['back' => '<< KEMBALI KE MENU UTAMA'] + $categories;
            $selectedCat = select(
                label: 'Pilih Kategori Barang:',
                options: $catOptions,
                scroll: 10
            );

            if ($selectedCat === 'back') {
                continue;
            }
            $product->category_id = $selectedCat;

            $varieties = Variety::all()->mapWithKeys(function ($item) {
                return [$item->id => $item->name ?: '(Tanpa Nama)'];
            })->toArray();
            $product->variety_id = select(
                label: 'Pilih Jenis Barang:',
                options: $varieties,
            );

            // [MODIFIED] Mencegah duplikasi kode barang
            $code = (int)$this->ask("Masukkan Kode Barang : ");
            if (Product::where('code', $code)->exists()) {
                $this->error("Gagal: Kode barang {$code} sudah digunakan oleh barang lain.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
            } else {
                $product->code = $code;
                $product->name = $this->ask("Masukkan Nama Barang : ");
                $product->price = (int)$this->ask("Masukkan Harga Barang : ");
                $product->stock = (int)$this->ask("Masukkan Stok Awal Barang : ", 0); // Default input [0]
                if ($product->save()) {
                    $this->notify("Success", "data berhasil disimpan");
                } else {
                    $this->notify("Failed", "data gagal disimpan");
                }
            }
            // [END MODIFIED]
            $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 11) {
            $this->info("Anda Memilih Pilihan : {$option} Ubah Barang");
            if (Product::count() == 0) {
                $this->error("Belum ada data barang. Silakan tambah barang terlebih dahulu.");
                continue;
            }
            $code = (int)$this->ask("Masukkan Kode Barang yang akan diubah : ");
            $product = Product::where('code', $code)->first();
            
            if ($product) {
                $categories = Category::all()->mapWithKeys(function ($item) {
                    return [$item->id => $item->name ?: '(Tanpa Nama)'];
                })->toArray();
                $product->category_id = select(
                    label: 'Pilih Kategori Barang:',
                    options: $categories,
                    default: $product->category_id
                );

                $varieties = Variety::all()->mapWithKeys(function ($item) {
                    return [$item->id => $item->name ?: '(Tanpa Nama)'];
                })->toArray();
                $product->variety_id = select(
                    label: 'Pilih Jenis Barang:',
                    options: $varieties,
                    default: $product->variety_id
                );

                $newCode = (int)$this->ask("Masukkan Kode Barang : ", $product->code);
                if ($newCode != $product->code && Product::where('code', $newCode)->exists()) {
                    $this->error("Gagal: Kode barang {$newCode} sudah digunakan oleh barang lain.");
                    $this->ask("Tekan Enter untuk kembali ke menu...");
                    continue;
                }
                $product->code = $newCode;
                $product->name = $this->ask("Masukkan Nama Barang : ", $product->name);
                $product->price = (int)$this->ask("Masukkan Harga Barang : ", $product->price);
                $product->stock = (int)$this->ask("Masukkan Stok Barang : ", $product->stock);
                
                if ($product->save()) {
                    $this->notify("Success", "data berhasil diubah");
                } else {
                    $this->notify("Failed", "data gagal diubah");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            } else {
                $this->error("Barang dengan kode {$code} tidak ditemukan.");
            }

        } else if ($option == 12) {
            $this->info("Anda Memilih Pilihan : {$option} Hapus Barang");
            if (Product::count() == 0) {
                $this->error("Belum ada data barang. Silakan tambah barang terlebih dahulu.");
                $this->ask("Tekan Enter untuk kembali ke menu...");
                continue;
            }
            $code = (int)$this->ask("Masukkan Kode Barang yang akan dihapus : ");
            $product = Product::where('code', $code)->first();
            
            if ($product) {
                if ($product->delete()) {
                    $this->notify("Success", "data berhasil dihapus");
                } else {
                    $this->notify("Failed", "data gagal dihapus");
                }
                $this->ask("Tekan Enter untuk kembali ke menu...");
            } else {
                $this->error("Barang dengan kode {$code} tidak ditemukan.");
            }
        } else if ($option == 13) {

            
            // Ambil semua transaksi aktif
            $allActiveSales = SaleTransaction::with('product')->get();
            
            // Filter: Tabel Utama hanya menampilkan transaksi yang produknya MASIH ADA
            $validSales = $allActiveSales->filter(function ($item) {
                return $item->product !== null;
            });

            $headers = ['kode', 'nama', 'harga', 'jumlah', 'bayar', 'dibuat', 'diubah'];
            $data = $validSales->map(function ($item) {
                return [
                    $item->product->code,
                    Str::limit($item->product->name, 30),
                    $item->price, 
                    $item->quantity,
                    $item->quantity * $item->price,
                    $item->created_at ? $item->created_at->format('Y-m-d H:i') : '-',
                    $item->updated_at ? $item->updated_at->format('Y-m-d H:i') : '-',
                ];
            })->toArray();

            $this->table($headers, $data);
            $this->line("");

            // [MODIFIED] Menampilkan Tabel Data yang Dihapus + Produk Hilang
            // Ambil transaksi yang di-soft delete
            $softDeletedSales = SaleTransaction::onlyTrashed()->with('product')->get();
            
            // Ambil transaksi aktif tapi produknya sudah tidak ada (orphaned)
            $orphanedSales = $allActiveSales->filter(function ($item) {
                return $item->product === null;
            });
            
            // Gabungkan keduanya
            $allDeleted = $softDeletedSales->merge($orphanedSales);

            if ($allDeleted->count() > 0) {
                $this->info("=== DATA YANG SUDAH DIHAPUS / PRODUK TIDAK TERSEDIA ===");
                $headersDeleted = ['kode', 'nama', 'harga', 'jumlah', 'bayar', 'keterangan'];
                $dataDeleted = $allDeleted->map(function ($item) {
                    // Cek alasan masuk tabel ini
                    $reason = '-';
                    
                    if ($item->trashed()) {
                        $reason = 'Dihapus Tgl: ' . ($item->deleted_at ? $item->deleted_at->format('Y-m-d H:i') : '-');
                    } elseif ($item->product === null) {
                        $reason = 'Produk Terhapus dr Database';
                    }

                    return [
                        $item->product ? $item->product->code : '-',
                        $item->product ? Str::limit($item->product->name, 30) : '(Item Tidak Ditemukan)',
                        $item->price,
                        $item->quantity,
                        $item->quantity * $item->price,
                        $reason,
                    ];
                })->toArray();
                $this->table($headersDeleted, $dataDeleted);
                $this->line("");
            } else {
                $this->line("Tidak ada data penjualan yang dihapus.");
                $this->line("");
            }

            $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 14) {
             $this->info("=== HAPUS TRANSAKSI PENJUALAN ===");
             
             // Ambil transaksi aktif yang produknya masih ada (biar bisa restore stock)
             // Jika produk sudah dihapus, stok tidak bisa dikembalikan, tapi record transaksi tetap bisa dihapus
             
             $activeSales = SaleTransaction::with('product')->get();
             if ($activeSales->count() == 0) {
                 $this->error("Tidak ada data transaksi yang bisa dihapus.");
                 $this->ask("Tekan Enter untuk kembali ke menu...");
                 continue;
             }

             $saleOptions = $activeSales->mapWithKeys(function ($item) {
                 $productName = $item->product ? $item->product->name : '[Produk Dihapus]';
                 $date = $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-';
                 $total = number_format($item->price * $item->quantity, 0, ',', '.');
                 
                 // Label: [Waktu] - Nama - Qty - Rp Total
                 $label = "[$date] - $productName - Qty: {$item->quantity} - Rp $total";
                 
                 return [$item->id => $label];
             })->toArray();
             
             $saleOptions = ['back' => '<< KEMBALI KE MENU UTAMA'] + $saleOptions;

             $saleId = select(
                 label: 'Pilih Transaksi yang akan DIHAPUS:',
                 options: $saleOptions,
                 scroll: 15
             );

             if ($saleId === 'back') {
                 continue;
             }

             $saleToDelete = SaleTransaction::find($saleId);
             
             if ($saleToDelete) {
                  $warning = "Apakah anda yakin menghapus transaksi ini?";
                  if ($saleToDelete->product) {
                      $warning .= "\nStok barang '{$saleToDelete->product->name}' akan bertambah {$saleToDelete->quantity} unit.";
                  } else {
                      $warning .= "\nPERINGATAN: Produk sudah tidak ada di database. Stok tidak dapat dikembalikan.";
                  }
                  
                  if ($this->confirm($warning)) {
                      // 1. Restore Stock
                      if ($saleToDelete->product) {
                          $saleToDelete->product->increment('stock', $saleToDelete->quantity);
                          $this->info("Stok berhasil dikembalikan.");
                      }
                      
                      // 2. Soft Delete Transaction
                      $saleToDelete->delete();
                      $this->notify("Success", "Transaksi berhasil dihapus.");
                  } else {
                      $this->info("Penghapusan dibatalkan.");
                  }
             } else {
                 $this->error("Transaksi tidak ditemukan.");
             }
             
             $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 15) {
            while (true) {
                $reportType = select(
                    label: 'Pilih Jenis Laporan:',
                    options: [
                        'harian' => 'Laporan Harian (Hari Ini)',
                        'bulanan' => 'Laporan Bulanan',
                        'tahunan' => 'Laporan Tahunan',
                        'back' => '<< KEMBALI KE MENU UTAMA'
                    ],
                    default: 'harian'
                );

                if ($reportType === 'back') {
                    break;
                }

                $salesQuery = SaleTransaction::query();
                $titleReport = "";

                if ($reportType === 'harian') {
                    $date = now();
                    $salesQuery->whereDate('created_at', $date);
                    $titleReport = "HARIAN (" . $date->locale('id')->isoFormat('dddd, D MMMM Y') . ")";
                } 
                elseif ($reportType === 'bulanan') {
                    $month = (int) $this->ask("Masukkan Bulan (1-12) : ", now()->format('n'));
                    $year = (int) $this->ask("Masukkan Tahun : ", now()->format('Y'));
                    
                    $salesQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
                    $monthName = \Carbon\Carbon::createFromDate($year, $month, 1)->locale('id')->isoFormat('MMMM Y');
                    $titleReport = "BULANAN (" . $monthName . ")";
                } 
                elseif ($reportType === 'tahunan') {
                    $year = (int) $this->ask("Masukkan Tahun : ", now()->format('Y'));
                    
                    $salesQuery->whereYear('created_at', $year);
                    $titleReport = "TAHUNAN (" . $year . ")";
                }

                $salesReport = $salesQuery->get();
                $totalOmzet = 0;
                $totalItem = 0;
                $totalTrx = $salesReport->count();

                foreach ($salesReport as $sale) {
                    $totalOmzet += ($sale->price * $sale->quantity);
                    $totalItem += $sale->quantity;
                }

                $this->line("");
                $this->info("=== LAPORAN PENJUALAN $titleReport ===");
                $this->line("--------------------------------");
                $this->info("Total Transaksi    : " . number_format($totalTrx, 0, ',', '.'));
                $this->info("Total Item Terjual : " . number_format($totalItem, 0, ',', '.'));
                $this->info("Total Omzet        : Rp " . number_format($totalOmzet, 0, ',', '.'));
                $this->line("--------------------------------");
                $this->line("");
                
                $this->ask("Tekan Enter untuk melanjutkan...");
            }

        } else if ($option == 16) {
             $this->info("=== TAMBAH STOK BARANG (RESTOCK) ===");
             
             if (Product::count() == 0) {
                 $this->error("Belum ada data barang.");
                 $this->ask("Tekan Enter untuk kembali ke menu...");
                 continue;
             }

             // Ambil semua barang
             $products = Product::all()->mapWithKeys(function ($item) {
                  $label = "{$item->name} (Stok Saat Ini: {$item->stock})";
                  return [$item->id => $label];
             })->toArray();
             
             $products = ['back' => '<< KEMBALI KE MENU UTAMA'] + $products;
             
             $productId = select(
                 label: 'Pilih Barang yang akan ditambah stoknya:',
                 options: $products,
                 scroll: 15
             );

             if ($productId === 'back') {
                 continue;
             }
             
             $productToRestock = Product::find($productId);
             if ($productToRestock) {
                 $this->info("Barang Dipilih: {$productToRestock->name}");
                 $this->info("Stok Awal: {$productToRestock->stock}");
                 
                 while (true) {
                     $qtyInput = $this->ask("Masukkan Jumlah Stok Baru yang Diterima (Restock): ");
                     if (is_numeric($qtyInput) && (int)$qtyInput > 0) {
                         $qtyToAdd = (int)$qtyInput;
                         
                         // Update Stok
                         $productToRestock->increment('stock', $qtyToAdd);
                         
                         $this->line("");
                         $this->notify("Success", "Stok berhasil ditambahkan!");
                         $this->info("Total Stok Sekarang: " . $productToRestock->stock);
                         break;
                     } else {
                         $this->error("Jumlah harus berupa angka lebih dari 0.");
                     }
                 }
             } else {
                 $this->error("Barang tidak ditemukan.");
             }
             
             $this->ask("Tekan Enter untuk kembali ke menu...");

        } else if ($option == 17) {
             $this->info("=== UBAH HARGA BARANG ===");
             
             if (Product::count() == 0) {
                 $this->error("Belum ada data barang.");
                 $this->ask("Tekan Enter untuk kembali ke menu...");
                 continue;
             }

             // Ambil semua barang
             $products = Product::all()->mapWithKeys(function ($item) {
                  $label = "{$item->name} (Harga: Rp " . number_format($item->price, 0, ',', '.') . ")";
                  return [$item->id => $label];
             })->toArray();
             
             $products = ['back' => '<< KEMBALI KE MENU UTAMA'] + $products;
             
             $productId = select(
                 label: 'Pilih Barang yang akan diubah harganya:',
                 options: $products,
                 scroll: 15
             );

             if ($productId === 'back') {
                 continue;
             }
             
             $productToUpdate = Product::find($productId);
             if ($productToUpdate) {
                 $this->info("Barang Dipilih: {$productToUpdate->name}");
                 $this->info("Harga Lama: Rp " . number_format($productToUpdate->price, 0, ',', '.'));
                 
                 while (true) {
                     $priceInput = $this->ask("Masukkan Harga Baru: ");
                     if (is_numeric($priceInput) && (int)$priceInput >= 0) {
                         $newPrice = (int)$priceInput;
                         if ($newPrice == $productToUpdate->price) {
                             $this->error("Harga baru sama dengan harga lama.");
                             continue;
                         }
                         
                         $productToUpdate->price = $newPrice;
                         if ($productToUpdate->save()) {
                              $this->notify("Success", "Harga berhasil diubah!");
                              $this->info("Harga sekarang: Rp " . number_format($productToUpdate->price, 0, ',', '.'));
                         } else {
                              $this->error("Gagal mengubah harga.");
                         }
                         break;
                     } else {
                         $this->error("Harga harus berupa angka valid.");
                     }
                 }
             } else {
                 $this->error("Barang tidak ditemukan.");
             }
             
             $this->ask("Tekan Enter untuk kembali ke menu...");

        } else {
            
            $this->info("Terimakasih telah menggunakan applikasi kami.");
            break;
        }
    }

    }

    /**
     * Define the command's schedule.
     */
    public function schedule(Schedule $schedule): void
    {
        // $schedule->command(static::class)->everyMinute();
    }

    private function showReceipt(array $cartItems, int $total, int $pay, int $change, string $saleId, string $cashierName)
    {
        $payFormatted = number_format($pay, 0, ',', '.');
        $changeFormatted = number_format($change, 0, ',', '.');
        $totalFormatted = number_format($total, 0, ',', '.');
        $date = now()->format('d-m-Y H:i');
        
        // Ambil 8 karakter pertama UUID untuk ID Struk yang ringkas, atau pakai full jika mau
        $displayId = substr($saleId, 0, 8); 

        // Prepare File Content
        $width = 50;
        $content = "";
        $content .= "\n";
        $content .= str_repeat("=", $width) . "\n";
        
        // Centered Header
        $title = "SHERINA MART";
        $address = "Jl. Tidung 8 Stapak 6 No. 85";
        
        $content .= str_pad($title, $width, " ", STR_PAD_BOTH) . "\n";
        $content .= str_pad($address, $width, " ", STR_PAD_BOTH) . "\n";
        $content .= str_repeat("=", $width) . "\n";
        
        $content .= "Tanggal       : $date\n";
        $content .= "No. Transaksi : #$displayId\n";
        $content .= "Kasir         : " . $cashierName . "\n";
        $content .= str_repeat("-", $width) . "\n";
        
        // Headers
        // Name: 25 chars, Qty: 8 chars, Total: 17 chars
        $content .= str_pad("NAMA BARANG", 25) . str_pad("QTY", 8, " ", STR_PAD_LEFT) . str_pad("TOTAL", 17, " ", STR_PAD_LEFT) . "\n";
        $content .= str_repeat("-", $width) . "\n";
        
        foreach ($cartItems as $item) {
            $name = Str::limit($item['product_name'], 23);
            $qty = $item['quantity'];
            $subtotal = number_format($item['subtotal'], 0, ',', '.');
            
            $content .= str_pad($name, 25) . 
                        str_pad((string)$qty, 8, " ", STR_PAD_LEFT) . 
                        str_pad("Rp " . $subtotal, 17, " ", STR_PAD_LEFT) . "\n";
        }

        $content .= str_repeat("-", $width) . "\n";
        $content .= str_pad("TOTAL TAGIHAN :", 30) . str_pad("Rp " . $totalFormatted, 20, " ", STR_PAD_LEFT) . "\n";
        $content .= str_pad("BAYAR         :", 30) . str_pad("Rp " . $payFormatted, 20, " ", STR_PAD_LEFT) . "\n";
        $content .= str_pad("KEMBALI       :", 30) . str_pad("Rp " . $changeFormatted, 20, " ", STR_PAD_LEFT) . "\n";
        $content .= str_repeat("=", $width) . "\n";
        $content .= str_pad("TERIMA KASIH TELAH BERBELANJA!", $width, " ", STR_PAD_BOTH) . "\n";
        $content .= str_pad("Selamat Menikmati Hari Anda", $width, " ", STR_PAD_BOTH) . "\n";
        $content .= str_repeat("=", $width) . "\n";
        $content .= "\n";

        // Display to Console
        $this->info($content);

        // Ask to Save to File
        if ($this->confirm("Apakah anda ingin menyimpan struk ini ke file?", true)) {
            $folderPath = base_path('receipts');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            $filename = "receipt_" . now()->format('Ymd_His') . "_{$displayId}.txt";
            $filePath = $folderPath . DIRECTORY_SEPARATOR . $filename;
            
            if (file_put_contents($filePath, $content) !== false) {
                $this->info("Struk berhasil disimpan ke file: receipts/{$filename}");
            } else {
                $this->error("Gagal menyimpan struk ke file.");
            }
        } else {
            $this->info("Struk tidak disimpan.");
        }
    }
}
