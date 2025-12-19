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
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'total_fasilitas' => 0,
        'kategori_stats' => [],
        'kondisi_stats' => [],
        'riwayat_pembaruan' => []
    ]);
    ob_end_flush();
    exit;
}

try {
    // Total fasilitas per kategori (dengan fallback jika tabel tidak ada)
    try {
        $stmt = $conn->query("
            SELECT k.nama_kategori, k.icon, k.warna, COUNT(i.id) as jumlah
            FROM kategori_fasilitas k
            LEFT JOIN infrastruktur i ON k.id = i.kategori_id
            GROUP BY k.id, k.nama_kategori, k.icon, k.warna
            ORDER BY jumlah DESC
        ");
        $kategori_stats = $stmt->fetchAll();
    } catch (Exception $e) {
        // Jika tabel tidak ada, gunakan data default
        $kategori_stats = [];
    }
    
    // Total fasilitas per kondisi (dengan fallback)
    try {
        $stmt = $conn->query("
            SELECT ko.nama_kondisi, ko.warna, COUNT(i.id) as jumlah
            FROM kondisi_fasilitas ko
            LEFT JOIN infrastruktur i ON ko.id = i.kondisi_id
            GROUP BY ko.id, ko.nama_kondisi, ko.warna
            ORDER BY jumlah DESC
        ");
        $kondisi_stats = $stmt->fetchAll();
    } catch (Exception $e) {
        $kondisi_stats = [];
    }
    
    // Total semua fasilitas (dengan fallback)
    try {
        $stmt = $conn->query("SELECT COUNT(*) as total FROM infrastruktur");
        $total = $stmt->fetch()['total'];
    } catch (Exception $e) {
        $total = 0;
    }
    
    // Riwayat pembaruan terbaru (dengan fallback)
    try {
        $stmt = $conn->query("
            SELECT r.*, i.nama as nama_infrastruktur, a.nama_lengkap as admin_nama
            FROM riwayat_pembaruan r
            LEFT JOIN infrastruktur i ON r.infrastruktur_id = i.id
            LEFT JOIN admins a ON r.admin_id = a.id
            ORDER BY r.created_at DESC
            LIMIT 10
        ");
        $riwayat = $stmt->fetchAll();
    } catch (Exception $e) {
        $riwayat = [];
    }
    
    ob_clean();
    echo json_encode([
        'total_fasilitas' => (int)$total,
        'kategori_stats' => $kategori_stats,
        'kondisi_stats' => $kondisi_stats,
        'riwayat_pembaruan' => $riwayat
    ]);
    
} catch (PDOException $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

ob_end_flush();

