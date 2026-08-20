<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    use Auditable;

    protected $fillable = [
        'nama',
        'kode',
        'alamat',
        'email',
        'telepon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function daftarInformasiPubliks()
    {
        return $this->hasMany(DaftarInformasiPublik::class);
    }

    public function permohonans()
    {
        return $this->hasMany(Permohonan::class, 'opd_tujuan_id');
    }
}
