<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\Iku;
use App\Models\Misi;
use App\Models\Program;
use App\Models\Rip;
use App\Models\RipTahapan;
use App\Models\RipTahapanMilestone;
use App\Models\SumberDana;
use App\Models\Tujuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class RipController extends Controller
{
    use EnsuresInstitutionRecord;
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        $this->abortUnlessCanView($request);

        return Inertia::render('master/Rip', [
            'rips' => Rip::query()->withCount(['tahapans', 'misis'])->orderByDesc('tahun_mulai')->get(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function show(Request $request, Rip $rip): Response
    {
        $this->abortUnlessCanView($request);
        $this->assertRip($request, $rip);

        $rip->load([
            'tahapans.milestones.tujuan:id,kode,nama',
            'misis.tujuans.sasarans.indikators.iku',
            'misis.tujuans.sasarans.indikators.targets',
            'misis.strategis',
            'arahKebijakans.misi:id,kode,nama',
            'arahKebijakans.programs:id,kode,nama',
            'proyeksiPendapatans',
            'sumberDanaProyeksis.sumberDana:id,kode,nama',
            'alokasiAnggarans',
        ]);

        return Inertia::render('master/RipShow', [
            'rip' => $rip,
            'ikus' => Iku::query()->orderBy('kode')->get(),
            'programs' => Program::query()->orderBy('kode')->get(['id', 'kode', 'nama']),
            'sumberDanas' => SumberDana::query()->orderBy('nama')->get(['id', 'kode', 'nama']),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->abortUnlessAdmin($request);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'visi' => ['nullable', 'string'],
            'tahun_mulai' => ['required', 'integer', 'min:1900', 'max:2200'],
            'tahun_selesai' => ['required', 'integer', 'gte:tahun_mulai', 'max:2200'],
        ]);

        $rip = Rip::query()->create($data);

        return redirect()->route('rip.show', $rip)->with('success', 'RIP disimpan.');
    }

    public function update(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'visi' => ['nullable', 'string'],
            'tahun_mulai' => ['required', 'integer', 'min:1900', 'max:2200'],
            'tahun_selesai' => ['required', 'integer', 'gte:tahun_mulai', 'max:2200'],
        ]);

        $rip->update($data);

        return back()->with('success', 'RIP diperbarui.');
    }

    public function destroy(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);
        $rip->delete();

        return redirect()->route('rip.index')->with('success', 'RIP dihapus.');
    }

    public function storeTahapan(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $rip->tahapans()->create($this->validatedTahapan($request));

        return back()->with('success', 'Tahapan RIP ditambahkan.');
    }

    public function updateTahapan(Request $request, RipTahapan $tahapan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTahapan($request, $tahapan);
        $tahapan->update($this->validatedTahapan($request));

        return back()->with('success', 'Tahapan RIP diperbarui.');
    }

    public function destroyTahapan(Request $request, RipTahapan $tahapan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTahapan($request, $tahapan);
        $tahapan->delete();

        return back()->with('success', 'Tahapan RIP dihapus.');
    }

    public function storeMisi(Request $request, Rip $rip): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertRip($request, $rip);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('misis', 'kode')->where('rip_id', $rip->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $rip->misis()->create($data);

        return back()->with('success', 'Misi ditambahkan.');
    }

    public function updateMisi(Request $request, Misi $misi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertMisi($request, $misi);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('misis', 'kode')->where('rip_id', $misi->rip_id)->ignore($misi->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $misi->update($data);

        return back()->with('success', 'Misi diperbarui.');
    }

    public function destroyMisi(Request $request, Misi $misi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertMisi($request, $misi);
        $misi->delete();

        return back()->with('success', 'Misi dihapus.');
    }

    public function storeTujuan(Request $request, Misi $misi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertMisi($request, $misi);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('tujuans', 'kode')->where('misi_id', $misi->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $misi->tujuans()->create($data);

        return back()->with('success', 'Tujuan ditambahkan.');
    }

    public function updateTujuan(Request $request, Tujuan $tujuan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTujuan($request, $tujuan);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('tujuans', 'kode')->where('misi_id', $tujuan->misi_id)->ignore($tujuan->id)],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $tujuan->update($data);

        return back()->with('success', 'Tujuan diperbarui.');
    }

    public function destroyTujuan(Request $request, Tujuan $tujuan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTujuan($request, $tujuan);
        $tujuan->delete();

        return back()->with('success', 'Tujuan dihapus.');
    }

    public function storeMilestone(Request $request, RipTahapan $tahapan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertTahapan($request, $tahapan);

        $data = $request->validate([
            'tujuan_id' => ['required', 'exists:tujuans,id'],
            'milestone' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $tujuan = Tujuan::query()->with('misi.rip')->findOrFail($data['tujuan_id']);
        $this->assertTujuan($request, $tujuan);
        abort_unless((int) $tujuan->misi->rip_id === (int) $tahapan->rip_id, 422);

        $tahapan->milestones()->create($data);

        return back()->with('success', 'Milestone ditambahkan.');
    }

    public function destroyMilestone(Request $request, RipTahapanMilestone $milestone): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertMilestone($request, $milestone);
        $milestone->delete();

        return back()->with('success', 'Milestone dihapus.');
    }

    private function validatedTahapan(Request $request): array
    {
        return $request->validate([
            'periode' => ['required', 'string', 'max:100'],
            'tema' => ['required', 'string', 'max:255'],
            'tahun_mulai' => ['nullable', 'integer', 'min:1900', 'max:2200'],
            'tahun_selesai' => ['nullable', 'integer', 'min:1900', 'max:2200'],
            'target_kelembagaan' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'rencana', 'selesai'])],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);
    }
}
