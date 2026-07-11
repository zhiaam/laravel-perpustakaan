@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')
@section('breadcrumb')
<a href="{{ route('anggota.index') }}">Anggota Siswa</a> / Edit Anggota
@endsection

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Edit Anggota</div>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('anggota.update', $anggota) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label for="nis">NIS <span style="color:var(--danger)">*</span></label>
                <input type="text" id="nis" name="nis" value="{{ old('nis', $anggota->nis) }}" required>
                @error('nis')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $anggota->nama) }}" required>
                @error('nama')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $anggota->kelas) }}">
            </div>
            <div class="form-group">
                <label for="telepon">No. Telepon</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $anggota->telepon) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $anggota->alamat) }}</textarea>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Perbarui Anggota
            </button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
