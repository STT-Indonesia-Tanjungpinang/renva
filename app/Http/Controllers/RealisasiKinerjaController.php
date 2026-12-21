<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesActiveRip;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\IkuRealisasi;
use App\Models\Program;
use App\Models\SasaranIndikator;
use App\Models\Tujuan;
use App\Models\Urusan;
use App\Services\CapaianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RealisasiKinerjaController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesActiveRip;
    use ResolvesInstitution;

    public function indikatorTujuan(Request $request): Response
    {
        return $this->indikatorPage($request, 'tujuan');
    }

    public function indikatorSasaran(Request $request): Response
    {
        return $this->indikatorPage($request, 'sasaran');
    }

    public function storeIndikator(Request $request, SasaranIndikator $sasaranIndikator): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaranIndikator($request, $sasaranIndikator);

        $data = $request->validate([
            'tahun' => ['required', 'integer', 'min:1900', 'max:2200'],
            'nilai_numerik' => ['nullable', 'numeric'],
            'nilai_teks' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        IkuRealisasi::query()->updateOrCreate(
            [
                'sasaran_indikator_id' => $sasaranIndikator->id,
                'tahun' => $data['tahun'],
            ],
            [
                'nilai_numerik' => $data['nilai_numerik'] ?? null,
                'nilai_teks' => $data['nilai_teks'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
            ],
        );

        return back()->with('success', 'Realisasi indikator disimpan.');
    }

    public function indikatorProgramUrusan(Request $request, CapaianService $capaian): Response
    {
        return $this->programPage($request, $capaian, 'urusan', 'indikator');
    }

    public function paguProgramUrusan(Request $request, CapaianService $capaian): Response
    {
        return $this->programPage($request, $capaian, 'urusan', 'pagu');
    }

    public function indikatorProgramUnit(Request $request, CapaianService $capaian): Response
    {
        return $this->programPage($request, $capaian, 'unit', 'indikator');
    }

    public function paguProgramUnit(Request $request, CapaianService $capaian): Response
    {
        return $this->programPage($request, $capaian, 'unit', 'pagu');
    }

    public function laporanTahunan(Request $request, CapaianService $capaian): Response
    {
        $this->abortUnlessCanView($request);
        $institution = $this->institution($request);
        $tahun = $request->integer('tahun') ?: $institution->tahun_anggaran_aktif;
        $rip = $this->activeRip($request);

        $indikators = $rip
            ? SasaranIndikator::query()
                ->with([
                    'iku:id,kode,nama,satuan',
                    'sasaran:id,kode,nama,tujuan_id',
                    'sasaran.tujuan:id,kode,nama,misi_id',
                    'sasaran.tujuan.misi:id,kode,nama',
                    'targets.tahapan:id,periode,tahun_mulai,tahun_selesai',
                    'realisasis' => fn ($query) => $query->when($tahun, fn ($q) => $q->where('tahun', $tahun)),
                ])
                ->whereHas('sasaran.tujuan.misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->get()
            : collect();

        $programs = $this->programRows($tahun, $capaian, $institution);

        return Inertia::render('laporan/Tahunan', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'tahun' => $tahun,
            'indikators' => $indikators,
            'programs' => $programs,
        ]);
    }

    private function indikatorPage(Request $request, string $groupBy): Response
    {
        $this->abortUnlessCanView($request);
        $institution = $this->institution($request);
        $rip = $this->activeRip($request);
        $tahun = $request->integer('tahun') ?: $institution->tahun_anggaran_aktif;
        $rip?->load('tahapans');

        $rows = collect();

        if ($rip) {
            $indikators = SasaranIndikator::query()
                ->with([
                    'iku:id,kode,nama,satuan,arah',
                    'sasaran:id,kode,nama,tujuan_id',
                    'sasaran.tujuan:id,kode,nama,misi_id',
                    'sasaran.tujuan.misi:id,kode,nama',
                    'targets',
                    'realisasis' => fn ($query) => $query->when($tahun, fn ($q) => $q->where('tahun', $tahun)),
                ])
                ->whereHas('sasaran.tujuan.misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->get();

            $rows = $groupBy === 'tujuan'
                ? Tujuan::query()
                    ->with('misi:id,kode,nama')
                    ->whereHas('misi', fn ($query) => $query->where('rip_id', $rip->id))
                    ->orderBy('kode')
                    ->get()
                    ->map(fn (Tujuan $tujuan) => [
                        'id' => $tujuan->id,
                        'kode' => $tujuan->kode,
                        'nama' => $tujuan->nama,
                        'induk' => $tujuan->misi?->kode.' · '.$tujuan->misi?->nama,
                        'indikators' => $indikators
                            ->filter(fn (SasaranIndikator $item) => (int) $item->sasaran?->tujuan_id === (int) $tujuan->id)
                            ->values()
                            ->map(fn (SasaranIndikator $item) => $this->indikatorRow($item, $tahun, $rip)),
                    ])
                : $indikators
                    ->groupBy(fn (SasaranIndikator $item) => $item->sasaran_id)
                    ->map(function ($items) use ($tahun, $rip) {
                        $sasaran = $items->first()?->sasaran;

                        return [
                            'id' => $sasaran?->id,
                            'kode' => $sasaran?->kode,
                            'nama' => $sasaran?->nama,
                            'induk' => $sasaran?->tujuan?->kode.' · '.$sasaran?->tujuan?->nama,
                            'indikators' => $items->map(fn (SasaranIndikator $item) => $this->indikatorRow($item, $tahun, $rip))->values(),
                        ];
                    })
                    ->values();
        }

        return Inertia::render('realisasi/IndikatorKinerja', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'tahun' => $tahun,
            'groupBy' => $groupBy,
            'groups' => $rows,
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    private function indikatorRow(SasaranIndikator $item, ?int $tahun, $rip): array
    {
        $tahapan = $rip?->tahapans?->first(function ($tahapan) use ($tahun) {
            if (! $tahun) {
                return $tahapan->status === 'aktif';
            }

            $mulai = $tahapan->tahun_mulai ?: 0;
            $selesai = $tahapan->tahun_selesai ?: $mulai;

            return $tahun >= $mulai && $tahun <= $selesai;
        });

        $target = $item->targets->firstWhere('rip_tahapan_id', $tahapan?->id);
        $realisasi = $item->realisasis->first();

        return [
            'id' => $item->id,
            'iku' => $item->iku,
            'sasaran' => $item->sasaran,
            'target' => $target?->nilai_teks ?: $target?->nilai_numerik,
            'realisasi_numerik' => $realisasi?->nilai_numerik,
            'realisasi_teks' => $realisasi?->nilai_teks,
            'keterangan' => $realisasi?->keterangan,
        ];
    }

    private function programPage(Request $request, CapaianService $capaian, string $groupBy, string $mode): Response
    {
        abort_unless(
            $request->user()->hasRole('super-admin')
            || $request->user()->canViewAllUnits()
            || $request->user()->hasRole('unit'),
            403,
        );

        $institution = $this->institution($request);
        $tahun = $request->integer('tahun') ?: $institution->tahun_anggaran_aktif;
        $rows = $this->programRows($tahun, $capaian, $institution, $request);

        $groups = $groupBy === 'urusan'
            ? Urusan::query()->with('bidangUrusans:id,urusan_id,nama')->orderBy('kode')->get()->map(function (Urusan $urusan) use ($rows) {
                $bidangNames = $urusan->bidangUrusans->pluck('nama');

                return [
                    'id' => $urusan->id,
                    'nama' => $urusan->nama,
                    'programs' => $rows->filter(fn ($row) => $bidangNames->contains($row['bidang']))->values(),
                ];
            })
            : $rows->groupBy('unit')->map(fn ($items, $unit) => [
                'id' => $unit,
                'nama' => $unit ?: 'Tanpa unit',
                'programs' => $items->values(),
            ])->values();

        return Inertia::render('realisasi/ProgramKinerja', [
            'tahun' => $tahun,
            'groupBy' => $groupBy,
            'mode' => $mode,
            'groups' => $groups,
        ]);
    }

    private function programRows(?int $tahun, CapaianService $capaian, $institution, ?Request $request = null)
    {
        $user = $request?->user();

        return Program::query()
            ->with([
                'bidangUrusan:id,nama,urusan_id',
                'kegiatans.subKegiatans' => function ($query) use ($tahun, $user) {
                    $query->with(['unit:id,nama', 'realisasis'])
                        ->when($tahun, fn ($q) => $q->where('tahun', $tahun))
                        ->when($user?->isUnitRole(), fn ($q) => $q->where('unit_id', $user->unit_id));
                },
            ])
            ->orderBy('kode')
            ->get()
            ->flatMap(function (Program $program) use ($capaian, $institution) {
                $subKegiatans = $program->kegiatans->flatMap->subKegiatans;

                if ($subKegiatans->isEmpty()) {
                    return [[
                        'id' => $program->id,
                        'kode' => $program->kode,
                        'nama' => $program->nama,
                        'bidang' => $program->bidangUrusan?->nama,
                        'unit' => null,
                        'indikator' => null,
                        'target' => null,
                        'realisasi_fisik' => 0,
                        'pagu' => 0,
                        'realisasi_anggaran' => 0,
                        'persen_capaian' => 0,
                        'persen_serapan' => 0,
                    ]];
                }

                return $subKegiatans->groupBy('unit_id')->map(function ($items) use ($program, $capaian, $institution) {
                    $pagu = (float) $items->sum(fn ($item) => (float) ($item->anggaran_disetujui ?? 0));
                    $realisasiAnggaran = (float) $items->sum(fn ($item) => (float) $item->realisasis->sum('realisasi_anggaran'));
                    $fisik = (float) ($items->avg(fn ($item) => (float) ($item->realisasis->avg('persen_capaian') ?? 0)) ?? 0);

                    return [
                        'id' => $program->id.'-'.$items->first()->unit_id,
                        'kode' => $program->kode,
                        'nama' => $program->nama,
                        'bidang' => $program->bidangUrusan?->nama,
                        'unit' => $items->first()->unit?->nama,
                        'indikator' => $items->pluck('indikator')->filter()->unique()->implode(', '),
                        'target' => $items->avg('target'),
                        'realisasi_fisik' => (float) $items->avg(fn ($item) => (float) $item->realisasis->avg('realisasi_fisik')),
                        'pagu' => $pagu,
                        'realisasi_anggaran' => $realisasiAnggaran,
                        'persen_capaian' => round($fisik, 2),
                        'persen_serapan' => $capaian->persenSerapan($realisasiAnggaran, $pagu),
                        'status_fisik' => $capaian->statusFisik($fisik, $institution),
                        'status_serapan' => $capaian->statusSerapan($capaian->persenSerapan($realisasiAnggaran, $pagu), $institution),
                    ];
                })->values();
            })
            ->values();
    }
}
