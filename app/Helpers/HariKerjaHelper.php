<?php

namespace App\Helpers;

use App\Models\LiburNasional;
use Carbon\Carbon;

class HariKerjaHelper
{
    /**
     * Tambah N hari kerja dari tanggal mulai.
     * Skip Sabtu (6), Minggu (0), dan libur nasional dari tabel.
     */
    public static function tambahHariKerja(Carbon $mulai, int $jumlahHari): Carbon
    {
        // Cache libur nasional untuk range yang masuk akal (+2x jumlah hari)
        $batasAkhir = $mulai->copy()->addDays($jumlahHari * 3);
        $liburDates = LiburNasional::whereBetween('tanggal', [$mulai->toDateString(), $batasAkhir->toDateString()])
            ->pluck('tanggal')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $current = $mulai->copy();
        $ditambah = 0;

        while ($ditambah < $jumlahHari) {
            $current->addDay();

            // Skip weekend (Sabtu = 6, Minggu = 0)
            if ($current->dayOfWeek === Carbon::SATURDAY || $current->dayOfWeek === Carbon::SUNDAY) {
                continue;
            }

            // Skip libur nasional
            if (in_array($current->toDateString(), $liburDates)) {
                continue;
            }

            $ditambah++;
        }

        return $current;
    }
}
