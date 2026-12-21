<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInstitution;
use App\Models\SumberDana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SumberDanaController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request): Response
    {
        abort_unless($request->user()->hasRole('super-admin') || $request->user()->canViewAllUnits(), 403);

        return Inertia::render('master/SumberDana', [
            'items' => SumberDana::query()->orderBy('kode')->get(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);
        $institution = $this->institution($request);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('sumber_danas', 'kode')->where('institution_id', $institution->id)],
            'nama' => ['required', 'string', 'max:255'],
            'aktif' => ['boolean'],
        ]);

        SumberDana::query()->create($data);

        return back()->with('success', 'Sumber dana disimpan.');
    }

    public function destroy(Request $request, SumberDana $sumberDana): RedirectResponse
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);
        $sumberDana->delete();

        return back()->with('success', 'Sumber dana dihapus.');
    }
}
