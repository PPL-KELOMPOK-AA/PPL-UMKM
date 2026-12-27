@extends('layouts.investor')

@section('title', $proposal->judul)

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $cukup = $danaInvestor >= $proposal->dana_dibutuhkan;
@endphp

@push('styles')
<style>
    .kartu > p.dana-besar {
        margin: 6px 0 0;
        color: var(--navy);
        font-size: 30px;
        font-weight: 700;
        letter-spacing: -0.04em;
        line-height: 1.25;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .kartu > .btn-dashboard {
        width: 100%;
        margin-top: 20px;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('investor.proposal') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Daftar Inovasi</a>
    <h1>{{ $proposal->judul }}</h1>
    <p>Diajukan {{ $proposal->tanggal_pengajuan ? \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->locale('id')->translatedFormat('j F Y') : 'tanpa tanggal' }}</p>
</div>

<div class="dua-kolom">
    <div class="tumpuk">
        <article class="kartu">
            <h2>Isi proposal</h2>
            <div class="isi-regulasi">{{ $proposal->deskripsi_inovasi }}</div>
        </article>

        <section class="kartu">
            <h2>Profil UMKM</h2>
            <dl class="data-baris">
                <div><dt>Nama usaha</dt><dd>{{ $proposal->nama_usaha }}</dd></div>
                <div><dt>Bidang usaha</dt><dd>{{ $proposal->bidang_usaha }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $proposal->alamat }}</dd></div>
            </dl>
        </section>
    </div>

    <div class="tumpuk">
        <section class="kartu">
            <h2>Dana dibutuhkan</h2>
            <p class="dana-besar">{{ $rupiah($proposal->dana_dibutuhkan) }}</p>

            @if ($sudahDiajukan)
                <p class="kotak-catatan">Kamu sudah menawar proposal ini.</p>
                <a href="{{ route('investor.penawaran.index') }}" class="btn-dashboard">Lihat penawaranmu</a>
            @elseif ($sudahMemilih)
                <p class="kotak-catatan">UMKM ini sudah memilih investor lain, jadi tidak bisa ditawar lagi.</p>
            @elseif ($cukup)
                <a href="{{ route('investor.penawaran.create', $proposal->id_proposal) }}" class="btn-dashboard">Ajukan penawaran</a>
            @else
                <p class="kotak-catatan">Dana tersediamu {{ $rupiah($danaInvestor) }}, belum cukup untuk menawar.</p>
                <a href="{{ route('investor.profil') }}" class="btn-dashboard btn-dashboard-outline">Ubah dana tersedia</a>
            @endif
        </section>

        @if ($proposal->file_proposal)
            <section class="kartu">
                <h2>Dokumen proposal</h2>
                <p>{{ \Illuminate\Support\Str::upper(pathinfo($proposal->file_proposal, PATHINFO_EXTENSION)) }}, dibuka di tab baru</p>
                <a href="{{ str_starts_with($proposal->file_proposal, 'https://') ? $proposal->file_proposal : asset('storage/' . $proposal->file_proposal) }}" target="_blank" rel="noopener noreferrer" class="btn-dashboard btn-dashboard-outline">Buka dokumen</a>
            </section>
        @endif
    </div>
</div>

@endsection
