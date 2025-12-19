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
    <title>Admin Panel - SIG Desa</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1><i class="fas fa-map-marked-alt"></i> SIG Desa</h1>
            <nav>
                <a href="index.php"><i class="fas fa-map"></i> Peta</a>
                <a href="dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
                <a href="admin.php" class="active"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </div>
    </header>

    <!-- Admin Content -->
    <main class="admin-content">
        <div class="admin-container">
            <!-- Sidebar Admin -->
            <aside class="admin-sidebar">
                <h3><i class="fas fa-tasks"></i> Menu Admin</h3>
                <ul class="admin-menu">
                    <li><a href="#" class="active" data-tab="data"><i class="fas fa-database"></i> Kelola Data</a></li>
                    <li><a href="#" data-tab="tambah"><i class="fas fa-plus-circle"></i> Tambah Data</a></li>
                </ul>
            </aside>

            <!-- Main Admin Panel -->
            <div class="admin-main">
                <!-- Data Management Tab -->
                <div id="dataTab" class="admin-tab active">
                    <h2><i class="fas fa-database"></i> Kelola Data Infrastruktur</h2>
                    
                    <div class="admin-filters">
                        <input type="text" id="adminSearch" placeholder="Cari data..." class="admin-input">
                        <select id="adminFilterKategori" class="admin-select">
                            <option value="">Semua Kategori</option>
                        </select>
                        <button id="adminRefresh" class="btn-primary"><i class="fas fa-sync"></i> Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Kondisi</th>
                                    <th>Koordinat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="adminTableBody">
                                <tr>
                                    <td colspan="6" class="text-center">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Data Tab -->
                <div id="tambahTab" class="admin-tab">
                    <h2><i class="fas fa-plus-circle"></i> Tambah Data Infrastruktur</h2>
                    
                    <form id="tambahForm" class="admin-form">
                        <input type="hidden" id="editId" value="">
                        
                        <div class="form-group">
                            <label>Nama Infrastruktur *</label>
                            <input type="text" id="formNama" required class="admin-input" placeholder="Contoh: SDN 1 Kedungmutih">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Kategori *</label>
                                <select id="formKategori" required class="admin-select">
                                    <option value="">Pilih Kategori</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Kondisi *</label>
                                <select id="formKondisi" required class="admin-select">
                                    <option value="">Pilih Kondisi</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Latitude *</label>
                                <input type="number" id="formLatitude" step="any" required class="admin-input" placeholder="-6.72083">
                            </div>

                            <div class="form-group">
                                <label>Longitude *</label>
                                <input type="number" id="formLongitude" step="any" required class="admin-input" placeholder="110.62139">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" id="formAlamat" class="admin-input" placeholder="Alamat lengkap">
                        </div>

                        <div class="form-actions">
                            <button type="button" id="pickLocation" class="btn-info">
                                <i class="fas fa-map-marker-alt"></i> Pilih Lokasi dari Peta
                            </button>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="button" id="resetForm" class="btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                        </div>
                    </form>

                    <!-- Map for Location Picker -->
                    <div id="locationPickerMap" style="display:none; margin-top: 20px;">
                        <h3>Klik pada peta untuk memilih lokasi</h3>
                        <div id="pickerMap" style="height: 400px; width: 100%; border-radius: 5px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script src="assets/js/app.js"></script>
    <script src="assets/js/admin.js"></script>
</body>
</html>

