<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nama_lengkap',
        'nik',
        'no_hp',
        'alamat',
        'pekerjaan',
        'jenis_pemohon',
        'ktp_path',
        'dokumen_legalitas_path',
        'opd_id',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'force_password_change',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'force_password_change' => 'boolean',
        ];
    }

    // ── Relationships ──

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function permohonans()
    {
        return $this->hasMany(Permohonan::class);
    }

    public function keberatans()
    {
        return $this->hasMany(Keberatan::class);
    }
}
