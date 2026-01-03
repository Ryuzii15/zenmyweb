<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = \App\Models\User::all();
echo "Found " . $users->count() . " users.\n";

foreach ($users as $user) {
    echo "ID: " . $user->id . " | Email: " . $user->email . "\n";
    echo "Password: " . substr($user->password, 0, 20) . "...\n"; // Truncate for display
    
    $info = password_get_info($user->password);
    echo "Algo: " . ($info['algoName'] ?? 'unknown') . "\n";
    
    try {
        // We don't know the plain password, but we can check if it LOOKS like bcrypt
        // Bcrypt starts with $2y$ or $2a$ or $2b$ and is 60 chars.
        
        // Actually, let's just trigger the hasher check with a dummy password.
        // It should return false, NOT throw, unless the hash is invalid algo.
        \Illuminate\Support\Facades\Hash::check('dummy', $user->password);
        echo "Check: OK (returned false as expected)\n";
    } catch (\Throwable $e) {
        echo "Check: EXCEPTION: " . $e->getMessage() . "\n";
    }
    echo "-------------------\n";
}
