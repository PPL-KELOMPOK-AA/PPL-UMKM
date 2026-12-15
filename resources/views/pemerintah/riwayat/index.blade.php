@extends('layouts.pemerintah')

@section('title', 'Riwayat Aktivitas Kolaborasi')
@section('navbar-title', 'Riwayat Aktivitas')

@section('content')

<div class="page-heading">
    <h1>Riwayat Aktivitas Kolaborasi</h1>
    <p>Jejak seluruh aktivitas kolaborasi UMKM dan investor: penawaran, pilihan UMKM, keputusan pemerintah, hingga progres proyek.</p>
</div>

{{-- RINGKASAN --}}
<div class="row g-3 mb-3">
    <div class="col-md-4 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top"><span class="stat-label">Total Aktivitas</span><div class="stat-icon"><i class="bi bi-clock-history"></i></div></div>
            <h3 class="stat-value">{{ number_format($totalSemua, 0, ',', '.') }}</h3>
            <p class="stat-description">Seluruh aktivitas yang tercatat.</p>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top"><span class="stat-label">7 Hari Terakhir</span><div class="stat-icon"><i class="bi bi-calendar-week"></i></div></div>
            <h3 class="stat-value">{{ number_format($tujuhHari, 0, ',', '.') }}</h3>
            <p class="stat-description">Aktivitas dalam seminggu terakhir.</p>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="dashboard-card stat-card">
            <div class="stat-top"><span class="stat-label">Keputusan Disetujui</span><div class="stat-icon"><i class="bi bi-patch-check"></i></div></div>
            <h3 class="stat-value">{{ number_format($disetujui, 0, ',', '.') }}</h3>
            <p class="stat-description">Kolaborasi yang disetujui pemerintah.</p>
        </div>
    </div>
</div>

{{-- FILTER JENIS --}}
@php $baseQuery = array_filter(['q' => $cari, 'dari' => $dari, 'sampai' => $sampai]); @endphp
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('pemerintah.riwayat.index', $baseQuery) }}"
       class="btn btn-sm {{ $jenis === null ? 'btn-dark' : 'btn-outline-secondary' }}"
       style="border-radius: 999px; font-size: 12px;">Semua ({{ $totalSemua }})</a>
    @foreach($jenisMeta as $key => $meta)
        <a href="{{ route('pemerintah.riwayat.index', $baseQuery + ['jenis' => $key]) }}"
           class="btn btn-sm {{ $jenis === $key ? 'btn-dark' : 'btn-outline-secondary' }}"
           style="border-radius: 999px; font-size: 12px;">
            {{ $meta['label'] }} ({{ $perJenis[$key] ?? 0 }})
        </a>
    @endforeach
</div>

<div class="dashboard-card table-card" style="margin-top: 0;">
    <div class="table-card-header">
        <div>
            <h2>Daftar Aktivitas</h2>
            <p>Diurutkan dari aktivitas terbaru.</p>
        </div>

        <form method="GET" action="{{ route('pemerintah.riwayat.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            @if($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
            <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm" style="width: 140px; border-radius: 10px;" title="Dari tanggal">
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm" style="width: 140px; border-radius: 10px;" title="Sampai tanggal">
            <input type="text" name="q" value="{{ $cari }}" class="form-control form-control-sm"
                   placeholder="Cari UMKM / investor / inovasi" style="min-width: 220px; border-radius: 10px;">
            <button class="btn btn-sm btn-dark" style="border-radius: 10px;"><i class="bi bi-search"></i></button>
            @if($cari || $dari || $sampai)
                <a href="{{ route('pemerintah.riwayat.index', array_filter(['jenis' => $jenis])) }}" class="btn btn-sm btn-light" style="border-radius: 10px;">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktivitas</th>
                    <th>Pelaku</th>
                    <th>UMKM &amp; Investor</th>
                    <th>Inovasi</th>
                    <th>Keterangan</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                    @php $p = $r->penawaran; @endphp
                    <tr>
                        <td style="white-space: nowrap;">
                            {{ $r->created_at ? $r->created_at->translatedFormat('d M Y, H:i') : '-' }}
                            @if($r->perkiraan)<div class="text-muted" style="font-size: 11px;"><em>waktu perkiraan</em></div>@endif
                        </td>
                        <td><span class="status-badge {{ $r->jenis_badge }}"><i class="bi {{ $r->jenis_icon }} me-1"></i>{{ $r->jenis_label }}</span></td>
                        <td>
                            {{ $r->aktor_nama ?? 'Sistem' }}
                            <div class="text-muted text-uppercase" style="font-size: 11px;">{{ $r->aktor_peran }}</div>
                        </td>
                        <td>
                            {{ $p->proposal->umkm->nama_usaha ?? '-' }}
                            <div class="text-muted" style="font-size: 12px;">{{ $p->investor->nama_investor ?? '-' }}</div>
                        </td>
                        <td>{{ $p->proposal->judul ?? '-' }}</td>
                        <td style="max-width: 280px;">{{ \Illuminate\Support\Str::limit($r->keterangan, 90) ?: '-' }}</td>
                        <td>
                            @if($p)
                                <a href="{{ route('pemerintah.kolaborasi.show', $p->id_penawaran) }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; font-size: 12px;">Detail</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <p>Belum ada riwayat aktivitas yang sesuai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($riwayat->hasPages())
        <div class="p-3">{{ $riwayat->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

@endsection
