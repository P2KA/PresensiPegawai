Presensi Online - Paket Siap Pakai (Plaintext admin password)
---------------------------------

File/folder yang disertakan:
- sql/presensi.sql        -> schema database + sample admin (username: admin, password: admin123 stored plaintext)
- db.php                 -> konfigurasi koneksi database (mysqli, root with empty password)
- index.php              -> halaman presensi (kamera, lokasi)
- proses.php             -> endpoint untuk menyimpan presensi and foto (foto disimpan per tanggal)
- login.php              -> halaman login admin (plaintext password)
- dashboard.php          -> panel admin untuk melihat data dan export CSV
- export.php             -> ekspor CSV
- logout.php             -> logout admin
- uploads/                -> folder tempat foto akan disimpan (dibuat otomatis)
- README.txt             -> file ini

Petunjuk singkat:
1. Extract folder ke www/htdocs lokal (contoh: C:\laragon\www\presensi).
2. Import file sql/presensi.sql ke MySQL (phpMyAdmin).
3. Pastikan MySQL root tanpa password (Laragon default) atau sesuaikan db.php.
4. Akses http://localhost/presensi/index.php untuk presensi.
5. Akses http://localhost/presensi/login.php untuk admin (default admin/admin123).

Keamanan:
- Password admin disimpan plaintext: ini TIDAK aman untuk lingkungan produksi.
- Gunakan hanya untuk testing lokal. Untuk produksi, segera ganti ke password hashed dan gunakan HTTPS.
