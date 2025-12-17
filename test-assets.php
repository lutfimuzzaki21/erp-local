<?php
// Test file to verify asset paths
echo "<!DOCTYPE html>\n";
echo "<html><head><title>Asset Test</title></head><body>\n";
echo "<h1>Asset Path Test</h1>\n";

// Test base_url helper
require __DIR__ . '/vendor/autoload.php';
$app = \Config\Services::codeigniter();
$app->initialize();

echo "<h2>Base URL: " . base_url() . "</h2>\n";
echo "<h2>Asset URLs:</h2>\n";
echo "<ul>\n";
echo "<li>Logo: " . base_url('uploads/logo/logo-casandra.png') . "</li>\n";
echo "<li>CSS: " . base_url('assets/css/app.css') . "</li>\n";
echo "<li>JS: " . base_url('assets/js/app.js') . "</li>\n";
echo "</ul>\n";

echo "<h2>File Existence Check:</h2>\n";
echo "<ul>\n";
$logo = __DIR__ . '/uploads/logo/logo-casandra.png';
$css = __DIR__ . '/assets/css/app.css';
$js = __DIR__ . '/assets/js/app.js';

echo "<li>Logo exists: " . (file_exists($logo) ? '✓ YES' : '✗ NO') . "</li>\n";
echo "<li>CSS exists: " . (file_exists($css) ? '✓ YES' : '✗ NO') . "</li>\n";
echo "<li>JS exists: " . (file_exists($js) ? '✓ YES' : '✗ NO') . "</li>\n";
echo "</ul>\n";

echo "<h2>Visual Test:</h2>\n";
echo "<div style='padding:20px; background:#f0f0f0;'>\n";
echo "<img src='" . base_url('uploads/logo/logo-casandra.png') . "' alt='Logo' style='width:100px;'><br>\n";
echo "<button class='btn btn-primary' style='margin-top:10px; padding:10px 20px; background:#007bff; color:white; border:none; border-radius:5px;'>Test Button</button>\n";
echo "</div>\n";

echo "</body></html>";
