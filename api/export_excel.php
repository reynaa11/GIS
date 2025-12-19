<?php
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="laporan_infrastruktur_' . date('Y-m-d') . '.xls"');

require_once '../config/database.php';

$conn = getDBConnection();

try {
    $stmt = $conn->query("
        SELECT i.*, k.nama_kategori, ko.nama_kondisi
        FROM infrastruktur i
        JOIN kategori_fasilitas k ON i.kategori_id = k.id
        JOIN kondisi_fasilitas ko ON i.kondisi_id = ko.id
        ORDER BY k.nama_kategori, i.nama
    ");
    $data = $stmt->fetchAll();
    
    echo '<table border="1">';
    echo '<tr>';
    echo '<th>No</th>';
    echo '<th>Nama</th>';
    echo '<th>Kategori</th>';
    echo '<th>Kondisi</th>';
    echo '<th>Latitude</th>';
    echo '<th>Longitude</th>';
    echo '<th>Deskripsi</th>';
    echo '<th>Pengelola</th>';
    echo '<th>Alamat</th>';
    echo '<th>Tahun Dibangun</th>';
    echo '</tr>';
    
    foreach ($data as $index => $row) {
        echo '<tr>';
        echo '<td>' . ($index + 1) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_kategori']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_kondisi']) . '</td>';
        echo '<td>' . $row['latitude'] . '</td>';
        echo '<td>' . $row['longitude'] . '</td>';
        echo '<td>' . htmlspecialchars($row['deskripsi'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($row['pengelola'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($row['alamat'] ?? '') . '</td>';
        echo '<td>' . ($row['tahun_dibangun'] ?? '') . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

