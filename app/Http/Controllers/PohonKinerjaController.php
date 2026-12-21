<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Renstra;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PohonKinerjaController extends Controller
{
    use ResolvesInstitution;

    public function __invoke(Request $request): Response
    {
        $institution = $this->institution($request);
        $rip = $institution->ripAktif ?? $institution->rips()->latest('id')->first();
        $renstra = $institution->renstraAktif()->with([
            'rip.misis.tujuans.sasarans.indikators.iku',
            'rip.misis.tujuans.sasarans.programs.units',
        ])->first() ?? Renstra::query()->with([
            'rip.misis.tujuans.sasarans.indikators.iku',
            'rip.misis.tujuans.sasarans.programs.units',
        ])->latest('id')->first();

        $tree = [];

        if ($rip) {
            $tree[] = [
                'key' => 'rip-'.$rip->id,
                'data' => [
                    'jenis' => 'RIP',
                    'kode' => $rip->tahun_mulai.'–'.$rip->tahun_selesai,
                    'nama' => $rip->nama,
                ],
                'children' => $this->renstraNodes($renstra),
            ];
        } else {
            $tree = $this->renstraNodes($renstra);
        }

        return Inertia::render('pohon/Index', [
            'tree' => $tree,
        ]);
    }

    private function renstraNodes(?Renstra $renstra): array
    {
        if (! $renstra) {
            return [];
        }

        $misis = $renstra->rip?->misis ?? collect();

        return [[
            'key' => 'renstra-'.$renstra->id,
            'data' => [
                'jenis' => 'Renstra',
                'kode' => $renstra->tahun_mulai.'–'.$renstra->tahun_selesai,
                'nama' => $renstra->nama,
            ],
            'children' => $misis->map(fn ($misi) => [
                'key' => 'misi-'.$misi->id,
                'data' => ['jenis' => 'Misi', 'kode' => $misi->kode, 'nama' => $misi->nama],
                'children' => $misi->tujuans->map(fn ($tujuan) => [
                    'key' => 'tujuan-'.$tujuan->id,
                    'data' => ['jenis' => 'Tujuan', 'kode' => $tujuan->kode, 'nama' => $tujuan->nama],
                    'children' => $tujuan->sasarans->map(fn ($sasaran) => [
                        'key' => 'sasaran-'.$sasaran->id,
                        'data' => ['jenis' => 'Sasaran', 'kode' => $sasaran->kode, 'nama' => $sasaran->nama],
                        'children' => [
                            ...$sasaran->indikators->map(fn ($indikator) => [
                                'key' => 'iku-'.$sasaran->id.'-'.$indikator->iku_id,
                                'data' => [
                                    'jenis' => 'IKU',
                                    'kode' => $indikator->iku?->kode,
                                    'nama' => $indikator->iku?->nama,
                                ],
                                'children' => [],
                            ])->all(),
                            ...$sasaran->programs->map(fn ($program) => [
                                'key' => 'program-'.$program->id,
                                'data' => ['jenis' => 'Program', 'kode' => $program->kode, 'nama' => $program->nama],
                                'children' => $program->units->map(fn ($unit) => [
                                    'key' => 'program-'.$program->id.'-unit-'.$unit->id,
                                    'data' => ['jenis' => 'Unit', 'kode' => $unit->kode, 'nama' => $unit->nama.' ('.$unit->pivot->peran.')'],
                                    'children' => [],
                                ])->all(),
                            ])->all(),
                        ],
                    ])->all(),
                ])->all(),
            ])->all(),
        ]];
    }
}
