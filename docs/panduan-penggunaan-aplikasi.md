# Panduan Penggunaan Aplikasi PPID Kabupaten Muara Enim

Dokumen ini menjelaskan cara menggunakan aplikasi PPID Kabupaten Muara Enim untuk pengunjung publik, pemohon informasi, petugas PPID, atasan PPID, dan administrator.

## 1. Ringkasan Aplikasi

Aplikasi PPID digunakan untuk:

- Menampilkan informasi publik dan profil layanan PPID.
- Menyediakan Daftar Informasi Publik atau DIP yang dapat dicari dan dibuka oleh masyarakat.
- Menerima pengajuan permohonan informasi dari pemohon terdaftar.
- Memproses permohonan melalui alur verifikasi, disposisi, uji konsekuensi, jawaban, penolakan, atau perpanjangan waktu.
- Menyediakan tracking status permohonan tanpa perlu login.
- Mengelola keberatan atas layanan informasi.
- Menghasilkan laporan layanan dan audit aktivitas sistem.

## 2. Alamat Akses

### Akses Lokal Pengembangan

Jika aplikasi dijalankan dengan server lokal Laravel, buka:

http://localhost:8000

### Akses Produksi

Gunakan alamat resmi yang disediakan oleh instansi pengelola PPID.

## 3. Jenis Pengguna dan Hak Akses

| Pengguna          | Hak Akses Utama                                                                                                          |
| ----------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Pengunjung publik | Melihat beranda, profil, DIP, alur layanan, tracking, dan kontak.                                                        |
| Pemohon           | Registrasi, login, mengajukan permohonan, melihat status, mengajukan keberatan, mengubah profil.                         |
| PPID Pelaksana    | Melihat permohonan yang didisposisikan ke OPD-nya dan mengirim jawaban unit.                                             |
| PPID Utama        | Memverifikasi permohonan, melakukan disposisi, uji konsekuensi, menjawab, menolak, memperpanjang waktu, melihat laporan. |
| Atasan PPID       | Melihat dan menanggapi keberatan, melihat laporan.                                                                       |
| Admin             | Mengelola user, OPD, DIP, konten, libur nasional, laporan, dan audit log.                                                |

## 4. Panduan Pengunjung Publik

### 4.1 Melihat Beranda

1. Buka halaman utama aplikasi.
2. Lihat ringkasan layanan, statistik permohonan, dan tautan cepat.
3. Gunakan menu navigasi bagian atas untuk berpindah halaman.

### 4.2 Melihat Daftar Informasi Publik

1. Pilih menu Daftar Informasi.
2. Gunakan kolom pencarian atau filter kategori jika tersedia.
3. Pilih salah satu informasi untuk melihat detail.
4. Jika tersedia file lampiran, gunakan tombol download pada halaman detail DIP.

### 4.3 Melihat Alur Layanan

1. Pilih menu Alur Layanan.
2. Baca tahapan layanan mulai dari pengajuan sampai jawaban permohonan.
3. Gunakan informasi ini sebagai panduan sebelum mengajukan permohonan.

### 4.4 Tracking Permohonan Tanpa Login

1. Pilih menu Tracking.
2. Masukkan nomor registrasi permohonan, contoh PPID/2026/MME/00001.
3. Tekan tombol pencarian.
4. Sistem menampilkan status terbaru, detail permohonan, dan timeline proses apabila nomor ditemukan.
5. Jika nomor tidak ditemukan, periksa kembali penulisan nomor registrasi.

### 4.5 Melihat Kontak

1. Pilih menu Kontak.
2. Gunakan informasi alamat, kanal kontak, atau petunjuk layanan yang ditampilkan.

## 5. Panduan Registrasi dan Login Pemohon

### 5.1 Registrasi Akun Pemohon

1. Pilih tombol Login.
2. Pilih tautan registrasi apabila belum memiliki akun.
3. Isi data pemohon sesuai formulir, seperti nama lengkap, email, NIK, nomor HP, alamat, pekerjaan, jenis pemohon, dan dokumen pendukung jika diminta.
4. Pastikan email aktif dan data identitas benar.
5. Kirim formulir registrasi.
6. Setelah berhasil, login menggunakan email dan password yang didaftarkan.

### 5.2 Login

1. Pilih tombol Login.
2. Masukkan email dan password.
3. Tekan tombol login.
4. Jika login berhasil, pemohon diarahkan ke Dashboard Pemohon.

