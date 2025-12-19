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

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Create new
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON data']);
        ob_end_flush();
        exit;
    }
    
    try {
        $sql = "INSERT INTO infrastruktur (nama, kategori_id, kondisi_id, latitude, longitude, 
                deskripsi, foto, pengelola, alamat, tahun_dibangun) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $data['nama'],
            $data['kategori_id'],
            $data['kondisi_id'],
            $data['latitude'],
            $data['longitude'],
            $data['deskripsi'] ?? null,
            $data['foto'] ?? null,
            $data['pengelola'] ?? null,
            $data['alamat'] ?? null,
            $data['tahun_dibangun'] ?? null
        ]);
        
        $id = $conn->lastInsertId();
        
        // Log riwayat (optional, skip if table doesn't exist)
        try {
            $sql_log = "INSERT INTO riwayat_pembaruan (infrastruktur_id, admin_id, perubahan) 
                        VALUES (?, ?, ?)";
            $stmt_log = $conn->prepare($sql_log);
            $stmt_log->execute([$id, null, 'Data baru ditambahkan']);
        } catch (Exception $e) {
            // Ignore log error
        }
        
        ob_clean();
        echo json_encode(['success' => true, 'id' => $id]);
        
    } catch (PDOException $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } catch (Exception $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    
} elseif ($method === 'PUT') {
    // Update existing
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['id'])) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['error' => 'Invalid data or missing ID']);
        ob_end_flush();
        exit;
    }
    
    try {
        $sql = "UPDATE infrastruktur SET 
                nama = ?, kategori_id = ?, kondisi_id = ?, latitude = ?, longitude = ?,
                deskripsi = ?, foto = ?, pengelola = ?, alamat = ?, tahun_dibangun = ?
                WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $data['nama'],
            $data['kategori_id'],
            $data['kondisi_id'],
            $data['latitude'],
            $data['longitude'],
            $data['deskripsi'] ?? null,
            $data['foto'] ?? null,
            $data['pengelola'] ?? null,
            $data['alamat'] ?? null,
            $data['tahun_dibangun'] ?? null,
            $data['id']
        ]);
        
        // Log riwayat (optional)
        try {
            $sql_log = "INSERT INTO riwayat_pembaruan (infrastruktur_id, admin_id, perubahan) 
                        VALUES (?, ?, ?)";
            $stmt_log = $conn->prepare($sql_log);
            $stmt_log->execute([$data['id'], null, 'Data diperbarui']);
        } catch (Exception $e) {
            // Ignore log error
        }
        
        ob_clean();
        echo json_encode(['success' => true]);
        
    } catch (PDOException $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } catch (Exception $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    
} elseif ($method === 'DELETE') {
    // Delete
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$id) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        ob_end_flush();
        exit;
    }
    
    try {
        $sql = "DELETE FROM infrastruktur WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        
        ob_clean();
        echo json_encode(['success' => true]);
        
    } catch (PDOException $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } catch (Exception $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    ob_clean();
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

ob_end_flush();
