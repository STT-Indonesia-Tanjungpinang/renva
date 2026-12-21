<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Iku extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'kode',
        'nama',
        'satuan',
        'arah',
        'sumber',
        'referensi',
    ];

    public function sasarans(): BelongsToMany
    {
        return $this->belongsToMany(Sasaran::class, 'sasaran_indikator')
            ->using(SasaranIndikator::class)
            ->withPivot(['id', 'definisi_operasional'])
            ->withTimestamps();
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'program_iku')->withTimestamps();
    }
}
