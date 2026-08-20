# MAINTENANCE — Update Website PPID Kabupaten Muara Enim

**Status:** Selesai
**Terakhir diperbarui:** 8 Juli 2026

Daftar perubahan dan perbaikan yang harus dikerjakan pada website PPID Kabupaten Muara Enim.

---

## 1. Tambah Menu [Profil PPID] di Menu Bar atas

Buat menu baru **Profil PPID** dengan sub-menu berikut:

- [x] a. Seputar PPID
- [x] b. Tugas dan Fungsi PPID
- [x] c. Struktur Organisasi PPID
- [x] d. Visi Misi PPID
- [x] e. Maklumat Pelayanan Informasi Publik
- [x] f. Standar Biaya Salinan
- [x] g. SOP
- [x] h. SK PPID

> Dropdown **Profil PPID** ditambahkan pada menu bar (desktop + mobile) di `resources/views/layouts/public.blade.php`. Sub-menu memanfaatkan halaman statis (`Konten`) via route `profil/{slug}`. Tiga konten baru ditambahkan pada `KontenSeeder`: `tugas-fungsi`, `standar-biaya-salinan`, `sk-ppid`.

## 2. Lengkapi Isi Menu [Alur Layanan]

Isi menu **Alur Layanan** dengan item berikut:

- [x] Permohonan Informasi
- [x] Pengajuan Keberatan
- [x] Prosedur Penyelesaian Sengketa
- [x] Laporan Pelayanan Informasi Publik

> Empat bagian rincian layanan ditambahkan pada halaman `resources/views/public/alur-layanan.blade.php`.

## 3. Tambah Menu [Regulasi] di Menu Bar atas

- [x] Buat menu baru **Regulasi** pada menu bar atas

> Menu **Regulasi** ditambahkan pada menu bar (desktop + mobile) menuju halaman `profil/regulasi`.

## 4. Perbaikan Bug — Proses Disposisi

- [x] **[BUG]** Proses disposisi masih error, tidak bisa lanjut ke proses berikutnya. Perbaiki agar alur disposisi dapat diteruskan ke tahap selanjutnya.

> **Penyebab:** base `Controller` (`app/Http/Controllers/Controller.php`) tidak menyertakan trait `AuthorizesRequests`, sehingga pemanggilan `$this->authorize(...)` pada `Admin/PermohonanController` (verifikasi, disposisi, uji konsekuensi, jawab, tolak, perpanjang) melempar error dan seluruh alur workflow gagal. **Perbaikan:** menambahkan trait `AuthorizesRequests` dan `ValidatesRequests` pada base `Controller`. Diverifikasi end-to-end: alur `diajukan → diverifikasi → didisposisi` berjalan normal.

## 5. Perbaikan Bug — File Jawaban Tidak Bisa Diunduh

- [x] **[BUG]** Pemohon tidak dapat mengunduh file jawaban.

> **Penyebab:** pada halaman detail permohonan pemohon, nama file jawaban hanya ditampilkan sebagai teks biasa (bukan tautan), dan belum ada route unduh untuk pemohon. **Perbaikan:** menambahkan route `pemohon.permohonan.download-jawaban` + method `downloadJawaban()` (di-scope ke permohonan milik pemohon yang login) pada `Pemohon/PermohonanController`, serta tombol unduh pada halaman detail permohonan pemohon dan admin. File tersimpan di `storage/app/private` (aman) dan hanya bisa diunduh oleh pemohon pemilik / internal.

## 6. Editor Konten WYSIWYG (upload gambar & file)

- [x] Ganti input HTML mentah pada `/admin/konten/create` (dan edit) dengan editor WYSIWYG yang mendukung upload gambar & file.

> **Perbaikan:** memasang editor **Trix** (self-hosted via npm/Vite, tanpa CDN). Toolbar diberi tombol **Gambar / File** (selain drag-drop & paste). Lampiran diunggah ke endpoint `admin.konten.upload` (`KontenController@uploadAttachment`), disimpan ke disk publik `storage/app/public/konten` (disajikan lewat symlink `public/storage`), dengan validasi tipe (gambar JPG/PNG/GIF/WEBP & dokumen PDF/DOC/DOCX/XLS/XLSX, maks 20 MB). Konfigurasi `mews/purifier` (`config/purifier.php`) disesuaikan agar mengizinkan `img`, `figure`, `figcaption`, heading, list, dan tautan hasil Trix — sambil tetap membuang `<script>` dan URI berbahaya. Aset di-build ulang (`npm run build`).

---

## Ringkasan

| No  | Jenis  | Item                           | Status  |
| --- | ------ | ------------------------------ | ------- |
| 1   | Fitur  | Menu Profil PPID (8 sub-menu)  | Selesai |
| 2   | Konten | Isi menu Alur Layanan (4 item) | Selesai |
| 3   | Fitur  | Menu Regulasi                  | Selesai |
| 4   | Bug    | Perbaikan proses disposisi     | Selesai |
| 5   | Bug    | Unduh file jawaban (pemohon)   | Selesai |
| 6   | Fitur  | Editor konten WYSIWYG (Trix)   | Selesai |