### 5.3 Lupa Password

1. Pada halaman login, pilih menu lupa password.
2. Masukkan email yang terdaftar.
3. Ikuti instruksi reset password yang diberikan aplikasi.

### 5.4 Logout

1. Pada area dashboard, pilih tombol Logout.
2. Sistem akan mengakhiri sesi pengguna.

## 6. Panduan Pemohon

### 6.1 Dashboard Pemohon

Dashboard Pemohon menampilkan ringkasan layanan dan akses cepat untuk:

- Mengajukan permohonan baru.
- Melihat semua permohonan.
- Melihat daftar keberatan.
- Mengubah profil.

### 6.2 Mengajukan Permohonan Informasi

1. Login sebagai pemohon.
2. Pilih menu Permohonan.
3. Pilih Ajukan Baru.
4. Isi rincian informasi yang diminta secara jelas dan spesifik.
5. Isi tujuan penggunaan informasi.
6. Pilih cara memperoleh informasi, misalnya melihat, salinan hardcopy, atau salinan softcopy.
7. Pilih cara pengiriman informasi, misalnya ambil langsung, email, pos, atau kurir.
8. Pilih OPD tujuan jika diketahui.
9. Periksa kembali data yang diisi.
10. Kirim permohonan.
11. Simpan nomor registrasi yang diterbitkan sistem untuk keperluan tracking.

### 6.3 Melihat Daftar Permohonan

1. Pilih menu Permohonan.
2. Sistem menampilkan daftar permohonan milik akun pemohon.
3. Lihat nomor registrasi, OPD tujuan, tanggal, dan status.
4. Pilih detail untuk membuka timeline dan informasi lengkap.

### 6.4 Melihat Detail Permohonan

Pada halaman detail, pemohon dapat melihat:

- Nomor registrasi.
- Status permohonan.
- Tanggal pengajuan.
- Tanggal jatuh tempo atau tanggal perpanjangan.
- Cara memperoleh dan cara pengiriman informasi.
- OPD tujuan atau OPD disposisi.
- Rincian informasi dan tujuan penggunaan.
- Alasan penolakan jika permohonan ditolak.
- Informasi file jawaban jika permohonan dikabulkan.
- Timeline proses.

### 6.5 Mengajukan Keberatan

Keberatan dapat diajukan dari detail permohonan ketika status permohonan memungkinkan, misalnya ditolak, dikabulkan sebagian, atau selesai.

Langkah penggunaan:

1. Buka menu Permohonan.
2. Pilih detail permohonan terkait.
3. Pilih tombol Ajukan Keberatan jika tersedia.
4. Isi alasan kasus keberatan.
5. Isi uraian keberatan secara jelas.
6. Kirim keberatan.
7. Pantau status keberatan melalui menu Keberatan.

### 6.6 Melihat Daftar Keberatan

1. Pilih menu Keberatan.
2. Sistem menampilkan keberatan yang pernah diajukan oleh akun pemohon.
3. Periksa status dan tanggapan dari Atasan PPID apabila sudah ditanggapi.

### 6.7 Mengubah Profil

1. Pilih menu Profil.
2. Perbarui data yang perlu diubah.
3. Simpan perubahan.
4. Gunakan data yang valid agar proses verifikasi layanan berjalan lancar.

## 7. Panduan PPID Utama

PPID Utama menangani alur utama permohonan informasi.

### 7.1 Login Internal

1. Buka halaman login.
2. Masukkan email dan password internal.
3. Jika sistem meminta ganti password pada login pertama, buat password baru yang kuat.
4. Setelah berhasil, sistem menampilkan Dashboard Admin/Internal.

### 7.2 Melihat Dashboard

1. Pilih menu Dashboard.
2. Lihat ringkasan statistik permohonan dan aktivitas layanan.
3. Gunakan ringkasan untuk memantau beban kerja dan status layanan.

### 7.3 Melihat Daftar Permohonan

1. Pilih menu Permohonan.
2. Gunakan filter status, OPD, atau pencarian jika tersedia.
3. Pilih detail permohonan untuk memproses lebih lanjut.

### 7.4 Verifikasi Permohonan

1. Buka detail permohonan dengan status diajukan.
2. Periksa identitas pemohon, rincian informasi, tujuan penggunaan, OPD tujuan, dan tanggal layanan.
3. Isi catatan jika diperlukan.
4. Tekan tombol Verifikasi.
5. Status berubah menjadi diverifikasi dan masuk ke timeline.

