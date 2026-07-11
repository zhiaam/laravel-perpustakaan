@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')
@section('breadcrumb')
<a href="{{ route('anggota.index') }}">Anggota Siswa</a> / Tambah Anggota
@endsection

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Tambah Anggota</div>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label for="nis">NIS <span style="color:var(--danger)">*</span></label>
                <input type="text" id="nis" name="nis" placeholder="Nomor Induk Siswa"
                       value="{{ old('nis') }}" required>
                @error('nis')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                <input type="text" id="nama" name="nama" placeholder="Nama siswa"
                       value="{{ old('nama') }}" required>
                @error('nama')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" placeholder="Cth: X IPA 1"
                       value="{{ old('kelas') }}">
            </div>
            <div class="form-group">
                <label for="telepon">No. Telepon</label>
                <input type="text" id="telepon" name="telepon" placeholder="08xxxxxxxxxx"
                       value="{{ old('telepon') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap siswa">{{ old('alamat') }}</textarea>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Simpan Anggota
            </button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
