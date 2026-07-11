@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman')
@section('breadcrumb')
<a href="{{ route('peminjaman.index') }}">Peminjaman</a> / Tambah Peminjaman
@endsection

@section('content')
<div class="card" style="max-width:680px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Tambah Peminjaman</div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="anggota_id">Anggota Siswa <span style="color:var(--danger)">*</span></label>
            <select id="anggota_id" name="anggota_id" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggota as $a)
                <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                    {{ $a->nama }} — {{ $a->nis }} ({{ $a->kelas }})
                </option>
                @endforeach
            </select>
            @error('anggota_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="buku_id">Buku <span style="color:var(--danger)">*</span></label>
            <select id="buku_id" name="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $b)
                <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                    {{ $b->judul }} — {{ $b->pengarang }} (Stok: {{ $b->stok }})
                </option>
                @endforeach
            </select>
            @error('buku_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam <span style="color:var(--danger)">*</span></label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                @error('tanggal_pinjam')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali <span style="color:var(--danger)">*</span></label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                       value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                @error('tanggal_kembali')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="2" placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Simpan Peminjaman
            </button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
