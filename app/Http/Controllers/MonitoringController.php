<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Http\Requests\RealisasiRequest;
use App\Models\BidangUrusan;
use App\Models\Periode;
use App\Models\Realisasi;
use App\Models\SubKegiatan;
use App\Models\Unit;
use App\Services\CapaianService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MonitoringController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request, CapaianService $capaian): Response
    {
        $this->authorize('viewAny', Realisasi::class);
        $institution = $this->institution($request);
        $user = $request->user();

        $periodeId = $request->integer('periode_id') ?: Periode::query()->where('status', 'aktif')->value('id');
        $unitId = $request->integer('unit_id') ?: null;
        $bidang = $request->string('bidang')->toString() ?: null;

        $query = SubKegiatan::query()
            ->with([
                'unit:id,nama',
                'kegiatan.program.bidangUrusan:id,nama',
                'realisasis' => fn ($q) => $q->when($periodeId, fn ($r) => $r->where('periode_id', $periodeId)),
            ])
            ->when($institution->tahun_anggaran_aktif, fn ($q) => $q->where('tahun', $institution->tahun_anggaran_aktif))
            ->when($user->isUnitRole(), fn ($q) => $q->where('unit_id', $user->unit_id))
            ->when($unitId, fn ($q) => $q->where('unit_id', $unitId))
            ->when($bidang, fn ($q) => $q->whereHas('kegiatan.program.bidangUrusan', fn ($p) => $p->where('nama', $bidang)));

        $rows = $query->get()->map(function (SubKegiatan $subKegiatan) use ($capaian, $institution, $periodeId) {
            $realisasi = $subKegiatan->realisasis->first();
            $persenFisik = $realisasi?->persen_capaian ?? 0;
            $persenSerapan = $realisasi?->persen_serapan ?? 0;

            return [
                'id' => $subKegiatan->id,
                'kegiatan' => $subKegiatan->nama,
                'indikator' => $subKegiatan->indikator,
                'target' => $subKegiatan->target,
                'satuan' => $subKegiatan->satuan,
                'unit' => $subKegiatan->unit?->nama,
                'bidang' => $subKegiatan->kegiatan?->program?->bidangUrusan?->nama,
                'anggaran_disetujui' => $subKegiatan->anggaran_disetujui,
                'realisasi_id' => $realisasi?->id,
                'realisasi_fisik' => $realisasi?->realisasi_fisik ?? 0,
                'realisasi_anggaran' => $realisasi?->realisasi_anggaran ?? 0,
                'persen_capaian' => $persenFisik,
                'persen_serapan' => $persenSerapan,
                'status_fisik' => $realisasi?->status_fisik ?? $capaian->statusFisik((float) $persenFisik, $institution),
                'status_serapan' => $realisasi?->status_serapan ?? $capaian->statusSerapan((float) $persenSerapan, $institution),
                'catatan' => $realisasi?->catatan,
                'periode_id' => $periodeId,
            ];
        });

        return Inertia::render('monitoring/Index', [
            'rows' => $rows,
            'periodes' => Periode::query()->orderByDesc('tahun')->orderBy('mulai')->get(['id', 'nama', 'tahun', 'status']),
            'units' => Unit::query()->orderBy('nama')->get(['id', 'nama']),
            'bidangs' => BidangUrusan::query()->orderBy('nama')->pluck('nama')->unique()->values(),
            'filters' => [
                'periode_id' => $periodeId,
                'unit_id' => $unitId,
                'bidang' => $bidang,
            ],
            'canEdit' => ($user->hasRole('unit') || $user->hasRole('super-admin')) && ! $user->isReadOnly(),
        ]);
    }

    public function store(RealisasiRequest $request, CapaianService $capaian): RedirectResponse
    {
        $institution = $this->institution($request);
        $data = $request->validated();
        $subKegiatan = SubKegiatan::query()->findOrFail($data['sub_kegiatan_id']);
        $this->authorize('update', $subKegiatan);

        $persenCapaian = $capaian->persenCapaian(
            (float) $data['realisasi_fisik'],
            (float) $subKegiatan->target,
            $subKegiatan->arah_indikator,
        );
        $persenSerapan = $capaian->persenSerapan(
            (float) $data['realisasi_anggaran'],
            $subKegiatan->anggaran_disetujui !== null ? (float) $subKegiatan->anggaran_disetujui : null,
        );

        Realisasi::query()->updateOrCreate(
            [
                'sub_kegiatan_id' => $subKegiatan->id,
                'periode_id' => $data['periode_id'],
            ],
            [
                'realisasi_fisik' => $data['realisasi_fisik'],
                'persen_capaian' => $persenCapaian,
                'realisasi_anggaran' => $data['realisasi_anggaran'],
                'persen_serapan' => $persenSerapan,
                'status_fisik' => $capaian->statusFisik($persenCapaian, $institution),
                'status_serapan' => $capaian->statusSerapan($persenSerapan, $institution),
                'status' => $data['status'] ?? 'draft',
                'catatan' => $data['catatan'] ?? null,
            ],
        );

        return back()->with('success', 'Realisasi disimpan.');
    }
}
