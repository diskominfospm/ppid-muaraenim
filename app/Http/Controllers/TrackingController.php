<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('public.tracking');
    }

    public function search(Request $request)
    {
        $request->validate([
            'nomor_registrasi' => ['required', 'string', 'max:50'],
        ]);

        $permohonan = Permohonan::with(['logPermohonans.user', 'opdTujuan', 'opdDisposisi'])
            ->where('nomor_registrasi', $request->nomor_registrasi)
            ->first();

        return view('public.tracking', [
            'permohonan' => $permohonan,
            'nomor_registrasi' => $request->nomor_registrasi,
        ]);
    }
}
