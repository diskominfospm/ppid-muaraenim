<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarInformasiPublik;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DipController extends Controller
{
    public function index(Request $request)
    {
        $query = DaftarInformasiPublik::with('opd');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('search')) {
            $query->where('judul', 'ilike', "%{$request->search}%");
        }

        $dips = $query->latest()->paginate(15)->withQueryString();

        return view('admin.dip.index', compact('dips'));
    }

    public function create()
    {
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.dip.create', compact('opds'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'required|string|max:10000',
            'kategori' => 'required|in:berkala,serta_merta,setiap_saat,dikecualikan',
            'opd_id' => 'required|exists:opds,id',
            'url_eksternal' => 'nullable|url|max:500',
            'tahun' => 'required|integer|min:2020|max:2030',
            'is_published' => 'boolean',
            'file_dip' => 'nullable|file|max:20480|mimetypes:application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

        // Sanitasi HTML untuk mencegah XSS pada rich text ringkasan
        $data['ringkasan'] = clean($data['ringkasan']);

        if ($request->hasFile('file_dip')) {
            $file = $request->file('file_dip');
            $data['file_path'] = $file->storeAs('private/dip', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'local');
            $data['file_nama_asli'] = $file->getClientOriginalName();
        }

        $data['is_published'] = $request->boolean('is_published');
        unset($data['file_dip']);

        DaftarInformasiPublik::create($data);

        return redirect()->route('admin.dip.index')->with('success', 'DIP berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dip = DaftarInformasiPublik::findOrFail($id);
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.dip.edit', compact('dip', 'opds'));
    }

    public function update(Request $request, int $id)
    {
        $dip = DaftarInformasiPublik::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'required|string|max:10000',
            'kategori' => 'required|in:berkala,serta_merta,setiap_saat,dikecualikan',
            'opd_id' => 'required|exists:opds,id',
            'url_eksternal' => 'nullable|url|max:500',
            'tahun' => 'required|integer|min:2020|max:2030',
            'is_published' => 'boolean',
            'file_dip' => 'nullable|file|max:20480|mimetypes:application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

        // Sanitasi HTML untuk mencegah XSS pada rich text ringkasan
        $data['ringkasan'] = clean($data['ringkasan']);

        if ($request->hasFile('file_dip')) {
            $file = $request->file('file_dip');
            $data['file_path'] = $file->storeAs('private/dip', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'local');
            $data['file_nama_asli'] = $file->getClientOriginalName();
        }

        $data['is_published'] = $request->boolean('is_published');
        unset($data['file_dip']);

        $dip->update($data);

        return redirect()->route('admin.dip.index')->with('success', 'DIP berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        DaftarInformasiPublik::findOrFail($id)->delete();

        return redirect()->route('admin.dip.index')->with('success', 'DIP berhasil dihapus.');
    }
}
