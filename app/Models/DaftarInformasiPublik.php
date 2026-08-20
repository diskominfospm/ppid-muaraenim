<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class DaftarInformasiPublik extends Model
{
    use Auditable;

    protected $table = 'daftar_informasi_publiks';

    protected $fillable = [
        'judul',
        'ringkasan',
        'kategori',
        'opd_id',
        'file_path',
        'file_nama_asli',
        'url_eksternal',
        'tahun',
        'is_published',
        'jumlah_diakses',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'tahun' => 'integer',
            'jumlah_diakses' => 'integer',
        ];
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}
