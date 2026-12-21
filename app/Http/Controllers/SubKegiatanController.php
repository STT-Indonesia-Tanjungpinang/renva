<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Http\Requests\SubKegiatanRequest;
use App\Models\Kegiatan;
use App\Models\SubKegiatan;
use App\Models\SumberDana;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SubKegiatanController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', SubKegiatan::class);
        $user = $request->user();
        $institution = $this->institution($request);

        $query = SubKegiatan::query()->with([
            'kegiatan:id,kode,nama,program_id',
            'kegiatan.program:id,kode,nama,bidang_urusan_id',
            'kegiatan.program.bidangUrusan:id,nama',
            'unit:id,nama',
            'sumberDana:id,nama',
            'rincians.subRincians',
        ]);

        if ($user->isUnitRole()) {
            $query->where('unit_id', $user->unit_id);
        }

        $kegiatans = Kegiatan::query()
            ->with('program.units')
            ->when($user->isUnitRole(), function ($q) use ($user) {
                $q->whereHas('program.units', fn ($unit) => $unit->where('units.id', $user->unit_id)->where('program_unit.peran', 'utama'));
            })
            ->orderBy('kode')
            ->get()
            ->map(fn (Kegiatan $kegiatan) => [
                'id' => $kegiatan->id,
                'nama' => $kegiatan->program?->kode.' / '.$kegiatan->kode.' · '.$kegiatan->nama,
            ]);

        return Inertia::render('rkat/Index', [
            'items' => $query->orderByDesc('id')->get(),
            'kegiatans' => $kegiatans,
            'units' => Unit::query()->when($user->isUnitRole(), fn ($q) => $q->where('id', $user->unit_id))->orderBy('nama')->get(['id', 'nama']),
            'sumberDanas' => SumberDana::query()->where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
            'tahun' => $institution->tahun_anggaran_aktif,
            'canManage' => $user->can('create', SubKegiatan::class) && ! $user->isReadOnly(),
        ]);
    }

    public function store(SubKegiatanRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($user->isUnitRole()) {
            $data['unit_id'] = $user->unit_id;
        }

        $kegiatan = Kegiatan::query()->with('program.units')->findOrFail($data['kegiatan_id']);
        $isUtama = $kegiatan->program?->units->contains(
            fn ($unit) => (int) $unit->id === (int) $data['unit_id'] && $unit->pivot->peran === 'utama',
        );
        abort_unless($isUtama || $user->hasRole('super-admin'), 422, 'Unit hanya dapat menyusun RKAT dari program tanggung jawab utama.');

        $data['status'] = $data['status'] ?? 'draft';
        SubKegiatan::query()->create($data);

        return back()->with('success', 'Sub kegiatan disimpan.');
    }

    public function destroy(SubKegiatan $subKegiatan): RedirectResponse
    {
        $this->authorize('delete', $subKegiatan);
        $subKegiatan->delete();

        return back()->with('success', 'Sub kegiatan dihapus.');
    }
}
