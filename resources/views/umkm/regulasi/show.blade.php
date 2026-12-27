@extends('layouts.umkm')

@section('title', $regulasi->judul)
@section('navbar-title', 'Regulasi Usaha')

@section('content')

<div class="page-heading">
    <a href="{{ route('umkm.regulasi.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Regulasi Usaha</a>
    <h1>{{ $regulasi->judul }}</h1>
</div>

<div class="dua-kolom">
    <article class="kartu">
        <h2>Isi aturan</h2>
        <div class="isi-regulasi">{{ $regulasi->deskripsi }}</div>
    </article>

    <section class="kartu">
        <h2>Tentang aturan ini</h2>
        <dl class="data-baris sempit">
            <div><dt>Jenis</dt><dd>{{ $regulasi->jenis_regulasi }}</dd></div>
            <div>
                <dt>{{ $regulasi->tanggal_berlaku?->isFuture() ? 'Mulai berlaku' : 'Berlaku sejak' }}</dt>
                <dd>{{ $regulasi->tanggal_berlaku?->locale('id')->translatedFormat('j F Y') ?? 'Belum diisi' }}</dd>
            </div>
            <div><dt>Diterbitkan oleh</dt><dd>Pemerintah Daerah</dd></div>
        </dl>
    </section>
</div>

@endsection
