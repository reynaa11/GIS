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
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    ob_end_flush();
    exit;
}
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null;
$kondisi = isset($_GET['kondisi']) ? $_GET['kondisi'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;

try {
    $sql = "SELECT i.*, k.nama_kategori, k.icon, k.warna as warna_kategori, 
            ko.nama_kondisi, ko.warna as warna_kondisi
            FROM infrastruktur i
            JOIN kategori_fasilitas k ON i.kategori_id = k.id
            JOIN kondisi_fasilitas ko ON i.kondisi_id = ko.id
            WHERE 1=1";
    
    $params = [];
    
    if ($kategori) {
        $sql .= " AND i.kategori_id = ?";
        $params[] = $kategori;
    }
    
    if ($kondisi) {
        $sql .= " AND i.kondisi_id = ?";
        $params[] = $kondisi;
    }
    
    if ($search) {
        $sql .= " AND (i.nama LIKE ? OR i.deskripsi LIKE ? OR i.alamat LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    
    // Format sebagai GeoJSON
    $features = [];
    foreach ($results as $row) {
        $features[] = [
            'type' => 'Feature',
            'properties' => [
                'id' => $row['id'],
                'nama' => $row['nama'],
                'kategori' => $row['nama_kategori'],
                'kategori_id' => $row['kategori_id'],
                'icon' => $row['icon'],
                'warna_kategori' => $row['warna_kategori'],
                'kondisi' => $row['nama_kondisi'],
                'kondisi_id' => $row['kondisi_id'],
                'warna_kondisi' => $row['warna_kondisi'],
                'deskripsi' => $row['deskripsi'],
                'foto' => $row['foto'],
                'pengelola' => $row['pengelola'],
                'alamat' => $row['alamat'],
                'tahun_dibangun' => $row['tahun_dibangun'],
                'updated_at' => $row['updated_at']
            ],
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [(float)$row['longitude'], (float)$row['latitude']]
            ]
        ];
    }
    
    ob_clean();
    echo json_encode([
        'type' => 'FeatureCollection',
        'features' => $features
    ]);
    
} catch (PDOException $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}

ob_end_flush();

