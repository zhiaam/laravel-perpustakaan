@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('breadcrumb')
<a href="{{ route('buku.index') }}">Koleksi Buku</a> / Tambah Buku
@endsection

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Tambah Buku</div>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label for="judul">Judul Buku <span style="color:var(--danger)">*</span></label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku"
                       value="{{ old('judul') }}" required>
                @error('judul')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="pengarang">Pengarang <span style="color:var(--danger)">*</span></label>
                <input type="text" id="pengarang" name="pengarang" placeholder="Nama pengarang"
                       value="{{ old('pengarang') }}" required>
                @error('pengarang')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit"
                       value="{{ old('penerbit') }}">
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" placeholder="Cth: 2023"
                       min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Fiksi','Non-Fiksi','Sains','Matematika','Sejarah','Bahasa','Agama','Teknologi','Ensiklopedia','Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" placeholder="978-xxx-xxx-xxx"
                       value="{{ old('isbn') }}">
            </div>
        </div>

        <div class="form-group" style="max-width:200px">
            <label for="stok">Stok <span style="color:var(--danger)">*</span></label>
            <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', 1) }}" required>
            @error('stok')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="flex gap-2 mt-4" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Simpan Buku
            </button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
