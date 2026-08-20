<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    use Auditable;

    protected $table = 'permohonans';

    protected $fillable = [
        'nomor_registrasi',
        'user_id',
        'rincian_informasi',
        'tujuan_penggunaan',
        'cara_memperoleh',
        'cara_mengirim',
        'opd_tujuan_id',
        'status',
        'tanggal_ajukan',
        'tanggal_jatuh_tempo',
        'tanggal_perpanjangan',
        'alasan_perpanjangan',
        'alasan_penolakan',
        'file_jawaban_path',
        'file_jawaban_nama_asli',
        'opd_disposisi_id',
        'diverifikasi_oleh_user_id',
        'dijawab_oleh_user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ajukan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_perpanjangan' => 'date',
        ];
    }

    // ── Relationships ──

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function opdTujuan()
    {
        return $this->belongsTo(Opd::class, 'opd_tujuan_id');
    }

    public function opdDisposisi()
    {
        return $this->belongsTo(Opd::class, 'opd_disposisi_id');
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh_user_id');
    }

    public function dijawabOleh()
    {
        return $this->belongsTo(User::class, 'dijawab_oleh_user_id');
    }

    public function ujiKonsekuensi()
    {
        return $this->hasOne(UjiKonsekuensi::class);
    }

    public function keberatans()
    {
        return $this->hasMany(Keberatan::class);
    }

    public function logPermohonans()
    {
        return $this->hasMany(LogPermohonan::class)->orderBy('created_at', 'desc');
    }

    // ── Helpers ──

    public function isJatuhTempo(): bool
    {
        $batas = $this->tanggal_perpanjangan ?? $this->tanggal_jatuh_tempo;

        return now()->greaterThan($batas) && ! in_array($this->status, ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai']);
    }

    public function sisaHari(): int
    {
        $batas = $this->tanggal_perpanjangan ?? $this->tanggal_jatuh_tempo;

        return (int) now()->startOfDay()->diffInDays($batas, false);
    }
}
