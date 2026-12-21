<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'institution.manage',
            'users.manage',
            'master.manage',
            'rkat.manage',
            'realisasi.manage',
            'monitoring.view',
            'laporan.view',
            'dashboard.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'super-admin' => $permissions,
            'pimpinan' => ['monitoring.view', 'laporan.view', 'dashboard.view'],
            'spmi' => ['monitoring.view', 'laporan.view', 'dashboard.view'],
            'spi' => ['monitoring.view', 'laporan.view', 'dashboard.view'],
            'unit' => ['rkat.manage', 'realisasi.manage', 'monitoring.view', 'dashboard.view'],
            'yayasan' => ['laporan.view', 'dashboard.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }

        $institution = Institution::query()->first() ?? Institution::query()->create([
            'nama' => null,
            'singkatan' => null,
            'warna_primary' => '#1E3A5F',
            'warna_secondary' => '#0F766E',
            'warna_accent' => '#C9A227',
            'fisik_tercapai' => 85,
            'fisik_on_track' => 70,
            'fisik_perhatian' => 55,
            'serapan_baik' => 90,
            'serapan_cukup' => 75,
            'label_program_penunjang' => 'Penunjang Urusan Institusi',
        ]);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@renva.test'],
            [
                'institution_id' => $institution->id,
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $admin->syncRoles(['super-admin']);

        $this->call(IkuSeeder::class);
    }
}
