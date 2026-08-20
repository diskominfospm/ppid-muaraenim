<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            // Permohonan
            'permohonan.create',
            'permohonan.view-own',
            'permohonan.view-all',
            'permohonan.view-opd',
            'permohonan.verifikasi',
            'permohonan.disposisi',
            'permohonan.uji-konsekuensi',
            'permohonan.jawab',
            'permohonan.tolak',
            'permohonan.perpanjang',

            // Keberatan
            'keberatan.create',
            'keberatan.view-own',
            'keberatan.view-all',
            'keberatan.tanggapi',

            // DIP
            'dip.view',
            'dip.create',
            'dip.edit',
            'dip.delete',

            // Konten
            'konten.view',
            'konten.create',
            'konten.edit',
            'konten.delete',

            // OPD
            'opd.view',
            'opd.create',
            'opd.edit',
            'opd.delete',

            // User management
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            // Libur
            'libur.view',
            'libur.create',
            'libur.edit',
            'libur.delete',

            // Laporan
            'laporan.view',
            'laporan.export',

            // Audit
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $pemohon = Role::firstOrCreate(['name' => 'pemohon']);
        $pemohon->syncPermissions([
            'permohonan.create',
            'permohonan.view-own',
            'keberatan.create',
            'keberatan.view-own',
            'dip.view',
        ]);

        $ppidPelaksana = Role::firstOrCreate(['name' => 'ppid_pelaksana']);
        $ppidPelaksana->syncPermissions([
            'permohonan.view-opd',
            'permohonan.jawab',
            'dip.view',
            'dip.create',
            'dip.edit',
        ]);

        $ppidUtama = Role::firstOrCreate(['name' => 'ppid_utama']);
        $ppidUtama->syncPermissions([
            'permohonan.view-all',
            'permohonan.verifikasi',
            'permohonan.disposisi',
            'permohonan.uji-konsekuensi',
            'permohonan.jawab',
            'permohonan.tolak',
            'permohonan.perpanjang',
            'keberatan.view-all',
            'dip.view',
            'dip.create',
            'dip.edit',
            'laporan.view',
            'laporan.export',
        ]);

        $atasanPpid = Role::firstOrCreate(['name' => 'atasan_ppid']);
        $atasanPpid->syncPermissions([
            'permohonan.view-all',
            'keberatan.view-all',
            'keberatan.tanggapi',
            'laporan.view',
        ]);

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());
    }
}
