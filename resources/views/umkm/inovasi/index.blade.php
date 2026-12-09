@extends('layouts.umkm')

@section('title', 'Inovasi Saya')
@section('navbar-title', 'Inovasi Saya')

@section('content')

<div class="page-heading">
    <h1>Inovasi Saya</h1>
    <p>Kelola portofolio inovasi, proyek kolaborasi yang disetujui pemerintah, dan pantau penawaran dari investor.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- TAB NAVIGASI --}}
<ul class="nav nav-tabs mb-4" id="inovasiTab" role="tablist">

    <li class="nav-item" role="presentation">
        <button class="nav-link active"
            id="katalog-tab"
            data-bs-toggle="tab"
            data-bs-target="#katalog"
            type="button"
            role="tab">
            <i class="bi bi-lightbulb"></i>
            Katalog Inovasi
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link"
            id="penawaran-tab"
            data-bs-toggle="tab"
            data-bs-target="#penawaran"
            type="button"
            role="tab">
            <i class="bi bi-handshake"></i>
            Penawaran Investor
        </button>
    </li>

</ul>

{{-- ISI TAB --}}
<div class="tab-content" id="inovasiTabContent">

    {{-- TAB KATALOG INOVASI --}}
    <div class="tab-pane fade show active"
        id="katalog"
        role="tabpanel">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-semibold mb-1">Portofolio &amp; Proyek Inovasi</h5>
                <p class="text-muted small mb-0">
                    {{ $inovasis->count() }} inovasi terdaftar
                </p>
            </div>

            <a href="{{ route('umkm.inovasi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Portofolio
            </a>
        </div>

        <div class="row g-4">

            @forelse ($inovasis as $inovasi)
            @php
                $isProyekProposal = !empty($inovasi->id_proposal) && $inovasi->proposal;
                $ringkasan = $isProyekProposal ? $inovasi->proposal->ringkasanProgresChecklist() : null;
                $penawaranSetuju = $isProyekProposal ? $inovasi->proposal->penawaranDisetujui : null;
            @endphp

            <div class="col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">

                    @if ($inovasi->gambar)
                    <img
                        src="{{ asset('storage/' . $inovasi->gambar) }}"
                        class="card-img-top"
                        alt="{{ $inovasi->nama_inovasi }}"
                        style="height: 200px; object-fit: cover;">
                    @elseif ($isProyekProposal)
                    <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center"
                        style="height: 140px; background: linear-gradient(135deg, #102037 0%, #243f65 100%); color: #fff;">
                        <i class="bi bi-kanban" style="font-size: 34px; color: #dce8fa;"></i>
                        <span class="badge mt-2 px-3 py-1" style="background: rgba(255,255,255,0.16); color: #eaf1fb; font-size: 11px;">
                            Proyek Proposal Disetujui Pemerintah
                        </span>
                    </div>
                    @else
                    <div class="bg-light d-flex align-items-center justify-content-center"
                        style="height: 200px;">
                        <i class="bi bi-image text-secondary"
                            style="font-size: 45px;"></i>
                    </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge bg-light text-primary border">
                                {{ $inovasi->kategori }}
                            </span>

                            <span class="badge
                                    {{ $inovasi->status == 'Selesai' ? 'bg-success' : ($inovasi->status == 'Berjalan' ? 'bg-primary' : 'bg-warning text-dark') }}">
                                {{ $inovasi->status }}
                            </span>
                        </div>

                        <h5 class="card-title fw-semibold mb-2">
                            @if ($isProyekProposal)
                                <a href="{{ route('umkm.inovasi.checklist', $inovasi->id_inovasi) }}"
                                   class="text-decoration-none stretched-link"
                                   style="color: var(--navy);">
                                    {{ $inovasi->nama_inovasi }}
                                </a>
                            @else
                                {{ $inovasi->nama_inovasi }}
                            @endif
                        </h5>

                        <p class="card-text text-muted small mb-3">
                            {{ \Illuminate\Support\Str::limit($inovasi->deskripsi, 130) }}
                        </p>

                        @if ($isProyekProposal)
                            <div class="mt-auto pt-2 border-top" style="font-size: 12px;">
                                @if ($penawaranSetuju)
                                    <div class="d-flex justify-content-between text-muted mb-1">
                                        <span>Investor:</span>
                                        <strong class="text-dark">{{ $penawaranSetuju->investor->nama_investor ?? '-' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between text-muted mb-2">
                                        <span>Dana Disepakati:</span>
                                        <strong class="text-success">Rp {{ number_format($penawaranSetuju->jumlah_dana, 0, ',', '.') }}</strong>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Progres Checklist Program</span>
                                    <strong style="color: var(--navy);">{{ $ringkasan['persentase'] }}%</strong>
                                </div>
                                <div class="progress mb-1" style="height: 8px; border-radius: 99px;">
                                    <div class="progress-bar {{ $ringkasan['persentase'] === 100 ? 'bg-success' : '' }}"
                                         style="width: {{ $ringkasan['persentase'] }}%; {{ $ringkasan['persentase'] < 100 ? 'background: var(--navy);' : '' }}"></div>
                                </div>
                                <small class="text-muted">
                                    {{ $ringkasan['total_pekerjaan'] }} Pekerjaan &bull; {{ $ringkasan['unit_selesai'] }}/{{ $ringkasan['total_unit'] }} Item Selesai
                                </small>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-white border-0 pt-0 pb-3" style="position: relative; z-index: 2;">
                        @if ($isProyekProposal)
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('umkm.inovasi.checklist', $inovasi->id_inovasi) }}"
                                   class="btn btn-sm btn-primary flex-grow-1">
                                    <i class="bi bi-check2-square me-1"></i> Checklist Program
                                </a>
                                <a href="{{ route('umkm.infografis.index') }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-bar-chart-line me-1"></i> Infografis
                                </a>
                            </div>
                        @else
                            <div class="d-flex gap-2">
                                <a href="{{ route('umkm.inovasi.edit', $inovasi->id_inovasi) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form action="{{ route('umkm.inovasi.destroy', $inovasi->id_inovasi) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus inovasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            @empty

            <div class="col-12">
                <div class="bg-white rounded-3 border p-5 text-center">
                    <i class="bi bi-folder2-open text-secondary"
                        style="font-size: 45px;"></i>

                    <h5 class="mt-3">Belum Ada Inovasi</h5>

                    <p class="text-muted mb-0">
                        Portofolio inovasimu belum tersedia.
                        Tambahkan portofolio atau ajukan proposal hingga disetujui pemerintah agar muncul di sini.
                    </p>
                </div>
            </div>

            @endforelse

        </div>

    </div>

    {{-- TAB PENAWARAN INVESTOR --}}
    <div class="tab-pane fade"
        id="penawaran"
        role="tabpanel">

        <div class="bg-white rounded-3 border p-4">

            <h5 class="mb-3">
                <i class="bi bi-handshake me-2"></i>
                Penawaran Investor
            </h5>

            @forelse ($proposals as $proposal)

            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                        <h6 class="mb-1">
                            {{ $proposal->judul }}
                        </h6>

                        <small class="text-muted">
                            Tanggal pengajuan:
                            {{ $proposal->tanggal_pengajuan }}
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        {{ $proposal->jumlah_penawaran }} Penawaran
                    </span>

                </div>

                <hr>

                <div class="d-flex gap-2 flex-wrap">

                    <button
                        class="btn btn-outline-primary btn-sm"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#penawar-{{ $proposal->id_proposal }}">

                        <i class="bi bi-eye me-1"></i>
                        Lihat Penawar

                    </button>

                    @if ($proposal->jumlah_penawaran > 0)
                    <a href="{{ route('umkm.penawaran.pilih', $proposal->id_proposal) }}"
                        class="btn btn-primary btn-sm">

                        <i class="bi bi-check-circle me-1"></i>
                        Pilih Penawaran

                    </a>
                    @endif

                </div>

                <div class="collapse mt-3"
                    id="penawar-{{ $proposal->id_proposal }}">

                    @php
                    $daftarPenawar = $penawarans->get($proposal->id_proposal, collect());
                    @endphp

                    @forelse ($daftarPenawar as $penawaran)

                    <div class="border rounded-3 p-3 mb-2">

                        <h6 class="mb-2">
                            {{ $penawaran->nama_investor }}
                        </h6>

                        <p class="mb-1">
                            <strong>Jumlah dana:</strong>
                            Rp {{ number_format($penawaran->jumlah_dana, 0, ',', '.') }}
                        </p>

                        <p class="mb-1">
                            <strong>Tanggal penawaran:</strong>
                            {{ $penawaran->tanggal_penawaran }}
                        </p>

                        <p class="mb-2">
                            <strong>Persyaratan:</strong>
                            {{ $penawaran->persyaratan }}
                        </p>

                        <strong>Status:</strong>

                        @if ($penawaran->status === 'menunggu_pemerintah')
                        <span class="badge bg-info text-dark">
                            Menunggu Tinjauan Pemerintah
                        </span>

                        @elseif ($penawaran->status === 'tidak_dipilih')
                        <span class="badge bg-secondary">
                            Tidak Dipilih
                        </span>

                        @elseif ($penawaran->status === 'disetujui_pemerintah')
                        <span class="badge bg-success">
                            Disetujui Pemerintah
                        </span>

                        @elseif ($penawaran->status === 'ditolak_pemerintah')
                        <span class="badge bg-danger">
                            Ditolak Pemerintah
                        </span>

                        @elseif ($penawaran->status === 'perlu_revisi' || $penawaran->status === 'revisi_pemerintah')
                        <span class="badge bg-warning text-dark">
                            Perlu Revisi
                        </span>

                        @elseif ($penawaran->status === 'diterima')
                        <span class="badge bg-success">Diterima</span>

                        @elseif ($penawaran->status === 'ditolak')
                        <span class="badge bg-danger">Ditolak</span>

                        @else
                        <span class="badge bg-warning text-dark">Menunggu</span>
                        @endif

                    </div>

                    @empty

                    <p class="text-muted mb-0">
                        Belum ada investor yang mengajukan penawaran.
                    </p>

                    @endforelse

                </div>

            </div>

            @empty

            <div class="text-center py-5">
                <i class="bi bi-inbox text-secondary"
                    style="font-size: 45px;"></i>

                <h6 class="mt-3">Belum Ada Proposal</h6>

                <p class="text-muted mb-0">
                    Proposal yang kamu ajukan akan muncul di sini
                    ketika tersedia.
                </p>
            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
