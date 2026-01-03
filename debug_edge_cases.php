<?php
require __DIR__ . '/vendor/autoload.php';

try {
    echo "Testing null byte:\n";
    $hash = password_hash("pass\0word", PASSWORD_BCRYPT);
    var_dump($hash);
    
    echo "Testing empty string:\n";
    $hash = password_hash("", PASSWORD_BCRYPT);
    var_dump($hash);
    
    echo "Testing long string:\n";
    $hash = password_hash(str_repeat('a', 10000), PASSWORD_BCRYPT);
    var_dump($hash);
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
