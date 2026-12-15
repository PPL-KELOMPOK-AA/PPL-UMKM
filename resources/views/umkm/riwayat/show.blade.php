@extends('layouts.umkm')

@section('title', 'Detail Riwayat Proposal')
@section('navbar-title', 'Detail Riwayat Proposal')

@section('content')

<div class="container-fluid px-0">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-2">Detail Riwayat Proposal</h4>
            <p class="text-muted mb-0">
                Informasi pengajuan dan hasil keputusan akhir pemerintah.
            </p>
        </div>

        <a href="{{ route('umkm.riwayat.index') }}"
           class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi Proposal --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Informasi Proposal
            </h5>
        </div>

        <div class="card-body px-4 pb-4 pt-0">

            <h5 class="fw-bold mb-3">{{ $proposal->judul }}</h5>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Tanggal Pengajuan
                        </small>
                        <span class="fw-semibold">
                            {{ $proposal->tanggal_pengajuan
                                ? \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->format('d M Y')
                                : '-' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Dana yang Dibutuhkan
                        </small>
                        <span class="fw-semibold">
                            Rp {{ number_format($proposal->dana_dibutuhkan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

            </div>

            <hr>

            <h6 class="fw-bold mb-2">Deskripsi Inovasi</h6>
            <p class="text-muted mb-4" style="white-space: pre-line;">{{ $proposal->deskripsi_inovasi }}</p>

            @if ($proposal->file_proposal)
                <h6 class="fw-bold mb-2">Dokumen Proposal</h6>

                <a href="{{ asset('storage/' . $proposal->file_proposal) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline-primary btn-sm rounded-3">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i>
                    Lihat Dokumen Proposal
                </a>
            @endif

        </div>
    </div>

    {{-- Hasil Keputusan Pemerintah --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check text-primary me-2"></i>
                Hasil Keputusan Pemerintah
            </h5>
        </div>

        <div class="card-body px-4 pt-0 pb-4">

            @forelse ($proposal->penawaran as $penawaran)

                <div class="border rounded-3 p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                        <div>
                            <small class="text-muted d-block mb-1">
                                Investor
                            </small>
                            <h6 class="fw-bold mb-0">
                                {{ $penawaran->investor->nama_investor ?? 'Investor tidak tersedia' }}
                            </h6>
                        </div>

                        @if ($penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Disetujui Pemerintah
                            </span>
                        @elseif ($penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DITOLAK)
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                <i class="bi bi-x-circle-fill me-1"></i>
                                Ditolak Pemerintah
                            </span>
                        @endif

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block mb-1">
                                    Jumlah Penawaran
                                </small>
                                <span class="fw-semibold">
                                    Rp {{ number_format($penawaran->jumlah_dana, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block mb-1">
                                    Tanggal Keputusan
                                </small>
                                <span class="fw-semibold">
                                    {{ $penawaran->ditinjau_pada
                                        ? $penawaran->ditinjau_pada->format('d M Y')
                                        : '-' }}
                                </span>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-2">Catatan Pemerintah</h6>

                    <p class="text-muted mb-0" style="white-space: pre-line;">
                        {{ $penawaran->catatan_pemerintah ?: 'Tidak ada catatan pemerintah.' }}
                    </p>

                </div>

            @empty

                <div class="text-center py-4">
                    <i class="bi bi-inbox text-muted fs-1"></i>
                    <p class="text-muted mt-2 mb-0">
                        Belum ada informasi keputusan final.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection
