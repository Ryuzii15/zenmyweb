<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Config rounds: " . var_export(config('hashing.bcrypt.rounds'), true) . "\n";
echo "Config hashing: " . var_export(config('hashing'), true) . "\n";

try {
    $hash = \Illuminate\Support\Facades\Hash::make('password');
    echo "Hash: " . $hash . "\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
