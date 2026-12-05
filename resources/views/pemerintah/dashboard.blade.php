@extends('layouts.pemerintah')

@section('title', 'Dashboard Pemerintah')
@section('navbar-title', 'Dashboard')

@section('content')

<div class="page-heading">
    <h1>Dashboard Monitoring</h1>
    <p>Pantau perkembangan UMKM, inovasi, dan kolaborasi dalam platform MitraUMKM.</p>
</div>

{{-- ===================== RINGKASAN PLATFORM ===================== --}}
<div class="section-heading">
    <div>
        <h2>Ringkasan Platform</h2>
        <p>Gambaran umum aktivitas MitraUMKM.</p>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Total UMKM</span>
                <div class="stat-icon"><i class="bi bi-shop"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($totalUmkm, 0, ',', '.') }}</h3>
            <p class="stat-description">
                {{ $umkmTerverifikasi }} terverifikasi &middot; {{ $umkmMenunggu }} menunggu verifikasi.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Inovasi</span>
                <div class="stat-icon"><i class="bi bi-lightbulb"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($totalInovasi, 0, ',', '.') }}</h3>
            <p class="stat-description">
                {{ $inovasiPerStatus['Berjalan'] ?? 0 }} berjalan &middot;
                {{ $inovasiPerStatus['Selesai'] ?? 0 }} selesai &middot;
                {{ $inovasiPerStatus['Rencana'] ?? 0 }} rencana.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Kolaborasi Berjalan</span>
                <div class="stat-icon"><i class="bi bi-people"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($kolaborasiBerjalan, 0, ',', '.') }}</h3>
            <p class="stat-description">
                Kerja sama UMKM dan investor yang sudah disetujui pemerintah.
            </p>
        </div>
    </div>

</div>

{{-- ===================== AKTIVITAS KOLABORASI ===================== --}}
<div class="section-heading" style="margin-top: 28px;">
    <div>
        <h2>Aktivitas Kolaborasi</h2>
        <p>Tahapan penawaran pendanaan dari investor hingga disetujui pemerintah.</p>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-3 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Penawaran Masuk</span>
                <div class="stat-icon"><i class="bi bi-inbox"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($penawaranMasuk, 0, ',', '.') }}</h3>
            <p class="stat-description">Menunggu dipilih UMKM.</p>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Menunggu Tinjauan</span>
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($menungguTinjauan, 0, ',', '.') }}</h3>
            <p class="stat-description">UMKM sudah memilih, menunggu tinjauan pemerintah.</p>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Disetujui</span>
                <div class="stat-icon"><i class="bi bi-patch-check"></i></div>
            </div>
            <h3 class="stat-value">{{ number_format($kolaborasiBerjalan, 0, ',', '.') }}</h3>
            <p class="stat-description">Kolaborasi yang telah berjalan.</p>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="dashboard-card stat-card">
            <div class="stat-top">
                <span class="stat-label">Dana Disepakati</span>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
            <h3 class="stat-value" title="Rp {{ number_format($danaDisepakati, 0, ',', '.') }}">{{ $danaRingkas }}</h3>
            <p class="stat-description">Total dana pada kolaborasi yang disetujui.</p>
        </div>
    </div>

</div>

{{-- Distribusi status penawaran --}}
<div class="dashboard-card" style="margin-top: 16px; padding: 20px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong style="font-size: 13px;">Distribusi Status Penawaran</strong>
        <span class="text-muted" style="font-size: 12px;">{{ number_format($totalPenawaran, 0, ',', '.') }} penawaran</span>
    </div>

    @if($totalPenawaran > 0)
        @php
            $warna = [
                'menunggu'             => '#b9c3d1',
                'dipilih_umkm'         => '#6ea3e6',
                'menunggu_pemerintah'  => '#f0b85a',
                'disetujui_pemerintah' => '#4fb37a',
                'tidak_dipilih'        => '#d6dbe3',
            ];
            $meta = \App\Models\PenawaranPendanaan::statusMeta();
        @endphp
        <div class="d-flex" style="height: 12px; border-radius: 999px; overflow: hidden; background: #eef1f5;">
            @foreach($ringkasan as $status => $data)
                @if($data['jumlah'] > 0)
                    <div title="{{ $meta[$status]['label'] }}: {{ $data['jumlah'] }}"
                         style="width: {{ $data['jumlah'] / $totalPenawaran * 100 }}%; background: {{ $warna[$status] ?? '#ccc' }};"></div>
                @endif
            @endforeach
        </div>
        <div class="d-flex flex-wrap gap-3 mt-3" style="font-size: 11px; color: #5f6e82;">
            @foreach($ringkasan as $status => $data)
                @if($data['jumlah'] > 0)
                    <span>
                        <i class="bi bi-circle-fill" style="color: {{ $warna[$status] ?? '#ccc' }}; font-size: 8px;"></i>
                        {{ $meta[$status]['label'] }} ({{ $data['jumlah'] }})
                    </span>
                @endif
            @endforeach
        </div>
    @else
        <p class="text-muted mb-0" style="font-size: 12px;">Belum ada penawaran pendanaan dari investor.</p>
    @endif
</div>

{{-- ===================== INOVASI TERBARU ===================== --}}
<div class="dashboard-card table-card">
    <div class="table-card-header">
        <div>
            <h2>Inovasi Terbaru</h2>
            <p>Pantau inovasi yang baru didaftarkan oleh UMKM.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Nama Inovasi</th>
                    <th>Nama UMKM</th>
                    <th>Kategori</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($inovasiTerbaru as $inovasi)
                    <tr>
                        <td>{{ $inovasi->nama_inovasi }}</td>
                        <td>{{ $inovasi->umkm->nama_usaha ?? '-' }}</td>
                        <td>{{ $inovasi->kategori }}</td>
                        <td>
                            <span class="status-badge {{ $inovasi->status === 'Selesai' ? '' : ($inovasi->status === 'Berjalan' ? 'info' : 'muted') }}">
                                {{ $inovasi->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <p>Belum ada data inovasi untuk ditampilkan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== KOLABORASI TERBARU ===================== --}}
<div class="dashboard-card table-card">
    <div class="table-card-header">
        <div>
            <h2>Kolaborasi Terbaru</h2>
            <p>Pantau kerja sama antara UMKM dan investor.</p>
        </div>

        <a href="{{ route('pemerintah.kolaborasi.index') }}" class="btn-dashboard btn-dashboard-outline">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Nama UMKM</th>
                    <th>Nama Investor</th>
                    <th>Nama Inovasi</th>
                    <th>Dana</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kolaborasiTerbaru as $k)
                    <tr>
                        <td>{{ $k->proposal->umkm->nama_usaha ?? '-' }}</td>
                        <td>{{ $k->investor->nama_investor ?? '-' }}</td>
                        <td>{{ $k->proposal->judul ?? '-' }}</td>
                        <td>Rp {{ number_format($k->jumlah_dana, 0, ',', '.') }}</td>
                        <td><span class="status-badge {{ $k->status_badge }}">{{ $k->status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <p>Belum ada data kolaborasi untuk ditampilkan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
