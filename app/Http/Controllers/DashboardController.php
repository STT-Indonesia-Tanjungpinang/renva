<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\SubKegiatan;
use App\Services\CapaianService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    use ResolvesInstitution;

    public function __invoke(Request $request, CapaianService $capaian): Response
    {
        $institution = $this->institution($request);
        $user = $request->user();
        $tahun = $institution->tahun_anggaran_aktif;

        $rencanaQuery = SubKegiatan::query()
            ->with(['unit', 'kegiatan.program.bidangUrusan', 'realisasis'])
            ->when($tahun, fn ($q) => $q->where('tahun', $tahun))
            ->when($user->isUnitRole(), fn ($q) => $q->where('unit_id', $user->unit_id));

        $rencanas = $rencanaQuery->get();
        $pagu = (float) $rencanas->sum(fn ($item) => (float) ($item->anggaran_disetujui ?? 0));
        $realisasiAnggaran = (float) $rencanas->sum(fn ($item) => (float) $item->realisasis->sum('realisasi_anggaran'));
        $avgFisik = $rencanas->avg(fn ($item) => (float) ($item->realisasis->avg('persen_capaian') ?? 0)) ?? 0;
        $persenSerapan = $capaian->persenSerapan($realisasiAnggaran, $pagu);

        $perBidang = $rencanas
            ->groupBy(fn ($item) => $item->kegiatan?->program?->bidangUrusan?->nama ?: 'Tanpa bidang')
            ->map(function ($items, $bidang) {
                $paguBidang = (float) $items->sum(fn ($item) => (float) ($item->anggaran_disetujui ?? 0));
                $serapan = (float) $items->sum(fn ($item) => (float) $item->realisasis->sum('realisasi_anggaran'));
                $fisik = (float) ($items->avg(fn ($item) => (float) ($item->realisasis->avg('persen_capaian') ?? 0)) ?? 0);

                return [
                    'bidang' => $bidang,
                    'pagu' => $paguBidang,
                    'serapan' => $serapan,
                    'fisik' => round($fisik, 2),
                ];
            })
            ->values();

        $rip = $institution->ripAktif()->with('tahapans')->first()
            ?? $institution->rips()->with('tahapans')->latest('id')->first();

        return Inertia::render('Dashboard', [
            'tahun' => $tahun,
            'stats' => [
                'kegiatan' => $rencanas->count(),
                'fisik' => round((float) $avgFisik, 2),
                'pagu' => $pagu,
                'realisasi_anggaran' => $realisasiAnggaran,
                'serapan' => $persenSerapan,
                'status_fisik' => $capaian->statusFisik((float) $avgFisik, $institution),
                'status_serapan' => $capaian->statusSerapan($persenSerapan, $institution),
            ],
            'perBidang' => $perBidang,
            'rip' => $rip,
        ]);
    }
}
