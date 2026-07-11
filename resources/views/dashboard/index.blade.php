@extends('layouts.app')
@section('title', 'Beranda')
@section('page-title', 'Beranda')
@section('breadcrumb', 'Dashboard / Ringkasan')

@section('content')
@push('styles')
<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}
.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 22px 24px;
    display: flex;
    align-items: center;
    gap: 18px;
    transition: transform .2s, box-shadow .2s;
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
}
.stat-card.blue::before   { background: linear-gradient(90deg, #6366f1, #8b5cf6); }
.stat-card.green::before  { background: linear-gradient(90deg, #22c55e, #16a34a); }
.stat-card.orange::before { background: linear-gradient(90deg, #f59e0b, #d97706); }
.stat-card.red::before    { background: linear-gradient(90deg, #ef4444, #dc2626); }
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,.3); }
.stat-icon {
    width: 52px; height: 52px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.stat-card.blue   .stat-icon { background: rgba(99,102,241,.15); color: #818cf8; }
.stat-card.green  .stat-icon { background: rgba(34,197,94,.15);  color: #4ade80; }
.stat-card.orange .stat-icon { background: rgba(245,158,11,.15); color: #fbbf24; }
.stat-card.red    .stat-icon { background: rgba(239,68,68,.15);  color: #f87171; }
.stat-value { font-size: 32px; font-weight: 800; line-height: 1; }
.stat-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; }

.dashboard-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
}
@media (max-width: 900px) { .dashboard-grid { grid-template-columns: 1fr; } }

.section-title { font-size: 14px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.section-title i { color: var(--accent-h); }

.status-dot {
    display: inline-block; width: 8px; height: 8px;
    border-radius: 50%; margin-right: 4px;
}
.dot-green  { background: #22c55e; }
.dot-red    { background: #ef4444; }
.dot-orange { background: #f59e0b; }
</style>
@endpush

<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-value">{{ $totalKoleksi }}</div>
            <div class="stat-label">Total Judul Buku</div>
        </div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div>
            <div class="stat-value">{{ $totalAnggota }}</div>
            <div class="stat-label">Total Anggota Siswa</div>
        </div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-arrow-right-arrow-left"></i></div>
        <div>
            <div class="stat-value">{{ $dipinjam }}</div>
            <div class="stat-label">Buku Sedang Dipinjam</div>
        </div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="fas fa-clock-rotate-left"></i></div>
        <div>
            <div class="stat-value">{{ $terlambat }}</div>
            <div class="stat-label">Melewati Tenggat</div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Peminjaman Terbaru -->
    <div class="card">
        <div class="section-title"><i class="fas fa-list-check"></i> Peminjaman Terbaru</div>
        @if($peminjamanTerbaru->isEmpty())
            <div class="empty-state"><i class="fas fa-inbox"></i><p>Belum ada data peminjaman</p></div>
        @else
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Anggota</th><th>Buku</th><th>Tgl Kembali</th><th>Status</th>
                </tr></thead>
                <tbody>
                @foreach($peminjamanTerbaru as $p)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $p->anggota->nama ?? '-' }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">{{ $p->anggota->kelas ?? '' }}</div>
                    </td>
                    <td style="font-size:13px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                        {{ $p->buku->judul ?? '-' }}
                    </td>
                    <td style="font-size:13px">{{ $p->tanggal_kembali->format('d M Y') }}</td>
                    <td>
                        @if($p->status === 'dikembalikan')
                            <span class="badge badge-success"><span class="status-dot dot-green"></span>Kembali</span>
                        @elseif($p->status === 'terlambat')
                            <span class="badge badge-danger"><span class="status-dot dot-red"></span>Terlambat</span>
                        @else
                            <span class="badge badge-warning"><span class="status-dot dot-orange"></span>Dipinjam</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> Lihat Semua
            </a>
        </div>
        @endif
    </div>

    <!-- Akan Terlambat -->
    <div class="card">
        <div class="section-title"><i class="fas fa-triangle-exclamation"></i> Hampir Melewati Tenggat</div>
        @if($akanTerlambat->isEmpty())
            <div class="empty-state" style="padding:30px">
                <i class="fas fa-circle-check" style="color:#22c55e;opacity:1"></i>
                <p style="color:#4ade80;font-size:13px">Tidak ada yang hampir terlambat</p>
            </div>
        @else
            @foreach($akanTerlambat as $p)
            <div style="padding:12px 0; border-bottom: 1px solid var(--border);">
                <div style="font-weight:600;font-size:13px">{{ $p->anggota->nama ?? '-' }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin:2px 0">{{ $p->buku->judul ?? '-' }}</div>
                <span class="badge badge-warning" style="font-size:11px">
                    <i class="fas fa-calendar"></i>
                    {{ $p->tanggal_kembali->format('d M Y') }}
                </span>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
