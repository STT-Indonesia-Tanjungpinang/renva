<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PeriodeController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->hasRole('super-admin') || $request->user()->canViewAllUnits(), 403);

        return Inertia::render('master/Periode', [
            'periodes' => Periode::query()->orderByDesc('tahun')->orderBy('mulai')->get(),
            'canManage' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);

        $data = $request->validate([
            'tahun' => ['required', 'integer', 'min:1900', 'max:2200'],
            'jenis' => ['required', Rule::in(['triwulan', 'semester', 'tahunan'])],
            'nama' => ['required', 'string', 'max:255'],
            'mulai' => ['required', 'date'],
            'selesai' => ['required', 'date', 'after_or_equal:mulai'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        Periode::query()->create($data);

        return back()->with('success', 'Periode disimpan.');
    }

    public function destroy(Request $request, Periode $periode): RedirectResponse
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);
        $periode->delete();

        return back()->with('success', 'Periode dihapus.');
    }
}
