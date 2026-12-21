<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'tahun',
        'jenis',
        'nama',
        'mulai',
        'selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'mulai' => 'date',
            'selesai' => 'date',
        ];
    }

    public function realisasis(): HasMany
    {
        return $this->hasMany(Realisasi::class);
    }
}
