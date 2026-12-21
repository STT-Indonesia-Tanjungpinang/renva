<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ArahKebijakan extends Model
{
    protected $fillable = [
        'rip_id',
        'misi_id',
        'kode',
        'judul',
        'isi',
    ];

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }

    public function misi(): BelongsTo
    {
        return $this->belongsTo(Misi::class);
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'arah_kebijakan_program')->withTimestamps();
    }
}
