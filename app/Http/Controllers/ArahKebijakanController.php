<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Models\ArahKebijakan;
use App\Models\Program;
use App\Models\Rip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArahKebijakanController extends Controller
{
    use EnsuresInstitutionRecord;

    public function store(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $rip->arahKebijakans()->create($this->validated($request, $rip));

        return back()->with('success', 'Arah kebijakan ditambahkan.');
    }

    public function update(Request $request, ArahKebijakan $arahKebijakan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertArahKebijakan($request, $arahKebijakan);
        $arahKebijakan->update($this->validated($request, $arahKebijakan->rip, $arahKebijakan));

        return back()->with('success', 'Arah kebijakan diperbarui.');
    }

    public function destroy(Request $request, ArahKebijakan $arahKebijakan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertArahKebijakan($request, $arahKebijakan);
        $arahKebijakan->delete();

        return back()->with('success', 'Arah kebijakan dihapus.');
    }

    public function syncPrograms(Request $request, ArahKebijakan $arahKebijakan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertArahKebijakan($request, $arahKebijakan);

        $data = $request->validate([
            'program_ids' => ['array'],
            'program_ids.*' => ['integer', 'exists:programs,id'],
        ]);

        $programIds = Program::query()->whereIn('id', $data['program_ids'] ?? [])->pluck('id');
        $arahKebijakan->programs()->sync($programIds);

        return back()->with('success', 'Pemetaan program disimpan.');
    }

    private function validated(Request $request, Rip $rip, ?ArahKebijakan $arahKebijakan = null): array
    {
        return $request->validate([
            'misi_id' => ['nullable', Rule::exists('misis', 'id')->where('rip_id', $rip->id)],
            'kode' => ['required', 'string', 'max:50', Rule::unique('arah_kebijakans', 'kode')->where('rip_id', $rip->id)->ignore($arahKebijakan?->id)],
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
        ]);
    }
}
