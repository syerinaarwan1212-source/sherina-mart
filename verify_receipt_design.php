<?php

require __DIR__.'/vendor/autoload.php';

use App\Commands\MenuCommand;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Fake Auth System
$fakeUser = new class { public $name = 'Budi Santoso'; };
$fakeGuard = new class($fakeUser) implements \Illuminate\Contracts\Auth\Guard {
    private $user;
    public function __construct($user) { $this->user = $user; }
    public function check() { return true; }
    public function guest() { return false; }
    public function user() { return $this->user; }
    public function id() { return 1; }
    public function validate(array $credentials = []) { return true; }
    public function hasUser() { return true; }
    public function setUser(\Illuminate\Contracts\Auth\Authenticatable $user) { }
};
$fakeFactory = new class($fakeGuard) implements \Illuminate\Contracts\Auth\Factory {
    private $guard;
    public function __construct($guard) { $this->guard = $guard; }
    public function guard($name = null) { return $this->guard; }
    public function shouldUse($name) { }
    public function user() { return $this->guard->user(); }
};

$app->instance(\Illuminate\Contracts\Auth\Factory::class, $fakeFactory);

echo "=== PREVIEW NEW RECEIPT DESIGN ===\n";

$command = new MenuCommand();
$input = new \Symfony\Component\Console\Input\ArrayInput([]);
$output = new \Symfony\Component\Console\Output\ConsoleOutput();
$style = new \Illuminate\Console\OutputStyle($input, $output);
$command->setOutput($style);

$reflection = new ReflectionClass($command);
$method = $reflection->getMethod('showReceipt');
$method->setAccessible(true);

// Mock Data
$cartItems = [
    ['product_name' => 'Minyak Goreng Bimoli 2L', 'quantity' => 2, 'subtotal' => 45000],
    ['product_name' => 'Gula Pasir 1kg', 'quantity' => 1, 'subtotal' => 15000],
    ['product_name' => 'Indomie Goreng', 'quantity' => 10, 'subtotal' => 35000],
];
$total = 95000;
$pay = 100000;
$change = 5000;
$saleId = 'abcdef1234567890';

// Mock Confirm to avoid interaction
// Using overwrite on Confirm is hard without mocking the Command interactivity. 
// Instead, we will see the prompt and just hit Enter manually if needed, or rely on 'yes' being default? 
// Actually, verify script is non-interactive usually.
// Let's just run it and see the output. The 'confirm' might block.
// To avoid blocking, we can mock the 'confirm' method if possible, but it's part of the Command.
// We'll rely on the user seeing the output up to the confirm prompt.

try {
    $method->invoke($command, $cartItems, $total, $pay, $change, $saleId, 'Budi Santoso');
} catch (\Exception $e) {
    // Expected to stop at confirm if we don't provide input stream
    // echo "Stopped at input.\n";
}
