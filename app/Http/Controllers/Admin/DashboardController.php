<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keberatan;
use App\Models\Permohonan;
use App\Models\DaftarInformasiPublik;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Permohonan::query();

        // Scope by role
        if ($user->hasRole('ppid_pelaksana') && $user->opd_id) {
            $query->where('opd_disposisi_id', $user->opd_id);
        }

        $totalPermohonan = (clone $query)->count();
        $diajukan = (clone $query)->where('status', 'diajukan')->count();
        $diproses = (clone $query)->whereIn('status', ['diverifikasi', 'didisposisi', 'diproses'])->count();
        $selesai = (clone $query)->whereIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])->count();
        $jatuhTempo = (clone $query)->whereNotIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])
            ->whereDate('tanggal_jatuh_tempo', '<', now())->count();

        $totalKeberatan = Keberatan::where('status', '!=', 'ditanggapi')->count();
        $totalDip = DaftarInformasiPublik::count();

        $recentPermohonan = (clone $query)->with(['user', 'opdTujuan'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalPermohonan',
            'diajukan',
            'diproses',
            'selesai',
            'jatuhTempo',
            'totalKeberatan',
            'totalDip',
            'recentPermohonan'
        ));
    }
}
