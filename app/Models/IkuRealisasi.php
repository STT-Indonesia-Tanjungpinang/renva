<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IkuRealisasi extends Model
{
    protected $fillable = [
        'sasaran_indikator_id',
        'tahun',
        'nilai_numerik',
        'nilai_teks',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'nilai_numerik' => 'decimal:2',
        ];
    }

    public function sasaranIndikator(): BelongsTo
    {
        return $this->belongsTo(SasaranIndikator::class);
    }
}
