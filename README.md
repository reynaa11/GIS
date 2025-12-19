# Sistem Informasi Geografis (SIG) Desa

Aplikasi web untuk mengelola dan memvisualisasikan data infrastruktur desa secara geografis.

## Fitur Utama

1. **Peta Interaktif**
   - Berbasis OpenStreetMap dengan Leaflet
   - Navigasi lengkap (zoom, drag, klik titik)
   - Layer kontrol untuk berbagai kategori

2. **Layer Informasi Infrastruktur**
   - Layer jalan desa
   - Layer jembatan
   - Layer fasilitas umum (pendidikan, ibadah, kesehatan)
   - Layer fasilitas sosial & ekonomi
   - Layer rencana pembangunan desa

3. **Detail Lokasi**
   - Informasi lengkap saat klik titik
   - Nama, kategori, kondisi
   - Deskripsi dan foto
   - Koordinat GPS
   - Keterangan pengelola

4. **Fitur Pencarian**
   - Pencarian berdasarkan nama fasilitas
   - Filter berdasarkan kategori
   - Filter berdasarkan kondisi

5. **Manajemen Data (Admin)**
   - Input titik baru
   - Edit data fasilitas
   - Hapus data
   - Upload foto
   - Update kondisi fasilitas

6. **Export Laporan**
   - Export PDF daftar infrastruktur
   - Export Excel untuk laporan
   - Rekap kondisi fasilitas

7. **Dashboard Statistik**
   - Total fasilitas per kategori
   - Kondisi fasilitas (baik/rusak/perbaikan)
   - Persebaran infrastruktur
   - Riwayat pembaruan data

## Instalasi

### 1. Database Setup

```bash
# Import database
mysql -u root -p < database.sql
```

Atau jalankan file `database.sql` melalui phpMyAdmin.

### 2. Konfigurasi Database

Edit file `config/database.php` sesuai dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sig_desa');
```

### 3. Upload Folder

Pastikan folder `uploads/` memiliki permission write untuk menyimpan foto.

```bash
mkdir uploads
chmod 755 uploads
```

### 4. Default Login

- **Username:** admin
- **Password:** password

**PENTING:** Ganti password default setelah instalasi pertama!

## Struktur Folder

```
Reynita/
├── api/                 # API endpoints
├── assets/
│   ├── css/            # Stylesheet
│   └── js/             # JavaScript files
├── config/             # Konfigurasi
├── uploads/            # Folder upload foto
├── index.php           # Halaman utama (peta)
├── dashboard.php       # Dashboard statistik
├── admin.php           # Panel admin
└── database.sql        # Database schema
```

## Teknologi

- **Backend:** PHP (PDO)
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Map:** Leaflet.js + OpenStreetMap
- **Charts:** Chart.js
- **Database:** MySQL/MariaDB

## Penggunaan

### Pengguna Umum

1. Buka `index.php` untuk melihat peta
2. Gunakan sidebar untuk:
   - Mencari fasilitas
   - Filter berdasarkan kategori/kondisi
   - Toggle layer visibility
   - Export laporan

### Admin

1. Login melalui tombol "Login" di header
2. Akses panel admin untuk:
   - Kelola data infrastruktur
   - Tambah/edit/hapus data
   - Upload foto
   - Pilih lokasi dari peta

## API Endpoints

- `GET api/get_infrastruktur.php` - Ambil data infrastruktur
- `GET api/get_statistik.php` - Ambil statistik
- `GET api/get_kategori.php` - Ambil kategori
- `GET api/get_kondisi.php` - Ambil kondisi
- `POST api/save_infrastruktur.php` - Simpan data baru
- `PUT api/save_infrastruktur.php` - Update data
- `DELETE api/save_infrastruktur.php` - Hapus data
- `POST api/upload_foto.php` - Upload foto
- `POST api/login.php` - Login admin
- `GET api/export_pdf.php` - Export PDF
- `GET api/export_excel.php` - Export Excel

## Catatan

- Pastikan PHP version >= 7.4
- Extension PHP yang diperlukan: PDO, PDO_MySQL, GD (untuk image processing)
- Browser modern yang mendukung ES6+

## Lisensi

Aplikasi ini dibuat untuk keperluan desa.

