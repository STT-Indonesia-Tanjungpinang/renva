<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Misi extends Model
{
    protected $fillable = [
        'rip_id',
        'kode',
        'nama',
    ];

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }

    public function tujuans(): HasMany
    {
        return $this->hasMany(Tujuan::class)->orderBy('kode');
    }

    public function strategis(): HasMany
    {
        return $this->hasMany(Strategi::class)->orderBy('kode');
    }
}
