<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstitutionUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->user()->institution) ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['nullable', 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'warna_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warna_secondary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'warna_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'tahun_anggaran_aktif' => ['nullable', 'integer', 'min:1900', 'max:2200'],
            'rip_aktif_id' => ['nullable', 'exists:rips,id'],
            'renstra_aktif_id' => ['nullable', 'exists:renstras,id'],
            'fisik_tercapai' => ['required', 'integer', 'min:0', 'max:100'],
            'fisik_on_track' => ['required', 'integer', 'min:0', 'max:100'],
            'fisik_perhatian' => ['required', 'integer', 'min:0', 'max:100'],
            'serapan_baik' => ['required', 'integer', 'min:0', 'max:100'],
            'serapan_cukup' => ['required', 'integer', 'min:0', 'max:100'],
            'label_program_penunjang' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
