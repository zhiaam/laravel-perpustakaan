@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Peminjaman Buku')
@section('breadcrumb', 'Perpustakaan / Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Peminjaman</div>
            <div class="text-muted" style="margin-top:4px">Total: {{ $peminjaman->total() }} transaksi</div>
        </div>
        <div class="flex gap-3 items-center" style="flex-wrap:wrap">
            <form method="GET" action="{{ route('peminjaman.index') }}" class="flex gap-2 items-center">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input"
                           placeholder="Cari anggota / buku..." value="{{ request('search') }}">
                </div>
                <select name="status" style="padding:9px 12px;width:auto;border-radius:8px">
                    <option value="">Semua Status</option>
                    <option value="dipinjam"    {{ request('status')=='dipinjam'    ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status')=='dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat"   {{ request('status')=='terlambat'   ? 'selected' : '' }}>Terlambat</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button>
            </form>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Peminjaman
            </a>
        </div>
    </div>

    @if($peminjaman->isEmpty())
        <div class="empty-state"><i class="fas fa-arrow-right-arrow-left"></i><p>Belum ada data peminjaman</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>#</th><th>Anggota</th><th>Buku</th>
                <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @foreach($peminjaman as $i => $p)
            <tr>
                <td class="text-muted">{{ $peminjaman->firstItem() + $i }}</td>
                <td>
                    <div style="font-weight:600;font-size:13px">{{ $p->anggota->nama ?? '-' }}</div>
                    <div class="text-muted" style="font-size:11px">{{ $p->anggota->kelas ?? '' }} &bull; NIS: {{ $p->anggota->nis ?? '' }}</div>
                </td>
                <td style="font-size:13px;max-width:200px">
                    <div style="font-weight:500">{{ $p->buku->judul ?? '-' }}</div>
                    <div class="text-muted" style="font-size:11px">{{ $p->buku->pengarang ?? '' }}</div>
                </td>
                <td class="text-muted" style="font-size:13px">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                <td style="font-size:13px">
                    {{ $p->tanggal_kembali->format('d M Y') }}
                    @if($p->status === 'dipinjam' && $p->tanggal_kembali < now())
                        <div class="text-muted" style="font-size:11px;color:var(--danger)">
                            {{ now()->diffInDays($p->tanggal_kembali) }} hari lewat
                        </div>
                    @endif
                </td>
                <td>
                    @if($p->status === 'dikembalikan')
                        <span class="badge badge-success"><i class="fas fa-check"></i> Kembali</span>
                    @elseif($p->status === 'terlambat')
                        <span class="badge badge-danger"><i class="fas fa-clock"></i> Terlambat</span>
                    @else
                        <span class="badge badge-warning"><i class="fas fa-hourglass-half"></i> Dipinjam</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('peminjaman.edit', $p) }}" class="btn btn-sm btn-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('peminjaman.destroy', $p) }}" method="POST"
                              onsubmit="return confirm('Hapus data peminjaman ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        @if($peminjaman->onFirstPage())
            <span class="page-link disabled"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $peminjaman->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
        @endif
        @foreach($peminjaman->getUrlRange(1, $peminjaman->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $peminjaman->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($peminjaman->hasMorePages())
            <a href="{{ $peminjaman->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
        @else
            <span class="page-link disabled"><i class="fas fa-chevron-right"></i></span>
        @endif
    </div>
    @endif
</div>
@endsection
