# Panduan Instalasi SIG Desa

## Persyaratan Sistem

- PHP >= 7.4
- MySQL/MariaDB >= 5.7
- Web Server (Apache/Nginx) atau Laragon (Windows)
- Extension PHP: PDO, PDO_MySQL, GD

## Langkah Instalasi

### 1. Persiapan Database

1. Buka phpMyAdmin atau MySQL client
2. Import file `database.sql`:
   ```sql
   mysql -u root -p < database.sql
   ```
   Atau melalui phpMyAdmin: Pilih database → Import → Pilih file database.sql

### 2. Konfigurasi Database

Edit file `config/database.php`:

```php
define('DB_HOST', 'localhost');  // Sesuaikan jika perlu
define('DB_USER', 'root');       // Username database Anda
define('DB_PASS', '');           // Password database Anda
define('DB_NAME', 'sig_desa');   // Nama database
```

### 3. Set Permission Folder

Pastikan folder `uploads/` dapat ditulis:

**Windows (Laragon):**
- Folder sudah otomatis writable

**Linux/Mac:**
```bash
chmod 755 uploads
```

### 4. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/Reynita/
```

Atau jika menggunakan domain:
```
http://sig-desa.local/
```

### 5. Login Admin

**Default Credentials:**
- Username: `admin`
- Password: `password`

**⚠️ PENTING:** Segera ganti password setelah login pertama!

## Troubleshooting

### Database Connection Error

- Pastikan MySQL service berjalan
- Cek username dan password di `config/database.php`
- Pastikan database `sig_desa` sudah dibuat

### Upload Foto Error

- Pastikan folder `uploads/` ada dan writable
- Cek permission folder (755 atau 777)

### Map Tidak Muncul

- Pastikan koneksi internet aktif (untuk load OpenStreetMap tiles)
- Cek console browser untuk error JavaScript

### Session Error

- Pastikan folder `tmp/` writable
- Cek `php.ini` untuk setting `session.save_path`

## Setelah Instalasi

1. **Ganti Password Admin:**
   - Login sebagai admin
   - Edit password melalui database atau buat script update password

2. **Input Data Awal:**
   - Login sebagai admin
   - Tambah data infrastruktur melalui panel admin
   - Upload foto untuk setiap fasilitas

3. **Kustomisasi:**
   - Edit koordinat default di `assets/js/map.js` (baris 11)
   - Sesuaikan warna dan icon kategori di database

## Support

Jika mengalami masalah, periksa:
1. Error log PHP
2. Console browser (F12)
3. Network tab untuk request API

