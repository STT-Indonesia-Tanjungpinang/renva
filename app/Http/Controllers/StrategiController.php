<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\EnsuresInstitutionRecord;
use App\Models\Misi;
use App\Models\Strategi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StrategiController extends Controller
{
    use EnsuresInstitutionRecord;

    public function store(Request $request, Misi $misi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertMisi($request, $misi);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('strategis', 'kode')->where('misi_id', $misi->id)],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $misi->strategis()->create($data);

        return back()->with('success', 'Strategi ditambahkan.');
    }

    public function update(Request $request, Strategi $strategi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertStrategi($request, $strategi);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('strategis', 'kode')->where('misi_id', $strategi->misi_id)->ignore($strategi->id)],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $strategi->update($data);

        return back()->with('success', 'Strategi diperbarui.');
    }

    public function destroy(Request $request, Strategi $strategi): RedirectResponse
    {
        $this->abortUnlessAdmin($request);
        $this->assertStrategi($request, $strategi);
        $strategi->delete();

        return back()->with('success', 'Strategi dihapus.');
    }
}
