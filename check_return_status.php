<?php
// Check return status
require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$db = new mysqli(
    $_ENV['database.default.hostname'],
    $_ENV['database.default.username'],
    $_ENV['database.default.password'],
    $_ENV['database.default.database']
);

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "Checking return status...\n\n";

$result = $db->query("SELECT id, no_retur, customer_name, status_verifikasi, catatan FROM returns WHERE no_retur LIKE '%63866%' ORDER BY id DESC LIMIT 5");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}\n";
        echo "No Retur: {$row['no_retur']}\n";
        echo "Customer: {$row['customer_name']}\n";
        echo "Status: {$row['status_verifikasi']}\n";
        echo "Catatan: {$row['catatan']}\n";
        echo "---\n";
    }
} else {
    echo "Query error: " . $db->error . "\n";
}

$db->close();
