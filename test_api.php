<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test API</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 3px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Test API Endpoints</h1>
    
    <div class="test-section">
        <h2>1. Test Koneksi Database</h2>
        <?php
        try {
            require_once 'config/database.php';
            $conn = getDBConnection();
            echo "<p class='success'>✓ Koneksi database berhasil!</p>";
        } catch (Exception $e) {
            echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>2. Test API Get Kategori</h2>
        <?php
        try {
            $conn = getDBConnection();
            $stmt = $conn->query("SELECT * FROM kategori_fasilitas ORDER BY nama_kategori");
            $kategori = $stmt->fetchAll();
            
            if (count($kategori) > 0) {
                echo "<p class='success'>✓ Data kategori ditemukan: " . count($kategori) . " item</p>";
                echo "<pre>";
                print_r($kategori);
                echo "</pre>";
            } else {
                echo "<p class='error'>✗ Tabel kategori_fasilitas kosong!</p>";
                echo "<p>Solusi: Import database.sql atau jalankan query INSERT untuk kategori</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>3. Test API Get Kondisi</h2>
        <?php
        try {
            $conn = getDBConnection();
            $stmt = $conn->query("SELECT * FROM kondisi_fasilitas ORDER BY id");
            $kondisi = $stmt->fetchAll();
            
            if (count($kondisi) > 0) {
                echo "<p class='success'>✓ Data kondisi ditemukan: " . count($kondisi) . " item</p>";
                echo "<pre>";
                print_r($kondisi);
                echo "</pre>";
            } else {
                echo "<p class='error'>✗ Tabel kondisi_fasilitas kosong!</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>4. Test API Endpoint (JSON)</h2>
        <p>Buka di browser baru:</p>
        <ul>
            <li><a href="api/get_kategori.php" target="_blank">api/get_kategori.php</a></li>
            <li><a href="api/get_kondisi.php" target="_blank">api/get_kondisi.php</a></li>
        </ul>
    </div>
    
    <div class="test-section">
        <h2>5. Solusi jika Data Kosong</h2>
        <p>Jika tabel kosong, jalankan query berikut di phpMyAdmin:</p>
        <pre>
INSERT INTO kategori_fasilitas (nama_kategori, icon, warna) VALUES
('Jalan Desa', 'road', '#FF6B6B'),
('Jembatan', 'bridge', '#4ECDC4'),
('Pendidikan', 'school', '#45B7D1'),
('Ibadah', 'mosque', '#96CEB4'),
('Kesehatan', 'hospital', '#FFEAA7'),
('Fasilitas Sosial', 'community', '#DDA0DD'),
('Fasilitas Ekonomi', 'shop', '#FFA07A'),
('Rencana Pembangunan', 'plan', '#98D8C8');

INSERT INTO kondisi_fasilitas (nama_kondisi, warna) VALUES
('Baik', '#2ECC71'),
('Rusak Ringan', '#F39C12'),
('Rusak Berat', '#E74C3C'),
('Butuh Perbaikan', '#3498DB');
        </pre>
    </div>
</body>
</html>

