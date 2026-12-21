<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Models\Rincian;
use App\Models\SubKegiatan;
use App\Models\SubRincian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RincianController extends Controller
{
    use EnsuresInstitutionRecord;

    public function store(Request $request, SubKegiatan $subKegiatan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSubKegiatan($request, $subKegiatan);
        $subKegiatan->rincians()->create($this->validated($request));

        return back()->with('success', 'Rincian ditambahkan.');
    }

    public function update(Request $request, Rincian $rincian): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRincian($request, $rincian);
        $rincian->update($this->validated($request));

        return back()->with('success', 'Rincian diperbarui.');
    }

    public function destroy(Request $request, Rincian $rincian): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRincian($request, $rincian);
        $rincian->delete();

        return back()->with('success', 'Rincian dihapus.');
    }

    public function storeSub(Request $request, Rincian $rincian): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRincian($request, $rincian);
        $rincian->subRincians()->create($this->validated($request));

        return back()->with('success', 'Sub rincian ditambahkan.');
    }

    public function updateSub(Request $request, SubRincian $subRincian): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSubRincian($request, $subRincian);
        $subRincian->update($this->validated($request));

        return back()->with('success', 'Sub rincian diperbarui.');
    }

    public function destroySub(Request $request, SubRincian $subRincian): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSubRincian($request, $subRincian);
        $subRincian->delete();

        return back()->with('success', 'Sub rincian dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
