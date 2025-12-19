<?php
// Script otomatis untuk membuat database
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h2>Membuat Database Otomatis...</h2>";

try {
    // Koneksi ke MySQL tanpa database
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "<p>✓ Koneksi MySQL berhasil</p>";
    
    // Buat database jika belum ada
    try {
        $conn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p>✓ Database '" . DB_NAME . "' berhasil dibuat</p>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'already exists') === false) {
            throw $e;
        }
        echo "<p>ℹ Database sudah ada</p>";
    }
    
    // Gunakan database
    $conn->exec("USE " . DB_NAME);
    
    // Baca dan eksekusi file SQL
    $sqlFile = file_get_contents('database.sql');
    
    // Hapus komentar
    $sqlFile = preg_replace('/--.*$/m', '', $sqlFile);
    $sqlFile = preg_replace('/\/\*.*?\*\//s', '', $sqlFile);
    
    // Split by semicolon dan eksekusi
    $statements = explode(';', $sqlFile);
    $executed = 0;
    $errors = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement) || 
            stripos($statement, 'CREATE DATABASE') !== false ||
            stripos($statement, 'USE ') !== false) {
            continue;
        }
        
        try {
            $conn->exec($statement);
            $executed++;
        } catch (PDOException $e) {
            // Abaikan error untuk tabel yang sudah ada
            if (strpos($e->getMessage(), 'already exists') === false &&
                strpos($e->getMessage(), 'Duplicate') === false) {
                $errors++;
                echo "<p style='color:orange'>⚠ " . htmlspecialchars(substr($statement, 0, 50)) . "... - " . $e->getMessage() . "</p>";
            }
        }
    }
    
    echo "<p>✓ Selesai! ($executed statement dieksekusi";
    if ($errors > 0) {
        echo ", $errors warning";
    }
    echo ")</p>";
    
    // Verifikasi
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>✓ Total tabel: " . count($tables) . "</p>";
    
    // Cek data kategori
    try {
        $stmt = $conn->query("SELECT COUNT(*) as total FROM kategori_fasilitas");
        $result = $stmt->fetch();
        echo "<p>✓ Kategori: " . $result['total'] . " item</p>";
    } catch (Exception $e) {
        echo "<p style='color:orange'>⚠ Tabel kategori_fasilitas kosong, akan menggunakan data default</p>";
    }
    
    echo "<h3 style='color:green'>✓ Database siap digunakan!</h3>";
    echo "<p><a href='index.php' style='padding:10px 20px; background:#667eea; color:white; text-decoration:none; border-radius:5px;'>Lanjut ke Aplikasi →</a></p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color:red'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</h3>";
    echo "<p><strong>Solusi:</strong></p>";
    echo "<ol>";
    echo "<li>Pastikan MySQL berjalan di Laragon</li>";
    echo "<li>Buka Laragon → Start All</li>";
    echo "<li>Cek config/database.php (username/password)</li>";
    echo "</ol>";
}
?>

