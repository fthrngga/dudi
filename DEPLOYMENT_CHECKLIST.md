# Deployment Checklist — SI-DUDI

## 1. Server Requirements
- [ ] PHP 8.1+ (extensions: bcmath, ctype, fileinfo, json, mbstring, openssl, pdo_mysql, tokenbank, xml, gd, zip)
- [ ] MySQL 5.7+ / MariaDB 10.3+
- [ ] Composer 2.x
- [ ] Web server: Apache (mod_rewrite) or Nginx

## 2. File Transfer
- [ ] Upload seluruh folder project (kecuali `vendor/`, `node_modules/`, `.env`, `storage/` — jika fresh install)
- [ ] Copy file `.env` dari local → server, sesuaikan:
  - `APP_URL=https://domain-anda.com`
  - `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
  - `APP_ENV=production`, `APP_DEBUG=false`
- [ ] Set permission: `chmod -R 775 storage/ bootstrap/cache/`

## 3. Database
- [ ] Buat database MySQL baru (nama sesuai `DB_DATABASE` di .env)
- [ ] Jalankan: `php artisan migrate` (tabel + indexes akan dibuat)
- [ ] Jalankan: `php artisan db:seed` (jika ada)
- [ ] Import data lama jika ada (dump SQL)

## 4. Storage Link
- [ ] `php artisan storage:link` — untuk akses file upload

## 5. Key & Cache
- [ ] `php artisan key:generate` (jika .env baru)
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`

## 6. Optimasi
- [ ] `composer install --optimize-autoloader --no-dev`
- [ ] Pastikan APP_DEBUG=false (untuk mencegah stack trace bocor)

## 7. Domain & SSL
- [ ] Arahkan domain ke folder `public/`
- [ ] Pasang SSL (Let's Encrypt atau lainnya)
- [ ] Uji akses https://domain-anda.com

## 8. Post-Deployment Test
- [ ] Login dengan akun admin
- [ ] Dashboard muncul dengan data chart (Distribusi Jenis DUDI)
- [ ] CRUD DUDI: Tambah, Edit, Lihat, Hapus berfungsi
- [ ] CRUD MoU: Upload PDF berfungsi
- [ ] PKL: Status dropdown (Proses/Aktif/Selesai) berfungsi
- [ ] Agenda Kegiatan: Status dropdown (Rencana/Terlaksana) berfungsi
- [ ] Cetak Laporan PDF bisa didownload
- [ ] Upload logo sekolah di Pengaturan
- [ ] Tidak ada error di `storage/logs/laravel.log`

## 9. Monitor
- [ ] Cek error log secara berkala: `tail -f storage/logs/laravel.log`
- [ ] Backup database: `mysqldump -u user -p db_name > backup.sql`

## Setelah Deploy — Quick Fix Jika Bermasalah
```bash
# Permission error
chmod -R 775 storage/ bootstrap/cache/

# Storage link belum dibuat
php artisan storage:link

# Cache belum dibersihkan
php artisan config:clear && php artisan route:clear && php artisan view:clear

# Tabel belum ada (migrasi gagal)
php artisan migrate --force
```
