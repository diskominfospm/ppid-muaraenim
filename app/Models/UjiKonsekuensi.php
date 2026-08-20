<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class UjiKonsekuensi extends Model
{
    use Auditable;

    protected $table = 'uji_konsekuensis';

    protected $fillable = [
        'permohonan_id',
        'dilakukan_oleh_user_id',
        'tanggal_uji',
        'kategori_informasi',
        'dasar_hukum_pengecualian',
        'jangka_waktu_pengecualian',
        'kesimpulan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_uji' => 'date',
        ];
    }

    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function dilakukanOleh()
    {
        return $this->belongsTo(User::class, 'dilakukan_oleh_user_id');
    }
}
