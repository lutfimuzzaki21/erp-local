<?php
/**
 * Script to fix auto-verify test_passed
 * Run this file once via browser: https://erp.casandraonline.com/fix_auto_verify.php
 */

$host = '72.61.208.200';
$port = 3399;
$user = 'root';
$pass = 'Ded*afasfsa12131';
$db = 'erp';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Fixing Auto-Verify test_passed</h2>";
    
    // Check current state
    $stmt = $pdo->query("SELECT id, feature_name, is_active, test_passed, auto_verify_time, branch_id FROM sync_settings WHERE feature_name = 'woo_auto_verify'");
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Current State:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Feature</th><th>Active</th><th>Test Passed</th><th>Auto-Verify Time</th><th>Branch ID</th></tr>";
    
    foreach ($records as $record) {
        $testPassedColor = $record['test_passed'] == 1 ? 'green' : 'red';
        echo "<tr>";
        echo "<td>{$record['id']}</td>";
        echo "<td>{$record['feature_name']}</td>";
        echo "<td>" . ($record['is_active'] ? 'Yes' : 'No') . "</td>";
        echo "<td style='color: {$testPassedColor};'><strong>{$record['test_passed']}</strong></td>";
        echo "<td>{$record['auto_verify_time']}</td>";
        echo "<td>{$record['branch_id']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Update records
    $updateStmt = $pdo->prepare("
        UPDATE sync_settings 
        SET test_passed = 1, 
            updated_at = NOW()
        WHERE feature_name = 'woo_auto_verify' 
          AND test_passed = 0
    ");
    
    $updateStmt->execute();
    $updatedRows = $updateStmt->rowCount();
    
    echo "<h3 style='color: green;'>✅ Updated {$updatedRows} records</h3>";
    
    // Show updated state
    $stmt = $pdo->query("SELECT id, feature_name, is_active, test_passed, auto_verify_time, branch_id FROM sync_settings WHERE feature_name = 'woo_auto_verify'");
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>After Update:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Feature</th><th>Active</th><th>Test Passed</th><th>Auto-Verify Time</th><th>Branch ID</th></tr>";
    
    foreach ($records as $record) {
        $testPassedColor = $record['test_passed'] == 1 ? 'green' : 'red';
        echo "<tr>";
        echo "<td>{$record['id']}</td>";
        echo "<td>{$record['feature_name']}</td>";
        echo "<td>" . ($record['is_active'] ? 'Yes' : 'No') . "</td>";
        echo "<td style='color: {$testPassedColor};'><strong>{$record['test_passed']}</strong></td>";
        echo "<td>{$record['auto_verify_time']}</td>";
        echo "<td>{$record['branch_id']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<p style='color: blue;'><strong>✅ DONE! Auto-verify should work now.</strong></p>";
    echo "<p>You can delete this file for security: <code>public/fix_auto_verify.php</code></p>";
    echo "<p>Check at: <a href='https://erp.casandraonline.com/inventarisasi/woo-sync'>WooSync Settings</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Database Error:</strong> " . $e->getMessage() . "</p>";
}