### 7.5 Disposisi ke OPD

1. Buka detail permohonan yang sudah diverifikasi.
2. Pada bagian Disposisi ke OPD, pilih OPD tujuan disposisi.
3. Isi catatan jika diperlukan.
4. Tekan tombol Disposisi.
5. Status berubah menjadi didisposisi.

### 7.6 Melakukan Uji Konsekuensi

1. Buka detail permohonan.
2. Pada bagian Uji Konsekuensi, pilih kategori informasi: terbuka, dikecualikan, atau sebagian dikecualikan.
3. Jika informasi dikecualikan atau sebagian dikecualikan, isi dasar hukum pengecualian.
4. Isi jangka waktu pengecualian jika relevan.
5. Isi kesimpulan uji konsekuensi.
6. Simpan uji konsekuensi.
7. Status permohonan masuk tahap diproses.

### 7.7 Mengirim Jawaban Permohonan

1. Pastikan uji konsekuensi sudah dilakukan.
2. Pada bagian Jawab Permohonan, pilih status jawaban: dikabulkan atau dikabulkan sebagian.
3. Upload file jawaban dalam format yang diizinkan.
4. Isi catatan jika diperlukan.
5. Tekan Kirim Jawaban.
6. Status permohonan berubah sesuai status jawaban.

### 7.8 Menolak Permohonan

1. Pastikan uji konsekuensi sudah dilakukan.
2. Pada bagian Tolak Permohonan, isi alasan penolakan secara jelas.
3. Tekan tombol Tolak.
4. Konfirmasi tindakan jika sistem menampilkan konfirmasi.
5. Status berubah menjadi ditolak.

### 7.9 Memperpanjang Waktu Layanan

1. Buka detail permohonan yang membutuhkan perpanjangan waktu.
2. Isi alasan perpanjangan.
3. Tekan tombol Perpanjang.
4. Sistem menambahkan batas waktu layanan sebanyak 7 hari kerja.

## 8. Panduan PPID Pelaksana

PPID Pelaksana menangani permohonan yang sudah didisposisikan ke OPD terkait.

1. Login sebagai PPID Pelaksana.
2. Pilih menu Permohonan.
3. Sistem menampilkan permohonan yang sesuai OPD pengguna.
4. Buka detail permohonan.
5. Pelajari rincian informasi dan catatan disposisi.
6. Siapkan file jawaban unit jika informasi dapat diberikan.
7. Gunakan bagian Jawab Permohonan jika tombol tersedia sesuai kewenangan.
8. Upload file jawaban sesuai format dan ukuran yang diizinkan.
9. Kirim jawaban agar tercatat dalam sistem.

## 9. Panduan Atasan PPID

Atasan PPID menangani keberatan dari pemohon.

### 9.1 Melihat Daftar Keberatan

1. Login sebagai Atasan PPID.
2. Pilih menu Keberatan.
3. Gunakan filter status jika tersedia.
4. Pilih detail keberatan yang akan ditangani.

### 9.2 Menanggapi Keberatan

1. Buka detail keberatan.
2. Baca permohonan terkait, alasan kasus, uraian keberatan, dan data pemohon.
3. Isi tanggapan resmi.
4. Simpan tanggapan.
5. Status keberatan berubah menjadi ditanggapi.

## 10. Panduan Admin

Admin mengelola data master, konten, user, laporan, dan audit.

### 10.1 Mengelola User

1. Login sebagai Admin.
2. Pilih menu User.
3. Gunakan tombol tambah untuk membuat user internal baru.
4. Isi nama, email, role, OPD jika diperlukan, dan status aktif.
5. Simpan data.
6. Gunakan menu edit untuk memperbarui data user.
7. Nonaktifkan user yang tidak boleh mengakses aplikasi.

Catatan: User pemohon umumnya dibuat melalui registrasi publik.

### 10.2 Mengelola OPD

1. Pilih menu OPD.
2. Tambah OPD baru apabila ada unit kerja yang perlu menjadi tujuan permohonan atau disposisi.
3. Isi kode dan nama OPD.
4. Pastikan status OPD aktif jika ingin muncul di pilihan layanan.
5. Simpan perubahan.

### 10.3 Mengelola DIP

