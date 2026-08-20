<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalPermohonan = $user->permohonans()->count();
        $prosesAktif = $user->permohonans()->whereNotIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])->count();
        $totalKeberatan = $user->keberatans()->count();
        $recentPermohonan = $user->permohonans()->latest()->take(5)->get();

        return view('pemohon.dashboard', compact('totalPermohonan', 'prosesAktif', 'totalKeberatan', 'recentPermohonan'));
    }
}
