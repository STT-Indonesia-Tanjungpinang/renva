<?php

use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to the login page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $this->seed(ProductionSeeder::class);

    $user = User::query()->where('email', 'admin@renva.test')->first();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();
});
