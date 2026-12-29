@extends('layouts.investor')

@section('title', 'Daftar Inovasi')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $disaring = request()->filled('q') || request()->filled('bidang');
@endphp

@push('styles')
<style>
    .saring-inovasi {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .saring-inovasi .kotak-cari {
        width: auto;
        flex: 1 1 260px;
    }

    .saring-inovasi .form-select {
        width: 230px;
        min-height: 50px;
        padding-left: 20px;
        border-radius: 999px;
        background-color: var(--white);
    }

    .saring-inovasi .btn-dashboard {
        min-height: 50px;
        padding: 10px 26px;
    }

    .kepala-saring {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px 24px;
        margin-bottom: 16px;
    }

    .kepala-saring .saringan {
        margin: 0;
    }

    .info-hasil {
        margin: 0;
        color: var(--text-muted);
        font-size: 14px;
    }

    .info-hasil strong {
        color: var(--navy);
    }

    .deret-inovasi {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
        gap: 24px;
    }

    .kartu-inovasi {
        display: flex;
        flex-direction: column;
        color: var(--text-muted);
        font-size: 14px;
    }

    .kartu-inovasi .usaha strong {
        display: block;
        color: var(--navy);
        font-weight: 600;
    }

    .kartu-inovasi h2 {
        margin: 14px 0 6px;
        overflow-wrap: anywhere;
    }

    .kartu-inovasi .uraian {
        display: -webkit-box;
        overflow: hidden;
        margin: 0 0 18px;
        font-size: 14px;
        overflow-wrap: anywhere;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .kartu-inovasi .bawah {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        font-size: 13px;
    }

    .kartu-inovasi .bawah strong {
        display: block;
        color: var(--navy);
        font-size: 18px;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
    }

    .kartu-inovasi .tanda {
        margin: 12px 0 0;
        font-size: 13px;
    }

    .halaman {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        margin-top: 28px;
        color: var(--text-muted);
        font-size: 14px;
    }

    @media (max-width: 575.98px) {
        .saring-inovasi .form-select {
            width: auto;
            flex: 1;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Daftar Inovasi</h1>
    <p>Proposal yang belum memilih investor, diurutkan dari kebutuhan dana terkecil.</p>
</div>

@if (session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif

<div class="kepala-saring">
<nav class="saringan" aria-label="Saring proposal">
    @foreach (['belum' => 'Belum ditawar', 'sudah' => 'Sudah kamu tawar', 'semua' => 'Semua'] as $kode => $nama)
        <a href="{{ request()->fullUrlWithQuery(['tab' => $kode, 'page' => null]) }}" @if ($tab === $kode) aria-current="true" @endif>{{ $nama }}</a>
    @endforeach
</nav>
<p class="info-hasil">{{ $proposals->total() }} proposal. Dana tersediamu <strong>{{ $rupiah($danaInvestor) }}</strong></p>
</div>

<form method="GET" class="saring-inovasi" role="search">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="kotak-cari">
        <input type="search" name="q" value="{{ request('q') }}" aria-label="Cari judul proposal" placeholder="Cari judul proposal">
        <i class="bi bi-search" aria-hidden="true"></i>
    </div>
    <label for="bidang" class="visually-hidden">Bidang usaha</label>
    <select id="bidang" name="bidang" class="form-select">
        <option value="">Semua bidang usaha</option>
        @foreach ($bidangList as $bidang)
            <option value="{{ $bidang }}" @selected(request('bidang') == $bidang)>{{ $bidang }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-dashboard">Cari</button>
</form>

@if ($proposals->isEmpty())
    <div class="kartu kosong">
        <i class="bi bi-lightbulb" aria-hidden="true"></i>
        @if ($disaring)
            <h2>Tidak ada proposal yang cocok</h2>
            <p>Coba kata lain atau pilih semua bidang usaha.</p>
            <a href="{{ route('investor.proposal', ['tab' => $tab]) }}" class="btn-dashboard">Hapus pencarian</a>
        @elseif ($tab === 'sudah')
            <h2>Tidak ada penawaran yang menunggu</h2>
            <p>Proposal yang kamu tawar tampil di sini sampai UMKM memilih investor.</p>
            <a href="{{ route('investor.proposal') }}" class="btn-dashboard">Cari proposal</a>
        @elseif ($tab === 'belum')
            <h2>Tidak ada proposal baru</h2>
            <p>Semua proposal yang masih terbuka sudah kamu tawar.</p>
            <a href="{{ route('investor.penawaran.index') }}" class="btn-dashboard">Lihat penawaranmu</a>
        @else
            <h2>Belum ada proposal</h2>
            <p>Proposal dari UMKM terverifikasi akan muncul di sini.</p>
        @endif
    </div>
@else
    <div class="deret-inovasi">
        @foreach ($proposals as $p)
            @php $diajukan = in_array($p->id_proposal, $sudahDiajukan); @endphp
            <article class="kartu kartu-inovasi">
                <div class="usaha"><strong>{{ $p->nama_usaha }}</strong> Bidang {{ $p->bidang_usaha }}</div>
                <h2>{{ $p->judul }}</h2>
                <p class="uraian">{{ $p->deskripsi_inovasi }}</p>
                <div class="bawah">
                    <div>Dana dibutuhkan <strong>{{ $rupiah($p->dana_dibutuhkan) }}</strong></div>
                    <a href="{{ $diajukan ? route('investor.penawaran.index') : route('investor.proposal.show', $p->id_proposal) }}" class="tombol-daftar">{{ $diajukan ? 'Lihat penawaranmu' : 'Lihat proposal' }}<span class="visually-hidden">{{ $diajukan ? ' untuk' : '' }} {{ $p->judul }}, {{ $p->nama_usaha }}</span></a>
                </div>
                @if (! $diajukan && $danaInvestor < $p->dana_dibutuhkan)
                    <p class="tanda">Danamu belum cukup untuk proposal ini.</p>
                @endif
            </article>
        @endforeach
    </div>

    @if ($proposals->hasPages())
        <nav class="halaman" aria-label="Halaman">
            @if (! $proposals->onFirstPage())
                <a href="{{ $proposals->previousPageUrl() }}" class="tombol-daftar" rel="prev">Sebelumnya</a>
            @endif
            <span>Halaman {{ $proposals->currentPage() }} dari {{ $proposals->lastPage() }}</span>
            @if ($proposals->hasMorePages())
                <a href="{{ $proposals->nextPageUrl() }}" class="tombol-daftar" rel="next">Berikutnya</a>
            @endif
        </nav>
    @endif
@endif

@endsection
