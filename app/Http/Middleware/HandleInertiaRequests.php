<?php

namespace App\Http\Middleware;

use App\Models\Institution;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $institution = $user?->institution ?? Institution::query()->first();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
                'roles' => $user?->getRoleNames() ?? [],
                'permissions' => $user?->getAllPermissions()->pluck('name') ?? [],
            ],
            'institution' => $institution ? [
                'id' => $institution->id,
                'nama' => $institution->nama,
                'singkatan' => $institution->singkatan,
                'logo_url' => $institution->logo_path ? asset('storage/'.$institution->logo_path) : null,
                'warna_primary' => $institution->warna_primary,
                'warna_secondary' => $institution->warna_secondary,
                'warna_accent' => $institution->warna_accent,
                'tahun_anggaran_aktif' => $institution->tahun_anggaran_aktif,
                'label_program_penunjang' => $institution->label_program_penunjang,
            ] : null,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
