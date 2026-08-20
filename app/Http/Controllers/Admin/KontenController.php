<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KontenController extends Controller
{
    public function index()
    {
        $kontens = Konten::latest()->paginate(15);

        return view('admin.konten.index', compact('kontens'));
    }

    public function create()
    {
        return view('admin.konten.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:kontens,slug',
            'isi' => 'required|string',
            'is_published' => 'boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        $data['is_published'] = $request->boolean('is_published');
        $data['isi'] = clean($data['isi']); // Purify HTML

        Konten::create($data);

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $konten = Konten::findOrFail($id);

        return view('admin.konten.edit', compact('konten'));
    }

    public function update(Request $request, int $id)
    {
        $konten = Konten::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:kontens,slug,' . $id,
            'isi' => 'required|string',
            'is_published' => 'boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        $data['is_published'] = $request->boolean('is_published');
        $data['isi'] = clean($data['isi']);

        $konten->update($data);

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Konten::findOrFail($id)->delete();

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil dihapus.');
    }

    /**
     * Upload lampiran (gambar/dokumen) dari editor Trix.
     * Disimpan ke disk publik agar dapat ditampilkan di halaman konten publik.
     */
    public function uploadAttachment(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:20480', // 20MB
                'mimetypes:image/jpeg,image/png,image/gif,image/webp,application/pdf,'
                    . 'application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,'
                    . 'application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ],
        ], [
            'file.mimetypes' => 'Tipe file tidak didukung. Gunakan gambar (JPG/PNG/GIF/WEBP) atau dokumen (PDF/DOC/DOCX/XLS/XLSX).',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs('konten', Str::uuid() . '.' . $ext, 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
            'name' => $file->getClientOriginalName(),
        ]);
    }
}
