<?php

use App\Models\Iku;
use App\Models\Misi;
use App\Models\Rip;
use App\Models\Sasaran;
use App\Models\Tujuan;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('misi is stored on rip and can be reused without a renstra', function () {
    $this->seed(ProductionSeeder::class);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    $rip = Rip::query()->create([
        'institution_id' => $admin->institution_id,
        'nama' => 'RIP Uji',
        'tahun_mulai' => 2026,
        'tahun_selesai' => 2045,
    ]);

    $this->actingAs($admin)
        ->post(route('rip.misi.store', $rip), [
            'kode' => 'M1',
            'nama' => 'Menyelenggarakan pendidikan',
        ])
        ->assertRedirect();

    $misi = Misi::query()->where('rip_id', $rip->id)->first();
    expect($misi)->not->toBeNull()
        ->and($misi->nama)->toBe('Menyelenggarakan pendidikan');

    $this->actingAs($admin)
        ->get(route('rip.show', $rip))
        ->assertOk();
});

test('iku catalog is independent and can be attached to a sasaran', function () {
    $this->seed(ProductionSeeder::class);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    $rip = Rip::query()->create([
        'institution_id' => $admin->institution_id,
        'nama' => 'RIP Uji',
        'tahun_mulai' => 2026,
        'tahun_selesai' => 2045,
    ]);
    $misi = Misi::query()->create(['rip_id' => $rip->id, 'kode' => 'M1', 'nama' => 'Misi Uji']);
    $tujuan = Tujuan::query()->create(['misi_id' => $misi->id, 'kode' => 'T1', 'nama' => 'Tujuan Uji']);
    $sasaran = Sasaran::query()->create(['tujuan_id' => $tujuan->id, 'kode' => '1.1', 'nama' => 'Sasaran Uji']);

    $this->actingAs($admin)
        ->post(route('iku.store'), [
            'kode' => 'IKU-1',
            'nama' => 'Jumlah publikasi',
            'satuan' => 'artikel',
            'arah' => 'maximize',
            'sumber' => 'internal',
        ])
        ->assertRedirect();

    $iku = Iku::query()->where('kode', 'IKU-1')->first();

    $this->actingAs($admin)
        ->post(route('sasaran.iku.attach', $sasaran), [
            'iku_id' => $iku->id,
            'definisi_operasional' => 'Dihitung per tahun',
        ])
        ->assertRedirect();

    expect($sasaran->indikators()->count())->toBe(1);
});
