<?php

namespace App\Http\Controllers\Concerns;

use App\Models\ArahKebijakan;
use App\Models\BidangUrusan;
use App\Models\IkuTarget;
use App\Models\Kegiatan;
use App\Models\Misi;
use App\Models\Rincian;
use App\Models\Rip;
use App\Models\RipTahapan;
use App\Models\RipTahapanMilestone;
use App\Models\Sasaran;
use App\Models\SasaranIndikator;
use App\Models\Strategi;
use App\Models\SubKegiatan;
use App\Models\SubRincian;
use App\Models\Tujuan;
use App\Models\Urusan;
use Illuminate\Http\Request;

trait EnsuresInstitutionRecord
{
    protected function abortUnlessAdmin(Request $request): void
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);
    }

    protected function abortUnlessCanView(Request $request): void
    {
        abort_unless($request->user()->hasRole('super-admin') || $request->user()->canViewAllUnits(), 403);
    }

    protected function abortUnlessInstitution(Request $request, ?int $institutionId): void
    {
        abort_unless(
            $institutionId && (int) $institutionId === (int) $request->user()->institution_id,
            403,
        );
    }

    protected function ripInstitutionId(?Rip $rip): ?int
    {
        return $rip?->institution_id;
    }

    protected function assertRip(Request $request, Rip $rip): void
    {
        $this->abortUnlessInstitution($request, $rip->institution_id);
    }

    protected function assertTahapan(Request $request, RipTahapan $tahapan): void
    {
        $tahapan->loadMissing('rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($tahapan->rip));
    }

    protected function assertMisi(Request $request, Misi $misi): void
    {
        $misi->loadMissing('rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($misi->rip));
    }

    protected function assertTujuan(Request $request, Tujuan $tujuan): void
    {
        $tujuan->loadMissing('misi.rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($tujuan->misi?->rip));
    }

    protected function assertSasaran(Request $request, Sasaran $sasaran): void
    {
        $sasaran->loadMissing('tujuan.misi.rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($sasaran->tujuan?->misi?->rip));
    }

    protected function assertSasaranIndikator(Request $request, SasaranIndikator $indikator): void
    {
        $indikator->loadMissing('sasaran.tujuan.misi.rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($indikator->sasaran?->tujuan?->misi?->rip));
    }

    protected function assertIkuTarget(Request $request, IkuTarget $target): void
    {
        $target->loadMissing('sasaranIndikator.sasaran.tujuan.misi.rip');
        $this->abortUnlessInstitution(
            $request,
            $this->ripInstitutionId($target->sasaranIndikator?->sasaran?->tujuan?->misi?->rip),
        );
    }

    protected function assertStrategi(Request $request, Strategi $strategi): void
    {
        $strategi->loadMissing('misi.rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($strategi->misi?->rip));
    }

    protected function assertArahKebijakan(Request $request, ArahKebijakan $arahKebijakan): void
    {
        $arahKebijakan->loadMissing('rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($arahKebijakan->rip));
    }

    protected function assertMilestone(Request $request, RipTahapanMilestone $milestone): void
    {
        $milestone->loadMissing('tahapan.rip');
        $this->abortUnlessInstitution($request, $this->ripInstitutionId($milestone->tahapan?->rip));
    }

    protected function assertUrusan(Request $request, Urusan $urusan): void
    {
        $this->abortUnlessInstitution($request, $urusan->institution_id);
    }

    protected function assertBidangUrusan(Request $request, BidangUrusan $bidangUrusan): void
    {
        $bidangUrusan->loadMissing('urusan');
        $this->abortUnlessInstitution($request, $bidangUrusan->urusan?->institution_id);
    }

    protected function assertKegiatan(Request $request, Kegiatan $kegiatan): void
    {
        $kegiatan->loadMissing('program');
        $this->abortUnlessInstitution($request, $kegiatan->program?->institution_id);
    }

    protected function assertSubKegiatan(Request $request, SubKegiatan $subKegiatan): void
    {
        $this->abortUnlessInstitution($request, $subKegiatan->institution_id);
    }

    protected function assertRincian(Request $request, Rincian $rincian): void
    {
        $rincian->loadMissing('subKegiatan');
        $this->abortUnlessInstitution($request, $rincian->subKegiatan?->institution_id);
    }

    protected function assertSubRincian(Request $request, SubRincian $subRincian): void
    {
        $subRincian->loadMissing('rincian.subKegiatan');
        $this->abortUnlessInstitution($request, $subRincian->rincian?->subKegiatan?->institution_id);
    }
}
