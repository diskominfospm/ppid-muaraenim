<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'nik' => ['required', 'string', 'size:16', 'unique:users,nik'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'pekerjaan' => ['required', 'string', 'max:255'],
            'jenis_pemohon' => ['required', 'in:perorangan,kelompok,badan_hukum,lsm'],
            'ktp_file' => ['nullable', 'file', 'max:2048', 'mimetypes:image/jpeg,image/png,application/pdf'],
            'dokumen_legalitas_file' => ['nullable', 'file', 'max:5120', 'mimetypes:application/pdf'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.size' => 'NIK harus 16 digit.',
            'password.min' => 'Password minimal 10 karakter.',
            'ktp_file.mimetypes' => 'File KTP harus berformat JPG, PNG, atau PDF.',
            'dokumen_legalitas_file.mimetypes' => 'Dokumen legalitas harus berformat PDF.',
        ];
    }
}
