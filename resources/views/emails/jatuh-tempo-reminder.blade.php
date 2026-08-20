<h2>⚠️ Reminder: Permohonan Mendekati Jatuh Tempo</h2>
<p>Permohonan berikut akan segera melewati jatuh tempo:</p>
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
        <td style="padding:4px 8px;font-weight:bold">Jatuh Tempo</td>
        <td style="padding:4px 8px;color:red">
            <strong>{{ ($permohonan->tanggal_perpanjangan ?? $permohonan->tanggal_jatuh_tempo)->format('d/m/Y') }}</strong>
        </td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Status</td>
        <td style="padding:4px 8px">{{ ucfirst(str_replace('_', ' ', $permohonan->status)) }}</td>
    </tr>
</table>
<p style="margin-top:12px">Mohon segera proses permohonan ini.</p>
<p style="font-size:12px;color:#666">Email ini dikirim otomatis oleh sistem PPID Kabupaten Muara Enim.</p>