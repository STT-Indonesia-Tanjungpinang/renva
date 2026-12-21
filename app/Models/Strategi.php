<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Strategi extends Model
{
    protected $table = 'strategis';

    protected $fillable = [
        'misi_id',
        'kode',
        'judul',
        'deskripsi',
    ];

    public function misi(): BelongsTo
    {
        return $this->belongsTo(Misi::class);
    }
}
