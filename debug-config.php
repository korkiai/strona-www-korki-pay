<?php
// Plik debugowy do sprawdzenia konfiguracji - USUŃ PO TESTACH!
header('Content-Type: text/plain');

echo "=== DEBUG KONFIGURACJI STRIPE ===\n\n";

echo "1. Sprawdzanie getenv():\n";
$publishable_getenv = getenv('STRIPE_PUBLISHABLE_KEY');
echo "STRIPE_PUBLISHABLE_KEY (getenv): " . ($publishable_getenv ? "ZNALEZIONY (długość: " . strlen($publishable_getenv) . ")" : "BRAK") . "\n";

echo "\n2. Sprawdzanie \$_SERVER:\n";
$publishable_server = $_SERVER['STRIPE_PUBLISHABLE_KEY'] ?? null;
echo "STRIPE_PUBLISHABLE_KEY (\$_SERVER): " . ($publishable_server ? "ZNALEZIONY (długość: " . strlen($publishable_server) . ")" : "BRAK") . "\n";

echo "\n3. Sprawdzanie \$_ENV:\n";
$publishable_env = $_ENV['STRIPE_PUBLISHABLE_KEY'] ?? null;
echo "STRIPE_PUBLISHABLE_KEY (\$_ENV): " . ($publishable_env ? "ZNALEZIONY (długość: " . strlen($publishable_env) . ")" : "BRAK") . "\n";

echo "\n4. Sprawdzanie secret key:\n";
$secret_getenv = getenv('STRIPE_SECRET_KEY');
echo "STRIPE_SECRET_KEY (getenv): " . ($secret_getenv ? "ZNALEZIONY (długość: " . strlen($secret_getenv) . ")" : "BRAK") . "\n";

$secret_server = $_SERVER['STRIPE_SECRET_KEY'] ?? null;
echo "STRIPE_SECRET_KEY (\$_SERVER): " . ($secret_server ? "ZNALEZIONY (długość: " . strlen($secret_server) . ")" : "BRAK") . "\n";

echo "\n5. Sprawdzanie .htaccess:\n";
if (file_exists('.htaccess')) {
    echo ".htaccess: ISTNIEJE\n";
    $htaccess_content = file_get_contents('.htaccess');
    if (strpos($htaccess_content, 'STRIPE_PUBLISHABLE_KEY') !== false) {
        echo ".htaccess zawiera STRIPE_PUBLISHABLE_KEY: TAK\n";
    } else {
        echo ".htaccess zawiera STRIPE_PUBLISHABLE_KEY: NIE\n";
    }
} else {
    echo ".htaccess: BRAK PLIKU\n";
}

echo "\n6. Sprawdzanie uprawnień PHP:\n";
echo "Funkcja getenv() dostępna: " . (function_exists('getenv') ? "TAK" : "NIE") . "\n";
echo "Dostęp do \$_SERVER: " . (isset($_SERVER) ? "TAK" : "NIE") . "\n";

echo "\n=== KONIEC DEBUGOWANIA ===\n";
echo "USUŃ TEN PLIK PO TESTACH!\n";
?>
