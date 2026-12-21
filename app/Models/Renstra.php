<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Renstra extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'rip_id',
        'rip_tahapan_id',
        'nama',
        'visi',
        'tahun_mulai',
        'tahun_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
        ];
    }

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }

    public function tahapan(): BelongsTo
    {
        return $this->belongsTo(RipTahapan::class, 'rip_tahapan_id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function misis(): Collection
    {
        return $this->rip?->misis ?? collect();
    }
}
