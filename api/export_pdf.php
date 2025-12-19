<?php
require_once '../config/database.php';
require_once '../vendor/autoload.php'; // Untuk TCPDF atau library PDF lainnya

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
    
    // Simple PDF generation (using basic HTML to PDF approach)
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Infrastruktur Desa</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1 { text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #4CAF50; color: white; }
            tr:nth-child(even) { background-color: #f2f2f2; }
        </style>
    </head>
    <body>
        <h1>Laporan Infrastruktur Desa</h1>
        <p>Tanggal: <?php echo date('d/m/Y H:i:s'); ?></p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Kondisi</th>
                    <th>Koordinat</th>
                    <th>Pengelola</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $index => $row): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kondisi']); ?></td>
                    <td><?php echo $row['latitude'] . ', ' . $row['longitude']; ?></td>
                    <td><?php echo htmlspecialchars($row['pengelola'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
    </html>
    <?php
    // Note: Untuk PDF sebenarnya, gunakan library seperti TCPDF atau mPDF
    // Ini adalah versi HTML yang bisa dicetak sebagai PDF dari browser
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

