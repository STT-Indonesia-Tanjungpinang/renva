<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Realisasi extends Model
{
    protected $fillable = [
        'sub_kegiatan_id',
        'periode_id',
        'realisasi_fisik',
        'persen_capaian',
        'realisasi_anggaran',
        'persen_serapan',
        'status_fisik',
        'status_serapan',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'realisasi_fisik' => 'decimal:2',
            'persen_capaian' => 'decimal:2',
            'realisasi_anggaran' => 'decimal:2',
            'persen_serapan' => 'decimal:2',
        ];
    }

    public function subKegiatan(): BelongsTo
    {
        return $this->belongsTo(SubKegiatan::class);
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function rtls(): HasMany
    {
        return $this->hasMany(Rtl::class);
    }
}
