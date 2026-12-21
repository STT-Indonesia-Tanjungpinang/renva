<?php

namespace App\Http\Requests;

use App\Models\SubKegiatan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubKegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', SubKegiatan::class) ?? false;
    }

    public function rules(): array
    {
        $institutionId = $this->user()?->institution_id;

        return [
            'kegiatan_id' => ['required', 'exists:kegiatans,id'],
            'unit_id' => ['required', Rule::exists('units', 'id')->where('institution_id', $institutionId)],
            'sumber_dana_id' => ['nullable', Rule::exists('sumber_danas', 'id')->where('institution_id', $institutionId)],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2200'],
            'nama' => ['required', 'string'],
            'indikator' => ['required', 'string', 'max:255'],
            'target' => ['required', 'numeric', 'min:0'],
            'volume' => ['nullable', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'arah_indikator' => ['required', Rule::in(['maximize', 'minimize'])],
            'anggaran_diajukan' => ['required', 'numeric', 'min:0'],
            'anggaran_disetujui' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['draft', 'diajukan', 'disetujui'])],
        ];
    }
}
