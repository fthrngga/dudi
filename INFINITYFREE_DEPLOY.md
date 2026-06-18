# Panduan Deploy ke InfinityFree (Free Hosting)

## 1. Persiapan Sebelum Upload

### A. Generate APP_KEY (WAJIB — jalankan di lokal / cmd)
```bash
php artisan key:generate
```
Perintah ini akan mengisi `APP_KEY=` di file `.env` secara otomatis.

### B. Export Database dari Lokal
```bash
php artisan migrate
php artisan db:seed              # jika ada seeder
```
Lalu export via phpMyAdmin atau command:
```bash
mysqldump -u root -p pendataan_dudi > db_dump.sql
```

Jika tidak punya akses command line, export manual via phpMyAdmin (di Laragon: `http://localhost/phpmyadmin`).

### C. Update File .env untuk Production
Pastikan file `.env` sudah berisi:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.infinityfreeapp.com
LOG_LEVEL=warning
```

### D. Hapus File Tidak Perlu (opsional — untuk menghemat space)
Hapus folder berikut jika ada:
- `node_modules/`
- `tests/`
- `.git/`
- `storage/debugbar/` (jika ada)

---

## 2. Upload via FTP / File Manager

### Struktur Folder yang Direkomendasikan
```
htdocs/                  ← Web root InfinityFree
├── app/
├── bootstrap/
├── config/
├── database/
├── public/              ← Document root akan diarahkan ke sini
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── .htaccess
└── index.php (otomatis terdeteksi)
```

### Langkah Upload
1. **Buka InfinityFree Admin Panel** → Accounts → Manage
2. Klik **Control Panel** (Vista Panel)
3. Buka **File Manager** atau gunakan **FTP** (FileZilla):
   - Server: `ftp.infinityfree.com` (atau sesuai akun)
   - Username: username Anda
   - Password: password FTP
4. Upload **semua file project** ke folder `htdocs/`
   - Bisa langsung drag & drop dari FileZilla
   - Upload file `.env` yang sudah diupdate
5. Upload file `db_dump.sql` ke folder mana saja (akan diimport nanti)

> **Tips:** Jika upload lewat File Manager web, compress project jadi .zip, upload, lalu extract.

---

## 3. Set Document Root (WAJIB)

1. Di **Vista Panel** → **Domains** → klik **Manage** pada domain Anda
2. Cari opsi **"Document Root"** atau **"Root Directory"**
3. Set ke: **`htdocs/public`**
4. Klik **Save / Update**
5. Tunggu 1-2 menit hingga propagasi selesai

Ini membuat URL `https://site.xyz/` langsung membaca dari folder `public/`

---

## 4. Setup Database

1. Di Vista Panel → **Databases** → **MySQL Databases**
2. **Buat database baru** (catat: Database Name, Username, Password)
3. Buka **phpMyAdmin** (link disediakan di panel)
4. Pilih database yang baru dibuat
5. Klik **Import** → Pilih file `db_dump.sql` → **Go**
6. Tunggu sampai import selesai

---

## 5. Update .env dengan Kredensial Database

Gunakan **File Manager** atau **FTP** untuk edit file `.env` di server:

```
DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com    ← dari panel database
DB_PORT=3306
DB_DATABASE=if0_XXXXX_namadatabase ← dari panel database
DB_USERNAME=if0_XXXXX              ← dari panel database
DB_PASSWORD=password_anda          ← password yang dibuat
```

---

## 6. Set Permission Storage

1. Di **File Manager**, cari folder `htdocs/storage/`
2. **Klik kanan** → **Change Permissions** → set ke **755**
3. Lakukan hal yang sama pada folder `htdocs/bootstrap/cache/` → set ke **755**
4. Centang **"Change all subdirectory and files permissions"**

Jika tidak bisa 755, coba **644** untuk file dan **755** untuk folder.

---

## 7. Finalisasi

1. Buka website Anda: `https://domain-anda.infinityfreeapp.com`
2. Login dengan akun admin
3. Tes semua fitur:
   - ✅ Dashboard muncul dengan data
   - ✅ Tambah/Edit/Hapus DUDI
   - ✅ Upload MoU (PDF)
   - ✅ PKL dengan dropdown status
   - ✅ Agenda Kegiatan dengan dropdown status
   - ✅ Cetak Laporan PDF
   - ✅ Upload Logo di Pengaturan
4. Cek `storage/logs/laravel.log` — pastikan tidak ada error

---

## Troubleshooting

### Error 500 (Blank Page)
- Cek file `.env` — pastikan semua kredensial benar
- Cek permission folder `storage/` dan `bootstrap/cache/` (755)
- Cek apakah PHP version ≥ 8.1 di panel InfinityFree

### Error "Class '...' not found"
- Upload ulang folder `vendor/` (composer install mungkin belum lengkap)
- Atau jalankan `composer install --no-dev` di lokal lalu upload ulang

### Error Database "Table not found"
- Import file SQL belum sukses — ulangi import via phpMyAdmin
- Pastikan nama database di `.env` cocok

### Upload File Gagal
- Cek `.user.ini` di folder `public/` — sudah include `upload_max_filesize = 10M`
- File maksimal 5MB (validation di controller)

### Storage Link Tidak Bisa
- InfinityFree tidak mendukung `php artisan storage:link` (no SSH)
- **Solusi manual**: Buat folder `htdocs/public/storage/` → upload file logo langsung ke sana
- Atau setting di Pengaturan bisa upload langsung via form

### CSS/JS Tidak Loading
- CDN (Bootstrap, Font Awesome, Chart.js, SweetAlert2) harus online
- Pastikan koneksi internet stabil saat loading

### Domain Custom
- Daftar domain di InfinityFree
- Set Nameserver sesuai petunjuk
- Set Document Root ke `htdocs/public`
- Tunggu 24-48 jam propagasi DNS
