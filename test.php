<?php
// Prosty test PHP - sprawdza czy serwer działa
header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>";
echo "<html><head><title>Test PHP</title></head><body>";
echo "<h1>✅ PHP działa!</h1>";
echo "<p>Wersja PHP: " . phpversion() . "</p>";
echo "<p>Czas serwera: " . date('Y-m-d H:i:s') . "</p>";

// Test include stripe-config.php
echo "<h2>Test konfiguracji Stripe:</h2>";
if (file_exists('stripe-config.php')) {
    echo "✅ Plik stripe-config.php istnieje<br>";
    try {
        $config = include 'stripe-config.php';
        if (isset($config['publishable_key'])) {
            echo "✅ Publishable key znaleziony (długość: " . strlen($config['publishable_key']) . ")<br>";
        } else {
            echo "❌ Brak publishable key w konfiguracji<br>";
        }
        if (isset($config['secret_key'])) {
            echo "✅ Secret key znaleziony (długość: " . strlen($config['secret_key']) . ")<br>";
        } else {
            echo "❌ Brak secret key w konfiguracji<br>";
        }
    } catch (Exception $e) {
        echo "❌ Błąd ładowania konfiguracji: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ Plik stripe-config.php nie istnieje<br>";
}

echo "</body></html>";
?>
