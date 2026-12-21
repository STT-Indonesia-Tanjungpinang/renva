<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RipProyeksiPendapatan extends Model
{
    protected $fillable = [
        'rip_id',
        'tahun_checkpoint',
        'mahasiswa_aktif',
        'ukt_per_semester',
        'ukt_tahunan_per_mhs',
        'pendapatan_ukt',
        'persen_non_ukt',
        'pendapatan_non_ukt',
        'total_pendapatan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_checkpoint' => 'integer',
            'mahasiswa_aktif' => 'integer',
            'ukt_per_semester' => 'decimal:2',
            'ukt_tahunan_per_mhs' => 'decimal:2',
            'pendapatan_ukt' => 'decimal:2',
            'persen_non_ukt' => 'decimal:2',
            'pendapatan_non_ukt' => 'decimal:2',
            'total_pendapatan' => 'decimal:2',
        ];
    }

    public function rip(): BelongsTo
    {
        return $this->belongsTo(Rip::class);
    }
}
