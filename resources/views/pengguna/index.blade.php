@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')
@section('breadcrumb', 'Pengaturan / Kelola Pengguna')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Akun Pengguna</div>
            <div class="text-muted" style="margin-top:4px">Total: {{ $pengguna->total() }} pengguna</div>
        </div>
        <div class="flex gap-3 items-center">
            <form method="GET" action="{{ route('pengguna.index') }}">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input"
                           placeholder="Cari nama / email..." value="{{ request('search') }}">
                </div>
            </form>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Tambah Pengguna
            </a>
        </div>
    </div>

    @if($pengguna->isEmpty())
        <div class="empty-state"><i class="fas fa-user-gear"></i><p>Belum ada pengguna</p></div>
    @else
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @foreach($pengguna as $i => $u)
            <tr>
                <td class="text-muted">{{ $pengguna->firstItem() + $i }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                    display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:600">{{ $u->name }}</span>
                        @if($u->id === auth()->id())
                            <span class="badge badge-info" style="font-size:10px">Anda</span>
                        @endif
                    </div>
                </td>
                <td class="text-muted">{{ $u->email }}</td>
                <td>
                    @if($u->role === 'admin')
                        <span class="badge badge-purple"><i class="fas fa-crown"></i> Admin</span>
                    @else
                        <span class="badge badge-info"><i class="fas fa-user"></i> Petugas</span>
                    @endif
                </td>
                <td class="text-muted" style="font-size:13px">{{ $u->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('pengguna.edit', $u) }}" class="btn btn-sm btn-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('pengguna.destroy', $u) }}" method="POST"
                              onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        @if($pengguna->onFirstPage())
            <span class="page-link disabled"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $pengguna->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
        @endif
        @foreach($pengguna->getUrlRange(1, $pengguna->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-link {{ $page == $pengguna->currentPage() ? 'active' : '' }}">{{ $page }}</a>
        @endforeach
        @if($pengguna->hasMorePages())
            <a href="{{ $pengguna->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
        @else
            <span class="page-link disabled"><i class="fas fa-chevron-right"></i></span>
        @endif
    </div>
    @endif
</div>
@endsection
