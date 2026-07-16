# CloudShare - Local File Manager

Aplikasi web file manager sederhana yang dijalankan di localhost menggunakan PHP Native dan MySQL.

## Fitur

- **Autentikasi** - Login & Register dengan password hashing
- **Upload File** - Drag & drop, validasi tipe & ukuran (maks 50 MB)
- **Download File** - Tombol download per file
- **Hapus File** - Hapus file dari database dan server
- **Kapasitas Per-User** - Setiap user bisa mengatur batas penyimpanan (1 MB - 100 GB)
- **Tampilan Modern** - Glassmorphism UI dengan Tailwind CSS

## Teknologi

- PHP 7+ Native (tanpa framework)
- MySQL / MariaDB
- Tailwind CSS (CDN)
- Lucide Icons

## Struktur File

```
cloud-share/
├── index.php        # Dashboard utama
├── login.php        # Halaman login
├── register.php     # Halaman registrasi
├── logout.php       # Proses logout
├── koneksi.php      # Koneksi database
├── api.php          # API untuk stats, list, set_limit
├── upload.php       # Logika upload
├── download.php     # Download file
├── delete.php       # Hapus file
├── setup.sql        # Query SQL database
├── uploads/         # Folder penyimpanan file
└── .htaccess        # Blok eksekusi PHP di uploads/
```

## Cara Install

1. Clone repo ini:
   ```bash
   git clone https://github.com/adnanweking/cloud-share.git
   ```

2. Import database MySQL:
   - Buka phpMyAdmin
   - Import file `setup.sql`

3. Edit `koneksi.php` sesuai setting MySQL Anda

4. Buka di browser:
   ```
   http://localhost/cloud-share/
   ```

## Default

- **Database:** `cloud_share`
- **MySQL User:** `root` (tanpa password)
- **Kapasitas Default:** 500 MB per user

## License

MIT
