<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BidangUrusan extends Model
{
    protected $fillable = [
        'urusan_id',
        'kode',
        'nama',
        'keterangan',
    ];

    public function urusan(): BelongsTo
    {
        return $this->belongsTo(Urusan::class);
    }

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'unit_bidang_urusan')->withTimestamps();
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }
}
