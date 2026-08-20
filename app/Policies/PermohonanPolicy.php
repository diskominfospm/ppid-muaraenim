<?php

namespace App\Policies;

use App\Models\Permohonan;
use App\Models\User;

class PermohonanPolicy
{
    public function verifikasi(User $user, Permohonan $permohonan): bool
    {
        return $user->hasAnyRole(['admin', 'ppid_utama']) && $permohonan->status === 'diajukan';
    }

    public function disposisi(User $user, Permohonan $permohonan): bool
    {
        return $user->hasAnyRole(['admin', 'ppid_utama']) && in_array($permohonan->status, ['diverifikasi', 'diajukan']);
    }

    public function ujiKonsekuensi(User $user, Permohonan $permohonan): bool
    {
        return $user->hasAnyRole(['admin', 'ppid_utama']);
    }

    public function jawab(User $user, Permohonan $permohonan): bool
    {
        if ($user->hasAnyRole(['admin', 'ppid_utama'])) {
            return true;
        }

        // ppid_pelaksana hanya bisa jawab permohonan yang didisposisi ke OPD-nya
        if ($user->hasRole('ppid_pelaksana') && $user->opd_id) {
            return $permohonan->opd_disposisi_id === $user->opd_id;
        }

        return false;
    }

    public function tolak(User $user, Permohonan $permohonan): bool
    {
        return $user->hasAnyRole(['admin', 'ppid_utama']);
    }

    public function perpanjang(User $user, Permohonan $permohonan): bool
    {
        return $user->hasAnyRole(['admin', 'ppid_utama']) && is_null($permohonan->tanggal_perpanjangan);
    }
}
