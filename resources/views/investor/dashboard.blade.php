@extends('layouts.investor')

@section('title', 'Dashboard Investor')
@section('navbar-title', 'Dashboard')

@section('content')

    <div class="page-heading">
        <h1>Selamat datang kembali!</h1>
        <p>Pantau peluang investasi dan temukan inovasi UMKM yang potensial.</p>
    </div>

@if (empty($investor->dana_tersedia) || $investor->dana_tersedia <= 0)

    <div class="profile-alert">
        <div class="profile-alert-content">
            <div class="alert-icon">
                <i class="bi bi-person-check"></i>
            </div>

            <div>
                <h3>Lengkapi profil investasimu</h3>
                <p>
                    Lengkapi informasi profil agar kamu dapat mengajukan penawaran
                    pendanaan dan menjalin kerja sama dengan UMKM.
                </p>
            </div>
        </div>

        <a href="{{ route('investor.profil') }}" class="btn-dashboard">
            Lengkapi Profil
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

@else

    <div class="profile-alert">
        <div class="profile-alert-content">
            <div class="alert-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <h3>Status Akun: {{ $investor->status_verifikasi ?? 'Belum Diketahui' }}</h3>
                <p>
                    @if (($investor->status_verifikasi ?? '') === 'Menunggu Verifikasi')
                        Profil investasimu sedang menunggu verifikasi dari pemerintah.
                    @elseif (($investor->status_verifikasi ?? '') === 'Terverifikasi')
                        Profil investasimu telah terverifikasi. Kamu dapat melanjutkan aktivitas investasi.
                    @else
                        Silakan periksa informasi profil dan status akunmu.
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('investor.profil') }}" class="btn-dashboard">
            Lihat Akun Saya
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

@endif

    <div class="section-heading">
        <div>
            <h2>Ringkasan Aktivitas</h2>
            <p>Gambaran aktivitas investasi kamu.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-4">
            <div class="dashboard-card stat-card">
                <div class="stat-top">
                    <div class="stat-label">Total Inovasi</div>
                    <div class="stat-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                </div>

                <div class="stat-value">{{ $totalInovasi ?? 0 }}</div>
                <div class="stat-description">
                    Inovasi yang tersedia di platform
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="dashboard-card stat-card">
                <div class="stat-top">
                    <div class="stat-label">Investasi Berjalan</div>
                    <div class="stat-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>

                <div class="stat-value">{{ $investasiBerjalanCount ?? 0 }}</div>
                <div class="stat-description">
                    Kerja sama pendanaan yang sedang berjalan
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="dashboard-card stat-card">
                <div class="stat-top">
                    <div class="stat-label">Penawaran Terbanyak</div>
                    <div class="stat-icon">
                        <i class="bi bi-fire"></i>
                    </div>
                </div>

                <div class="stat-value" @if(!empty($penawaranTerbanyak)) style="font-size: 18px; letter-spacing: -0.3px; line-height: 1.3;" @endif>
                    {{ $penawaranTerbanyak ? \Illuminate\Support\Str::limit($penawaranTerbanyak->judul, 36) : '—' }}
                </div>
                <div class="stat-description">
                    @if(!empty($penawaranTerbanyak))
                        {{ $penawaranTerbanyak->jumlah_penawaran }} penawaran masuk
                    @else
                        Inovasi dengan jumlah penawaran tertinggi
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="dashboard-card table-card">

        <div class="table-card-header">
            <div>
                <h2>Inovasi yang Sedang Berjalan</h2>
                <p>Pantau perkembangan kerja sama pendanaanmu.</p>
            </div>

            <a href="{{ route('investor.penawaran.index') }}" class="btn-dashboard">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Inovasi</th>
                        <th>Pelaku UMKM</th>
                        <th>Nilai Pendanaan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($investasiBerjalan ?? [] as $inv)
                        @php
                            $proposal = $inv->proposal;
                            $ringkasan = $proposal ? $proposal->ringkasanProgresChecklist() : null;
                        @endphp
                        <tr>
                            <td>
                                <div class="project-name">{{ $proposal->judul ?? '-' }}</div>
                                @if ($ringkasan && $ringkasan['total_pekerjaan'] > 0)
                                    <div class="project-category">
                                        Progres: {{ $ringkasan['persentase'] }}% ({{ $ringkasan['unit_selesai'] }}/{{ $ringkasan['total_unit'] }} item selesai)
                                    </div>
                                @else
                                    <div class="project-category">Menunggu checklist program dari UMKM</div>
                                @endif
                            </td>
                            <td>{{ $proposal->umkm->nama_usaha ?? '-' }}</td>
                            <td class="fw-semibold" style="color: var(--navy);">
                                Rp {{ number_format($inv->jumlah_dana, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="status-badge">Berjalan</span>
                            </td>
                            <td class="text-end">
                                @if ($proposal)
                                    <a href="{{ route('investor.infografis.show', $proposal->id_proposal) }}"
                                       class="btn-dashboard"
                                       style="padding: 7px 13px; font-size: 11px;">
                                        <i class="bi bi-bar-chart-line"></i> Lihat Progres
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-folder2-open"></i>
                                    <h3>Belum ada investasi berjalan</h3>
                                    <p>
                                        Kerja sama pendanaan yang sudah berjalan
                                        akan ditampilkan di bagian ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
