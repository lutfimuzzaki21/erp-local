<?php
require __DIR__ . '/vendor/autoload.php';

// Bootstrap CodeIgniter
$app = require_once FCPATH . '../app/Config/Paths.php';
$app = new \CodeIgniter\CodeIgniter($app);
$app->initialize();

// Get session
$session = \Config\Services::session();
$user = $session->get('user');

echo "=== DEBUG SESSION ===\n";
print_r($user);

echo "\n=== CHECK ROLE ===\n";
if ($user) {
    echo "User ID: " . ($user['id'] ?? 'NULL') . "\n";
    echo "Role ID: " . ($user['role_id'] ?? 'NULL') . "\n";
    echo "Role Name: " . ($user['role'] ?? 'NULL') . "\n";
}
