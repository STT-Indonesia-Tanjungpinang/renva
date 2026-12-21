<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RipTahapanMilestone extends Model
{
    protected $fillable = [
        'rip_tahapan_id',
        'tujuan_id',
        'milestone',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function tahapan(): BelongsTo
    {
        return $this->belongsTo(RipTahapan::class, 'rip_tahapan_id');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Tujuan::class);
    }
}
