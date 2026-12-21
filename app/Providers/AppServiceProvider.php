<?php

namespace App\Providers;

use App\Models\Institution;
use App\Models\Realisasi;
use App\Models\SubKegiatan;
use App\Models\Unit;
use App\Models\User;
use App\Policies\InstitutionPolicy;
use App\Policies\RealisasiPolicy;
use App\Policies\SubKegiatanPolicy;
use App\Policies\UnitPolicy;
use App\Policies\UserPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();

        Gate::policy(Institution::class, InstitutionPolicy::class);
        Gate::policy(Unit::class, UnitPolicy::class);
        Gate::policy(SubKegiatan::class, SubKegiatanPolicy::class);
        Gate::policy(Realisasi::class, RealisasiPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
