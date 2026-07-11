@extends('layouts.app')
@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('breadcrumb')
<a href="{{ route('buku.index') }}">Koleksi Buku</a> / Edit Buku
@endsection

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Edit Buku</div>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('buku.update', $buku) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label for="judul">Judul Buku <span style="color:var(--danger)">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                @error('judul')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="pengarang">Pengarang <span style="color:var(--danger)">*</span></label>
                <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" required>
                @error('pengarang')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}">
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit"
                       min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Fiksi','Non-Fiksi','Sains','Matematika','Sejarah','Bahasa','Agama','Teknologi','Ensiklopedia','Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori', $buku->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}">
            </div>
        </div>

        <div class="form-group" style="max-width:200px">
            <label for="stok">Stok <span style="color:var(--danger)">*</span></label>
            <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $buku->stok) }}" required>
            @error('stok')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="flex gap-2 mt-4" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Perbarui Buku
            </button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
