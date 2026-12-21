<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IkuTarget extends Model
{
    protected $fillable = [
        'sasaran_indikator_id',
        'rip_tahapan_id',
        'nilai_numerik',
        'nilai_teks',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_numerik' => 'decimal:2',
        ];
    }

    public function sasaranIndikator(): BelongsTo
    {
        return $this->belongsTo(SasaranIndikator::class);
    }

    public function tahapan(): BelongsTo
    {
        return $this->belongsTo(RipTahapan::class, 'rip_tahapan_id');
    }
}
