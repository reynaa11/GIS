<?php
// Test koneksi database
require_once 'config/database.php';

echo "<h2>Test Koneksi Database</h2>";

try {
    $conn = getDBConnection();
    echo "<p style='color: green;'>✓ Koneksi database berhasil!</p>";
    
    // Test query
    $stmt = $conn->query("SELECT COUNT(*) as total FROM admins");
    $result = $stmt->fetch();
    echo "<p>Total admin: " . $result['total'] . "</p>";
    
    // Test query admins
    $stmt = $conn->query("SELECT username, nama_lengkap FROM admins LIMIT 5");
    $admins = $stmt->fetchAll();
    
    echo "<h3>Daftar Admin:</h3>";
    echo "<ul>";
    foreach ($admins as $admin) {
        echo "<li>" . htmlspecialchars($admin['username']) . " - " . htmlspecialchars($admin['nama_lengkap']) . "</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Solusi:</strong></p>";
    echo "<ol>";
    echo "<li>Pastikan MySQL/MariaDB sudah berjalan</li>";
    echo "<li>Pastikan database 'sig_desa' sudah dibuat</li>";
    echo "<li>Import file database.sql melalui phpMyAdmin atau command line</li>";
    echo "<li>Cek konfigurasi di config/database.php</li>";
    echo "</ol>";
}

