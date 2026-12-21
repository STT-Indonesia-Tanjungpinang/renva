<?php

use App\Models\BidangUrusan;
use App\Models\Institution;
use App\Models\Kegiatan;
use App\Models\Misi;
use App\Models\Program;
use App\Models\Renstra;
use App\Models\Rip;
use App\Models\Sasaran;
use App\Models\SubKegiatan;
use App\Models\Tujuan;
use App\Models\Unit;
use App\Models\Urusan;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('unit role only sees its own work plans', function () {
    $this->seed(ProductionSeeder::class);

    $institution = Institution::query()->first();
    $unitA = Unit::factory()->create(['institution_id' => $institution->id, 'kode' => 'A']);
    $unitB = Unit::factory()->create(['institution_id' => $institution->id, 'kode' => 'B']);

    $user = User::factory()->create([
        'institution_id' => $institution->id,
        'unit_id' => $unitA->id,
    ]);
    $user->assignRole(Role::findByName('unit', 'web'));

    $rip = Rip::query()->create([
        'institution_id' => $institution->id,
        'nama' => 'RIP Uji',
        'tahun_mulai' => 2030,
        'tahun_selesai' => 2049,
    ]);
    $misi = Misi::query()->create(['rip_id' => $rip->id, 'kode' => 'M1', 'nama' => 'Misi Uji']);
    $tujuan = Tujuan::query()->create(['misi_id' => $misi->id, 'kode' => 'T1', 'nama' => 'Tujuan Uji']);
    $sasaran = Sasaran::query()->create(['tujuan_id' => $tujuan->id, 'kode' => 'S1', 'nama' => 'Sasaran Uji']);
    $urusan = Urusan::query()->create(['institution_id' => $institution->id, 'kode' => 'U1', 'nama' => 'Urusan Uji']);
    $bidang = BidangUrusan::query()->create(['urusan_id' => $urusan->id, 'kode' => 'B1', 'nama' => 'Bidang Uji']);
    $renstra = Renstra::query()->create([
        'institution_id' => $institution->id,
        'rip_id' => $rip->id,
        'nama' => 'Renstra Uji',
        'tahun_mulai' => 2030,
        'tahun_selesai' => 2034,
        'status' => 'aktif',
    ]);
    $program = Program::query()->create([
        'institution_id' => $institution->id,
        'renstra_id' => $renstra->id,
        'sasaran_id' => $sasaran->id,
        'bidang_urusan_id' => $bidang->id,
        'kode' => 'P1',
        'nama' => 'Program Uji',
    ]);
    $kegiatan = Kegiatan::query()->create([
        'program_id' => $program->id,
        'kode' => 'K1',
        'nama' => 'Kegiatan Uji',
    ]);

    SubKegiatan::query()->create([
        'institution_id' => $institution->id,
        'kegiatan_id' => $kegiatan->id,
        'unit_id' => $unitA->id,
        'tahun' => 2031,
        'nama' => 'Kegiatan A',
        'indikator' => 'Indikator A',
        'target' => 10,
        'anggaran_diajukan' => 1000,
        'status' => 'draft',
    ]);

    SubKegiatan::query()->create([
        'institution_id' => $institution->id,
        'kegiatan_id' => $kegiatan->id,
        'unit_id' => $unitB->id,
        'tahun' => 2031,
        'nama' => 'Kegiatan B',
        'indikator' => 'Indikator B',
        'target' => 10,
        'anggaran_diajukan' => 1000,
        'status' => 'draft',
    ]);

    $this->actingAs($user)
        ->get(route('rkat.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('items', 1)
            ->where('items.0.nama', 'Kegiatan A'));
});
