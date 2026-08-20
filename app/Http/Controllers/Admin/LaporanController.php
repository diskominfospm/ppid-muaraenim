<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keberatan;
use App\Models\Opd;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periodeAwal = $request->input('dari', now()->startOfMonth()->toDateString());
        $periodeAkhir = $request->input('sampai', now()->toDateString());

        $query = Permohonan::whereBetween('tanggal_ajukan', [$periodeAwal, $periodeAkhir]);

        if ($request->filled('opd_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('opd_tujuan_id', $request->opd_id)
                    ->orWhere('opd_disposisi_id', $request->opd_id);
            });
        }

        $total = (clone $query)->count();
        $dikabulkan = (clone $query)->where('status', 'dikabulkan')->count();
        $dikabulkanSebagian = (clone $query)->where('status', 'dikabulkan_sebagian')->count();
        $ditolak = (clone $query)->where('status', 'ditolak')->count();
        $diproses = (clone $query)->whereIn('status', ['diajukan', 'diverifikasi', 'didisposisi', 'diproses'])->count();
        $selesai = (clone $query)->where('status', 'selesai')->count();

        // Rata-rata hari penyelesaian
        $avgHari = (clone $query)
            ->whereIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])
            ->selectRaw("AVG(EXTRACT(DAY FROM (updated_at - tanggal_ajukan))) as avg_hari")
            ->value('avg_hari');

        // SLA compliance
        $totalSelesai = (clone $query)->whereIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])->count();
        $tepat = (clone $query)
            ->whereIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])
            ->whereColumn('updated_at', '<=', DB::raw("COALESCE(tanggal_perpanjangan, tanggal_jatuh_tempo) + INTERVAL '1 day'"))
            ->count();
        $slaPercent = $totalSelesai > 0 ? round(($tepat / $totalSelesai) * 100, 1) : 0;

        // Keberatan
        $keberatanAktif = Keberatan::where('status', '!=', 'ditanggapi')->count();
        $keberatanDitanggapi = Keberatan::where('status', 'ditanggapi')
            ->whereBetween('created_at', [$periodeAwal, $periodeAkhir])
            ->count();

        // Breakdown per OPD
        $opdBreakdown = Permohonan::whereBetween('tanggal_ajukan', [$periodeAwal, $periodeAkhir])
            ->select(
                'opd_disposisi_id',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'dikabulkan' THEN 1 ELSE 0 END) as dikabulkan"),
                DB::raw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak"),
                DB::raw("SUM(CASE WHEN status IN ('diajukan','diverifikasi','didisposisi','diproses') THEN 1 ELSE 0 END) as diproses")
            )
            ->whereNotNull('opd_disposisi_id')
            ->groupBy('opd_disposisi_id')
            ->with('opdDisposisi')
            ->get();

        // Trend 12 bulan
        $trend = Permohonan::select(
            DB::raw("TO_CHAR(tanggal_ajukan, 'YYYY-MM') as bulan"),
            DB::raw('COUNT(*) as total')
        )
            ->where('tanggal_ajukan', '>=', now()->subMonths(12)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.laporan.index', compact(
            'periodeAwal',
            'periodeAkhir',
            'total',
            'dikabulkan',
            'dikabulkanSebagian',
            'ditolak',
            'diproses',
            'selesai',
            'avgHari',
            'slaPercent',
            'keberatanAktif',
            'keberatanDitanggapi',
            'opdBreakdown',
            'trend',
            'opds'
        ));
    }

    public function exportExcel(Request $request)
    {
        // Simple CSV export (no maatwebsite dependency needed for basic)
        $periodeAwal = $request->input('dari', now()->startOfMonth()->toDateString());
        $periodeAkhir = $request->input('sampai', now()->toDateString());

        $permohonans = Permohonan::with(['user', 'opdTujuan', 'opdDisposisi'])
            ->whereBetween('tanggal_ajukan', [$periodeAwal, $periodeAkhir])
            ->orderBy('tanggal_ajukan')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-ppid-' . $periodeAwal . '-' . $periodeAkhir . '.csv"',
        ];

        $callback = function () use ($permohonans) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'Nomor Registrasi', 'Pemohon', 'OPD Tujuan', 'OPD Disposisi', 'Tanggal Ajukan', 'Status', 'Jatuh Tempo']);

            foreach ($permohonans as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->nomor_registrasi,
                    $p->user?->nama_lengkap,
                    $p->opdTujuan?->nama,
                    $p->opdDisposisi?->nama,
                    $p->tanggal_ajukan->format('Y-m-d'),
                    ucfirst(str_replace('_', ' ', $p->status)),
                    ($p->tanggal_perpanjangan ?? $p->tanggal_jatuh_tempo)->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $periodeAwal = $request->input('dari', now()->startOfMonth()->toDateString());
        $periodeAkhir = $request->input('sampai', now()->toDateString());

        $permohonans = Permohonan::with(['user', 'opdTujuan', 'opdDisposisi'])
            ->whereBetween('tanggal_ajukan', [$periodeAwal, $periodeAkhir])
            ->orderBy('tanggal_ajukan')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.pdf', compact('permohonans', 'periodeAwal', 'periodeAkhir'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-ppid-' . $periodeAwal . '-' . $periodeAkhir . '.pdf');
    }
}
