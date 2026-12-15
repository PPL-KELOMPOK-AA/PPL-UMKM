@extends('layouts.umkm')

@section('title', 'Riwayat Inovasi')
@section('navbar-title', 'Riwayat Inovasi')

@section('content')

<div class="container-fluid px-0">

    {{-- Header Halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-2">Riwayat Inovasi</h4>
        <p class="text-muted mb-0">
            Daftar pengajuan proposal yang telah selesai diproses oleh pemerintah.
        </p>
    </div>

    {{-- Ringkasan Riwayat --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-success bg-opacity-10">
                            <i class="bi bi-check-circle-fill text-success fs-4"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1">Proposal Disetujui</p>
                            <h4 class="fw-bold mb-0">
                                {{ $riwayatProposal->sum(function ($proposal) {
                                    return $proposal->penawaran->where('status', \App\Models\PenawaranPendanaan::STATUS_DISETUJUI)->count();
                                }) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 p-3 bg-danger bg-opacity-10">
                            <i class="bi bi-x-circle-fill text-danger fs-4"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1">Proposal Ditolak</p>
                            <h4 class="fw-bold mb-0">
                                {{ $riwayatProposal->sum(function ($proposal) {
                                    return $proposal->penawaran->where('status', \App\Models\PenawaranPendanaan::STATUS_DITOLAK)->count();
                                }) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Riwayat --}}
    <div class="card-header bg-white border-0 p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-1">Daftar Riwayat Pengajuan</h5>
                <p class="text-muted small mb-0">
                    Menampilkan proposal dengan keputusan akhir pemerintah.
                </p>
            </div>

            <form action="{{ route('umkm.riwayat.index') }}" method="GET">
                <div class="d-flex align-items-center gap-2">
                    <label for="status" class="small fw-semibold text-muted">
                        Filter:
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select form-select-sm"
                        style="min-width: 160px;"
                        onchange="this.form.submit()"
                    >
                        <option value="" {{ empty($status) ? 'selected' : '' }}>
                            Semua Status
                        </option>
                        <option value="disetujui" {{ ($status ?? '') === 'disetujui' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="ditolak" {{ ($status ?? '') === 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>
            </form>

        </div>
    </div>

        <div class="card-body p-4">

            @forelse ($riwayatProposal as $proposal)

                <div class="border rounded-3 p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        <div>
                            <h6 class="fw-bold mb-2">
                                {{ $proposal->judul }}
                            </h6>

                            <div class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                Diajukan:
                                {{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->format('d M Y') }}
                            </div>

                            <div class="text-muted small mt-2">
                                Dana yang diajukan:
                                <strong class="text-dark">
                                    Rp {{ number_format($proposal->dana_dibutuhkan, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                        <div style="min-width: 260px; max-width: 360px;">

                            @foreach ($proposal->penawaran as $penawaran)

                                <div class="border rounded-3 p-3 mb-2">

                                    @if ($penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI)
                                        <span class="badge bg-success mb-2">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Disetujui Pemerintah
                                        </span>
                                    @elseif ($penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DITOLAK)
                                        <span class="badge bg-danger mb-2">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Ditolak Pemerintah
                                        </span>
                                    @endif

                                    <div class="small text-muted mb-2">
                                        Investor:
                                        <strong class="text-dark">
                                            {{ $penawaran->investor->nama_investor ?? 'Tidak tersedia' }}
                                        </strong>
                                    </div>

                                    <div class="small text-muted mb-2">
                                        Dana penawaran:
                                        <strong class="text-dark">
                                            Rp {{ number_format($penawaran->jumlah_dana, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div class="small text-muted mb-2">
                                        Tanggal keputusan:
                                        <strong class="text-dark">
                                            {{ $penawaran->ditinjau_pada ? $penawaran->ditinjau_pada->format('d M Y H:i') : 'Belum tersedia' }}
                                        </strong>
                                    </div>

                                    <div class="small text-muted">
                                        Catatan pemerintah:
                                        <p class="text-dark mb-0 mt-1">
                                            {{ $penawaran->catatan_pemerintah ?: 'Tidak ada catatan.' }}
                                        </p>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-clock-history text-secondary"
                    style="font-size: 48px;"></i>

                    <h5 class="fw-bold mt-3">
                        Belum Ada Riwayat Pengajuan
                    </h5>

                    <p class="text-muted mb-0">
                        Proposal yang telah disetujui atau ditolak pemerintah
                        akan ditampilkan di halaman ini.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    @endsection