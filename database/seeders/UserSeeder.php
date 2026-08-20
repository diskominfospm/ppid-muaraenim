<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default — password dari env
        $admin = User::firstOrCreate(
            ['email' => 'admin@ppid.muaraenimkab.go.id'],
            [
                'name' => 'admin',
                'nama_lengkap' => 'Administrator PPID',
                'password' => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'PPIDMuaraEnim2026!')),
                'is_active' => true,
                'force_password_change' => true,
            ]
        );
        $admin->assignRole('admin');

        // PPID Utama sample
        $ppidUtama = User::firstOrCreate(
            ['email' => 'ppid.utama@ppid.muaraenimkab.go.id'],
            [
                'name' => 'ppid_utama',
                'nama_lengkap' => 'PPID Utama Kabupaten Muara Enim',
                'password' => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'PPIDMuaraEnim2026!')),
                'is_active' => true,
                'force_password_change' => true,
            ]
        );
        $ppidUtama->assignRole('ppid_utama');

        // Atasan PPID sample
        $atasanPpid = User::firstOrCreate(
            ['email' => 'atasan.ppid@ppid.muaraenimkab.go.id'],
            [
                'name' => 'atasan_ppid',
                'nama_lengkap' => 'Atasan PPID Kabupaten Muara Enim',
                'password' => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'PPIDMuaraEnim2026!')),
                'is_active' => true,
                'force_password_change' => true,
            ]
        );
        $atasanPpid->assignRole('atasan_ppid');
    }
}
