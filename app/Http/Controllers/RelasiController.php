<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesActiveRip;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\ArahKebijakan;
use App\Models\Iku;
use App\Models\Program;
use App\Models\Sasaran;
use App\Models\Tujuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RelasiController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesActiveRip;
    use ResolvesInstitution;

    public function programKebijakan(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);

        return Inertia::render('relasi/ProgramKebijakan', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'arahKebijakans' => $rip
                ? ArahKebijakan::query()->with('programs:id,kode,nama')->where('rip_id', $rip->id)->orderBy('kode')->get()
                : [],
            'programs' => Program::query()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function indikatorTujuan(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);

        $tujuans = $rip
            ? Tujuan::query()
                ->with([
                    'misi:id,kode,nama',
                    'sasarans.indikators.iku:id,kode,nama,satuan',
                ])
                ->whereHas('misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        return Inertia::render('relasi/IndikatorTujuan', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'tujuans' => $tujuans,
        ]);
    }

    public function indikatorSasaran(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);
        $rip?->load('tahapans');

        $sasarans = $rip
            ? Sasaran::query()
                ->with([
                    'tujuan:id,kode,nama,misi_id',
                    'tujuan.misi:id,kode,nama',
                    'indikators.iku:id,kode,nama,satuan',
                    'indikators.targets',
                ])
                ->whereHas('tujuan.misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        return Inertia::render('relasi/IndikatorSasaran', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'sasarans' => $sasarans,
            'ikus' => Iku::query()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function indikatorProgram(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        return Inertia::render('relasi/IndikatorProgram', [
            'programs' => Program::query()->with('ikus:id,kode,nama')->orderBy('kode')->get(['id', 'kode', 'nama']),
            'ikus' => Iku::query()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function paguProgram(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $tahun = $this->institution($request)->tahun_anggaran_aktif;

        $programs = Program::query()
            ->with(['bidangUrusan:id,nama', 'kegiatans.subKegiatans'])
            ->orderBy('kode')
            ->get()
            ->map(function (Program $program) use ($tahun) {
                $subKegiatans = $program->kegiatans->flatMap->subKegiatans
                    ->when($tahun, fn ($items) => $items->where('tahun', $tahun));

                return [
                    'id' => $program->id,
                    'kode' => $program->kode,
                    'nama' => $program->nama,
                    'bidang' => $program->bidangUrusan?->nama,
                    'pagu_diajukan' => (float) $subKegiatans->sum('anggaran_diajukan'),
                    'pagu_disetujui' => (float) $subKegiatans->sum('anggaran_disetujui'),
                    'jumlah_sub_kegiatan' => $subKegiatans->count(),
                ];
            });

        return Inertia::render('relasi/PaguProgram', [
            'tahun' => $tahun,
            'programs' => $programs,
        ]);
    }

    public function syncProgramIku(Request $request, Program $program): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $program->institution_id);

        $data = $request->validate([
            'iku_ids' => ['array'],
            'iku_ids.*' => ['integer', 'exists:ikus,id'],
        ]);

        $ikuIds = Iku::query()->whereIn('id', $data['iku_ids'] ?? [])->pluck('id');
        $program->ikus()->sync($ikuIds);

        return back()->with('success', 'Indikator program disimpan.');
    }
}
