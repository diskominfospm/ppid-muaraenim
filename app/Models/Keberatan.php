<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Keberatan extends Model
{
    use Auditable;

    protected $table = 'keberatans';

    protected $fillable = [
        'nomor_keberatan',
        'permohonan_id',
        'user_id',
        'alasan_kasus',
        'uraian_keberatan',
        'tanggal_ajukan',
        'tanggal_jatuh_tempo',
        'status',
        'tanggapan',
        'file_tanggapan_path',
        'ditangani_oleh_user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ajukan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ditanganiOleh()
    {
        return $this->belongsTo(User::class, 'ditangani_oleh_user_id');
    }
}
