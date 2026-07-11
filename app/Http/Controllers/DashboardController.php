<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku     = Buku::sum('stok');
        $totalKoleksi  = Buku::count();
        $totalAnggota  = Anggota::count();
        $dipinjam      = Peminjaman::where('status', 'dipinjam')->count();
        $terlambat     = Peminjaman::where('status', 'dipinjam')
                            ->where('tanggal_kembali', '<', Carbon::today())
                            ->count();

        $peminjamanTerbaru = Peminjaman::with(['anggota', 'buku'])
                                ->latest()
                                ->limit(7)
                                ->get();

        $akanTerlambat = Peminjaman::with(['anggota', 'buku'])
                            ->where('status', 'dipinjam')
                            ->whereBetween('tanggal_kembali', [
                                Carbon::today(),
                                Carbon::today()->addDays(7)
                            ])
                            ->orderBy('tanggal_kembali')
                            ->get();

        return view('dashboard.index', compact(
            'totalBuku', 'totalKoleksi', 'totalAnggota',
            'dipinjam', 'terlambat', 'peminjamanTerbaru', 'akanTerlambat'
        ));
    }
}
