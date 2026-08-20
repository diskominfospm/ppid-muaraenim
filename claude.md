# PROMPT CLAUDE CODE — Website PPID Kabupaten Muara Enim (Rebuild)

## KONTEKS

Rebuild total Website PPID (Pejabat Pengelola Informasi dan Dokumentasi) Kabupaten Muara Enim yang dikelola Diskominfo SP. Aplikasi sebelumnya compromised malware dan ter-blacklist threat intelligence vendor; sekarang akan deploy di server baru, IP baru, subdomain baru, database baru. TIDAK migrate data dari aplikasi lama (archive dingin).

Compliance:

- UU No. 14/2008 tentang Keterbukaan Informasi Publik
- Perki KI No. 1/2021 tentang Standar Layanan Informasi Publik
- UU No. 8/2016 tentang Penyandang Disabilitas (accessibility minimum; TTS phase 2)

**Prinsip bangun**: Sederhana, clean, Laravel-way. Blade murni, tidak pakai Livewire/Inertia. Alpine.js hanya untuk interaksi ringan. SECURITY-FIRST: ini rebuild dari aplikasi yang pernah di-breach, hardening wajib dari commit pertama.

## TECH STACK (WAJIB)

- PHP 8.3+
- Laravel 13 (auth custom sederhana, TANPA Jetstream/Breeze)
- PostgreSQL 16
- Blade templates murni
- Alpine.js 3
- Tailwind CSS 3 via Vite
- Spatie Laravel Permission (role & permission)
- Laravel Mail sync
- maatwebsite/excel (export Excel)
- barryvdh/laravel-dompdf (export PDF)
- mews/purifier (sanitize rich text)

## NON-GOALS (JANGAN DIBUAT DI MVP)

- JANGAN pakai Livewire, Inertia, Vue, React
- JANGAN bikin API terpisah (monolith Blade)
- JANGAN pakai queue worker (sync mail dulu)
- JANGAN pakai microservice/repository pattern/DDD abstraction
- JANGAN custom auth package
- JANGAN form builder dinamis (form PPID sudah standar)
- JANGAN implement TTS/Web Speech API (phase 2)
- JANGAN migrate data dari app lama

## USER & ROLE (Spatie Permission)

| Role             | Akses                                                                      |
| ---------------- | -------------------------------------------------------------------------- |
| `pemohon`        | Register publik, ajukan permohonan, tracking, keberatan                    |
| `ppid_pelaksana` | Login internal, terima disposisi, jawab permohonan unit                    |
| `ppid_utama`     | Login internal, terima permohonan, disposisi, uji konsekuensi, jawab final |
| `atasan_ppid`    | Login internal, tangani keberatan                                          |
| `admin`          | Manajemen user, DIP, konten, OPD, libur nasional, laporan                  |

Satu tabel `users`, dibedakan role. Login endpoint sama untuk semua; redirect berdasar role.

## SKEMA DATABASE (PostgreSQL, snake_case, Bahasa Indonesia untuk domain)

### `users`

standar Laravel + kolom tambahan:

- `nama_lengkap`, `nik` (16 digit, unique, nullable untuk role internal), `no_hp`, `alamat`, `pekerjaan`
- `jenis_pemohon` enum['perorangan','kelompok','badan_hukum','lsm'] nullable
- `ktp_path` (nullable, untuk pemohon perorangan)
- `dokumen_legalitas_path` (nullable, untuk badan hukum)
- `opd_id` nullable (untuk role ppid_pelaksana)
- `is_active` boolean default true
- `last_login_at`, `last_login_ip`
- `force_password_change` boolean default false

### `opds`

- `id`, `nama`, `kode`, `alamat`, `email`, `telepon`, `is_active`

### `permohonans`

- `id`, `nomor_registrasi` (format `PPID/{YYYY}/MME/{00001}`, unique, auto-generate)
- `user_id` (pemohon)
- `rincian_informasi` text, `tujuan_penggunaan` text
- `cara_memperoleh` enum['melihat','salinan_hardcopy','salinan_softcopy']
- `cara_mengirim` enum['ambil_langsung','email','pos','kurir']
- `opd_tujuan_id` nullable
- `status` enum['diajukan','diverifikasi','didisposisi','diproses','dikabulkan','dikabulkan_sebagian','ditolak','selesai']
- `tanggal_ajukan` date, `tanggal_jatuh_tempo` date, `tanggal_perpanjangan` date nullable
- `alasan_perpanjangan` text nullable
- `alasan_penolakan` text nullable
- `file_jawaban_path` nullable, `file_jawaban_nama_asli` nullable
- `opd_disposisi_id` nullable
- `diverifikasi_oleh_user_id`, `dijawab_oleh_user_id` nullable
- timestamps

