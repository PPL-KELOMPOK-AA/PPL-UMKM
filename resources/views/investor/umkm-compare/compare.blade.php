@extends('layouts.investor')

@section('title', 'Perbandingan UMKM')
@section('navbar-title', 'Perbandingan UMKM')

@section('content')

<div class="page-heading">
    <h1>Perbandingan UMKM</h1>
    <p>
        Bandingkan profil dan portofolio inovasi dari dua UMKM pilihanmu.
    </p>
</div>

<div class="row g-4">

    @foreach ($umkms as $umkm)

        <div class="col-lg-6">

            <div class="dashboard-card p-3">

                <div class="mb-3 pb-3 border-bottom">
                    <h5 class="fw-semibold mb-1" style="color: #102037;">
                        {{ $umkm->nama_usaha }}
                    </h5>

                    <p class="text-muted small mb-1">
                        {{ $umkm->bidang_usaha ?: 'Bidang usaha belum diisi' }}
                    </p>

                    <p class="text-muted small mb-0">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ $umkm->alamat ?: 'Alamat belum diisi' }}
                    </p>
                </div>

                <h6 class="fw-semibold mb-3" style="color: #102037;">
                    Portofolio Inovasi
                    <span class="text-muted fw-normal small">
                        ({{ $inovasis->get($umkm->id_UMKM, collect())->count() }} inovasi)
                    </span>
                </h6>

                <div style="height: 550px; overflow-y: auto; padding-right: 8px;">

                    @forelse ($inovasis->get($umkm->id_UMKM, collect()) as $inovasi)

                        <div class="border rounded-3 p-3 mb-3">

                            @if ($inovasi->gambar)
                                <img
                                    src="{{ asset('storage/' . $inovasi->gambar) }}"
                                    alt="{{ $inovasi->nama_inovasi }}"
                                    class="img-fluid rounded-3 mb-3"
                                    style="width: 100%; height: 170px; object-fit: cover;"
                                >
                            @else
                                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3"
                                     style="height: 130px; background: #eaf1fb; color: #5d80b3;">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif

                            <h6 class="fw-semibold mb-2" style="color: #102037;">
                                {{ $inovasi->nama_inovasi }}
                            </h6>

                            <p class="small text-muted mb-2">
                                <i class="bi bi-tag me-1"></i>
                                {{ $inovasi->kategori ?: 'Kategori belum diisi' }}
                            </p>

                            <p class="small mb-2" style="color: #536176; line-height: 1.7;">
                                {{ $inovasi->deskripsi ?: 'Belum ada deskripsi.' }}
                            </p>

                            <span class="badge rounded-pill bg-primary-subtle text-primary">
                                {{ $inovasi->status ?: 'Status belum diisi' }}
                            </span>

                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <h3>Belum Memiliki Portofolio Inovasi</h3>
                            <p>
                                UMKM ini belum memiliki inovasi yang terdaftar.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    @endforeach

</div>

<div class="mt-4">
    <a href="{{ route('investor.umkm.compare.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Daftar UMKM
    </a>
</div>

@endsection
