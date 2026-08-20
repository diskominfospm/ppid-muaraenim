<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HariKerjaHelper;
use App\Http\Controllers\Controller;
use App\Models\LogPermohonan;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\UjiKonsekuensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Permohonan::with(['user', 'opdTujuan', 'opdDisposisi']);

        // Scope by role
        if ($user->hasRole('ppid_pelaksana') && $user->opd_id) {
            $query->where('opd_disposisi_id', $user->opd_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('opd_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('opd_tujuan_id', $request->opd_id)
                    ->orWhere('opd_disposisi_id', $request->opd_id);
            });
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_registrasi', 'ilike', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('nama_lengkap', 'ilike', "%{$search}%"));
            });
        }

        $permohonans = $query->latest()->paginate(15)->withQueryString();
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.permohonan.index', compact('permohonans', 'opds'));
    }

    public function show(int $id)
    {
        $permohonan = Permohonan::with([
            'user',
            'opdTujuan',
            'opdDisposisi',
            'ujiKonsekuensi.dilakukanOleh',
            'logPermohonans.user',
            'keberatans',
            'diverifikasiOleh',
            'dijawabOleh',
        ])->findOrFail($id);

        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.permohonan.show', compact('permohonan', 'opds'));
    }

    public function verifikasi(Request $request, int $id)
    {
        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('verifikasi', $permohonan);

        $statusSebelum = $permohonan->status;
        $permohonan->update([
            'status' => 'diverifikasi',
            'diverifikasi_oleh_user_id' => auth()->id(),
        ]);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Permohonan diverifikasi',
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => 'diverifikasi',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Permohonan berhasil diverifikasi.');
    }

    public function disposisi(Request $request, int $id)
    {
        $request->validate(['opd_disposisi_id' => 'required|exists:opds,id']);

        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('disposisi', $permohonan);

        $statusSebelum = $permohonan->status;
        $opd = Opd::findOrFail($request->opd_disposisi_id);

        $permohonan->update([
            'status' => 'didisposisi',
            'opd_disposisi_id' => $request->opd_disposisi_id,
        ]);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Didisposisikan ke ' . $opd->nama,
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => 'didisposisi',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Permohonan berhasil didisposisikan.');
    }

    public function ujiKonsekuensi(Request $request, int $id)
    {
        $request->validate([
            'kategori_informasi' => 'required|in:terbuka,dikecualikan,sebagian_dikecualikan',
            'dasar_hukum_pengecualian' => 'required_unless:kategori_informasi,terbuka|nullable|string',
            'jangka_waktu_pengecualian' => 'nullable|string',
            'kesimpulan' => 'required|string',
        ]);

        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('ujiKonsekuensi', $permohonan);

        UjiKonsekuensi::updateOrCreate(
            ['permohonan_id' => $permohonan->id],
            [
                'dilakukan_oleh_user_id' => auth()->id(),
                'tanggal_uji' => now()->toDateString(),
                'kategori_informasi' => $request->kategori_informasi,
                'dasar_hukum_pengecualian' => $request->dasar_hukum_pengecualian,
                'jangka_waktu_pengecualian' => $request->jangka_waktu_pengecualian,
                'kesimpulan' => $request->kesimpulan,
            ]
        );

        $permohonan->update(['status' => 'diproses']);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Uji konsekuensi dilakukan — ' . ucfirst(str_replace('_', ' ', $request->kategori_informasi)),
            'status_sebelum' => $permohonan->getOriginal('status'),
            'status_sesudah' => 'diproses',
            'catatan' => $request->kesimpulan,
        ]);

        return back()->with('success', 'Uji konsekuensi berhasil disimpan.');
    }

    public function jawab(Request $request, int $id)
    {
        $request->validate([
            'file_jawaban' => 'required|file|max:10240|mimetypes:application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip',
            'catatan' => 'nullable|string',
            'status_jawaban' => 'required|in:dikabulkan,dikabulkan_sebagian',
        ]);

        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('jawab', $permohonan);

        // Wajib ada uji konsekuensi
        if (! $permohonan->ujiKonsekuensi) {
            return back()->with('error', 'Uji konsekuensi harus dilakukan terlebih dahulu.');
        }

        $file = $request->file('file_jawaban');
        // Double-check mime
        $realMime = $file->getMimeType();
        if (! in_array($realMime, ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'])) {
            return back()->with('error', 'Tipe file tidak valid.');
        }

        $path = $file->storeAs('private/jawaban', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'local');

        $statusSebelum = $permohonan->status;
        $permohonan->update([
            'status' => $request->status_jawaban,
            'file_jawaban_path' => $path,
            'file_jawaban_nama_asli' => $file->getClientOriginalName(),
            'dijawab_oleh_user_id' => auth()->id(),
        ]);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Permohonan dijawab — ' . ucfirst(str_replace('_', ' ', $request->status_jawaban)),
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => $request->status_jawaban,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Jawaban berhasil dikirim.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:2000',
        ]);

        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('tolak', $permohonan);

        if (! $permohonan->ujiKonsekuensi) {
            return back()->with('error', 'Uji konsekuensi harus dilakukan terlebih dahulu.');
        }

        $statusSebelum = $permohonan->status;
        $permohonan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'dijawab_oleh_user_id' => auth()->id(),
        ]);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Permohonan ditolak',
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => 'ditolak',
            'catatan' => $request->alasan_penolakan,
        ]);

        return back()->with('success', 'Permohonan ditolak.');
    }

    public function perpanjang(Request $request, int $id)
    {
        $request->validate([
            'alasan_perpanjangan' => 'required|string|max:1000',
        ]);

        $permohonan = Permohonan::findOrFail($id);
        $this->authorize('perpanjang', $permohonan);

        $tanggalPerpanjangan = HariKerjaHelper::tambahHariKerja(
            $permohonan->tanggal_jatuh_tempo->copy(),
            7
        );

        $permohonan->update([
            'tanggal_perpanjangan' => $tanggalPerpanjangan->toDateString(),
            'alasan_perpanjangan' => $request->alasan_perpanjangan,
        ]);

        LogPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => auth()->id(),
            'aksi' => 'Perpanjangan waktu +7 hari kerja',
            'status_sebelum' => $permohonan->status,
            'status_sesudah' => $permohonan->status,
            'catatan' => 'Batas baru: ' . $tanggalPerpanjangan->translatedFormat('d F Y') . '. Alasan: ' . $request->alasan_perpanjangan,
        ]);

        return back()->with('success', 'Perpanjangan berhasil. Batas baru: ' . $tanggalPerpanjangan->translatedFormat('d F Y'));
    }

    public function downloadJawaban(int $id)
    {
        $permohonan = Permohonan::findOrFail($id);

        if (! $permohonan->file_jawaban_path || ! Storage::disk('local')->exists($permohonan->file_jawaban_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($permohonan->file_jawaban_path, $permohonan->file_jawaban_nama_asli);
    }
}
