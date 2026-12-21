<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RipTahapan extends Model
{
    protected $fillable = [
        'rip_id',
        'tahun_mulai',
        'tahun_selesai',
        'periode',
        'tema',
        'target_kelembagaan',
        'status',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(RipTahapanMilestone::class)->orderBy('urutan');
    }

    public function ikuTargets(): HasMany
    {
        return $this->hasMany(IkuTarget::class);
    }
}
