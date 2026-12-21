<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Rip;
use App\Models\RipAlokasiAnggaran;
use App\Models\RipProyeksiPendapatan;
use App\Models\RipSumberDanaProyeksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RipProyeksiController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function storePendapatan(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $data = $request->validate([
            'tahun_checkpoint' => ['required', 'integer', 'min:1900', 'max:2200'],
            'mahasiswa_aktif' => ['required', 'integer', 'min:0'],
            'ukt_per_semester' => ['required', 'numeric', 'min:0'],
            'ukt_tahunan_per_mhs' => ['required', 'numeric', 'min:0'],
            'pendapatan_ukt' => ['required', 'numeric', 'min:0'],
            'persen_non_ukt' => ['required', 'numeric', 'min:0'],
            'pendapatan_non_ukt' => ['required', 'numeric', 'min:0'],
            'total_pendapatan' => ['required', 'numeric', 'min:0'],
        ]);

        RipProyeksiPendapatan::query()->updateOrCreate(
            ['rip_id' => $rip->id, 'tahun_checkpoint' => $data['tahun_checkpoint']],
            $data,
        );

        return back()->with('success', 'Proyeksi pendapatan disimpan.');
    }

    public function destroyPendapatan(Request $request, RipProyeksiPendapatan $proyeksi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $proyeksi->loadMissing('rip');
        $this->assertRip($request, $proyeksi->rip);
        $proyeksi->delete();

        return back()->with('success', 'Proyeksi pendapatan dihapus.');
    }

    public function storeSumberDana(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);
        $institutionId = $this->institution($request)->id;

        $data = $request->validate([
            'sumber_dana_id' => ['required', Rule::exists('sumber_danas', 'id')->where('institution_id', $institutionId)],
            'tahun_checkpoint' => ['required', 'integer', 'min:1900', 'max:2200'],
            'persen' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        RipSumberDanaProyeksi::query()->updateOrCreate(
            [
                'rip_id' => $rip->id,
                'sumber_dana_id' => $data['sumber_dana_id'],
                'tahun_checkpoint' => $data['tahun_checkpoint'],
            ],
            $data,
        );

        return back()->with('success', 'Proyeksi sumber dana disimpan.');
    }

    public function destroySumberDana(Request $request, RipSumberDanaProyeksi $proyeksi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $proyeksi->loadMissing('rip');
        $this->assertRip($request, $proyeksi->rip);
        $proyeksi->delete();

        return back()->with('success', 'Proyeksi sumber dana dihapus.');
    }

    public function storeAlokasi(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $data = $request->validate([
            'komponen' => ['required', 'string', 'max:255'],
            'tahun_checkpoint' => ['required', 'integer', 'min:1900', 'max:2200'],
            'persen' => ['required', 'numeric', 'min:0'],
            'nominal' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        RipAlokasiAnggaran::query()->updateOrCreate(
            [
                'rip_id' => $rip->id,
                'komponen' => $data['komponen'],
                'tahun_checkpoint' => $data['tahun_checkpoint'],
            ],
            $data,
        );

        return back()->with('success', 'Alokasi anggaran disimpan.');
    }

    public function destroyAlokasi(Request $request, RipAlokasiAnggaran $alokasi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $alokasi->loadMissing('rip');
        $this->assertRip($request, $alokasi->rip);
        $alokasi->delete();

        return back()->with('success', 'Alokasi anggaran dihapus.');
    }
}
