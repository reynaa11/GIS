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
    $stmt = $conn->query("SHOW TABLES LIKE 'kondisi_fasilitas'");
    $tableExists = $stmt->rowCount() > 0;
    
    if (!$tableExists) {
        // Table doesn't exist, return default data
        ob_clean();
        echo json_encode([
            ['id' => 1, 'nama_kondisi' => 'Baik', 'warna' => '#2ECC71'],
            ['id' => 2, 'nama_kondisi' => 'Rusak Ringan', 'warna' => '#F39C12'],
            ['id' => 3, 'nama_kondisi' => 'Rusak Berat', 'warna' => '#E74C3C'],
            ['id' => 4, 'nama_kondisi' => 'Butuh Perbaikan', 'warna' => '#3498DB']
        ]);
        ob_end_flush();
        exit;
    }
    
    $stmt = $conn->query("SELECT * FROM kondisi_fasilitas ORDER BY id");
    $kondisi = $stmt->fetchAll();
    
    // If table is empty, return default data
    if (empty($kondisi)) {
        ob_clean();
        echo json_encode([
            ['id' => 1, 'nama_kondisi' => 'Baik', 'warna' => '#2ECC71'],
            ['id' => 2, 'nama_kondisi' => 'Rusak Ringan', 'warna' => '#F39C12'],
            ['id' => 3, 'nama_kondisi' => 'Rusak Berat', 'warna' => '#E74C3C'],
            ['id' => 4, 'nama_kondisi' => 'Butuh Perbaikan', 'warna' => '#3498DB']
        ]);
        ob_end_flush();
        exit;
    }
    
    ob_clean();
    echo json_encode($kondisi);
} catch (PDOException $e) {
    // Database error, return default data as fallback
    ob_clean();
    echo json_encode([
        ['id' => 1, 'nama_kondisi' => 'Baik', 'warna' => '#2ECC71'],
        ['id' => 2, 'nama_kondisi' => 'Rusak Ringan', 'warna' => '#F39C12'],
        ['id' => 3, 'nama_kondisi' => 'Rusak Berat', 'warna' => '#E74C3C'],
        ['id' => 4, 'nama_kondisi' => 'Butuh Perbaikan', 'warna' => '#3498DB']
    ]);
} catch (Exception $e) {
    // Any other error, return default data as fallback
    ob_clean();
    echo json_encode([
        ['id' => 1, 'nama_kondisi' => 'Baik', 'warna' => '#2ECC71'],
        ['id' => 2, 'nama_kondisi' => 'Rusak Ringan', 'warna' => '#F39C12'],
        ['id' => 3, 'nama_kondisi' => 'Rusak Berat', 'warna' => '#E74C3C'],
        ['id' => 4, 'nama_kondisi' => 'Butuh Perbaikan', 'warna' => '#3498DB']
    ]);
}

ob_end_flush();
