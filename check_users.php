<?php
// Load Laravel's autoloader
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

// Create a kernel to bootstrap the application
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

try {
    $users = User::all();
    echo "Count: " . $users->count() . "\n";
    foreach ($users as $user) {
        echo "User: {$user->email}, Role: {$user->role}\n"; // Assuming 'role' attribute exists
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
