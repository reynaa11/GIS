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
        // Database OK, create marker file
        file_put_contents('.db_setup_done', '1');
    } catch (PDOException $e) {
        // Database belum ada, redirect ke setup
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
    <title>Sistem Informasi Geografis Desa</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1><i class="fas fa-map-marked-alt"></i> SIG Desa</h1>
            <nav>
                <a href="index.php" class="active"><i class="fas fa-map"></i> Peta</a>
                <a href="dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
                <a href="admin.php"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3><i class="fas fa-search"></i> Pencarian</h3>
                <input type="text" id="searchInput" placeholder="Cari fasilitas..." class="search-input">
                <button id="searchBtn" class="btn-primary"><i class="fas fa-search"></i> Cari</button>
            </div>

            <div class="sidebar-section">
                <h3><i class="fas fa-filter"></i> Filter</h3>
                
                <div class="filter-group">
                    <label>Kategori:</label>
                    <select id="filterKategori" class="filter-select">
                        <option value="">Semua Kategori</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Kondisi:</label>
                    <select id="filterKondisi" class="filter-select">
                        <option value="">Semua Kondisi</option>
                    </select>
                </div>

                <button id="resetFilter" class="btn-secondary"><i class="fas fa-redo"></i> Reset</button>
            </div>

            <div class="sidebar-section">
                <h3><i class="fas fa-layer-group"></i> Layer</h3>
                <div class="layer-controls">
                    <label><input type="checkbox" id="layerBoundary" checked> Batas Wilayah</label>
                    <label><input type="checkbox" id="layerRoad" checked> Jalan Desa</label>
                    <label><input type="checkbox" id="layerBridge" checked> Jembatan</label>
                    <label><input type="checkbox" id="layerFacility" checked> Fasilitas Umum</label>
                    <label><input type="checkbox" id="layerSocial" checked> Sosial & Ekonomi</label>
                    <label><input type="checkbox" id="layerPlan" checked> Rencana Pembangunan</label>
                </div>
            </div>

            <div class="sidebar-section">
                <h3><i class="fas fa-download"></i> Export</h3>
                <button id="exportPDF" class="btn-export"><i class="fas fa-file-pdf"></i> Export PDF</button>
                <button id="exportExcel" class="btn-export"><i class="fas fa-file-excel"></i> Export Excel</button>
            </div>
        </aside>

        <!-- Map Container -->
        <div class="map-container">
            <div id="map" style="width: 100%; height: 100%; min-height: 500px;">
                <div id="mapLoading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; z-index: 1000;">
                    <p><i class="fas fa-spinner fa-spin"></i> Memuat peta...</p>
                </div>
            </div>
            
            <!-- Info Panel -->
            <div id="infoPanel" class="info-panel" style="display:none;">
                <button class="close-btn" id="closeInfo">&times;</button>
                <div id="infoContent"></div>
            </div>
        </div>
    </main>


    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/map.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>

