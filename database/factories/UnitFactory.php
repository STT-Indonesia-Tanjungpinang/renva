<?php

namespace Database\Factories;

use App\Models\Institution;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'kode' => strtoupper(fake()->unique()->bothify('U##')),
            'nama' => fake()->words(2, true),
        ];
    }
}
