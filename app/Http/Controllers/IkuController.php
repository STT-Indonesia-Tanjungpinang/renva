<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Iku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class IkuController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        return Inertia::render('master/Iku', [
            'ikus' => Iku::query()->orderBy('kode')->get(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        Iku::query()->create($this->validated($request));

        return back()->with('success', 'Indikator ditambahkan.');
    }

    public function update(Request $request, Iku $iku): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $iku->institution_id);
        $iku->update($this->validated($request, $iku));

        return back()->with('success', 'Indikator diperbarui.');
    }

    public function destroy(Request $request, Iku $iku): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $iku->institution_id);
        $iku->delete();

        return back()->with('success', 'Indikator dihapus.');
    }

    private function validated(Request $request, ?Iku $iku = null): array
    {
        $institutionId = $this->institution($request)->id;

        return $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('ikus', 'kode')->where('institution_id', $institutionId)->ignore($iku?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'arah' => ['required', Rule::in(['maximize', 'minimize'])],
            'sumber' => ['required', Rule::in(['internal', 'iku_dikti', 'spmi', 'ban_pt', 'eksternal_lain'])],
            'referensi' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
