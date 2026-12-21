<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rtl extends Model
{
    protected $fillable = [
        'realisasi_id',
        'uraian',
        'penanggung_jawab',
        'target_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_selesai' => 'date',
        ];
    }

    public function realisasi(): BelongsTo
    {
        return $this->belongsTo(Realisasi::class);
    }
}
