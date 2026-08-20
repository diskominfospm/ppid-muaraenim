<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keberatan;
use Illuminate\Http\Request;

class KeberatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Keberatan::with(['user', 'permohonan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $keberatans = $query->latest()->paginate(15)->withQueryString();

        return view('admin.keberatan.index', compact('keberatans'));
    }

    public function show(int $id)
    {
        $keberatan = Keberatan::with(['user', 'permohonan.user', 'ditanganiOleh'])->findOrFail($id);

        return view('admin.keberatan.show', compact('keberatan'));
    }

    public function tanggapi(Request $request, int $id)
    {
        $request->validate([
            'tanggapan' => 'required|string|max:5000',
        ]);

        $keberatan = Keberatan::findOrFail($id);

        $keberatan->update([
            'status' => 'ditanggapi',
            'tanggapan' => $request->tanggapan,
            'ditangani_oleh_user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Keberatan berhasil ditanggapi.');
    }
}
