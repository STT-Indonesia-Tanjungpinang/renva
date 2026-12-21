<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesActiveRip;
use App\Models\ArahKebijakan;
use App\Models\Misi;
use App\Models\Sasaran;
use App\Models\Strategi;
use App\Models\Tujuan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RipMasterController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesActiveRip;

    public function visi(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        return Inertia::render('master/Visi', [
            'rips' => $this->ripOptions(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function misi(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);

        return Inertia::render('master/Misi', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'misis' => $rip?->misis()->get() ?? [],
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function tujuan(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);
        $rip?->load('misis');

        $tujuans = $rip
            ? Tujuan::query()
                ->with('misi:id,kode,nama,rip_id')
                ->whereHas('misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        return Inertia::render('master/Tujuan', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'misis' => $rip?->misis ?? [],
            'tujuans' => $tujuans,
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function sasaran(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);

        $tujuans = $rip
            ? Tujuan::query()
                ->with('misi:id,kode,nama')
                ->whereHas('misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        $sasarans = $rip
            ? Sasaran::query()
                ->with(['tujuan:id,kode,nama,misi_id', 'tujuan.misi:id,kode,nama'])
                ->whereHas('tujuan.misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        return Inertia::render('master/Sasaran', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'tujuans' => $tujuans,
            'sasarans' => $sasarans,
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function strategi(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);
        $rip?->load('misis');

        $strategis = $rip
            ? Strategi::query()
                ->with('misi:id,kode,nama')
                ->whereHas('misi', fn ($query) => $query->where('rip_id', $rip->id))
                ->orderBy('kode')
                ->get()
            : collect();

        return Inertia::render('master/Strategi', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'misis' => $rip?->misis ?? [],
            'strategis' => $strategis,
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function arahKebijakan(Request $request): Response
    {
        $this->abortUnlessCanView($request);
        $rip = $this->activeRip($request);
        $rip?->load('misis');

        return Inertia::render('master/ArahKebijakan', [
            'rips' => $this->ripOptions(),
            'rip' => $rip,
            'misis' => $rip?->misis ?? [],
            'arahKebijakans' => $rip
                ? ArahKebijakan::query()->with('misi:id,kode,nama')->where('rip_id', $rip->id)->orderBy('kode')->get()
                : [],
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }
}
