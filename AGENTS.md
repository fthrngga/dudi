## Goal
- Expand Sistem DUDI (Laravel 10.x) with multi-role authentication (Admin + Perusahaan), many-to-many user-DUDI linking, dedicated Perusahaan pages (dashboard, profil, MoU, PKL), and absensi/nilai PKL features.

## Constraints & Preferences
- Dark green background (#0f2e24), white/clean cards, teal accent (#11998e / #38ef7d), modern clean UI
- Login routing based on role: admin → /dashboard, perusahaan → /perusahaan/dashboard
- Perusahaan users must not access admin pages; admin users must not access perusahaan pages
- Admin must be able to link a single user account to multiple DUDI company records (many-to-many)

## Progress
### Done (earlier sessions)
- Created pivot migration `dudi_user` table with `dudi_id`, `user_id`, unique constraint; created migration to drop `dudi_id` from users table; both migrated successfully
- Updated `User` model: removed `dudi_id` from fillable, replaced `dudi()` belongsTo with `dudis()` belongsToMany
- Updated `Dudi` model: replaced `users()` hasMany with `users()` belongsToMany
- Added `logo` to Dudi model fillable; added `file_mou` to Mou model fillable
- Updated `DudiController::linkUser()` to use `attach()`, `unlinkUser()` to use `detach()`; updated `show()` to query `availableUsers` via `whereNotIn('id', $linkedIds)`
- Updated `PerusahaanDashboardController::index()` to use `$user->dudis->first()`
- Updated `DatabaseSeeder`: removed `dudi_id` from perusahaan user creation
- Linked `user.dudi@gmail.com` to all 4 DUDI records via `syncWithoutDetaching`
- Enhanced `perusahaan/dashboard.blade.php`: fixed broken icons (`fa-regular` → `fa-solid`), added drop-shadow and logo support on banner, improved stat card hover effects, added "Lihat Detail Dokumen" and "Edit Profil Perusahaan" buttons
- Created 3 new perusahaan pages with distinct layouts: Profil, MoU, Peserta PKL (grid cards with filter bar)

### Done (current session — rebuild dari specs Anda)
- **Migrasi baru**: `absensi_pkl` (siswa_id FK→users, perusahaan_id FK→dudis, tanggal, jam_masuk, jam_pulang, status enum, catatan_kegiatan, unique siswa_id+tanggal) dan `nilai_pkl` (siswa_id FK→users, perusahaan_id FK→dudis, 5 komponen nilai, nilai_rata_rata decimal, predikat char, catatan_pembimbing, is_locked boolean, unique siswa_id+perusahaan_id) — dua tabel sudah di‑migrate
- **Migrasi tambahan**: `add_user_id_to_pkls_table` — menambahkan `user_id` FK ke tabel `pkls` untuk menghubungkan peserta PKL dengan akun user
- **Model baru**: `AbsensiPkl` (siswa/perusahaan belongsTo), `NilaiPkl` (siswa/perusahaan belongsTo + `hitungRataRata()` method yang menghitung rata-rata 5 komponen + predikat A/B/C/D/E di server)
- **Controller baru**: `PesertaPklController` dengan:
  - `getKehadiran($siswa_id)` — validasi kepemilikan siswa (via `pkls.user_id`), return JSON berisi data absensi + statistik (hadir/sakit/izin/alpa)
  - `storeNilai(Request, $siswa_id)` — validasi 0-100, cek is_locked, hitung rata-rata & predikat di server, updateOrCreate, return JSON
- **2 route baru**: `GET /perusahaan/pkl/{siswa}/kehadiran` → `PesertaPklController@getKehadiran`, `POST /perusahaan/pkl/{siswa}/nilai` → `PesertaPklController@storeNilai` (keduanya di middleware auth+role:perusahaan)
- **Rewrite total PKL view** (`perusahaan.pkl`):
  - Tombol "Lihat Kehadiran" dan "Input Nilai" memanggil JS function (bukan navigasi halaman)
  - Modal kehadiran: Fetch API → parse JSON → tampilkan 4 stat mini-card + tabel scrollable dengan badge warna + empty state
  - Modal nilai: 5 input skor (0-100) + catatan, real-time JS auto-calc `hitungRataRataOtomatis()`, dark preview card, submit via fetch() dengan CSRF token
  - Toast notification untuk feedback sukses/error
- **Dead code cleanup**: Method `absensi()`, `nilai()`, `simpanNilai()`, `kirimNilai()` beserta import AbsensiPkl/NilaiPkl dihapus dari `PerusahaanDashboardController`; file `absensi.blade.php` dan `nilai.blade.php` dihapus
- **CSRF meta tag** ditambahkan ke layout perusahaan

### Done (current session — auth hardening)
- **Root cause "kode unik masuk dashboard admin"**: `RedirectIfAuthenticated` middleware (digunakan sebagai `guest`) mencegat SEMUA method HTTP (termasuk POST). Jika admin punya session aktif di tab lain, submit form login dengan kode unik langsung diarahkan ke `/dashboard` sebelum `LoginController` sempat dijalankan
- **Fix RedirectIfAuthenticated**: middleware hanya redirect untuk GET/HEAD — POST/PUT/PATCH/DELETE diteruskan ke controller
- **LoginController refactor**: dipisah jadi `loginWithEmail()` + `loginWithKodeUnik()` — masing-masing punya error handling spesifik:
  - Email perusahaan → pesan khusus "Silakan gunakan Kode Unik DUDI"
  - Kode unik tanpa user terhubung → pesan "Hubungi admin"
  - Logging `Log::warning()`/`Log::info()` di setiap titik keputusan untuk debugging
  - Support `remember` parameter dari form ("Ingat saya")
- **CheckRole middleware**: alih-alih `abort(403)`, redirect ke dashboard sesuai role dengan flash message
- **Page Expired (419)**: dibuat halaman error custom `resources/views/errors/419.blade.php` (UI konsisten dengan login) + `resources/views/errors/403.blade.php`
- **Session hardening**:
  - `SESSION_LIFETIME` dinaikkan dari 120 → 480 menit (8 jam)
  - `SESSION_SECURE_COOKIE=false` untuk Laragon (HTTP)
  - `APP_URL` diperbaiki dari `https://your-domain.com` → `http://localhost:8000`
- **getCurrentDudi() / getPerusahaanId() hardening**: validasi kepemilikan via `$user->dudis->contains()`, fallback otomatis + update session
- **PesertaPklController**: ditambahkan `use App\Models\Dudi;` import (sebelumnya missing)

### Blocked
- *(none)*

## Key Decisions
- Changed from one-to-many (dudi_id on users) to many-to-many (pivot table dudi_user) so one user can be linked to multiple companies
- Changed absensi/nilai architecture from `pkl_id`-based to `siswa_id`+`perusahaan_id`-based (langsung referensi users + dudis)
- Absensi dan Nilai menggunakan modal + Fetch API (SPA-like) tanpa reload halaman, berbeda dari halaman profil/MoU yang full-page
- Semua perhitungan nilai dilakukan **di server** (`NilaiPkl::hitungRataRata()`) untuk keamanan; JS auto-calc di frontend hanya untuk preview
- Predikat menggunakan skala A (≥85), B (≥75), C (≥65), D (≥50), E (<50)

## Critical Context
- Login URL: `http://localhost:8000/login`
- Akun Admin: `admin.dudi@gmail.com` / `admin123`
- Akun Perusahaan: `user.dudi@gmail.com` / `user123`
- `user.dudi@gmail.com` is now linked to all 4 DUDI records via pivot table `dudi_user`
- `mous` table columns: id, dudi_id, nomor_mou, tanggal_mulai, tanggal_berakhir, file_pdf, file_mou (no status column — calculated from tanggal_berakhir)
- `pkls` table: id, nama_siswa, kelas, nis, jurusan, dudi_id, user_id (nullable FK→users), tanggal_mulai, tanggal_selesai, status, tahun_ajaran
- `absensi_pkl` table: id, siswa_id (FK→users), perusahaan_id (FK→dudis), tanggal, jam_masuk, jam_pulang, status (Hadir/Sakit/Izin/Alpa), catatan_kegiatan — unique(siswa_id, tanggal)
- `nilai_pkl` table: id, siswa_id (FK→users), perusahaan_id (FK→dudis), 5 komponen nilai (unsignedTinyInteger), nilai_rata_rata (decimal 5,2), predikat (char 2), catatan_pembimbing, is_locked (boolean) — unique(siswa_id, perusahaan_id)
- `dudis` table: id, nama, jenis, alamat, kota, provinsi, telepon, email, website, bidang_usaha, logo, deskripsi, nama_pic, whatsapp_pic, kuota_pkl, terisi_pkl, keahlian_dibutuhkan, status
- File uploads: `storage/app/public/dudi_logos/` and `storage/app/public/mou_documents/` (public disk)
- CSRF token tersedia via `<meta name="csrf-token">` di layout perusahaan
- SweetAlert2 tersedia dari CDN di layout

## Relevant Files
- `database/migrations/2026_06_16_053714_create_dudi_user_table.php`: pivot table
- `database/migrations/2026_06_16_053725_remove_dudi_id_from_users_table.php`
- `database/migrations/2026_06_16_070000_create_absensi_pkl_table.php`: absensi dengan siswa_id+perusahaan_id
- `database/migrations/2026_06_16_070001_create_nilai_pkl_table.php`: nilai dengan 5 komponen + is_locked
- `database/migrations/2026_06_16_070002_add_user_id_to_pkls_table.php`: user_id di pkls
- `app/Models/User.php`: `dudis()` belongsToMany
- `app/Models/Dudi.php`: `users()` belongsToMany, `logo` fillable
- `app/Models/Pkl.php`: +`user_id` fillable
- `app/Models/AbsensiPkl.php`: fillable, casts (tanggal→date), belongsTo siswa(User), belongsTo perusahaan(Dudi)
- `app/Models/NilaiPkl.php`: fillable, casts (is_locked→boolean), belongsTo siswa+perusahaan, `hitungRataRata()`
- `app/Http/Controllers/PesertaPklController.php`: getKehadiran (JSON) + storeNilai (JSON)
- `app/Http/Controllers/PerusahaanDashboardController.php`: pkl(), profil(), mou(), dll — method absensi/nilai lama dihapus
- `app/Http/Controllers/DudiController.php`: linkUser/unlinkUser
- `routes/web.php`: 2 route baru untuk PesertaPklController
- `resources/views/perusahaan/pkl.blade.php`: grid cards + modal kehadiran (Fetch API) + modal nilai (auto-calc JS) + toast
- `resources/views/perusahaan/dashboard.blade.php`
- `resources/views/perusahaan/profil.blade.php`
- `resources/views/perusahaan/mou.blade.php`
- `resources/views/layouts/perusahaan.blade.php`: +csrf meta tag
- `resources/views/dudi/show.blade.php`: Akun Terhubung card
- `database/seeders/DatabaseSeeder.php`
