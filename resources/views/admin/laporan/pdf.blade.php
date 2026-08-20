<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan PPID</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px
        }

        th,
        td {
            border: 1px solid #333;
            padding: 4px 6px;
            text-align: left
        }

        th {
            background: #2563eb;
            color: #fff
        }

        h1 {
            font-size: 16px
        }

        h2 {
            font-size: 13px;
            color: #555
        }
    </style>
</head>

<body>
    <h1>Laporan Permohonan Informasi Publik — PPID Kabupaten Muara Enim</h1>
    <h2>Periode: {{ $periodeAwal }} s/d {{ $periodeAkhir }}</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Registrasi</th>
                <th>Pemohon</th>
                <th>OPD</th>
                <th>Tgl Ajukan</th>
                <th>Status</th>
                <th>Jatuh Tempo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permohonans as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nomor_registrasi }}</td>
                <td>{{ $p->user?->nama_lengkap }}</td>
                <td>{{ $p->opdDisposisi?->kode ?? $p->opdTujuan?->kode ?? '-' }}</td>
                <td>{{ $p->tanggal_ajukan->format('d/m/Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $p->status)) }}</td>
                <td>{{ ($p->tanggal_perpanjangan ?? $p->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top:20px;font-size:9px;color:#888">Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
</body>

</html>