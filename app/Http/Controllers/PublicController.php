<?php

namespace App\Http\Controllers;

use App\Models\DaftarInformasiPublik;
use App\Models\Konten;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

    public function skm()
    {
        return view('public.skm');
    }

    public function submitSkm(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Silakan pilih rating kepuasan layanan.',
            'rating.integer' => 'Nilai rating tidak valid.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'message.max' => 'Pesan/kesan tidak boleh lebih dari 500 karakter.',
        ]);

        $webhookUrl = 'https://script.google.com/macros/s/AKfycbw3F4OrZCOgwcERwrh3JwSoh9Xp4g8YHckTveipz94B8yRWkJVzSNtfLISLvNd2MPlJ/exec';

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($webhookUrl, [
                    'rating' => (int) $validated['rating'],
                    'message' => $validated['message'] ?? '-',
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['status']) && $responseData['status'] === 'error') {
                    return back()->withInput()->with('error', 'Gagal mencatat survei: ' . ($responseData['message'] ?? 'Terjadi kesalahan pada server survei.'));
                }
                return back()->with('success', 'Terima kasih! Survei Kepuasan Masyarakat (SKM) Anda telah berhasil dikirim.');
            }

            return back()->withInput()->with('error', 'Terjadi kendala saat menghubungkan ke server survei. Silakan coba beberapa saat lagi.');
        } catch (\Exception $e) {
            Log::error('SKM Google Apps Script Webhook Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat mengirim data survei. Silakan coba kembali.');
        }
    }
}
