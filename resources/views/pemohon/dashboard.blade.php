@extends('layouts.pemohon')
@section('title', 'Dashboard Pemohon')

@section('content')
<section
    class="relative mb-8 overflow-hidden rounded-[2rem] bg-slate-950 ppid-pattern text-white shadow-2xl shadow-slate-900/16">
    <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_18%_18%,rgba(251,191,36,0.22),transparent_24rem),radial-gradient(circle_at_86%_12%,rgba(59,130,246,0.26),transparent_28rem)]">
    </div>
    <div class="relative grid gap-8 p-7 md:grid-cols-[1.2fr_0.8fr] md:p-9">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-blue-100/80">Selamat datang kembali</p>
            <h1 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">{{ auth()->user()->nama_lengkap }}</h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100/85">
                Pantau status permohonan, simpan nomor registrasi, dan ajukan keberatan dari satu ruang layanan yang
                tertata.
            </p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('pemohon.permohonan.create') }}"
                    class="ppid-btn-primary inline-flex items-center justify-center px-5 py-3 text-sm">
                    Ajukan Permohonan Baru
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('pemohon.permohonan.index') }}"
                    class="ppid-btn-secondary inline-flex items-center justify-center px-5 py-3 text-sm">
                    Lihat Semua Permohonan
                </a>
            </div>
        </div>
        <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur-xl">
            <p class="text-sm font-bold text-blue-100">Pengingat layanan</p>
            <p class="mt-3 text-sm leading-7 text-blue-50/80">Nomor registrasi adalah kunci untuk tracking publik.
                Simpan nomor setelah permohonan diajukan.</p>
            <div class="mt-5 rounded-2xl bg-white/10 p-4 text-sm text-blue-50">
                SLA jawaban permohonan: <strong class="text-white">10 hari kerja</strong> + perpanjangan maksimal
                <strong class="text-white">7 hari kerja</strong> bila diperlukan.
            </div>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="ppid-card rounded-3xl p-6">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Permohonan</p>
        <div class="mt-2 text-4xl font-black text-blue-700">{{ $totalPermohonan }}</div>
        <p class="mt-3 text-sm text-slate-600">Riwayat pengajuan Anda.</p>
    </div>
    <div class="ppid-card rounded-3xl p-6">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Sedang Diproses</p>
        <div class="mt-2 text-4xl font-black text-amber-600">{{ $prosesAktif }}</div>
        <p class="mt-3 text-sm text-slate-600">Masih dalam layanan PPID.</p>
    </div>
    <div class="ppid-card rounded-3xl p-6">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Keberatan</p>
        <div class="mt-2 text-4xl font-black text-rose-600">{{ $totalKeberatan }}</div>
        <p class="mt-3 text-sm text-slate-600">Keberatan yang pernah diajukan.</p>
    </div>
</div>

<div class="flex justify-between items-center mb-4">
    <div>
        <p class="ppid-section-kicker">Aktivitas</p>
        <h2 class="mt-3 text-2xl font-black text-slate-900">Permohonan Terbaru</h2>
    </div>
    <a href="{{ route('pemohon.permohonan.create') }}"
        class="hidden rounded-full bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-700/18 transition hover:-translate-y-0.5 hover:bg-blue-600 sm:inline-flex">+
        Ajukan
        Baru</a>
</div>

<div class="ppid-card overflow-hidden rounded-3xl">
    <table class="w-full text-sm">
        <thead class="bg-slate-50/80 text-left">
            <tr class="ppid-table-row">
                <th class="px-4 py-3 font-medium text-gray-600">No. Registrasi</th>
                <th class="px-4 py-3 font-medium text-gray-600">Tanggal</th>
                <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="px-4 py-3 font-medium text-gray-600"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($recentPermohonan as $p)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $p->nomor_registrasi }}</td>
                <td class="px-4 py-3">{{ $p->tanggal_ajukan->translatedFormat('d M Y') }}</td>
                <td class="px-4 py-3">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                        {{ in_array($p->status, ['dikabulkan', 'selesai']) ? 'bg-green-100 text-green-700' : '' }}
                        {{ $p->status == 'ditolak' ? 'bg-red-100 text-red-700' : '' }}
                        {{ in_array($p->status, ['diajukan', 'diverifikasi', 'didisposisi', 'diproses']) ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $p->status == 'dikabulkan_sebagian' ? 'bg-blue-100 text-blue-700' : '' }}">
                        {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('pemohon.permohonan.show', $p->id) }}"
                        class="text-blue-600 hover:underline text-xs">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-12 text-center text-slate-500">
                    <div
                        class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    Belum ada permohonan. Mulai dengan mengajukan informasi yang Anda butuhkan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection