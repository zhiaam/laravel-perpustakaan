@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')
@section('breadcrumb')
<a href="{{ route('pengguna.index') }}">Kelola Pengguna</a> / Tambah Pengguna
@endsection

@section('content')
<div class="card" style="max-width:560px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Tambah Pengguna</div>
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('pengguna.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap <span style="color:var(--danger)">*</span></label>
            <input type="text" id="name" name="name" placeholder="Nama pengguna"
                   value="{{ old('name') }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="email">Email <span style="color:var(--danger)">*</span></label>
            <input type="email" id="email" name="email" placeholder="email@contoh.com"
                   value="{{ old('email') }}" required>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="role">Role <span style="color:var(--danger)">*</span></label>
            <select id="role" name="role" required>
                <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin"   {{ old('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Password <span style="color:var(--danger)">*</span></label>
                <input type="password" id="password" name="password" placeholder="Min. 6 karakter" required>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password <span style="color:var(--danger)">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Ulangi password" required>
            </div>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Simpan Pengguna
            </button>
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
