<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogPermohonan extends Model
{
    protected $table = 'log_permohonans';

    public $timestamps = false;

    protected $fillable = [
        'permohonan_id',
        'user_id',
        'aksi',
        'status_sebelum',
        'status_sesudah',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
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
}
