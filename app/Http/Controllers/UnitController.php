<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\BidangUrusan;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UnitController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Unit::class);

        return Inertia::render('master/Units', [
            'units' => Unit::query()->with(['parent:id,nama', 'bidangUrusans:id,nama,kode'])->orderBy('kode')->get(),
            'bidangUrusans' => BidangUrusan::query()->with('urusan:id,nama')->orderBy('kode')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Unit::class);
        $institution = $this->institution($request);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('units', 'kode')->where('institution_id', $institution->id)],
            'nama' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', Rule::exists('units', 'id')->where('institution_id', $institution->id)],
            'keterangan' => ['nullable', 'string'],
            'bidang_urusan_ids' => ['array'],
            'bidang_urusan_ids.*' => ['integer', 'exists:bidang_urusans,id'],
        ]);

        $unit = Unit::query()->create(collect($data)->except('bidang_urusan_ids')->all());
        $this->syncBidang($request, $unit, $data['bidang_urusan_ids'] ?? []);

        return back()->with('success', 'Unit ditambahkan.');
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $this->authorize('update', $unit);
        $institution = $this->institution($request);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('units', 'kode')->where('institution_id', $institution->id)->ignore($unit->id)],
            'nama' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', Rule::exists('units', 'id')->where('institution_id', $institution->id)],
            'keterangan' => ['nullable', 'string'],
            'bidang_urusan_ids' => ['array'],
            'bidang_urusan_ids.*' => ['integer', 'exists:bidang_urusans,id'],
        ]);

        $unit->update(collect($data)->except('bidang_urusan_ids')->all());
        $this->syncBidang($request, $unit, $data['bidang_urusan_ids'] ?? []);

        return back()->with('success', 'Unit diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $this->authorize('delete', $unit);
        $unit->delete();

        return back()->with('success', 'Unit dihapus.');
    }

    private function syncBidang(Request $request, Unit $unit, array $ids): void
    {
        $validIds = BidangUrusan::query()
            ->whereIn('id', $ids)
            ->get()
            ->filter(function (BidangUrusan $bidang) use ($request) {
                $bidang->loadMissing('urusan');

                return (int) $bidang->urusan?->institution_id === (int) $request->user()->institution_id;
            })
            ->pluck('id');

        $unit->bidangUrusans()->sync($validIds);
    }
}
