<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Models\Iku;
use App\Models\IkuTarget;
use App\Models\Sasaran;
use App\Models\SasaranIndikator;
use App\Models\Tujuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SasaranController extends Controller
{
    use EnsuresInstitutionRecord;

    public function store(Request $request, Tujuan $tujuan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTujuan($request, $tujuan);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('sasarans', 'kode')->where('tujuan_id', $tujuan->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $tujuan->sasarans()->create($data);

        return back()->with('success', 'Sasaran ditambahkan.');
    }

    public function update(Request $request, Sasaran $sasaran): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaran($request, $sasaran);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('sasarans', 'kode')->where('tujuan_id', $sasaran->tujuan_id)->ignore($sasaran->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $sasaran->update($data);

        return back()->with('success', 'Sasaran diperbarui.');
    }

    public function destroy(Request $request, Sasaran $sasaran): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaran($request, $sasaran);
        $sasaran->delete();

        return back()->with('success', 'Sasaran dihapus.');
    }

    public function attachIku(Request $request, Sasaran $sasaran): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaran($request, $sasaran);

        $data = $request->validate([
            'iku_id' => ['required', 'exists:ikus,id'],
            'definisi_operasional' => ['nullable', 'string'],
        ]);

        $iku = Iku::query()->findOrFail($data['iku_id']);
        $this->abortUnlessInstitution($request, $iku->institution_id);

        SasaranIndikator::query()->updateOrCreate(
            ['sasaran_id' => $sasaran->id, 'iku_id' => $iku->id],
            ['definisi_operasional' => $data['definisi_operasional'] ?? null],
        );

        return back()->with('success', 'Indikator dipasang ke sasaran.');
    }

    public function detachIku(Request $request, SasaranIndikator $sasaranIndikator): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaranIndikator($request, $sasaranIndikator);
        $sasaranIndikator->delete();

        return back()->with('success', 'Indikator dilepas dari sasaran.');
    }

    public function storeTarget(Request $request, SasaranIndikator $sasaranIndikator): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertSasaranIndikator($request, $sasaranIndikator);

        $data = $request->validate([
            'rip_tahapan_id' => ['required', 'exists:rip_tahapans,id'],
            'nilai_numerik' => ['nullable', 'numeric'],
            'nilai_teks' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        IkuTarget::query()->updateOrCreate(
            [
                'sasaran_indikator_id' => $sasaranIndikator->id,
                'rip_tahapan_id' => $data['rip_tahapan_id'],
            ],
            [
                'nilai_numerik' => $data['nilai_numerik'] ?? null,
                'nilai_teks' => $data['nilai_teks'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
            ],
        );

        return back()->with('success', 'Target indikator disimpan.');
    }
}
