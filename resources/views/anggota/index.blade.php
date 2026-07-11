@extends('layouts.app')
@section('title', 'Anggota Siswa')
@section('page-title', 'Anggota Siswa')
@section('breadcrumb', 'Perpustakaan / Anggota Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Anggota Siswa</div>
            <div class="text-muted" style="margin-top:4px">Total: {{ $anggota->total() }} anggota</div>
        </div>
        <div class="flex gap-3 items-center">
            <form method="GET" action="{{ route('anggota.index') }}">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input"
                           placeholder="Cari nama / NIS / kelas..." value="{{ request('search') }}">
                </div>
            </form>
            <a href="{{ route('anggota.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Tambah Anggota
            </a>
        </div>
    </div>

    @if($anggota->isEmpty())
        <div class="empty-state"><i class="fas fa-users"></i><p>Belum ada data anggota</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>#</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th>
                <th>Telepon</th><th>Alamat</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @foreach($anggota as $i => $a)
            <tr>
                <td class="text-muted">{{ $anggota->firstItem() + $i }}</td>
                <td><span class="badge badge-info">{{ $a->nis }}</span></td>
                <td style="font-weight:600">{{ $a->nama }}</td>
                <td>{{ $a->kelas ?: '-' }}</td>
                <td class="text-muted">{{ $a->telepon ?: '-' }}</td>
                <td class="text-muted" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    {{ $a->alamat ?: '-' }}
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('anggota.edit', $a) }}" class="btn btn-sm btn-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('anggota.destroy', $a) }}" method="POST"
                              onsubmit="return confirm('Hapus anggota ini?')">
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
        @if($anggota->onFirstPage())
            <span class="page-link disabled"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $anggota->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
        @endif
        @foreach($anggota->getUrlRange(1, $anggota->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $anggota->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($anggota->hasMorePages())
            <a href="{{ $anggota->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
        @else
            <span class="page-link disabled"><i class="fas fa-chevron-right"></i></span>
        @endif
    </div>
    @endif
</div>
@endsection
