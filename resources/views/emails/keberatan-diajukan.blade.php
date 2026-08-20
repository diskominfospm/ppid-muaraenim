<h2>Keberatan Baru Diajukan</h2>
<p>Sebuah keberatan baru telah diajukan:</p>
<table style="border-collapse:collapse;width:100%">
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Nomor Keberatan</td>
        <td style="padding:4px 8px">{{ $keberatan->nomor_keberatan }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Permohonan</td>
        <td style="padding:4px 8px">{{ $keberatan->permohonan?->nomor_registrasi }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Pemohon</td>
        <td style="padding:4px 8px">{{ $keberatan->user?->nama_lengkap }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Alasan</td>
        <td style="padding:4px 8px">{{ ucfirst(str_replace('_', ' ', $keberatan->alasan_kasus)) }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Jatuh Tempo</td>
        <td style="padding:4px 8px">{{ $keberatan->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
    </tr>
</table>
<p style="font-size:12px;color:#666">Email ini dikirim otomatis oleh sistem PPID Kabupaten Muara Enim.</p>