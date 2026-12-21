<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RealisasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Realisasi::class) ?? false;
    }

    public function rules(): array
    {
        $institutionId = $this->user()?->institution_id;

        return [
            'sub_kegiatan_id' => ['required', Rule::exists('sub_kegiatans', 'id')->where('institution_id', $institutionId)],
            'periode_id' => ['required', Rule::exists('periodes', 'id')->where('institution_id', $institutionId)],
            'realisasi_fisik' => ['required', 'numeric', 'min:0'],
            'realisasi_anggaran' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
        ];
    }
}
