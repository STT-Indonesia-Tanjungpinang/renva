<?php

use App\Models\Misi;
use App\Models\Rip;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can open grouped master relation and realisasi pages', function () {
    $this->seed(ProductionSeeder::class);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    $rip = Rip::query()->create([
        'institution_id' => $admin->institution_id,
        'nama' => 'RIP Uji',
        'visi' => 'Visi uji',
        'tahun_mulai' => 2026,
        'tahun_selesai' => 2045,
    ]);

    $this->actingAs($admin)
        ->post(route('rip.misi.store', $rip), [
            'kode' => 'M1',
            'nama' => 'Misi dari menu master',
        ])
        ->assertRedirect();

    expect(Misi::query()->where('rip_id', $rip->id)->count())->toBe(1);

    $pages = [
        'visi.index',
        'misi.index',
        'tujuan.index',
        'sasaran.index',
        'strategi.index',
        'arah-kebijakan.index',
        'relasi.program-kebijakan',
        'relasi.indikator-tujuan',
        'relasi.indikator-sasaran',
        'relasi.indikator-program',
        'relasi.pagu-program',
        'realisasi.indikator-tujuan',
        'realisasi.indikator-sasaran',
        'realisasi.urusan.indikator-program',
        'realisasi.urusan.pagu-program',
        'realisasi.unit.indikator-program',
        'realisasi.unit.pagu-program',
        'laporan.tahunan',
    ];

    foreach ($pages as $page) {
        $this->actingAs($admin)->get(route($page))->assertOk();
    }
});
