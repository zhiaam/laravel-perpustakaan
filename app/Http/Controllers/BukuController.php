<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%')
                  ->orWhere('pengarang', 'like', '%'.$request->search.'%')
                  ->orWhere('kategori', 'like', '%'.$request->search.'%');
        }
        $buku = $query->latest()->paginate(10)->withQueryString();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'pengarang'   => 'required|string|max:255',
            'penerbit'    => 'nullable|string|max:255',
            'tahun_terbit'=> 'nullable|digits:4|integer',
            'kategori'    => 'nullable|string|max:100',
            'isbn'        => 'nullable|string|max:50',
            'stok'        => 'required|integer|min:0',
        ]);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'pengarang'   => 'required|string|max:255',
            'penerbit'    => 'nullable|string|max:255',
            'tahun_terbit'=> 'nullable|digits:4|integer',
            'kategori'    => 'nullable|string|max:100',
            'isbn'        => 'nullable|string|max:50',
            'stok'        => 'required|integer|min:0',
        ]);

        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
