<h2>Permohonan Informasi Baru</h2>
<p>Permohonan informasi baru telah diajukan dengan detail berikut:</p>
<table style="border-collapse:collapse;width:100%">
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Nomor Registrasi</td>
        <td style="padding:4px 8px">{{ $permohonan->nomor_registrasi }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Pemohon</td>
        <td style="padding:4px 8px">{{ $permohonan->user?->nama_lengkap }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Rincian</td>
        <td style="padding:4px 8px">{{ Str::limit($permohonan->rincian_informasi, 200) }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Tanggal Ajukan</td>
        <td style="padding:4px 8px">{{ $permohonan->tanggal_ajukan->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Jatuh Tempo</td>
        <td style="padding:4px 8px">{{ $permohonan->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
    </tr>
</table>
<p style="margin-top:16px;font-size:12px;color:#666">Email ini dikirim otomatis oleh sistem PPID Kabupaten Muara Enim.
</p>