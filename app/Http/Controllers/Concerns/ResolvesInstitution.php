<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Institution;
use Illuminate\Http\Request;

trait ResolvesInstitution
{
    protected function institution(Request $request): Institution
    {
        $institution = $request->user()?->institution;

        abort_unless($institution, 403, 'Pengguna belum terhubung ke institusi.');

        return $institution;
    }
}
