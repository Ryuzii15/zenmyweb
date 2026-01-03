<?php
try {
    $hash = password_hash('password', PASSWORD_BCRYPT);
    if ($hash === false) {
        echo "Hashing failed!\n";
    } else {
        echo "Hashing successful: " . $hash . "\n";
    }
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
