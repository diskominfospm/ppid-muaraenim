<?php

namespace App\Observers;

use App\Helpers\HariKerjaHelper;
use App\Helpers\NomorRegistrasiHelper;
use App\Models\LogPermohonan;
use App\Models\Permohonan;

class PermohonanObserver
{
    public function creating(Permohonan $permohonan): void
    {
        // Auto-generate nomor registrasi
        if (empty($permohonan->nomor_registrasi)) {
            $permohonan->nomor_registrasi = NomorRegistrasiHelper::generatePermohonan();
        }

        // Set tanggal ajukan = hari ini
        if (empty($permohonan->tanggal_ajukan)) {
            $permohonan->tanggal_ajukan = now()->toDateString();
        }

        // Set jatuh tempo = +10 hari kerja
        if (empty($permohonan->tanggal_jatuh_tempo)) {
            $permohonan->tanggal_jatuh_tempo = HariKerjaHelper::tambahHariKerja(
                now(),
                10
            )->toDateString();
        }

        // Default status
        if (empty($permohonan->status)) {
            $permohonan->status = 'diajukan';
        }
    }

    public function created(Permohonan $permohonan): void
    {
        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $permohonan->user_id,
            'aksi' => 'Permohonan diajukan',
            'status_sebelum' => null,
            'status_sesudah' => 'diajukan',
            'catatan' => 'Permohonan informasi baru diajukan',
        ]);
    }
}
