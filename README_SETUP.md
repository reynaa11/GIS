# Setup Database - SIG Desa

## Error: Database 'sig_desa' tidak ditemukan

Jika Anda melihat error ini, berarti database belum dibuat. Ikuti langkah berikut:

## Cara 1: Setup Otomatis (Paling Mudah)

1. Buka browser dan akses:
   ```
   http://localhost/Reynita/setup_database.php
   ```

2. Script akan otomatis:
   - Membuat database `sig_desa`
   - Mengimport semua tabel
   - Mengisi data default

3. Setelah selesai, klik "Lanjut ke Aplikasi"

## Cara 2: Manual via phpMyAdmin

1. Buka phpMyAdmin:
   ```
   http://localhost/phpmyadmin
   ```

2. Klik "New" di sidebar kiri

3. Buat database baru:
   - **Database name:** `sig_desa`
   - **Collation:** `utf8mb4_unicode_ci`
   - Klik "Create"

4. Pilih database `sig_desa` yang baru dibuat

5. Klik tab "Import"

6. Klik "Choose File" dan pilih file `database.sql`

7. Klik "Go" di bagian bawah

8. Tunggu hingga import selesai

## Cara 3: Via Command Line (MySQL)

Jika Anda menggunakan command line:

```bash
# Masuk ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE sig_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Keluar dari MySQL
exit

# Import file SQL
mysql -u root -p sig_desa < database.sql
```

## Verifikasi

Setelah setup, test dengan:
```
http://localhost/Reynita/test_db.php
```

Atau langsung buka aplikasi:
```
http://localhost/Reynita/
```

## Troubleshooting

### Error: Access denied
- Pastikan username dan password di `config/database.php` benar
- Default Laragon: username `root`, password kosong

### Error: MySQL tidak berjalan
- Buka Laragon
- Klik "Start All"
- Pastikan MySQL/MariaDB berjalan

### Error: Table already exists
- Tidak masalah, berarti tabel sudah ada
- Lanjutkan saja ke aplikasi

