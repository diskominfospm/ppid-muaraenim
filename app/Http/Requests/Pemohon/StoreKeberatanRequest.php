<?php

namespace App\Http\Requests\Pemohon;

use Illuminate\Foundation\Http\FormRequest;

class StoreKeberatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alasan_kasus' => ['required', 'in:tidak_ditanggapi,ditolak_alasan,tidak_sesuai,biaya_tidak_wajar,penyampaian_melampaui_waktu,tidak_memenuhi_permintaan'],
            'uraian_keberatan' => ['required', 'string', 'max:2000'],
        ];
    }
}
