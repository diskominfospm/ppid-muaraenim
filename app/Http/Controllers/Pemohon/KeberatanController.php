<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemohon\StoreKeberatanRequest;
use App\Models\Keberatan;
use App\Models\Permohonan;

class KeberatanController extends Controller
{
    public function index()
    {
        $keberatans = Keberatan::where('user_id', auth()->id())
            ->with('permohonan')
            ->latest()
            ->paginate(10);

        return view('pemohon.keberatan.index', compact('keberatans'));
    }

    public function create(int $id)
    {
        $permohonan = auth()->user()->permohonans()->findOrFail($id);

        return view('pemohon.keberatan.create', compact('permohonan'));
    }

    public function store(StoreKeberatanRequest $request, int $id)
    {
        $permohonan = auth()->user()->permohonans()->findOrFail($id);

        Keberatan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'alasan_kasus' => $request->alasan_kasus,
            'uraian_keberatan' => $request->uraian_keberatan,
        ]);

        return redirect()->route('pemohon.keberatan.index')
            ->with('success', 'Keberatan berhasil diajukan.');
    }
}
