@extends('layouts.umkm')

@section('title', 'Konfirmasi Penawaran')
@section('navbar-title', 'Konfirmasi Penawaran')

@section('content')

<div class="page-heading">
    <h1>Pilih Penawaran Investor</h1>
    <p>Pilih satu penawaran yang paling sesuai untuk proposal usahamu.</p>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-3">{{ $proposal->judul }}</h5>

        <p class="text-muted">
            {{ $proposal->deskripsi_inovasi }}
        </p>

        <p>
            <strong>Dana dibutuhkan:</strong>
            Rp {{ number_format($proposal->dana_dibutuhkan, 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-semibold mb-3">Daftar Penawaran Masuk</h5>

        @if($penawarans->isEmpty())

            <div class="alert alert-info">
                Belum ada penawaran investor yang tersedia untuk proposal ini.
            </div>

        @else

            <form action="{{ route('umkm.penawaran.store', $proposal->id_proposal) }}"
                  method="POST">
                @csrf

                @foreach($penawarans as $penawaran)
                    <label class="d-block border rounded p-3 mb-3"
                           style="cursor: pointer;">

                        <div class="d-flex align-items-start gap-3">
                            <input
                                type="radio"
                                name="id_penawaran"
                                value="{{ $penawaran->id_penawaran }}"
                                required
                                class="form-check-input mt-1"
                            >

                            <div>
                                <h6 class="fw-semibold mb-2">
                                    {{ $penawaran->nama_investor }}
                                </h6>

                                <p class="mb-1">
                                    <strong>Jumlah dana:</strong>
                                    Rp {{ number_format($penawaran->jumlah_dana, 0, ',', '.') }}
                                </p>

                                <p class="mb-1">
                                    <strong>Tanggal:</strong>
                                    {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d-m-Y') }}
                                </p>

                                <p class="mb-0">
                                    <strong>Persyaratan:</strong>
                                    {{ $penawaran->persyaratan }}
                                </p>
                            </div>
                        </div>
                    </label>
                @endforeach

                <div class="alert alert-warning mt-3">
                    Penawaran yang dipilih akan diteruskan untuk ditinjau oleh Pemerintah.
                </div>

                <button type="submit" class="btn btn-primary">
                    Pilih Penawaran Ini
                </button>

                <a href="{{ route('umkm.inovasi.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </form>

        @endif

    </div>
</div>

@endsection