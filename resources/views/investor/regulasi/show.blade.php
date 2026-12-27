@extends('layouts.investor')

@section('title', $regulasi->judul)

@php $berlaku = $regulasi->tanggal_berlaku ? \Carbon\Carbon::parse($regulasi->tanggal_berlaku) : null; @endphp

@section('content')

<div class="page-heading">
    <a href="{{ route('investor.regulasi.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Regulasi Investasi</a>
    <h1>{{ $regulasi->judul }}</h1>
</div>

<div class="dua-kolom">
    <article class="kartu">
        <h2>Isi aturan</h2>
        <div class="isi-regulasi">{{ $regulasi->deskripsi }}</div>
    </article>

    <div class="tumpuk">
        <section class="kartu">
            <h2>Tentang aturan ini</h2>
            <dl class="data-baris sempit">
                <div><dt>Jenis</dt><dd>{{ $regulasi->jenis_regulasi }}</dd></div>
                <div>
                    <dt>{{ $berlaku?->isFuture() ? 'Mulai berlaku' : 'Berlaku sejak' }}</dt>
                    <dd>{{ $berlaku?->locale('id')->translatedFormat('j F Y') ?? 'Belum diisi' }}</dd>
                </div>
                <div><dt>Diterbitkan oleh</dt><dd>Pemerintah Daerah</dd></div>
            </dl>
        </section>

        <section class="kartu">
            <h2>Kalau dilanggar</h2>
            <p>Kerja sama bisa dibatalkan, dan pemerintah bisa meninjau ulang status verifikasi akunmu.</p>
        </section>
    </div>
</div>

@endsection
