<?php

use App\Models\Institution;
use App\Models\Program;
use App\Models\Renstra;
use App\Models\Rip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('production seeder creates roles, placeholder institution, and super admin without planning data', function () {
    $this->seed(ProductionSeeder::class);

    expect(Institution::query()->count())->toBe(1)
        ->and(Institution::query()->first()->nama)->toBeNull()
        ->and(User::query()->where('email', 'admin@renva.test')->exists())->toBeTrue()
        ->and(Unit::query()->count())->toBe(0)
        ->and(Rip::query()->count())->toBe(0)
        ->and(Renstra::query()->count())->toBe(0)
        ->and(Program::query()->count())->toBe(0);

    $admin = User::query()->where('email', 'admin@renva.test')->first();
    expect($admin->hasRole('super-admin'))->toBeTrue();
});
