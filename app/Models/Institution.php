<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'singkatan',
        'logo_path',
        'alamat',
        'telepon',
        'website',
        'warna_primary',
        'warna_secondary',
        'warna_accent',
        'tahun_anggaran_aktif',
        'rip_aktif_id',
        'renstra_aktif_id',
        'fisik_tercapai',
        'fisik_on_track',
        'fisik_perhatian',
        'serapan_baik',
        'serapan_cukup',
        'label_program_penunjang',
    ];

    protected function casts(): array
    {
        return [
            'tahun_anggaran_aktif' => 'integer',
            'fisik_tercapai' => 'integer',
            'fisik_on_track' => 'integer',
            'fisik_perhatian' => 'integer',
            'serapan_baik' => 'integer',
            'serapan_cukup' => 'integer',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function rips(): HasMany
    {
        return $this->hasMany(Rip::class);
    }

    public function renstras(): HasMany
    {
        return $this->hasMany(Renstra::class);
    }

    public function periodes(): HasMany
    {
        return $this->hasMany(Periode::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function sumberDanas(): HasMany
    {
        return $this->hasMany(SumberDana::class);
    }

    public function ikus(): HasMany
    {
        return $this->hasMany(Iku::class);
    }

    public function urusans(): HasMany
    {
        return $this->hasMany(Urusan::class);
    }

    public function subKegiatans(): HasMany
    {
        return $this->hasMany(SubKegiatan::class);
    }

    public function ripAktif(): BelongsTo
    {
        return $this->belongsTo(Rip::class, 'rip_aktif_id');
    }

    public function renstraAktif(): BelongsTo
    {
        return $this->belongsTo(Renstra::class, 'renstra_aktif_id');
    }

    public function displayName(): string
    {
        return $this->nama ?: ($this->singkatan ?: 'Institusi');
    }
}