### `uji_konsekuensis`

- `id`, `permohonan_id`, `dilakukan_oleh_user_id`, `tanggal_uji`
- `kategori_informasi` enum['terbuka','dikecualikan','sebagian_dikecualikan']
- `dasar_hukum_pengecualian` text nullable (pasal UU KIP yang relevan)
- `jangka_waktu_pengecualian` string nullable
- `kesimpulan` text
- timestamps

### `keberatans`

- `id`, `nomor_keberatan`, `permohonan_id`, `user_id`
- `alasan_kasus` enum['tidak_ditanggapi','ditolak_alasan','tidak_sesuai','biaya_tidak_wajar','penyampaian_melampaui_waktu','tidak_memenuhi_permintaan']
- `uraian_keberatan` text
- `tanggal_ajukan`, `tanggal_jatuh_tempo` (+30 hari kerja)
- `status` enum['diajukan','diproses','ditanggapi']
- `tanggapan` text nullable, `file_tanggapan_path` nullable
- `ditangani_oleh_user_id` nullable
- timestamps

### `daftar_informasi_publiks` (DIP)

- `id`, `judul`, `ringkasan` text
- `kategori` enum['berkala','serta_merta','setiap_saat','dikecualikan']
- `opd_id` (pemilik informasi)
- `file_path` nullable, `file_nama_asli` nullable, `url_eksternal` nullable
- `tahun` integer
- `is_published` boolean, `jumlah_diakses` integer default 0
- timestamps

### `log_permohonans` (timeline per permohonan)

- `id`, `permohonan_id`, `user_id`, `aksi`, `status_sebelum`, `status_sesudah`, `catatan` text, `created_at`

### `audit_logs` (audit trail umum)

- `id`, `user_id`, `action`, `model_type`, `model_id`, `old_values` jsonb, `new_values` jsonb, `ip_address`, `user_agent`, `created_at`

### `failed_logins`

- `id`, `email`, `ip_address`, `user_agent`, `created_at`

### `libur_nasionals`

- `id`, `tanggal` date unique, `keterangan`

### `kontens` (halaman statis)

- `id`, `slug` unique, `judul`, `isi` text (rich text), `is_published`, timestamps
- Seed: profil-ppid, visi-misi, struktur-organisasi, sop, standar-layanan, maklumat, regulasi

## ROUTE & HALAMAN

### Public (tanpa auth)

- `GET /` — landing (banner, statistik ringkas, link cepat)
- `GET /profil/{slug}` — halaman statis
- `GET /dip` — list DIP (filter kategori, search, paginate)
- `GET /dip/{id}` — detail + download (increment counter)
- `GET /alur-layanan` — infografik alur
- `GET /tracking` — form input nomor registrasi
- `POST /tracking` — tampil status + timeline (view-only, tanpa login)
- `GET /kontak`

### Auth

- `GET|POST /register` (hanya pemohon)
- `GET|POST /login`
- `POST /logout`
- `GET|POST /password/forgot`, `password/reset`

### Pemohon (middleware role:pemohon)

- `GET /pemohon` — dashboard ringkas
- `GET /pemohon/permohonan` — list + filter
- `GET|POST /pemohon/permohonan/create`
- `GET /pemohon/permohonan/{id}` — detail + timeline
- `GET|POST /pemohon/permohonan/{id}/keberatan`
- `GET /pemohon/keberatan`
- `GET|PUT /pemohon/profil`

### Admin/Internal (prefix `/admin`, middleware role internal)

- `GET /admin` — dashboard metrik
- CRUD `/admin/dip`, `/admin/konten`, `/admin/opd`, `/admin/user`, `/admin/libur`
- `GET /admin/permohonan` — list semua permohonan (filter status/opd/tanggal/role-scoped)
- `GET /admin/permohonan/{id}`
- `POST /admin/permohonan/{id}/verifikasi`
- `POST /admin/permohonan/{id}/disposisi` (pilih OPD)
- `POST /admin/permohonan/{id}/uji-konsekuensi`
- `POST /admin/permohonan/{id}/jawab` (upload file jawaban)
- `POST /admin/permohonan/{id}/tolak` (alasan + dasar hukum)
- `POST /admin/permohonan/{id}/perpanjang`
- `GET /admin/keberatan`, `POST /admin/keberatan/{id}/tanggapi`
- `GET /admin/laporan` — filter periode, metrik, breakdown OPD
- `GET /admin/laporan/export/{excel|pdf}`
- `GET /admin/audit` — audit log viewer (admin only)

