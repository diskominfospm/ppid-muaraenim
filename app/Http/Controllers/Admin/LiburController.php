<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiburNasional;
use Illuminate\Http\Request;

class LiburController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $liburs = LiburNasional::orderBy('tanggal')->paginate(30);

        return view('admin.libur.index', compact('liburs'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.libur.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'tanggal' => 'required|date|unique:libur_nasionals,tanggal',
            'keterangan' => 'required|string|max:255',
        ]);

        LiburNasional::create($data);

        return redirect()->route('admin.libur.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $this->authorizeAdmin();
        $libur = LiburNasional::findOrFail($id);

        return view('admin.libur.edit', compact('libur'));
    }

    public function update(Request $request, int $id)
    {
        $this->authorizeAdmin();
        $libur = LiburNasional::findOrFail($id);

        $data = $request->validate([
            'tanggal' => 'required|date|unique:libur_nasionals,tanggal,' . $id,
            'keterangan' => 'required|string|max:255',
        ]);

        $libur->update($data);

        return redirect()->route('admin.libur.index')->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->authorizeAdmin();
        LiburNasional::findOrFail($id)->delete();

        return redirect()->route('admin.libur.index')->with('success', 'Hari libur berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }
    }
}
