<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemohon\UpdateProfilRequest;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('pemohon.profil', ['user' => auth()->user()]);
    }

    public function update(UpdateProfilRequest $request)
    {
        auth()->user()->update($request->validated());

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
