@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')
@section('breadcrumb')
<a href="{{ route('pengguna.index') }}">Kelola Pengguna</a> / Edit Pengguna
@endsection

@section('content')
<div class="card" style="max-width:560px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Edit Pengguna</div>
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('pengguna.update', $pengguna) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="name">Nama Lengkap <span style="color:var(--danger)">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $pengguna->name) }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="email">Email <span style="color:var(--danger)">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="role">Role <span style="color:var(--danger)">*</span></label>
            <select id="role" name="role" required>
                <option value="petugas" {{ old('role', $pengguna->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin"   {{ old('role', $pengguna->role) == 'admin'   ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:18px">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px">
                <i class="fas fa-info-circle"></i> Kosongkan password jika tidak ingin mengubahnya.
            </div>
            <div class="form-row">
                <div class="form-group" style="margin-bottom:0">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" placeholder="Min. 6 karakter">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Perbarui Pengguna
            </button>
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
