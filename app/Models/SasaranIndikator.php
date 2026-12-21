<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SasaranIndikator extends Pivot
{
    protected $table = 'sasaran_indikator';

    public $incrementing = true;

    protected $fillable = [
        'sasaran_id',
        'iku_id',
        'definisi_operasional',
    ];

    public function sasaran(): BelongsTo
    {
        return $this->belongsTo(Sasaran::class);
    }

    public function iku(): BelongsTo
    {
        return $this->belongsTo(Iku::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(IkuTarget::class);
    }

    public function realisasis(): HasMany
    {
        return $this->hasMany(IkuRealisasi::class);
    }
}
