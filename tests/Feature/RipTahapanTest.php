<?php

use App\Models\Institution;
use App\Models\Rip;
use App\Models\RipTahapan;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('super admin can update and delete a rip tahapan', function () {
    $this->seed(ProductionSeeder::class);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    $rip = Rip::query()->create([
        'institution_id' => $admin->institution_id,
        'nama' => 'Rencana Induk Uji',
        'tahun_mulai' => 2025,
        'tahun_selesai' => 2045,
    ]);
    $tahapan = RipTahapan::query()->create([
        'rip_id' => $rip->id,
        'periode' => '2025-2029',
        'tema' => 'Tahap I',
        'status' => 'aktif',
        'urutan' => 1,
    ]);

    $this->actingAs($admin)
        ->put(route('rip.tahapan.update', $tahapan), [
            'periode' => '2025-2030',
            'tema' => 'Tahap Pertama',
            'status' => 'rencana',
            'urutan' => 2,
        ])
        ->assertRedirect();

    expect($tahapan->fresh())
        ->periode->toBe('2025-2030')
        ->tema->toBe('Tahap Pertama')
        ->status->toBe('rencana')
        ->urutan->toBe(2);

    $this->actingAs($admin)
        ->delete(route('rip.tahapan.destroy', $tahapan))
        ->assertRedirect();

    expect(RipTahapan::query()->find($tahapan->id))->toBeNull();
});

test('super admin cannot change tahapan from another institution', function () {
    $this->seed(ProductionSeeder::class);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    $other = Institution::factory()->create();
    $rip = Rip::withoutGlobalScopes()->create([
        'institution_id' => $other->id,
        'nama' => 'RIP Institusi Lain',
        'tahun_mulai' => 2025,
        'tahun_selesai' => 2045,
    ]);
    $tahapan = RipTahapan::query()->create([
        'rip_id' => $rip->id,
        'periode' => '2025-2029',
        'tema' => 'Tahap I',
        'status' => 'aktif',
        'urutan' => 1,
    ]);

    $this->actingAs($admin)
        ->put(route('rip.tahapan.update', $tahapan), [
            'periode' => '2030-2034',
            'tema' => 'Diubah',
            'status' => 'rencana',
            'urutan' => 1,
        ])
        ->assertForbidden();
});
