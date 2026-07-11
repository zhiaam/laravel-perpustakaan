<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();
        if ($request->search) {
            $query->where('nama', 'like', '%'.$request->search.'%')
                  ->orWhere('nis', 'like', '%'.$request->search.'%')
                  ->orWhere('kelas', 'like', '%'.$request->search.'%');
        }
        $anggota = $query->latest()->paginate(10)->withQueryString();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'     => 'required|string|max:20|unique:anggota,nis',
            'nama'    => 'required|string|max:255',
            'kelas'   => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        Anggota::create($request->all());
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nis'     => 'required|string|max:20|unique:anggota,nis,'.$anggota->id,
            'nama'    => 'required|string|max:255',
            'kelas'   => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        $anggota->update($request->all());
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
