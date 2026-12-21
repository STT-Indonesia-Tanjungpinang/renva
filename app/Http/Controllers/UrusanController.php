<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\BidangUrusan;
use App\Models\Urusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UrusanController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        return Inertia::render('master/Urusan', [
            'urusans' => Urusan::query()->with('bidangUrusans')->orderBy('kode')->get(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        Urusan::query()->create($this->validatedUrusan($request));

        return back()->with('success', 'Urusan ditambahkan.');
    }

    public function update(Request $request, Urusan $urusan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertUrusan($request, $urusan);
        $urusan->update($this->validatedUrusan($request, $urusan));

        return back()->with('success', 'Urusan diperbarui.');
    }

    public function destroy(Request $request, Urusan $urusan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertUrusan($request, $urusan);
        $urusan->delete();

        return back()->with('success', 'Urusan dihapus.');
    }

    public function storeBidang(Request $request, Urusan $urusan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertUrusan($request, $urusan);
        $urusan->bidangUrusans()->create($this->validatedBidang($request, $urusan));

        return back()->with('success', 'Bidang urusan ditambahkan.');
    }

    public function updateBidang(Request $request, BidangUrusan $bidangUrusan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertBidangUrusan($request, $bidangUrusan);
        $bidangUrusan->update($this->validatedBidang($request, $bidangUrusan->urusan, $bidangUrusan));

        return back()->with('success', 'Bidang urusan diperbarui.');
    }

    public function destroyBidang(Request $request, BidangUrusan $bidangUrusan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertBidangUrusan($request, $bidangUrusan);
        $bidangUrusan->delete();

        return back()->with('success', 'Bidang urusan dihapus.');
    }

    private function validatedUrusan(Request $request, ?Urusan $urusan = null): array
    {
        $institutionId = $this->institution($request)->id;

        return $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('urusans', 'kode')->where('institution_id', $institutionId)->ignore($urusan?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }

    private function validatedBidang(Request $request, Urusan $urusan, ?BidangUrusan $bidang = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('bidang_urusans', 'kode')->where('urusan_id', $urusan->id)->ignore($bidang?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
