<?php

namespace App\Services;

use App\Models\Institution;

class CapaianService
{
    public function persenCapaian(float $realisasi, float $target, string $arah = 'maximize'): float
    {
        if ($target == 0.0) {
            return 0.0;
        }

        if ($arah === 'minimize') {
            if ($realisasi <= 0) {
                return 100.0;
            }

            if ($realisasi <= $target) {
                return 100.0;
            }

            return min(100, round(($target / $realisasi) * 100, 2));
        }

        return min(100, round(($realisasi / $target) * 100, 2));
    }

    public function persenSerapan(float $realisasiAnggaran, ?float $anggaranDisetujui): float
    {
        if (! $anggaranDisetujui || $anggaranDisetujui == 0.0) {
            return 0.0;
        }

        return round(($realisasiAnggaran / $anggaranDisetujui) * 100, 2);
    }

    public function statusFisik(float $persen, Institution $institution): string
    {
        if ($persen >= $institution->fisik_tercapai) {
            return 'Tercapai';
        }

        if ($persen >= $institution->fisik_on_track) {
            return 'On-track';
        }

        if ($persen >= $institution->fisik_perhatian) {
            return 'Perlu perhatian';
        }

        return 'Tertinggal';
    }

    public function statusSerapan(float $persen, Institution $institution): string
    {
        if ($persen > 100) {
            return 'Melebihi pagu';
        }

        if ($persen >= $institution->serapan_baik) {
            return 'Baik';
        }

        if ($persen >= $institution->serapan_cukup) {
            return 'Cukup';
        }

        return 'Rendah';
    }
}
