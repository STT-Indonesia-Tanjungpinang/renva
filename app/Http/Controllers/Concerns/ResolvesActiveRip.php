<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Rip;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait ResolvesActiveRip
{
    use ResolvesInstitution;

    /**
     * @return Collection<int, Rip>
     */
    protected function ripOptions(): Collection
    {
        return Rip::query()
            ->orderByDesc('tahun_mulai')
            ->get(['id', 'nama', 'visi', 'tahun_mulai', 'tahun_selesai']);
    }

    protected function activeRip(Request $request): ?Rip
    {
        $institution = $this->institution($request);
        $requestedId = $request->integer('rip_id') ?: $institution->rip_aktif_id;

        if ($requestedId) {
            $rip = Rip::query()->find($requestedId);

            if ($rip) {
                return $rip;
            }
        }

        return Rip::query()->orderByDesc('tahun_mulai')->first();
    }
}
