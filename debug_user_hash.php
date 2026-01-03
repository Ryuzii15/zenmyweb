<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'admin@example.com')->first();
if ($user) {
    echo "User found: " . $user->email . "\n";
    echo "Password hash: " . $user->password . "\n";
    
    $info = password_get_info($user->password);
    echo "Algo: " . $info['algoName'] . "\n";
    
    // Check if it verifies
    try {
         $check = \Illuminate\Support\Facades\Hash::check('password', $user->password);
         echo "Hash check: " . ($check ? 'true' : 'false') . "\n";
    } catch (\Throwable $e) {
        echo "Hash check exception: " . $e->getMessage() . "\n";
    }
} else {
    echo "User admin@example.com not found.\n";
}
