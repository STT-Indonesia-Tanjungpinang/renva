<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Urusan extends Model
{
    use BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'kode',
        'nama',
        'keterangan',
    ];

    public function bidangUrusans(): HasMany
    {
        return $this->hasMany(BidangUrusan::class)->orderBy('kode');
    }
}
