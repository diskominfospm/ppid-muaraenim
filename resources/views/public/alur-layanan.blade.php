@extends('layouts.public')
@section('title', 'Alur Layanan Informasi Publik — PPID Muara Enim')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Alur Layanan Informasi Publik</h1>

    <div class="bg-white rounded-xl shadow-md p-8">
        {{-- Infographic steps --}}
        <div class="space-y-6">
            @php
            $steps = [
            ['no' => 1, 'title' => 'Registrasi', 'desc' => 'Pemohon mendaftar akun di website PPID dan melengkapi data
            diri.', 'color' => 'blue'],
            ['no' => 2, 'title' => 'Ajukan Permohonan', 'desc' => 'Pemohon mengisi formulir permohonan informasi secara
            online.', 'color' => 'green'],
            ['no' => 3, 'title' => 'Verifikasi', 'desc' => 'PPID Utama memverifikasi kelengkapan dan keabsahan
            permohonan.', 'color' => 'yellow'],
            ['no' => 4, 'title' => 'Disposisi', 'desc' => 'PPID Utama mendisposisikan permohonan ke OPD terkait.',
            'color' => 'purple'],
            ['no' => 5, 'title' => 'Uji Konsekuensi', 'desc' => 'Dilakukan uji konsekuensi untuk menentukan kategori
            informasi (terbuka/dikecualikan).', 'color' => 'red'],
            ['no' => 6, 'title' => 'Jawaban', 'desc' => 'Informasi diberikan kepada pemohon sesuai hasil uji
            konsekuensi. Waktu: max 10 hari kerja.', 'color' => 'green'],
            ['no' => 7, 'title' => 'Keberatan (opsional)', 'desc' => 'Pemohon dapat mengajukan keberatan jika tidak
            puas. Ditangani oleh Atasan PPID dalam 30 hari kerja.', 'color' => 'orange'],
            ];
            @endphp

            @foreach($steps as $step)
            <div class="flex gap-4 items-start">
                <div
                    class="w-10 h-10 rounded-full bg-{{ $step['color'] }}-100 text-{{ $step['color'] }}-700 flex items-center justify-center font-bold text-lg shrink-0">
                    {{ $step['no'] }}
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 text-lg">{{ $step['title'] }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $step['desc'] }}</p>
                </div>
            </div>
            @if(!$loop->last)
            <div class="ml-5 w-0.5 h-4 bg-gray-300"></div>
            @endif
            @endforeach
        </div>

        <div class="mt-8 p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Ketentuan Waktu (SLA)</h3>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>• Permohonan informasi dijawab maksimal <strong>10 hari kerja</strong></li>
                <li>• Perpanjangan maksimal <strong>7 hari kerja</strong></li>
                <li>• Keberatan ditanggapi maksimal <strong>30 hari kerja</strong></li>
                <li>• Hari kerja = Senin–Jumat, tidak termasuk libur nasional</li>
            </ul>
        </div>
    </div>

    {{-- Rincian layanan (4 item wajib) --}}
    <div class="mt-12 space-y-6">
        <h2 class="text-2xl font-bold text-gray-800 text-center">Rincian Layanan</h2>

        {{-- 1. Permohonan Informasi --}}
        <section class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-3">1. Permohonan Informasi</h3>
            <p class="text-sm text-gray-600 mb-3">Tata cara mengajukan permohonan informasi publik kepada PPID Kabupaten
                Muara Enim.</p>
            <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1.5">
                <li>Pemohon mendaftar akun dan login pada laman PPID.</li>
                <li>Mengisi formulir permohonan: rincian informasi yang diminta, tujuan penggunaan, serta cara memperoleh
                    dan menerima informasi (melihat/salinan, ambil langsung/email/pos/kurir).</li>
                <li>Melengkapi identitas (KTP untuk perorangan, dokumen legalitas untuk badan hukum).</li>
                <li>PPID menerbitkan nomor registrasi sebagai tanda bukti permohonan.</li>
                <li>Permohonan diproses dan dijawab maksimal <strong>10 hari kerja</strong> (dapat diperpanjang 7 hari
                    kerja).</li>
            </ol>
            @auth
            <a href="{{ route('pemohon.permohonan.create') }}"
                class="inline-block mt-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-lg px-4 py-2">Ajukan
                Permohonan</a>
            @else
            <a href="{{ route('login') }}"
                class="inline-block mt-4 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-lg px-4 py-2">Login
                untuk Mengajukan</a>
            @endauth
        </section>

        {{-- 2. Pengajuan Keberatan --}}
        <section class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-3">2. Pengajuan Keberatan</h3>
            <p class="text-sm text-gray-600 mb-3">Pemohon dapat mengajukan keberatan apabila tidak puas atas layanan
                informasi yang diberikan.</p>
            <p class="text-sm text-gray-700 mb-2">Keberatan dapat diajukan atas alasan:</p>
            <ul class="list-disc list-inside text-sm text-gray-700 space-y-1.5">
                <li>Permohonan informasi tidak ditanggapi;</li>
                <li>Permohonan informasi ditolak dengan alasan tertentu;</li>
                <li>Informasi yang diberikan tidak sesuai dengan yang diminta;</li>
                <li>Biaya yang dikenakan tidak wajar;</li>
                <li>Penyampaian informasi melampaui jangka waktu yang ditentukan;</li>
                <li>Permintaan informasi tidak dipenuhi.</li>
            </ul>
            <p class="text-sm text-gray-700 mt-3">Keberatan diajukan paling lambat <strong>30 hari kerja</strong> sejak
                permohonan dijawab dan ditangani oleh Atasan PPID.</p>
        </section>

        {{-- 3. Prosedur Penyelesaian Sengketa --}}
        <section class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-3">3. Prosedur Penyelesaian Sengketa</h3>
            <p class="text-sm text-gray-600 mb-3">Apabila pemohon tidak puas atas tanggapan keberatan dari Atasan PPID,
                sengketa informasi dapat diselesaikan melalui Komisi Informasi.</p>
            <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1.5">
                <li>Pemohon mengajukan keberatan kepada Atasan PPID dan menunggu tanggapan (maks. 30 hari kerja).</li>
                <li>Jika tidak puas atas tanggapan keberatan, pemohon mengajukan permohonan penyelesaian sengketa
                    informasi ke <strong>Komisi Informasi Provinsi Sumatera Selatan</strong> paling lambat 14 hari kerja
                    setelah tanggapan diterima.</li>
                <li>Komisi Informasi melakukan mediasi dan/atau ajudikasi nonlitigasi.</li>
                <li>Apabila para pihak tidak menerima putusan Komisi Informasi, dapat mengajukan gugatan ke Pengadilan
                    dan selanjutnya kasasi ke Mahkamah Agung.</li>
            </ol>
        </section>

        {{-- 4. Laporan Pelayanan Informasi Publik --}}
        <section class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-3">4. Laporan Pelayanan Informasi Publik</h3>
            <p class="text-sm text-gray-600 mb-3">PPID Kabupaten Muara Enim menyusun dan mempublikasikan laporan layanan
                informasi publik sebagai bentuk akuntabilitas dan transparansi.</p>
            <ul class="list-disc list-inside text-sm text-gray-700 space-y-1.5">
                <li>Laporan disusun secara berkala (tahunan) memuat rekapitulasi jumlah permohonan, permohonan yang
                    dikabulkan/ditolak, serta keberatan yang ditangani.</li>
                <li>Laporan memuat waktu rata-rata penyelesaian dan tingkat kepatuhan terhadap standar layanan.</li>
                <li>Dokumen laporan dapat diakses publik melalui menu <a href="{{ route('dip.index') }}"
                        class="text-blue-600 hover:underline font-medium">Daftar Informasi Publik</a> atau diperoleh
                    melalui permohonan informasi.</li>
            </ul>
        </section>
    </div>
</div>
@endsection