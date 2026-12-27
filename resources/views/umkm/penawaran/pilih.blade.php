@extends('layouts.umkm')

@section('title', 'Pilih Penawaran')
@section('navbar-title', 'Inovasi Saya')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $kebutuhan = max(1, (float) $proposal->dana_dibutuhkan);
    $urut = $penawarans->sortByDesc(fn ($p) => (float) $p->jumlah_dana)->values();
@endphp

@push('styles')
<style>
    .daftar-pilih {
        display: grid;
        gap: 14px;
        margin-top: 18px;
    }

    .pilihan-tawaran {
        display: grid;
        grid-template-columns: 24px minmax(0, 1.1fr) minmax(0, 1fr);
        gap: 14px 18px;
        padding: 20px;
        border: 1px solid var(--kontrol);
        border-radius: 20px;
        cursor: pointer;
    }

    .pilihan-tawaran:hover {
        background: var(--lembut);
    }

    .pilihan-tawaran:has(input:checked) {
        border-color: var(--aksen);
        background: var(--blue-soft);
        box-shadow: inset 0 0 0 1px var(--aksen);
    }

    .pilihan-tawaran .form-check-input {
        margin: 2px 0 0;
    }

    .pilihan-tawaran span {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pilihan-tawaran .investor {
        color: var(--navy);
        font-size: 16px;
        font-weight: 700;
    }

    .pilihan-tawaran small {
        display: block;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 400;
    }

    .pilihan-tawaran .dana {
        color: var(--navy);
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.2;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .pilihan-tawaran .dana small {
        margin-top: 4px;
        letter-spacing: 0;
    }

    .pilihan-tawaran .syarat {
        grid-column: 2 / -1;
        padding-top: 14px;
        border-top: 1px solid var(--border);
        color: var(--navy);
        font-size: 14px;
    }

    .pilihan-tawaran:has(input:checked) .syarat {
        border-top-color: var(--garis-biru);
    }

    .putuskan {
        position: sticky;
        top: 24px;
    }

    .putuskan .btn-dashboard {
        width: 100%;
        margin-top: 20px;
    }

    .putuskan ol {
        margin: 14px 0 0;
        padding-left: 20px;
        color: var(--text-muted);
        font-size: 14px;
    }

    .putuskan li + li {
        margin-top: 8px;
    }

    @media (max-width: 1199.98px) {
        .putuskan {
            position: static;
        }
    }

    @media (max-width: 575.98px) {
        .pilihan-tawaran {
            grid-template-columns: 24px minmax(0, 1fr);
            padding: 18px 16px;
        }

        .pilihan-tawaran .dana {
            grid-column: 2;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('umkm.inovasi.index') }}#penawaran" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Penawaran investor</a>
    <h1>Pilih satu penawaran</h1>
    <p>Untuk {{ $proposal->judul }}. Kamu butuh {{ $rupiah($proposal->dana_dibutuhkan) }}.</p>
</div>

@if ($urut->isEmpty())
    <div class="kartu kosong">
        <i class="bi bi-inbox" aria-hidden="true"></i>
        <h2>Tidak ada penawaran yang bisa dipilih</h2>
        <p>Belum ada investor yang menawar, atau kamu sudah memilih penawaran untuk proposal ini.</p>
        <a href="{{ route('umkm.inovasi.index') }}#penawaran" class="btn-dashboard">Lihat status proposal</a>
    </div>
@else
    <form action="{{ route('umkm.penawaran.store', $proposal->id_proposal) }}" method="POST" class="dua-kolom">
        @csrf

        <fieldset class="kartu">
            <legend class="visually-hidden">Penawaran untuk {{ $proposal->judul }}</legend>
            <h2>{{ $urut->count() }} penawaran masuk</h2>
            @if ($urut->count() > 1)
                <p>Diurutkan dari dana terbesar.</p>
            @endif
            @error('id_penawaran')
                <p class="salah">Pilih salah satu penawaran dulu.</p>
            @enderror

            <div class="daftar-pilih">
                @foreach ($urut as $penawaran)
                    @php $persen = (int) floor($penawaran->jumlah_dana / $kebutuhan * 100); @endphp
                    <label class="pilihan-tawaran">
                        <input type="radio" name="id_penawaran" value="{{ $penawaran->id_penawaran }}" class="form-check-input" required
                               data-investor="{{ $penawaran->nama_investor }}" data-dana="{{ $rupiah($penawaran->jumlah_dana) }}">
                        <span class="investor">
                            {{ $penawaran->nama_investor }}
                            <small>Ditawarkan {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->locale('id')->translatedFormat('j F Y') }}</small>
                        </span>
                        <span class="dana">
                            {{ $rupiah($penawaran->jumlah_dana) }}
                            <small>{{ $persen >= 100 ? 'Menutup semua kebutuhanmu' : 'Menutup ' . $persen . '% kebutuhanmu' }}</small>
                        </span>
                        <span class="syarat"><small>Persyaratan</small>{{ $penawaran->persyaratan }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <section class="kartu putuskan">
            <h2>Pilihanmu</h2>
            <p class="kotak-catatan" id="pilihanSekarang" role="status">Belum ada yang dipilih.</p>
            <button type="submit" class="btn-dashboard">Pilih penawaran ini</button>

            <ol>
                <li>Pemerintah meninjau penawaran yang kamu pilih.</li>
                <li>Kalau disetujui, proposalmu jadi proyek.</li>
            </ol>
            <p class="kotak-catatan"><strong>Pilihan tidak bisa diganti.</strong> Penawaran lain otomatis ditandai tidak dipilih.</p>
        </section>
    </form>
@endif

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[name=id_penawaran]').forEach(function (pilihan) {
        pilihan.addEventListener('change', function () {
            document.getElementById('pilihanSekarang').textContent = pilihan.dataset.investor + ', ' + pilihan.dataset.dana;
        });
    });
</script>
@endpush
