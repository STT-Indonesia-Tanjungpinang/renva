<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubKegiatan extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'kegiatan_id',
        'unit_id',
        'sumber_dana_id',
        'tahun',
        'nama',
        'indikator',
        'target',
        'volume',
        'satuan',
        'arah_indikator',
        'anggaran_diajukan',
        'anggaran_disetujui',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'target' => 'decimal:2',
            'volume' => 'decimal:2',
            'anggaran_diajukan' => 'decimal:2',
            'anggaran_disetujui' => 'decimal:2',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function sumberDana(): BelongsTo
    {
        return $this->belongsTo(SumberDana::class);
    }

    public function realisasis(): HasMany
    {
        return $this->hasMany(Realisasi::class);
    }

    public function rincians(): HasMany
    {
        return $this->hasMany(Rincian::class);
    }
}
