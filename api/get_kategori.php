<?php
// Disable error display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

ob_start();
header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    $conn = getDBConnection();
    
    // Check if table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'kategori_fasilitas'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        // Table doesn't exist, return default data
        ob_clean();
        echo json_encode([
            ['id' => 1, 'nama_kategori' => 'Jalan Desa', 'icon' => 'road', 'warna' => '#FF6B6B'],
            ['id' => 2, 'nama_kategori' => 'Jembatan', 'icon' => 'bridge', 'warna' => '#4ECDC4'],
            ['id' => 3, 'nama_kategori' => 'Pendidikan', 'icon' => 'school', 'warna' => '#45B7D1'],
            ['id' => 4, 'nama_kategori' => 'Ibadah', 'icon' => 'mosque', 'warna' => '#96CEB4'],
            ['id' => 5, 'nama_kategori' => 'Kesehatan', 'icon' => 'hospital', 'warna' => '#FFEAA7'],
            ['id' => 6, 'nama_kategori' => 'Fasilitas Sosial', 'icon' => 'community', 'warna' => '#DDA0DD'],
            ['id' => 7, 'nama_kategori' => 'Fasilitas Ekonomi', 'icon' => 'shop', 'warna' => '#FFA07A'],
            ['id' => 8, 'nama_kategori' => 'Rencana Pembangunan', 'icon' => 'plan', 'warna' => '#98D8C8']
        ]);
        ob_end_flush();
        exit;
    }
    
    $stmt = $conn->query("SELECT * FROM kategori_fasilitas ORDER BY nama_kategori");
    $kategori = $stmt->fetchAll();
    
    // If table is empty, return default data
    if (empty($kategori)) {
        ob_clean();
        echo json_encode([
            ['id' => 1, 'nama_kategori' => 'Jalan Desa', 'icon' => 'road', 'warna' => '#FF6B6B'],
            ['id' => 2, 'nama_kategori' => 'Jembatan', 'icon' => 'bridge', 'warna' => '#4ECDC4'],
            ['id' => 3, 'nama_kategori' => 'Pendidikan', 'icon' => 'school', 'warna' => '#45B7D1'],
            ['id' => 4, 'nama_kategori' => 'Ibadah', 'icon' => 'mosque', 'warna' => '#96CEB4'],
            ['id' => 5, 'nama_kategori' => 'Kesehatan', 'icon' => 'hospital', 'warna' => '#FFEAA7'],
            ['id' => 6, 'nama_kategori' => 'Fasilitas Sosial', 'icon' => 'community', 'warna' => '#DDA0DD'],
            ['id' => 7, 'nama_kategori' => 'Fasilitas Ekonomi', 'icon' => 'shop', 'warna' => '#FFA07A'],
            ['id' => 8, 'nama_kategori' => 'Rencana Pembangunan', 'icon' => 'plan', 'warna' => '#98D8C8']
        ]);
        ob_end_flush();
        exit;
    }
    
    ob_clean();
    echo json_encode($kategori);
} catch (PDOException $e) {
    // Database error, return default data as fallback
    ob_clean();
    echo json_encode([
        ['id' => 1, 'nama_kategori' => 'Jalan Desa', 'icon' => 'road', 'warna' => '#FF6B6B'],
        ['id' => 2, 'nama_kategori' => 'Jembatan', 'icon' => 'bridge', 'warna' => '#4ECDC4'],
        ['id' => 3, 'nama_kategori' => 'Pendidikan', 'icon' => 'school', 'warna' => '#45B7D1'],
        ['id' => 4, 'nama_kategori' => 'Ibadah', 'icon' => 'mosque', 'warna' => '#96CEB4'],
        ['id' => 5, 'nama_kategori' => 'Kesehatan', 'icon' => 'hospital', 'warna' => '#FFEAA7'],
        ['id' => 6, 'nama_kategori' => 'Fasilitas Sosial', 'icon' => 'community', 'warna' => '#DDA0DD'],
        ['id' => 7, 'nama_kategori' => 'Fasilitas Ekonomi', 'icon' => 'shop', 'warna' => '#FFA07A'],
        ['id' => 8, 'nama_kategori' => 'Rencana Pembangunan', 'icon' => 'plan', 'warna' => '#98D8C8']
    ]);
} catch (Exception $e) {
    // Any other error, return default data as fallback
    ob_clean();
    echo json_encode([
        ['id' => 1, 'nama_kategori' => 'Jalan Desa', 'icon' => 'road', 'warna' => '#FF6B6B'],
        ['id' => 2, 'nama_kategori' => 'Jembatan', 'icon' => 'bridge', 'warna' => '#4ECDC4'],
        ['id' => 3, 'nama_kategori' => 'Pendidikan', 'icon' => 'school', 'warna' => '#45B7D1'],
        ['id' => 4, 'nama_kategori' => 'Ibadah', 'icon' => 'mosque', 'warna' => '#96CEB4'],
        ['id' => 5, 'nama_kategori' => 'Kesehatan', 'icon' => 'hospital', 'warna' => '#FFEAA7'],
        ['id' => 6, 'nama_kategori' => 'Fasilitas Sosial', 'icon' => 'community', 'warna' => '#DDA0DD'],
        ['id' => 7, 'nama_kategori' => 'Fasilitas Ekonomi', 'icon' => 'shop', 'warna' => '#FFA07A'],
        ['id' => 8, 'nama_kategori' => 'Rencana Pembangunan', 'icon' => 'plan', 'warna' => '#98D8C8']
    ]);
}

ob_end_flush();