## FITUR WAJIB

### 1. Auto-nomor registrasi

Helper `NomorRegistrasiHelper::generate()` — format `PPID/{YYYY}/MME/{urut 5 digit}`. Reset counter per tahun. Dipanggil di Observer `Permohonan::creating`. Untuk keberatan: `KBR/{YYYY}/MME/{00001}`.

### 2. Kalkulasi hari kerja (SLA)

```php
// app/Helpers/HariKerjaHelper.php
public static function tambahHariKerja(Carbon $mulai, int $jumlahHari): Carbon
```

Logika: loop tambah hari, skip Sabtu (6) & Minggu (0) & entry di `libur_nasionals`. Return Carbon final.

Dipakai di:

- Observer Permohonan: set `tanggal_jatuh_tempo` = +10 hari kerja dari `tanggal_ajukan`
- Method `perpanjang()`: tambah `tanggal_perpanjangan` = +7 hari kerja dari jatuh tempo awal
- Observer Keberatan: set `tanggal_jatuh_tempo` = +30 hari kerja

### 3. Email Notifikasi (Mailable, sync)

Trigger:

- `PermohonanDibuat` → pemohon + daftar admin PPID Utama
- `PermohonanStatusBerubah` → pemohon
- `PermohonanDidisposisi` → PPID Pelaksana OPD terkait
- `JatuhTempoReminder` (command harian) → PPID Utama + pelaksana bersangkutan, 2 hari sebelum jatuh tempo
- `KeberatanDiajukan` → Atasan PPID

Template Blade simpel di `resources/views/emails/`.

### 4. Upload file — KETAT

Rules umum:

- KTP pemohon: max 2MB, mime: jpg,jpeg,png,pdf
- Dokumen legalitas: max 5MB, mime: pdf
- File jawaban: max 10MB, mime: pdf,docx,zip
- File DIP: max 20MB, mime: pdf,docx,xlsx
- Semua simpan di `storage/app/private/...` (NEVER di public)
- Nama file di-hash (uuid), nama asli disimpan di kolom terpisah
- Validasi MIME type server-side via `mimetypes` rule (bukan `mimes`), double-check dengan `finfo`
- Download via controller dengan authorization policy

### 5. Rate limiting

Di `RouteServiceProvider` / Bootstrap:

- `register`: 3/menit/IP
- `login`: 5/menit/IP, lockout 15 menit setelah 10 fail
- `password.forgot`: 3/jam/IP
- Pengajuan permohonan: 5/jam/user
- Tracking: 20/menit/IP

### 6. Audit log otomatis

- Trait `Auditable` pada model: Permohonan, Keberatan, DIP, User, Konten, OPD, UjiKonsekuensi
- Log pada created/updated/deleted ke `audit_logs`
- Simpan old/new values (exclude kolom sensitif seperti password, remember_token)
- Viewer admin di `/admin/audit` dengan filter model + tanggal + user

### 7. Timeline permohonan (log_permohonans)

Setiap transisi status tulis entry. Tampil di detail (public tracking & admin).

### 8. Uji Konsekuensi

Form di detail permohonan (role: ppid_utama). Sebelum bisa "jawab", wajib ada uji konsekuensi tersimpan. Validation: jika `kategori_informasi != terbuka`, `dasar_hukum_pengecualian` wajib diisi.

### 9. Laporan Monev

Filter: periode (default bulan berjalan), OPD, status. Metrik:

- Total permohonan, dikabulkan, dikabulkan sebagian, ditolak, diproses, ditanggapi selesai
- Rata-rata hari penyelesaian (dari tanggal_ajukan ke tanggal selesai)
- Tingkat kepatuhan SLA (% yang selesai sebelum jatuh tempo)
- Jumlah keberatan aktif & ditanggapi
- Breakdown per OPD (table)
- Grafik trend bulanan (12 bulan terakhir) — pakai Chart.js via CDN

Export Excel & PDF (layout landscape untuk tabel OPD).

### 10. Accessibility minimum (WAJIB, BUKAN TTS)

- Semantic HTML: `<header>`, `<nav>`, `<main>`, `<article>`, `<footer>`
- Alt text wajib di semua `<img>`
- ARIA label di tombol icon-only
- Skip-to-content link di awal body
- Kontras warna minimal WCAG AA
- Widget accessibility floating (Alpine.js component):
    - Font size: A- / A / A+ (multiplier CSS variable, simpan localStorage)
    - High contrast toggle (class body, simpan localStorage)
    - Reset default

## SECURITY CHECKLIST (WAJIB KARENA INI REBUILD POST-BREACH)

### Code level

