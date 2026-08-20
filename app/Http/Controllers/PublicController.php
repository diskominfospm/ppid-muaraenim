<?php

namespace App\Http\Controllers;

use App\Models\DaftarInformasiPublik;
use App\Models\Konten;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function landing()
    {
        $totalPermohonan = Permohonan::count();
        $totalSelesai = Permohonan::whereIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'selesai'])->count();
        $totalDip = DaftarInformasiPublik::where('is_published', true)->count();

        return view('public.landing', compact('totalPermohonan', 'totalSelesai', 'totalDip'));
    }

    public function profil(string $slug)
    {
        $konten = Konten::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.profil', compact('konten'));
    }

    public function dip(Request $request)
    {
        $query = DaftarInformasiPublik::where('is_published', true)->with('opd');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'ilike', "%{$search}%")
                    ->orWhere('ringkasan', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $dips = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('public.dip-index', compact('dips'));
    }

    public function dipShow(int $id)
    {
        $dip = DaftarInformasiPublik::where('is_published', true)->with('opd')->findOrFail($id);

        // Increment view counter
        $dip->increment('jumlah_diakses');

        return view('public.dip-show', compact('dip'));
    }

    public function dipDownload(int $id)
    {
        $dip = DaftarInformasiPublik::where('is_published', true)->findOrFail($id);

        if (! $dip->file_path || ! Storage::disk('local')->exists($dip->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $dip->increment('jumlah_diakses');

        return Storage::disk('local')->download($dip->file_path, $dip->file_nama_asli);
    }

    public function alurLayanan()
    {
        return view('public.alur-layanan');
    }

    public function kontak()
    {
        return view('public.kontak');
    }
}
