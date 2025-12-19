<?php
// Auto setup database jika belum ada
if (!file_exists('.db_setup_done')) {
    try {
        require_once 'config/database.php';
        $testConn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        file_put_contents('.db_setup_done', '1');
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), "Unknown database") !== false) {
            header('Location: auto_setup.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIG Desa</title>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1><i class="fas fa-map-marked-alt"></i> SIG Desa</h1>
            <nav>
                <a href="index.php"><i class="fas fa-map"></i> Peta</a>
                <a href="dashboard.php" class="active"><i class="fas fa-chart-bar"></i> Dashboard</a>
                <a href="admin.php"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </div>
    </header>

    <!-- Dashboard Content -->
    <main class="dashboard-content">
        <div class="container">
            <h2 class="page-title"><i class="fas fa-chart-bar"></i> Dashboard Statistik</h2>

            <!-- Stat Cards -->
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #4ECDC4;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalFasilitas">0</h3>
                        <p>Total Fasilitas</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #2ECC71;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalBaik">0</h3>
                        <p>Kondisi Baik</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #F39C12;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalRusak">0</h3>
                        <p>Butuh Perbaikan</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #3498DB;">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalKategori">0</h3>
                        <p>Kategori Fasilitas</p>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="charts-row">
                <div class="chart-card">
                    <h3><i class="fas fa-chart-pie"></i> Distribusi Kategori</h3>
                    <canvas id="kategoriChart"></canvas>
                </div>

                <div class="chart-card">
                    <h3><i class="fas fa-chart-bar"></i> Kondisi Fasilitas</h3>
                    <canvas id="kondisiChart"></canvas>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-card">
                <h3><i class="fas fa-history"></i> Riwayat Pembaruan Data</h3>
                <div class="table-responsive">
                    <table id="riwayatTable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Infrastruktur</th>
                                <th>Perubahan</th>
                                <th>Admin</th>
                            </tr>
                        </thead>
                        <tbody id="riwayatBody">
                            <tr>
                                <td colspan="4" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>


    <script src="assets/js/app.js"></script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>

