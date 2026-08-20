<?php

namespace Database\Seeders;

use App\Models\Konten;
use Illuminate\Database\Seeder;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        $kontens = [
            [
                'slug' => 'profil-ppid',
                'judul' => 'Profil PPID',
                'isi' => '<h2>Profil PPID Kabupaten Muara Enim</h2><p>Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kabupaten Muara Enim merupakan pejabat yang bertanggung jawab di bidang penyimpanan, pendokumentasian, penyediaan, dan/atau pelayanan informasi publik di lingkungan Pemerintah Kabupaten Muara Enim.</p><p>PPID dibentuk berdasarkan amanat Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>',
                'is_published' => true,
            ],
            [
                'slug' => 'visi-misi',
                'judul' => 'Visi dan Misi',
                'isi' => '<h2>Visi</h2><p>Terwujudnya pelayanan informasi publik yang transparan, akuntabel, dan akurat di Kabupaten Muara Enim.</p><h2>Misi</h2><ol><li>Meningkatkan kualitas pelayanan informasi publik</li><li>Mewujudkan keterbukaan informasi publik yang bertanggung jawab</li><li>Membangun sistem informasi yang terintegrasi dan mudah diakses</li><li>Meningkatkan partisipasi masyarakat dalam pengawasan pemerintahan</li></ol>',
                'is_published' => true,
            ],
            [
                'slug' => 'tugas-fungsi',
                'judul' => 'Tugas dan Fungsi PPID',
                'isi' => '<h2>Tugas dan Fungsi PPID</h2><p>Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kabupaten Muara Enim menjalankan tugas dan fungsi sebagai berikut:</p><h3>Tugas</h3><ol><li>Menyediakan, menyimpan, mendokumentasikan, dan mengamankan informasi publik.</li><li>Memberikan pelayanan informasi publik yang cepat, tepat, dan sederhana kepada pemohon informasi.</li><li>Melakukan pengujian tentang konsekuensi (uji konsekuensi) sebelum menyatakan suatu informasi dikecualikan.</li><li>Menetapkan pertimbangan tertulis atas setiap kebijakan yang diambil untuk memenuhi hak setiap orang atas informasi publik.</li></ol><h3>Fungsi</h3><ol><li>Pengelolaan dan pelayanan informasi publik.</li><li>Pendokumentasian dan pengarsipan informasi publik.</li><li>Pengklasifikasian informasi publik (berkala, serta merta, setiap saat, dan dikecualikan).</li><li>Penyelesaian sengketa informasi publik pada tingkat internal.</li></ol>',
                'is_published' => true,
            ],
            [
                'slug' => 'struktur-organisasi',
                'judul' => 'Struktur Organisasi PPID',
                'isi' => '<h2>Struktur Organisasi PPID Kabupaten Muara Enim</h2><p>Struktur organisasi PPID terdiri dari:</p><ol><li><strong>Atasan PPID</strong> — Sekretaris Daerah</li><li><strong>PPID Utama</strong> — Kepala Dinas Komunikasi, Informatika, Statistik dan Persandian</li><li><strong>PPID Pelaksana</strong> — Pejabat di masing-masing OPD</li></ol><p>Detail struktur akan diperbarui sesuai dengan keputusan terbaru.</p>',
                'is_published' => true,
            ],
            [
                'slug' => 'sop',
                'judul' => 'Standar Operasional Prosedur (SOP)',
                'isi' => '<h2>SOP Pelayanan Informasi Publik</h2><p>Standar Operasional Prosedur pelayanan informasi publik di lingkungan Pemerintah Kabupaten Muara Enim mengacu pada Peraturan Komisi Informasi Nomor 1 Tahun 2021.</p><h3>Alur Pelayanan:</h3><ol><li>Pemohon mengajukan permohonan informasi</li><li>PPID Utama memverifikasi dan mendisposisi</li><li>PPID Pelaksana memproses permohonan</li><li>Uji konsekuensi dilakukan jika diperlukan</li><li>Informasi disampaikan kepada pemohon</li></ol>',
                'is_published' => true,
            ],
            [
                'slug' => 'standar-layanan',
                'judul' => 'Standar Layanan Informasi Publik',
                'isi' => '<h2>Standar Layanan</h2><p>Sesuai UU No. 14/2008 dan Perki KI No. 1/2021:</p><ul><li><strong>Waktu penyelesaian:</strong> Maksimal 10 hari kerja sejak permohonan diterima</li><li><strong>Perpanjangan:</strong> Maksimal 7 hari kerja</li><li><strong>Biaya:</strong> Gratis untuk informasi elektronik, biaya penggandaan untuk salinan fisik</li><li><strong>Keberatan:</strong> Dapat diajukan dalam 30 hari kerja</li></ul>',
                'is_published' => true,
            ],
            [
                'slug' => 'maklumat',
                'judul' => 'Maklumat Pelayanan Informasi Publik',
                'isi' => '<h2>Maklumat Pelayanan</h2><p>Kami, Pejabat Pengelola Informasi dan Dokumentasi Kabupaten Muara Enim, menyatakan sanggup menyelenggarakan pelayanan informasi publik sesuai dengan standar pelayanan yang telah ditetapkan, dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.</p>',
                'is_published' => true,
            ],
            [
                'slug' => 'standar-biaya-salinan',
                'judul' => 'Standar Biaya Salinan Informasi',
                'isi' => '<h2>Standar Biaya Perolehan Salinan Informasi Publik</h2><p>Sesuai ketentuan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, permohonan informasi publik <strong>tidak dipungut biaya</strong>. Biaya hanya dikenakan untuk penggandaan/penyalinan informasi yang dibebankan kepada pemohon.</p><h3>Rincian Biaya</h3><ul><li><strong>Informasi elektronik (softcopy):</strong> Gratis, dikirim melalui email.</li><li><strong>Penggandaan (fotokopi):</strong> Sesuai biaya riil fotokopi per lembar yang berlaku.</li><li><strong>Penyalinan ke media digital (CD/flashdisk):</strong> Dibebankan biaya media penyimpanan, atau pemohon dapat menyediakan media sendiri.</li><li><strong>Pengiriman pos/kurir:</strong> Dibebankan biaya pengiriman sesuai tarif yang berlaku.</li></ul><p>Seluruh biaya penggandaan disetorkan ke Kas Daerah sesuai peraturan yang berlaku dan pemohon menerima tanda bukti pembayaran.</p>',
                'is_published' => true,
            ],
            [
                'slug' => 'sk-ppid',
                'judul' => 'SK PPID',
                'isi' => '<h2>Surat Keputusan Penetapan PPID</h2><p>Pejabat Pengelola Informasi dan Dokumentasi (PPID) di lingkungan Pemerintah Kabupaten Muara Enim ditetapkan melalui Keputusan Bupati Muara Enim tentang Penunjukan Pejabat Pengelola Informasi dan Dokumentasi.</p><p>Dokumen Surat Keputusan (SK) PPID beserta lampiran struktur dapat diunduh pada menu <strong>Daftar Informasi Publik</strong> atau diperoleh melalui permohonan informasi. Dokumen SK terbaru akan diperbarui pada halaman ini sesuai keputusan yang berlaku.</p>',
                'is_published' => true,
            ],
            [
                'slug' => 'regulasi',
                'judul' => 'Regulasi Terkait',
                'isi' => '<h2>Dasar Hukum</h2><ol><li>Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik</li><li>Peraturan Pemerintah Nomor 61 Tahun 2010 tentang Pelaksanaan UU KIP</li><li>Peraturan Komisi Informasi Nomor 1 Tahun 2021 tentang Standar Layanan Informasi Publik</li><li>Peraturan Daerah terkait Keterbukaan Informasi Publik Kabupaten Muara Enim</li></ol>',
                'is_published' => true,
            ],
        ];

        foreach ($kontens as $konten) {
            Konten::firstOrCreate(
                ['slug' => $konten['slug']],
                [
                    'judul' => $konten['judul'],
                    'isi' => $konten['isi'],
                    'is_published' => $konten['is_published'],
                ]
            );
        }
    }
}
