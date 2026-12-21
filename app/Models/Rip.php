<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rip extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'nama',
        'visi',
        'tahun_mulai',
        'tahun_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
        ];
    }

    public function tahapans(): HasMany
    {
        return $this->hasMany(RipTahapan::class)->orderBy('urutan');
    }

    public function misis(): HasMany
    {
        return $this->hasMany(Misi::class)->orderBy('kode');
    }

    public function arahKebijakans(): HasMany
    {
        return $this->hasMany(ArahKebijakan::class)->orderBy('kode');
    }

    public function proyeksiPendapatans(): HasMany
    {
        return $this->hasMany(RipProyeksiPendapatan::class)->orderBy('tahun_checkpoint');
    }

    public function sumberDanaProyeksis(): HasMany
    {
        return $this->hasMany(RipSumberDanaProyeksi::class)->orderBy('tahun_checkpoint');
    }

    public function alokasiAnggarans(): HasMany
    {
        return $this->hasMany(RipAlokasiAnggaran::class)->orderBy('tahun_checkpoint');
    }

    public function renstras(): HasMany
    {
        return $this->hasMany(Renstra::class);
    }
}
