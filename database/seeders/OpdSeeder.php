<?php

namespace Database\Seeders;

use App\Models\Opd;
use Illuminate\Database\Seeder;

class OpdSeeder extends Seeder
{
    public function run(): void
    {
        $opds = [
            ['kode' => 'DISKOMINFO', 'nama' => 'Dinas Komunikasi, Informatika, Statistik dan Persandian'],
            ['kode' => 'SETDA', 'nama' => 'Sekretariat Daerah'],
            ['kode' => 'BAPPEDA', 'nama' => 'Badan Perencanaan Pembangunan Daerah'],
            ['kode' => 'BPKAD', 'nama' => 'Badan Pengelolaan Keuangan dan Aset Daerah'],
            ['kode' => 'INSPEKTORAT', 'nama' => 'Inspektorat'],
            ['kode' => 'DISDIK', 'nama' => 'Dinas Pendidikan dan Kebudayaan'],
            ['kode' => 'DINKES', 'nama' => 'Dinas Kesehatan'],
            ['kode' => 'DPUPR', 'nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang'],
            ['kode' => 'DINSOS', 'nama' => 'Dinas Sosial'],
            ['kode' => 'DISDUKCAPIL', 'nama' => 'Dinas Kependudukan dan Pencatatan Sipil'],
            ['kode' => 'DISHUB', 'nama' => 'Dinas Perhubungan'],
            ['kode' => 'DLH', 'nama' => 'Dinas Lingkungan Hidup'],
            ['kode' => 'DPMPTSP', 'nama' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu'],
            ['kode' => 'DISNAKER', 'nama' => 'Dinas Tenaga Kerja dan Transmigrasi'],
            ['kode' => 'DISTAN', 'nama' => 'Dinas Ketahanan Pangan dan Pertanian'],
            ['kode' => 'KECAMATAN', 'nama' => 'Kecamatan (Umum)'],
        ];

        foreach ($opds as $opd) {
            Opd::firstOrCreate(
                ['kode' => $opd['kode']],
                ['nama' => $opd['nama'], 'is_active' => true]
            );
        }
    }
}
