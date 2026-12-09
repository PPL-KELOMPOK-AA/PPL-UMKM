@extends('layouts.pemerintah')

@section('title', 'Pantau Kolaborasi')
@section('navbar-title', 'Kolaborasi')

@section('content')

<div class="page-heading">
    <h1>Pantau Kolaborasi UMKM &amp; Investor</h1>
    <p>Pantau seluruh penawaran pendanaan, tinjau kesesuaian regulasi, dan putuskan kelayakan kolaborasi.</p>
</div>

{{-- NOTIFIKASI FLASH --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- FILTER STATUS --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('pemerintah.kolaborasi.index', array_filter(['q' => $cari])) }}"
       class="btn btn-sm {{ $filter === null ? 'btn-dark' : 'btn-outline-secondary' }}"
       style="border-radius: 999px; font-size: 12px;">
        Semua ({{ $totalSemua }})
    </a>
    @foreach($statusMeta as $status => $meta)
        <a href="{{ route('pemerintah.kolaborasi.index', array_filter(['status' => $status, 'q' => $cari])) }}"
           class="btn btn-sm {{ $filter === $status ? 'btn-dark' : 'btn-outline-secondary' }}"
           style="border-radius: 999px; font-size: 12px;">
            {{ $meta['label'] }} ({{ $ringkasan[$status]['jumlah'] }})
        </a>
    @endforeach
</div>

<div class="dashboard-card table-card" style="margin-top: 0;">
    <div class="table-card-header">
        <div>
            <h2>Daftar Penawaran &amp; Kolaborasi</h2>
            <p>Diurutkan dari aktivitas terbaru.</p>
        </div>

        <form method="GET" action="{{ route('pemerintah.kolaborasi.index') }}" class="d-flex gap-2">
            @if($filter)
                <input type="hidden" name="status" value="{{ $filter }}">
            @endif
            <input type="text" name="q" value="{{ $cari }}" class="form-control form-control-sm"
                   placeholder="Cari UMKM / investor / inovasi" style="min-width: 240px; border-radius: 10px;">
            <button class="btn btn-sm btn-dark" style="border-radius: 10px;"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Nama UMKM</th>
                    <th>Nama Investor</th>
                    <th>Nama Inovasi</th>
                    <th>Dana</th>
                    <th>Tgl. Penawaran</th>
                    <th>Aktivitas Terakhir</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penawarans as $p)
                    <tr>
                        <td>{{ $p->proposal->umkm->nama_usaha ?? '-' }}</td>
                        <td>{{ $p->investor->nama_investor ?? '-' }}</td>
                        <td>{{ $p->proposal->judul ?? '-' }}</td>
                        <td>Rp {{ number_format($p->jumlah_dana, 0, ',', '.') }}</td>
                        <td>{{ $p->tanggal_penawaran ? $p->tanggal_penawaran->format('d M Y') : '-' }}</td>
                        <td>{{ $p->updated_at ? $p->updated_at->format('d M Y, H:i') : '-' }}</td>
                        <td><span class="status-badge {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                        <td style="text-align: right;">
                            <a href="{{ route('pemerintah.kolaborasi.show', $p->id_penawaran) }}"
                               class="btn-dashboard"
                               style="padding: 7px 14px; font-size: 11px;">
                                <i class="bi bi-clipboard-check"></i> Tinjau
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <p>Tidak ada data kolaborasi yang sesuai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($penawarans->hasPages())
        <div class="p-3">
            {{ $penawarans->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection