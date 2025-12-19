<?php
// Disable error display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

ob_start();
header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    
    if (isset($_SESSION['admin_id'])) {
        ob_clean();
        echo json_encode([
            'authenticated' => true,
            'admin' => [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'nama_lengkap' => $_SESSION['admin_nama']
            ]
        ]);
    } else {
        ob_clean();
        echo json_encode(['authenticated' => false]);
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['authenticated' => false, 'error' => $e->getMessage()]);
}

ob_end_flush();

