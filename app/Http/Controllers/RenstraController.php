<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Renstra;
use App\Models\Rip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class RenstraController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        $renstras = Renstra::query()
            ->with([
                'rip:id,nama,visi',
                'tahapan:id,periode,tema,tahun_mulai,tahun_selesai',
                'rip.misis.tujuans.sasarans.indikators.iku:id,kode,nama,satuan',
                'rip.misis.tujuans.sasarans.indikators.targets',
            ])
            ->orderByDesc('tahun_mulai')
            ->get();

        return Inertia::render('master/Renstra', [
            'renstras' => $renstras,
            'rips' => Rip::query()->with('tahapans:id,rip_id,periode,tema,tahun_mulai,tahun_selesai')->orderByDesc('tahun_mulai')->get(['id', 'nama', 'tahun_mulai', 'tahun_selesai']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $institution = $this->institution($request);

        $data = $request->validate([
            'rip_id' => ['required', Rule::exists('rips', 'id')->where('institution_id', $institution->id)],
            'rip_tahapan_id' => ['nullable', 'exists:rip_tahapans,id'],
            'nama' => ['required', 'string', 'max:255'],
            'visi' => ['nullable', 'string'],
            'tahun_mulai' => ['required', 'integer', 'min:1900', 'max:2200'],
            'tahun_selesai' => ['required', 'integer', 'gte:tahun_mulai', 'max:2200'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        if (! empty($data['rip_tahapan_id'])) {
            $tahapanRipId = Rip::query()->whereKey($data['rip_id'])->first()?->tahapans()->whereKey($data['rip_tahapan_id'])->value('id');
            abort_unless($tahapanRipId, 422, 'Tahapan harus berasal dari RIP yang dipilih.');
        }

        Renstra::query()->create($data);

        return back()->with('success', 'Renstra disimpan.');
    }

    public function destroy(Request $request, Renstra $renstra): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $renstra->institution_id);
        $renstra->delete();

        return back()->with('success', 'Renstra dihapus.');
    }
}
