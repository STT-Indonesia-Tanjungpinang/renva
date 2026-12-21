<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tujuan extends Model
{
    protected $fillable = [
        'misi_id',
        'kode',
        'nama',
    ];

    public function misi(): BelongsTo
    {
        return $this->belongsTo(Misi::class);
    }

    public function sasarans(): HasMany
    {
        return $this->hasMany(Sasaran::class)->orderBy('kode');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(RipTahapanMilestone::class);
    }
}
