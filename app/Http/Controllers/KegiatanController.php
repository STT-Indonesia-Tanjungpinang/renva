<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Models\Kegiatan;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KegiatanController extends Controller
{
    use EnsuresInstitutionRecord;

    public function store(Request $request, Program $program): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->abortUnlessInstitution($request, $program->institution_id);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('kegiatans', 'kode')->where('program_id', $program->id)],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $program->kegiatans()->create($data);

        return back()->with('success', 'Kegiatan ditambahkan.');
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertKegiatan($request, $kegiatan);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('kegiatans', 'kode')->where('program_id', $kegiatan->program_id)->ignore($kegiatan->id)],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kegiatan->update($data);

        return back()->with('success', 'Kegiatan diperbarui.');
    }

    public function destroy(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertKegiatan($request, $kegiatan);
        $kegiatan->delete();

        return back()->with('success', 'Kegiatan dihapus.');
    }
}
