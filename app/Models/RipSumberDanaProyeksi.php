<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RipSumberDanaProyeksi extends Model
{
    protected $fillable = [
        'rip_id',
        'sumber_dana_id',
        'tahun_checkpoint',
        'persen',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_checkpoint' => 'integer',
            'persen' => 'decimal:2',
        ];
    }

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }

    public function sumberDana(): BelongsTo
    {
        return $this->belongsTo(SumberDana::class);
    }
}
