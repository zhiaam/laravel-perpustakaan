@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')
@section('breadcrumb')
<a href="{{ route('peminjaman.index') }}">Peminjaman</a> / Edit Peminjaman
@endsection

@section('content')
<div class="card" style="max-width:680px">
    <div class="card-header" style="margin-bottom:24px">
        <div class="card-title">Form Edit Peminjaman</div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="anggota_id">Anggota Siswa <span style="color:var(--danger)">*</span></label>
            <select id="anggota_id" name="anggota_id" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggota as $a)
                <option value="{{ $a->id }}" {{ old('anggota_id', $peminjaman->anggota_id) == $a->id ? 'selected' : '' }}>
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
                <option value="{{ $b->id }}" {{ old('buku_id', $peminjaman->buku_id) == $b->id ? 'selected' : '' }}>
                    {{ $b->judul }} — {{ $b->pengarang }}
                </option>
                @endforeach
            </select>
            @error('buku_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam <span style="color:var(--danger)">*</span></label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                       value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->format('Y-m-d')) }}" required>
                @error('tanggal_pinjam')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali <span style="color:var(--danger)">*</span></label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                       value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali->format('Y-m-d')) }}" required>
                @error('tanggal_kembali')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <label for="status">Status <span style="color:var(--danger)">*</span></label>
            <select id="status" name="status" required onchange="toggleReturnDate(this.value)">
                <option value="dipinjam"     {{ old('status', $peminjaman->status) == 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="terlambat"    {{ old('status', $peminjaman->status) == 'terlambat'    ? 'selected' : '' }}>Terlambat</option>
            </select>
        </div>

        <div class="form-group" id="return-date-group"
             style="{{ old('status', $peminjaman->status) === 'dikembalikan' ? '' : 'display:none' }}">
            <label for="tanggal_dikembalikan">Tanggal Dikembalikan</label>
            <input type="date" id="tanggal_dikembalikan" name="tanggal_dikembalikan"
                   value="{{ old('tanggal_dikembalikan', optional($peminjaman->tanggal_dikembalikan)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="2">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
        </div>

        <div class="flex gap-2" style="margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> Perbarui Peminjaman
            </button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function toggleReturnDate(val) {
    document.getElementById('return-date-group').style.display =
        val === 'dikembalikan' ? '' : 'none';
}
</script>
@endpush
@endsection
