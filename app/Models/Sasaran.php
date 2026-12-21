<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sasaran extends Model
{
    protected $fillable = [
        'tujuan_id',
        'kode',
        'nama',
    ];

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Tujuan::class);
    }

    public function ikus(): BelongsToMany
    {
        return $this->belongsToMany(Iku::class, 'sasaran_indikator')
            ->using(SasaranIndikator::class)
            ->withPivot(['id', 'definisi_operasional'])
            ->withTimestamps();
    }

    public function indikators(): HasMany
    {
        return $this->hasMany(SasaranIndikator::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }
}