- [ ] Semua form via FormRequest class, tidak boleh request langsung di controller
- [ ] CSRF token di semua POST/PUT/DELETE (default Laravel)
- [ ] Password hashing bcrypt (default), min length 10
- [ ] Regenerate session ID on login: `$request->session()->regenerate()`
- [ ] Logout: `$request->session()->invalidate()` + regenerateToken
- [ ] `{{ $var }}` untuk output, HINDARI `{!! !!}` kecuali konten rich text yang di-purify
- [ ] Rich text input (konten statis) di-sanitize pakai mews/purifier
- [ ] Raw query HARAM—semua via Eloquent/Query Builder dengan binding
- [ ] Policy untuk setiap resource (PermohonanPolicy, KeberatanPolicy, dll), pakai `authorize()` di controller

### File & Storage

- [ ] File upload: validasi mime REAL (via `finfo`), size limit, extension whitelist
- [ ] Nama file hash UUID (jangan pakai nama asli)
- [ ] Storage path di `storage/app/private/` — bukan `storage/app/public/`
- [ ] Symlink `public/storage` HANYA untuk asset publik (logo, icon), tidak untuk upload user
- [ ] Download file via controller + policy check, stream dengan header proper
- [ ] Directory listing di nginx: `autoindex off`

### robots.txt

```
User-agent: *
Allow: /$
Allow: /profil
Allow: /dip
Allow: /alur-layanan
Allow: /kontak
Disallow: /admin
Disallow: /pemohon
Disallow: /login
Disallow: /register
Disallow: /tracking
Disallow: /storage/
```

### Rate limiting & brute force

- [ ] RateLimiter di Kernel/RouteServiceProvider untuk endpoint sensitif
- [ ] Login lockout setelah 10 fail attempts (15 menit) — tracking per email + IP

### Logging & monitoring

- [ ] Laravel log harian, rotasi 14 hari
- [ ] Log semua admin action ke `audit_logs`
- [ ] Log failed login ke tabel `failed_logins`
- [ ] Daftarkan ke Google Search Console post-launch, submit sitemap
- [ ] Cek reputation periodik: VirusTotal, Sucuri SiteCheck

## SEEDER WAJIB

- `RoleSeeder`: 5 role + permission
- `UserSeeder`: 1 admin default (password dari env `ADMIN_DEFAULT_PASSWORD`, `force_password_change=true`), 1 ppid_utama sample
- `OpdSeeder`: template kosong untuk diisi manual admin
- `LiburNasional2026Seeder`: list libur nasional Indonesia 2026
- `KontenSeeder`: template 7 halaman statis (profil-ppid, visi-misi, struktur-organisasi, sop, standar-layanan, maklumat, regulasi)

## URUTAN BUILD (IKUTI BERURUTAN, COMMIT PER STEP)

1. Setup project, install deps, konfig `.env`, middleware `SecurityHeaders`, konfig session secure
2. Migration & seeder: users, roles, opds, libur_nasionals, kontens
3. Auth (login/register/logout/forgot password) + middleware role + regenerate session + failed_logins + force_password_change
4. Layout public + layout admin + komponen dasar (alert, card, table, pagination)
5. Accessibility widget (font size + high contrast, localStorage)
6. CRUD Konten + halaman public statis
7. CRUD DIP + halaman public DIP (filter, search, download counter)
8. Form pengajuan permohonan (FormRequest, file upload validasi, observer auto-nomor & SLA)
9. Halaman pemohon: list, detail, timeline
10. Tracking public (by nomor registrasi)
11. Dashboard admin + list permohonan (scoped by role)
12. Workflow admin: verifikasi → disposisi → uji konsekuensi → jawab/tolak/perpanjang
13. Email notifikasi (sync Mailable)
14. Keberatan (pemohon ajukan, atasan_ppid tanggapi)
15. Laporan Monev + export Excel + PDF
16. Audit log trait + viewer admin
17. Scheduled command reminder SLA + register di Kernel
18. robots.txt, sitemap.xml, security headers final check
19. Seeder untuk production (OPD list real, admin default)
20. Dokumentasi README: cara deploy, env vars, restore backup

## CATATAN PENUTUP

- Tulis komentar seperlunya di tempat non-obvious (helper tanggal, observer, policy edge case)
- Nama variabel/kolom DB: Bahasa Indonesia untuk domain PPID, Inggris untuk teknis Laravel (created_at, is_active)
- Commit per step, pesan commit jelas (`feat:`, `fix:`, `refactor:`, `chore:`)
- Skip unit test untuk MVP, tapi manual test setiap step lewat checklist
- Responsive mobile-first
- Output README deploy lengkap di akhir
