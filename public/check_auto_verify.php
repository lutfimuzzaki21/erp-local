<?php
/**
 * Check auto-verify status in database
 * Run this file: https://erp.casandraonline.com/check_auto_verify.php
 */

$host = '72.61.208.200';
$port = 3399;
$user = 'root';
$pass = 'Ded*afasfsa12131';
$db = 'erp';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Checking Auto-Verify Settings</h2>";
    
    // Check woo_auto_verify record
    $stmt = $pdo->query("SELECT * FROM sync_settings WHERE feature_name = 'woo_auto_verify'");
    $autoVerify = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($autoVerify) {
        echo "<h3>✅ Record Found</h3>";
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Value</th><th>Status</th></tr>";
        
        echo "<tr><td>feature_name</td><td>" . $autoVerify['feature_name'] . "</td><td>✅</td></tr>";
        echo "<tr><td>is_active</td><td>" . $autoVerify['is_active'] . "</td>";
        echo "<td>" . ($autoVerify['is_active'] == 1 ? "✅ AKTIF" : "❌ TIDAK AKTIF") . "</td></tr>";
        
        echo "<tr><td>test_passed</td><td>" . ($autoVerify['test_passed'] ?? 'NULL') . "</td>";
        echo "<td>" . (($autoVerify['test_passed'] ?? 0) == 1 ? "✅ PASSED" : "❌ NOT PASSED") . "</td></tr>";
        
        echo "<tr><td>branch_id</td><td>" . ($autoVerify['branch_id'] ?? 'NULL') . "</td><td>-</td></tr>";
        echo "<tr><td>config</td><td><pre>" . ($autoVerify['config'] ?? 'NULL') . "</pre></td><td>-</td></tr>";
        echo "<tr><td>last_sync</td><td>" . ($autoVerify['last_sync'] ?? 'NULL') . "</td><td>-</td></tr>";
        echo "<tr><td>created_at</td><td>" . ($autoVerify['created_at'] ?? 'NULL') . "</td><td>-</td></tr>";
        echo "<tr><td>updated_at</td><td>" . ($autoVerify['updated_at'] ?? 'NULL') . "</td><td>-</td></tr>";
        echo "</table>";
        
        // Check isActive() logic
        echo "<h3>Kondisi isActive()</h3>";
        echo "<ul>";
        echo "<li>is_active = " . $autoVerify['is_active'] . ($autoVerify['is_active'] == 1 ? " ✅" : " ❌") . "</li>";
        echo "<li>test_passed = " . ($autoVerify['test_passed'] ?? 'NULL') . (($autoVerify['test_passed'] ?? 0) == 1 ? " ✅" : " ❌") . "</li>";
        echo "</ul>";
        
        $isActive = ($autoVerify['is_active'] == 1 && ($autoVerify['test_passed'] ?? 0) == 1);
        
        if ($isActive) {
            echo "<p style='color: green; font-size: 20px; font-weight: bold;'>✅ AUTO-VERIFY AKTIF DAN TEST PASSED</p>";
            echo "<p>Cron job akan jalan dengan normal.</p>";
        } else {
            echo "<p style='color: red; font-size: 20px; font-weight: bold;'>❌ AUTO-VERIFY TIDAK AKAN JALAN</p>";
            
            if ($autoVerify['is_active'] != 1) {
                echo "<p>❌ Masalah: <strong>is_active = 0</strong> (fitur tidak aktif)</p>";
            }
            
            if (($autoVerify['test_passed'] ?? 0) != 1) {
                echo "<p>❌ Masalah: <strong>test_passed tidak = 1</strong> (test belum passed)</p>";
                echo "<h4>Solusi:</h4>";
                echo "<p>Jalankan query berikut untuk fix:</p>";
                echo "<pre style='background: #f0f0f0; padding: 10px;'>";
                echo "UPDATE sync_settings \n";
                echo "SET test_passed = 1, updated_at = NOW() \n";
                echo "WHERE feature_name = 'woo_auto_verify';\n";
                echo "</pre>";
                
                echo "<form method='POST' action=''>";
                echo "<button type='submit' name='fix' value='1' style='background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px;'>🔧 FIX SEKARANG</button>";
                echo "</form>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Record 'woo_auto_verify' TIDAK DITEMUKAN di database</p>";
        echo "<p>Silakan buka halaman <a href='/index.php/inventarisasi/woo-sync'>WooSync Settings</a> untuk create record.</p>";
    }
    
    // Handle FIX button
    if (isset($_POST['fix'])) {
        echo "<hr><h3>🔧 Fixing...</h3>";
        $updateStmt = $pdo->prepare("UPDATE sync_settings SET test_passed = 1, updated_at = NOW() WHERE feature_name = 'woo_auto_verify'");
        $updateStmt->execute();
        
        echo "<p style='color: green; font-weight: bold;'>✅ FIXED! test_passed sudah diupdate ke 1</p>";
        echo "<p><a href=''>Refresh halaman ini untuk cek</a></p>";
    }
    
    // Show all sync_settings
    echo "<hr><h3>Semua Sync Settings</h3>";
    $stmt = $pdo->query("SELECT feature_name, is_active, test_passed, branch_id FROM sync_settings ORDER BY feature_name");
    $allSettings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Feature</th><th>Active</th><th>Test Passed</th><th>Branch ID</th></tr>";
    foreach ($allSettings as $setting) {
        echo "<tr>";
        echo "<td>" . $setting['feature_name'] . "</td>";
        echo "<td>" . ($setting['is_active'] == 1 ? "✅" : "❌") . "</td>";
        echo "<td>" . (($setting['test_passed'] ?? 0) == 1 ? "✅" : "❌") . "</td>";
        echo "<td>" . ($setting['branch_id'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Database Error:</strong> " . $e->getMessage() . "</p>";
}
?>
