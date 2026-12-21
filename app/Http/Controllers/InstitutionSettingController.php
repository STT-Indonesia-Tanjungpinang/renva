<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Http\Requests\InstitutionUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class InstitutionSettingController extends Controller
{
    use ResolvesInstitution;

    public function edit(Request $request): Response
    {
        $institution = $this->institution($request);
        $this->authorize('update', $institution);

        return Inertia::render('pengaturan/Institusi', [
            'institution' => $institution,
            'rips' => $institution->rips()->orderByDesc('tahun_mulai')->get(['id', 'nama', 'tahun_mulai', 'tahun_selesai']),
            'renstras' => $institution->renstras()->orderByDesc('tahun_mulai')->get(['id', 'nama', 'tahun_mulai', 'tahun_selesai']),
        ]);
    }

    public function update(InstitutionUpdateRequest $request): RedirectResponse
    {
        $institution = $this->institution($request);
        $data = $request->safe()->except('logo');

        if ($request->hasFile('logo')) {
            if ($institution->logo_path) {
                Storage::disk('public')->delete($institution->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $institution->update($data);

        return back()->with('success', 'Pengaturan institusi disimpan.');
    }
}
