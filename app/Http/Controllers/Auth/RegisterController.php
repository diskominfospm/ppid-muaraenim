<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        // Handle file upload KTP
        $ktpPath = null;
        if ($request->hasFile('ktp_file')) {
            $file = $request->file('ktp_file');
            // Validasi MIME real via finfo
            $realMime = $file->getMimeType();
            if (! in_array($realMime, ['image/jpeg', 'image/png', 'application/pdf'])) {
                return back()->withInput()->withErrors(['ktp_file' => 'File KTP tidak valid.']);
            }
            $ktpPath = $file->storeAs(
                'private/ktp',
                Str::uuid() . '.' . $file->getClientOriginalExtension(),
                'local'
            );
        }

        // Handle file upload dokumen legalitas
        $legalitasPath = null;
        if ($request->hasFile('dokumen_legalitas_file')) {
            $file = $request->file('dokumen_legalitas_file');
            $realMime = $file->getMimeType();
            if ($realMime !== 'application/pdf') {
                return back()->withInput()->withErrors(['dokumen_legalitas_file' => 'File legalitas tidak valid.']);
            }
            $legalitasPath = $file->storeAs(
                'private/legalitas',
                Str::uuid() . '.' . $file->getClientOriginalExtension(),
                'local'
            );
        }

        $user = User::create([
            'name' => Str::slug($data['nama_lengkap'], '_'),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'nama_lengkap' => $data['nama_lengkap'],
            'nik' => $data['nik'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat'],
            'pekerjaan' => $data['pekerjaan'],
            'jenis_pemohon' => $data['jenis_pemohon'],
            'ktp_path' => $ktpPath,
            'dokumen_legalitas_path' => $legalitasPath,
        ]);

        $user->assignRole('pemohon');

        Auth::login($user);
        request()->session()->regenerate();

        return redirect('/pemohon')->with('success', 'Registrasi berhasil! Selamat datang.');
    }
}
