<?php

use App\Models\Institution;
use App\Services\CapaianService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('physical achievement is capped at 100 percent for maximize indicators', function () {
    $service = new CapaianService;

    expect($service->persenCapaian(50, 100))->toBe(50.0)
        ->and($service->persenCapaian(150, 100))->toBe(100.0);
});

test('minimize indicators reverse the achievement formula', function () {
    $service = new CapaianService;

    expect($service->persenCapaian(5, 10, 'minimize'))->toBe(100.0)
        ->and($service->persenCapaian(20, 10, 'minimize'))->toBe(50.0);
});

test('budget absorption can exceed 100 percent', function () {
    $service = new CapaianService;
    $institution = Institution::factory()->create();

    expect($service->persenSerapan(120, 100))->toBe(120.0)
        ->and($service->statusSerapan(120, $institution))->toBe('Melebihi pagu')
        ->and($service->statusFisik(90, $institution))->toBe('Tercapai');
});
