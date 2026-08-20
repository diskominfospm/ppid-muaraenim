<?php

namespace App\Helpers;

use App\Models\Permohonan;
use App\Models\Keberatan;

class NomorRegistrasiHelper
{
    /**
     * Generate nomor registrasi permohonan: PPID/{YYYY}/MME/{00001}
     * Reset counter per tahun.
     */
    public static function generatePermohonan(): string
    {
        $tahun = now()->year;
        $prefix = "PPID/{$tahun}/MME/";

        $lastNomor = Permohonan::where('nomor_registrasi', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('nomor_registrasi');

        if ($lastNomor) {
            $lastUrut = (int) substr($lastNomor, -5);
            $nextUrut = $lastUrut + 1;
        } else {
            $nextUrut = 1;
        }

        return $prefix . str_pad($nextUrut, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor keberatan: KBR/{YYYY}/MME/{00001}
     */
    public static function generateKeberatan(): string
    {
        $tahun = now()->year;
        $prefix = "KBR/{$tahun}/MME/";

        $lastNomor = Keberatan::where('nomor_keberatan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('nomor_keberatan');

        if ($lastNomor) {
            $lastUrut = (int) substr($lastNomor, -5);
            $nextUrut = $lastUrut + 1;
        } else {
            $nextUrut = 1;
        }

        return $prefix . str_pad($nextUrut, 5, '0', STR_PAD_LEFT);
    }
}
