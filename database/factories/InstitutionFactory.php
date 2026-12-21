<?php

namespace Database\Factories;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Institution>
 */
class InstitutionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->company(),
            'singkatan' => strtoupper(fake()->lexify('???')),
            'warna_primary' => '#1E3A5F',
            'warna_secondary' => '#0F766E',
            'warna_accent' => '#C9A227',
            'fisik_tercapai' => 85,
            'fisik_on_track' => 70,
            'fisik_perhatian' => 55,
            'serapan_baik' => 90,
            'serapan_cukup' => 75,
            'label_program_penunjang' => 'Penunjang Urusan Institusi',
        ];
    }
}