1. Pilih menu DIP.
2. Tambah informasi publik baru.
3. Isi judul, kategori, ringkasan, OPD terkait, status publikasi, dan file jika ada.
4. Simpan data.
5. Pastikan DIP dipublikasikan agar muncul di halaman publik.
6. Gunakan edit untuk memperbarui informasi.

### 10.4 Mengelola Konten Halaman Publik

1. Pilih menu Konten.
2. Tambah atau edit konten halaman publik seperti profil, kontak, atau informasi layanan.
3. Gunakan slug yang jelas agar halaman mudah diakses.
4. Simpan perubahan.
5. Periksa tampilan di halaman publik.

### 10.5 Mengelola Libur Nasional

1. Pilih menu Libur Nasional.
2. Tambah tanggal libur nasional atau cuti bersama.
3. Isi nama libur dan tanggal.
4. Simpan data.
5. Data libur digunakan dalam perhitungan hari kerja dan jatuh tempo layanan.

### 10.6 Melihat Laporan

1. Pilih menu Laporan.
2. Tentukan periode laporan jika tersedia.
3. Periksa metrik layanan, status permohonan, dan rekap OPD.
4. Gunakan tombol export Excel atau PDF jika diperlukan.

### 10.7 Melihat Audit Log

1. Pilih menu Audit Log.
2. Periksa riwayat aktivitas penting di sistem.
3. Gunakan audit log untuk kebutuhan monitoring, pelacakan perubahan, dan keamanan.

## 11. Status Permohonan

| Status              | Arti                                                                             |
| ------------------- | -------------------------------------------------------------------------------- |
| Diajukan            | Permohonan baru dikirim oleh pemohon dan menunggu pemeriksaan awal.              |
| Diverifikasi        | Permohonan sudah diperiksa dan diterima untuk diproses.                          |
| Didisposisi         | Permohonan diteruskan ke OPD atau unit terkait.                                  |
| Diproses            | Permohonan sedang ditelaah, termasuk melalui uji konsekuensi.                    |
| Dikabulkan          | Informasi diberikan sepenuhnya kepada pemohon.                                   |
| Dikabulkan sebagian | Sebagian informasi diberikan, sebagian lain tidak diberikan sesuai pertimbangan. |
| Ditolak             | Permohonan tidak dapat dipenuhi disertai alasan penolakan.                       |
| Selesai             | Proses layanan sudah selesai.                                                    |

## 12. Status Keberatan

| Status     | Arti                                                         |
| ---------- | ------------------------------------------------------------ |
| Diajukan   | Keberatan sudah dikirim oleh pemohon dan menunggu tanggapan. |
| Ditanggapi | Keberatan sudah ditanggapi oleh Atasan PPID.                 |

## 13. Ketentuan File Upload

| Jenis File        | Batas Ukuran   | Format Umum     |
| ----------------- | -------------- | --------------- |
| KTP               | Maksimal 2 MB  | JPG, PNG, PDF   |
| Dokumen legalitas | Maksimal 5 MB  | PDF             |
| File jawaban      | Maksimal 10 MB | PDF, DOCX, ZIP  |
| File DIP          | Maksimal 20 MB | PDF, DOCX, XLSX |

Rekomendasi penggunaan file:

- Gunakan nama file yang jelas.
- Pastikan file tidak rusak dan dapat dibuka.
- Hindari mengunggah file berisi data yang tidak relevan.
- Gunakan PDF untuk dokumen resmi agar format tetap konsisten.

## 14. Alur Kerja Permohonan

Alur umum permohonan informasi:

1. Pemohon registrasi atau login.
2. Pemohon mengajukan permohonan informasi.
3. Sistem membuat nomor registrasi.
4. PPID Utama memverifikasi permohonan.
5. PPID Utama melakukan disposisi ke OPD jika diperlukan.
6. PPID Utama atau PPID Pelaksana menyiapkan jawaban.
7. PPID Utama melakukan uji konsekuensi jika diperlukan.
8. Permohonan dijawab, dikabulkan sebagian, ditolak, atau diperpanjang.
9. Pemohon melihat status melalui dashboard atau tracking publik.
10. Pemohon dapat mengajukan keberatan jika tersedia dan sesuai kondisi layanan.
11. Atasan PPID menanggapi keberatan.

## 15. Tips Penggunaan yang Baik

### Untuk Pemohon

- Tulis rincian informasi secara spesifik agar petugas mudah memahami kebutuhan.
- Simpan nomor registrasi permohonan.
- Pantau status secara berkala melalui dashboard atau menu Tracking.
- Gunakan keberatan hanya untuk permohonan yang memang perlu ditinjau kembali.

