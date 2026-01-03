<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'zenadmin@gmail.com')->first();

if (!$user) {
    echo "User zenadmin@gmail.com not found.\n";
    exit(1);
}

echo "Found user: " . $user->email . "\n";
echo "Current password value: " . $user->password . "\n";

// Robust check: if it's already a bcrypt hash, don't double hash it.
// Bcrypt hashes start with $2y$, $2a$, or $2b$ and are 60 chars long.
if (preg_match('/^\$2[yab]\$.{56}$/', $user->password)) {
    echo "Password appears to be already hashed. Skipping.\n";
} else {
    echo "Password needs hashing. Hashing now...\n";
    $user->password = \Illuminate\Support\Facades\Hash::make($user->password);
    $user->save();
    echo "Password updated successfully.\n";
    echo "New hash: " . $user->password . "\n";
}
