<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'renstra_id',
        'sasaran_id',
        'bidang_urusan_id',
        'kode',
        'nama',
        'keterangan',
    ];

    public function renstra(): BelongsTo
    {
        return $this->belongsTo(Renstra::class);
    }

    public function sasaran(): BelongsTo
    {
        return $this->belongsTo(Sasaran::class);
    }

    public function bidangUrusan(): BelongsTo
    {
        return $this->belongsTo(BidangUrusan::class);
    }

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'program_unit')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function ikus(): BelongsToMany
    {
        return $this->belongsToMany(Iku::class, 'program_iku')->withTimestamps();
    }

    public function arahKebijakans(): BelongsToMany
    {
        return $this->belongsToMany(ArahKebijakan::class, 'arah_kebijakan_program')->withTimestamps();
    }

    public function kegiatans(): HasMany
    {
        return $this->hasMany(Kegiatan::class)->orderBy('kode');
    }
}