### Untuk Petugas PPID

- Periksa data pemohon dan rincian permohonan sebelum memproses.
- Gunakan catatan proses agar timeline mudah dipahami.
- Upload file jawaban final yang sudah diverifikasi.
- Perhatikan tanggal jatuh tempo dan tanggal perpanjangan.

### Untuk Admin

- Pastikan data OPD selalu mutakhir.
- Pastikan user internal diberi role sesuai tugasnya.
- Perbarui libur nasional agar perhitungan hari kerja akurat.
- Cek audit log secara berkala.

## 16. Masalah Umum dan Solusi

| Masalah                             | Solusi                                                                                  |
| ----------------------------------- | --------------------------------------------------------------------------------------- |
| Tidak bisa login                    | Periksa email dan password, pastikan akun aktif, lalu gunakan lupa password jika perlu. |
| Nomor tracking tidak ditemukan      | Pastikan nomor registrasi lengkap dan tidak ada salah ketik.                            |
| Tombol proses tidak muncul          | Pastikan role pengguna memiliki kewenangan dan status permohonan sesuai tahap proses.   |
| Upload file gagal                   | Periksa format file, ukuran file, dan koneksi internet.                                 |
| Data tidak muncul di halaman publik | Pastikan data sudah disimpan dan status publikasi aktif.                                |
| Jatuh tempo terlihat tidak sesuai   | Periksa data libur nasional dan tanggal perpanjangan.                                   |

## 17. Akun Default Internal

Akun internal awal dibuat melalui seeder untuk kebutuhan setup awal:

| Role        | Email Default                       | Password Awal                                                                                                             |
| ----------- | ----------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| Admin       | admin@ppid.muaraenimkab.go.id       | Mengikuti nilai ADMIN_DEFAULT_PASSWORD di environment. Jika tidak diatur, nilai fallback seeder adalah PPIDMuaraEnim2026! |
| PPID Utama  | ppid.utama@ppid.muaraenimkab.go.id  | Sama dengan ADMIN_DEFAULT_PASSWORD.                                                                                       |
| Atasan PPID | atasan.ppid@ppid.muaraenimkab.go.id | Sama dengan ADMIN_DEFAULT_PASSWORD.                                                                                       |

Setiap akun internal default diwajibkan mengganti password saat login pertama jika pengaturan force password change aktif.

## 18. Rujukan Teknis Aplikasi

Bagian ini ditujukan untuk operator teknis atau developer yang perlu memeriksa implementasi fitur.

- Registrasi route publik, pemohon, dan admin berada di [`routes/web.php`](../routes/web.php).
- Layout halaman publik berada di [`resources/views/layouts/public.blade.php`](../resources/views/layouts/public.blade.php).
- Layout dashboard pemohon berada di [`resources/views/layouts/pemohon.blade.php`](../resources/views/layouts/pemohon.blade.php).
- Layout dashboard admin berada di [`resources/views/layouts/admin.blade.php`](../resources/views/layouts/admin.blade.php).
- Tracking publik diproses oleh [`app/Http/Controllers/TrackingController.php`](../app/Http/Controllers/TrackingController.php).
- Pengajuan permohonan pemohon diproses oleh [`app/Http/Controllers/Pemohon/PermohonanController.php`](../app/Http/Controllers/Pemohon/PermohonanController.php).
- Keberatan pemohon diproses oleh [`app/Http/Controllers/Pemohon/KeberatanController.php`](../app/Http/Controllers/Pemohon/KeberatanController.php).
- Workflow permohonan internal diproses oleh [`app/Http/Controllers/Admin/PermohonanController.php`](../app/Http/Controllers/Admin/PermohonanController.php).
- Tanggapan keberatan internal diproses oleh [`app/Http/Controllers/Admin/KeberatanController.php`](../app/Http/Controllers/Admin/KeberatanController.php).
- Akun internal default dibuat melalui [`database/seeders/UserSeeder.php`](../database/seeders/UserSeeder.php).

## 19. Penutup

Gunakan aplikasi sesuai peran masing-masing. Untuk pemohon, nomor registrasi adalah kunci utama pelacakan permohonan. Untuk petugas dan admin, pastikan setiap tindakan diproses melalui menu yang tersedia agar seluruh aktivitas tercatat di timeline dan audit sistem.
