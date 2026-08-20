<?php

namespace App\Observers;

use App\Helpers\HariKerjaHelper;
use App\Helpers\NomorRegistrasiHelper;
use App\Models\Keberatan;

class KeberatanObserver
{
    public function creating(Keberatan $keberatan): void
    {
        if (empty($keberatan->nomor_keberatan)) {
            $keberatan->nomor_keberatan = NomorRegistrasiHelper::generateKeberatan();
        }

        if (empty($keberatan->tanggal_ajukan)) {
            $keberatan->tanggal_ajukan = now()->toDateString();
        }

        // Jatuh tempo keberatan = +30 hari kerja
        if (empty($keberatan->tanggal_jatuh_tempo)) {
            $keberatan->tanggal_jatuh_tempo = HariKerjaHelper::tambahHariKerja(
                now(),
                30
            )->toDateString();
        }

        if (empty($keberatan->status)) {
            $keberatan->status = 'diajukan';
        }
    }
}
