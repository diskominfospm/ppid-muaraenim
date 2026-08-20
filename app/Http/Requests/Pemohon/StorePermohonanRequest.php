<?php

namespace App\Http\Requests\Pemohon;

use Illuminate\Foundation\Http\FormRequest;

class StorePermohonanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rincian_informasi' => ['required', 'string', 'max:2000'],
            'tujuan_penggunaan' => ['required', 'string', 'max:1000'],
            'cara_memperoleh' => ['required', 'in:melihat,salinan_hardcopy,salinan_softcopy'],
            'cara_mengirim' => ['required', 'in:ambil_langsung,email,pos,kurir'],
            'opd_tujuan_id' => ['nullable', 'exists:opds,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'rincian_informasi.required' => 'Rincian informasi yang diminta wajib diisi.',
            'tujuan_penggunaan.required' => 'Tujuan penggunaan informasi wajib diisi.',
        ];
    }
}
