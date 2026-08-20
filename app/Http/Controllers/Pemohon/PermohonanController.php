<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemohon\StorePermohonanRequest;
use App\Models\Opd;
use App\Models\Permohonan;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonans = auth()->user()->permohonans()
            ->with('opdTujuan')
            ->latest()
            ->paginate(10);

        return view('pemohon.permohonan.index', compact('permohonans'));
    }

    public function create()
    {
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('pemohon.permohonan.create', compact('opds'));
    }

    public function store(StorePermohonanRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        Permohonan::create($data);

        return redirect()->route('pemohon.permohonan.index')
            ->with('success', 'Permohonan informasi berhasil diajukan.');
    }

    public function show(int $id)
    {
        $permohonan = auth()->user()->permohonans()
            ->with(['logPermohonans.user', 'opdTujuan', 'opdDisposisi', 'ujiKonsekuensi', 'keberatans'])
            ->findOrFail($id);

        return view('pemohon.permohonan.show', compact('permohonan'));
    }

    public function downloadJawaban(int $id)
    {
        // Scoped ke permohonan milik pemohon yang login — otorisasi otomatis
        $permohonan = auth()->user()->permohonans()->findOrFail($id);

        if (! $permohonan->file_jawaban_path || ! Storage::disk('local')->exists($permohonan->file_jawaban_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($permohonan->file_jawaban_path, $permohonan->file_jawaban_nama_asli);
    }
}
