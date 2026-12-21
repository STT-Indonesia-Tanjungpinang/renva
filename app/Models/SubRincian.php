<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubRincian extends Model
{
    protected $fillable = [
        'rincian_id',
        'kode',
        'nama',
        'nominal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
        ];
    }

    public function rincian(): BelongsTo
    {
        return $this->belongsTo(Rincian::class);
    }
}
