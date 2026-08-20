<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $opds = Opd::orderBy('nama')->paginate(20);

        return view('admin.opd.index', compact('opds'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.opd.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:50|unique:opds,kode',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        Opd::create($data);

        return redirect()->route('admin.opd.index')->with('success', 'OPD berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $this->authorizeAdmin();
        $opd = Opd::findOrFail($id);

        return view('admin.opd.edit', compact('opd'));
    }

    public function update(Request $request, int $id)
    {
        $this->authorizeAdmin();
        $opd = Opd::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:50|unique:opds,kode,' . $id,
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $opd->update($data);

        return redirect()->route('admin.opd.index')->with('success', 'OPD berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->authorizeAdmin();
        Opd::findOrFail($id)->delete();

        return redirect()->route('admin.opd.index')->with('success', 'OPD berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }
    }
}
