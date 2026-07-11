<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);

        if ($request->search) {
            $query->whereHas('anggota', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'))
                  ->orWhereHas('buku', fn($q) => $q->where('judul', 'like', '%'.$request->search.'%'));
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Auto update status terlambat
        Peminjaman::where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $peminjaman = $query->latest()->paginate(10)->withQueryString();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
        $buku    = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        return view('peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id'     => 'required|exists:anggota,id',
            'buku_id'        => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan'     => 'nullable|string',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->withErrors(['buku_id' => 'Stok buku tidak tersedia.'])->withInput();
        }

        Peminjaman::create(array_merge($request->all(), ['status' => 'dipinjam']));
        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $anggota = Anggota::orderBy('nama')->get();
        $buku    = Buku::orderBy('judul')->get();
        return view('peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'anggota_id'          => 'required|exists:anggota,id',
            'buku_id'             => 'required|exists:buku,id',
            'tanggal_pinjam'      => 'required|date',
            'tanggal_kembali'     => 'required|date|after_or_equal:tanggal_pinjam',
            'status'              => 'required|in:dipinjam,dikembalikan,terlambat',
            'tanggal_dikembalikan'=> 'nullable|date',
            'keterangan'          => 'nullable|string',
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $request->status;

        // Kembalikan stok jika status berubah ke dikembalikan
        if ($oldStatus !== 'dikembalikan' && $newStatus === 'dikembalikan') {
            $peminjaman->buku->increment('stok');
            if (!$request->tanggal_dikembalikan) {
                $request->merge(['tanggal_dikembalikan' => Carbon::today()->toDateString()]);
            }
        }
        // Kurangi stok jika status dikembalikan ke dipinjam
        if ($oldStatus === 'dikembalikan' && $newStatus !== 'dikembalikan') {
            $peminjaman->buku->decrement('stok');
        }

        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam' || $peminjaman->status === 'terlambat') {
            $peminjaman->buku->increment('stok');
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
