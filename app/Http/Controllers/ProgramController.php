<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\ArahKebijakan;
use App\Models\BidangUrusan;
use App\Models\Program;
use App\Models\Renstra;
use App\Models\Sasaran;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        $sasarans = Sasaran::query()
            ->with('tujuan:id,kode,nama')
            ->orderBy('kode')
            ->get()
            ->map(fn (Sasaran $sasaran) => [
                'id' => $sasaran->id,
                'kode' => $sasaran->kode,
                'nama' => $sasaran->kode.' · '.$sasaran->nama,
            ]);

        return Inertia::render('master/Programs', [
            'programs' => Program::query()
                ->with([
                    'renstra:id,nama',
                    'sasaran:id,kode,nama',
                    'bidangUrusan:id,nama,urusan_id',
                    'bidangUrusan.urusan:id,nama',
                    'units:id,nama',
                    'arahKebijakans:id,judul',
                    'kegiatans.subKegiatans.unit:id,nama',
                    'kegiatans.subKegiatans.rincians.subRincians',
                ])
                ->orderBy('kode')
                ->get(),
            'renstras' => Renstra::query()->orderByDesc('tahun_mulai')->get(['id', 'nama']),
            'sasarans' => $sasarans,
            'bidangUrusans' => BidangUrusan::query()->with('urusan:id,nama')->orderBy('kode')->get(),
            'units' => Unit::query()->orderBy('nama')->get(['id', 'nama', 'kode']),
            'arahKebijakans' => ArahKebijakan::query()->orderBy('kode')->get(['id', 'kode', 'judul']),
            'ikus' => $this->institution($request)->ikus()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $institution = $this->institution($request);

        $data = $request->validate([
            'renstra_id' => ['required', Rule::exists('renstras', 'id')->where('institution_id', $institution->id)],
            'sasaran_id' => ['required', 'exists:sasarans,id'],
            'bidang_urusan_id' => ['required', 'exists:bidang_urusans,id'],
            'kode' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'unit_utama_id' => ['nullable', Rule::exists('units', 'id')->where('institution_id', $institution->id)],
            'unit_pendukung_ids' => ['array'],
            'unit_pendukung_ids.*' => [Rule::exists('units', 'id')->where('institution_id', $institution->id)],
            'iku_ids' => ['array'],
            'iku_ids.*' => [Rule::exists('ikus', 'id')->where('institution_id', $institution->id)],
            'arah_kebijakan_ids' => ['array'],
            'arah_kebijakan_ids.*' => ['exists:arah_kebijakans,id'],
        ]);

        $sasaran = Sasaran::query()->findOrFail($data['sasaran_id']);
        $this->assertSasaran($request, $sasaran);
        $bidang = BidangUrusan::query()->findOrFail($data['bidang_urusan_id']);
        $this->assertBidangUrusan($request, $bidang);

        $program = Program::query()->create(collect($data)->except([
            'unit_utama_id',
            'unit_pendukung_ids',
            'iku_ids',
            'arah_kebijakan_ids',
        ])->all());

        $this->syncUnits($program, $data);
        $program->ikus()->sync($data['iku_ids'] ?? []);
        $program->arahKebijakans()->sync($data['arah_kebijakan_ids'] ?? []);

        return back()->with('success', 'Program disimpan.');
    }

    public function destroy(Request $request, Program $program): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $program->institution_id);
        $program->delete();

        return back()->with('success', 'Program dihapus.');
    }

    private function syncUnits(Program $program, array $data): void
    {
        $sync = [];

        if (! empty($data['unit_utama_id'])) {
            $sync[$data['unit_utama_id']] = ['peran' => 'utama'];
        }

        foreach ($data['unit_pendukung_ids'] ?? [] as $unitId) {
            if (! isset($sync[$unitId])) {
                $sync[$unitId] = ['peran' => 'pendukung'];
            }
        }

        $program->units()->sync($sync);
    }
}
