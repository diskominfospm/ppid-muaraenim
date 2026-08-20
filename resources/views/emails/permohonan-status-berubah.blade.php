<h2>Update Status Permohonan</h2>
<p>Status permohonan Anda telah diperbarui:</p>
<table style="border-collapse:collapse;width:100%">
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Nomor Registrasi</td>
        <td style="padding:4px 8px">{{ $permohonan->nomor_registrasi }}</td>
    </tr>
    <tr>
        <td style="padding:4px 8px;font-weight:bold">Status Baru</td>
        <td style="padding:4px 8px"><strong>{{ ucfirst(str_replace('_', ' ', $statusBaru)) }}</strong></td>
    </tr>
</table>
<p style="margin-top:12px">Silakan cek status lengkap permohonan Anda melalui website PPID.</p>
<p style="font-size:12px;color:#666">Email ini dikirim otomatis oleh sistem PPID Kabupaten Muara Enim.</p>