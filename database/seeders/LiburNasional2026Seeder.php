<?php

namespace Database\Seeders;

use App\Models\LiburNasional;
use Illuminate\Database\Seeder;

class LiburNasional2026Seeder extends Seeder
{
    public function run(): void
    {
        $libur = [
            ['tanggal' => '2026-01-01', 'keterangan' => 'Tahun Baru Masehi'],
            ['tanggal' => '2026-01-29', 'keterangan' => 'Tahun Baru Imlek 2577'],
            ['tanggal' => '2026-02-17', 'keterangan' => 'Isra Mi\'raj Nabi Muhammad SAW'],
            ['tanggal' => '2026-03-20', 'keterangan' => 'Hari Raya Nyepi Tahun Baru Saka 1948'],
            ['tanggal' => '2026-03-21', 'keterangan' => 'Cuti Bersama Nyepi'],
            ['tanggal' => '2026-03-29', 'keterangan' => 'Hari Raya Idul Fitri 1447 H (Hari 1)'],
            ['tanggal' => '2026-03-30', 'keterangan' => 'Hari Raya Idul Fitri 1447 H (Hari 2)'],
            ['tanggal' => '2026-03-27', 'keterangan' => 'Cuti Bersama Idul Fitri'],
            ['tanggal' => '2026-03-28', 'keterangan' => 'Cuti Bersama Idul Fitri'],
            ['tanggal' => '2026-03-31', 'keterangan' => 'Cuti Bersama Idul Fitri'],
            ['tanggal' => '2026-04-01', 'keterangan' => 'Cuti Bersama Idul Fitri'],
            ['tanggal' => '2026-04-02', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2026-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2026-05-14', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2026-05-26', 'keterangan' => 'Hari Raya Waisak 2570'],
            ['tanggal' => '2026-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2026-06-05', 'keterangan' => 'Hari Raya Idul Adha 1447 H'],
            ['tanggal' => '2026-06-26', 'keterangan' => 'Tahun Baru Islam 1448 H'],
            ['tanggal' => '2026-08-17', 'keterangan' => 'Hari Kemerdekaan RI'],
            ['tanggal' => '2026-09-04', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2026-12-25', 'keterangan' => 'Hari Raya Natal'],
            ['tanggal' => '2026-12-26', 'keterangan' => 'Cuti Bersama Natal'],
        ];

        foreach ($libur as $item) {
            LiburNasional::firstOrCreate(
                ['tanggal' => $item['tanggal']],
                ['keterangan' => $item['keterangan']]
            );
        }
    }
}
