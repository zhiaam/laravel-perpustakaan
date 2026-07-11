@extends('layouts.app')
@section('title', 'Koleksi Buku')
@section('page-title', 'Koleksi Buku')
@section('breadcrumb', 'Perpustakaan / Koleksi Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Koleksi Buku</div>
            <div class="text-muted mt-4" style="margin-top:4px">Total: {{ $buku->total() }} buku</div>
        </div>
        <div class="flex gap-3 items-center">
            <form method="GET" action="{{ route('buku.index') }}">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input"
                           placeholder="Cari judul / pengarang..." value="{{ request('search') }}">
                </div>
            </form>
            <a href="{{ route('buku.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Buku
            </a>
        </div>
    </div>

    @if($buku->isEmpty())
        <div class="empty-state"><i class="fas fa-book-open"></i><p>Belum ada koleksi buku</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>#</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th>
                <th>Kategori</th><th>Tahun</th><th>Stok</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @foreach($buku as $i => $b)
            <tr>
                <td class="text-muted">{{ $buku->firstItem() + $i }}</td>
                <td>
                    <div style="font-weight:600">{{ $b->judul }}</div>
                    @if($b->isbn)<div class="text-muted" style="font-size:11px">ISBN: {{ $b->isbn }}</div>@endif
                </td>
                <td>{{ $b->pengarang }}</td>
                <td class="text-muted">{{ $b->penerbit ?: '-' }}</td>
                <td>
                    @if($b->kategori)
                    <span class="badge badge-purple">{{ $b->kategori }}</span>
                    @else <span class="text-muted">-</span> @endif
                </td>
                <td class="text-muted">{{ $b->tahun_terbit ?: '-' }}</td>
                <td>
                    <span class="badge {{ $b->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                        {{ $b->stok }}
                    </span>
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('buku.edit', $b) }}" class="btn btn-sm btn-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('buku.destroy', $b) }}" method="POST"
                              onsubmit="return confirm('Hapus buku ini?')">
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
        @if($buku->onFirstPage())
            <span class="page-link disabled"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $buku->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
        @endif
        @foreach($buku->getUrlRange(1, $buku->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $buku->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($buku->hasMorePages())
            <a href="{{ $buku->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
        @else
            <span class="page-link disabled"><i class="fas fa-chevron-right"></i></span>
        @endif
    </div>
    @endif
</div>
@endsection
