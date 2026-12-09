
@extends('layouts.umkm')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Infografis Progres Proyek</h4>
        <p class="text-muted mb-0">
            Informasi target, pencapaian, dan perkembangan proyek.
        </p>
    </div>

    @forelse ($proposals as $proposal)
        @php
            $pekerjaan = $proposal->detailPekerjaan;

            $selesai = $pekerjaan->where('status', 'selesai');
            $berlangsung = $pekerjaan->where('status', 'berlangsung');
            $belumDikerjakan = $pekerjaan->where('status', 'belum_dikerjakan');

            $totalPekerjaan = $pekerjaan->count();
            $totalSelesai = $selesai->count();

            $persentase = $totalPekerjaan > 0
                ? round(($totalSelesai / $totalPekerjaan) * 100)
                : 0;
        @endphp

        {{-- Identitas Proyek --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Identitas Proyek</h5>

                <h5 class="fw-semibold">
                    {{ $proposal->judul }}
                </h5>

                <p class="text-muted">
                    {{ $proposal->deskripsi_inovasi }}
                </p>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Nama UMKM</small>
                        <div class="fw-semibold">
                            {{ $proposal->umkm->nama_usaha ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Dana Dibutuhkan</small>
                        <div class="fw-semibold">
                            Rp {{ number_format($proposal->dana_dibutuhkan, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Target dan Pencapaian --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Target dan Pencapaian</h5>

                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="fw-bold text-primary">
                            {{ $totalPekerjaan }}
                        </h3>
                        <small class="text-muted">Total Target Pekerjaan</small>
                    </div>

                    <div class="col-6">
                        <h3 class="fw-bold text-success">
                            {{ $totalSelesai }}
                        </h3>
                        <small class="text-muted">Pekerjaan Tercapai</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Persentase Progres --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Persentase Progres Proyek</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Progres keseluruhan</span>
                    <strong>{{ $persentase }}%</strong>
                </div>

                <div class="progress" style="height: 14px;">
                    <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        style="width: {{ $persentase }}%;"
                        aria-valuenow="{{ $persentase }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>

        {{-- Pekerjaan Selesai --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-success mb-3">
                    Pekerjaan Selesai ({{ $selesai->count() }})
                </h5>

                @forelse ($selesai as $item)
                    <div class="border-bottom py-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        {{ $item->nama_pekerjaan }}
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada pekerjaan yang selesai.</p>
                @endforelse
            </div>
        </div>

        {{-- Pekerjaan Berlangsung --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary mb-3">
                    Pekerjaan Sedang Berlangsung ({{ $berlangsung->count() }})
                </h5>

                @forelse ($berlangsung as $item)
                    <div class="border-bottom py-2">
                        <i class="bi bi-arrow-repeat text-primary me-2"></i>
                        {{ $item->nama_pekerjaan }}
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada pekerjaan yang berlangsung.</p>
                @endforelse
            </div>
        </div>

        {{-- Pekerjaan Belum Dikerjakan --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-secondary mb-3">
                    Pekerjaan Belum Dikerjakan ({{ $belumDikerjakan->count() }})
                </h5>

                @forelse ($belumDikerjakan as $item)
                    <div class="border-bottom py-2">
                        <i class="bi bi-circle text-secondary me-2"></i>
                        {{ $item->nama_pekerjaan }}
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada pekerjaan yang belum dikerjakan.</p>
                @endforelse
            </div>
        </div>

    @empty
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-bar-chart-line text-secondary"
                   style="font-size: 3rem;"></i>

                <h5 class="fw-bold mt-3">Belum Ada Proyek Berjalan</h5>

                <p class="text-muted mb-0">
                    Infografis progres akan ditampilkan setelah proposal
                    mendapatkan persetujuan pemerintah.
                </p>
            </div>
        </div>
    @endforelse

</div>
@endsection
