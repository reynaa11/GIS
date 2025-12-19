<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            margin-bottom: 20px;
        }
        .success {
            color: #2ECC71;
            padding: 15px;
            background: #d4edda;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #2ECC71;
        }
        .error {
            color: #E74C3C;
            padding: 15px;
            background: #f8d7da;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #E74C3C;
        }
        .info {
            color: #3498DB;
            padding: 15px;
            background: #d1ecf1;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #3498DB;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            font-weight: bold;
        }
        .btn:hover {
            background: #5568d3;
        }
        code {
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Setup Database SIG Desa</h1>
        
        <?php
        require_once 'config/database.php';
        
        // Cek koneksi ke MySQL (tanpa database)
        try {
            $conn = new PDO(
                "mysql:host=" . DB_HOST . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            
            echo '<div class="success">✓ Koneksi ke MySQL berhasil!</div>';
            
            // Cek apakah database sudah ada
            $stmt = $conn->query("SHOW DATABASES LIKE 'sig_desa'");
            $dbExists = $stmt->rowCount() > 0;
            
            if ($dbExists) {
                echo '<div class="info">ℹ Database "sig_desa" sudah ada.</div>';
                $conn->exec("USE sig_desa");
                $stmt = $conn->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                if (count($tables) > 0) {
                    echo '<div class="success">✓ Database sudah memiliki ' . count($tables) . ' tabel. Database siap digunakan!</div>';
                    echo '<p><a href="index.php" class="btn">Lanjut ke Aplikasi →</a></p>';
                } else {
                    echo '<div class="error">✗ Database kosong. Silakan import file <code>database.sql</code> melalui phpMyAdmin.</div>';
                }
            } else {
                echo '<div class="error">✗ Database "sig_desa" belum ada.</div>';
                echo '<div class="info">';
                echo '<h3>📋 Cara Membuat Database:</h3>';
                echo '<h4>Opsi 1: Via phpMyAdmin (Paling Mudah)</h4>';
                echo '<ol>';
                echo '<li>Buka <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>';
                echo '<li>Klik <strong>"New"</strong> di sidebar kiri</li>';
                echo '<li>Nama database: <code>sig_desa</code></li>';
                echo '<li>Collation: <code>utf8mb4_unicode_ci</code></li>';
                echo '<li>Klik <strong>"Create"</strong></li>';
                echo '<li>Pilih database <code>sig_desa</code></li>';
                echo '<li>Klik tab <strong>"Import"</strong></li>';
                echo '<li>Pilih file <code>database.sql</code> dari folder project</li>';
                echo '<li>Klik <strong>"Go"</strong></li>';
                echo '</ol>';
                
                echo '<h4>Opsi 2: Via Command Line</h4>';
                echo '<pre>mysql -u root -p < database.sql</pre>';
                echo '<p>Atau buka MySQL dan jalankan:</p>';
                echo '<pre>CREATE DATABASE sig_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sig_desa;
SOURCE database.sql;</pre>';
                echo '</div>';
            }
            
        } catch (PDOException $e) {
            echo '<div class="error">✗ Koneksi ke MySQL gagal!</div>';
            echo '<div class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '<div class="info">';
            echo '<h3>🔧 Solusi:</h3>';
            echo '<ol>';
            echo '<li>Pastikan MySQL/MariaDB sudah berjalan di Laragon</li>';
            echo '<li>Buka Laragon → Klik <strong>"Start All"</strong></li>';
            echo '<li>Cek konfigurasi di <code>config/database.php</code>:</li>';
            echo '<ul>';
            echo '<li>DB_HOST: <code>' . DB_HOST . '</code></li>';
            echo '<li>DB_USER: <code>' . DB_USER . '</code></li>';
            echo '<li>DB_PASS: <code>' . (DB_PASS ? '***' : '(kosong)') . '</code></li>';
            echo '</ul>';
            echo '</ol>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
