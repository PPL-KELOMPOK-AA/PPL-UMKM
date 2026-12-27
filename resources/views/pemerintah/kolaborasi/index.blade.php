@extends('layouts.pemerintah')

@section('title', 'Kolaborasi')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    // Nama status dari sudut pandang pemerintah, dibuat pendek supaya muat di lencana
    $namaStatus = [
        \App\Models\PenawaranPendanaan::STATUS_MENUNGGU => 'Menunggu UMKM',
        \App\Models\PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH => 'Perlu ditinjau',
        \App\Models\PenawaranPendanaan::STATUS_DISETUJUI => 'Berjalan',
        \App\Models\PenawaranPendanaan::STATUS_REVISI => 'Perlu revisi',
        \App\Models\PenawaranPendanaan::STATUS_DITOLAK => 'Ditolak',
        \App\Models\PenawaranPendanaan::STATUS_TIDAK_DIPILIH => 'Tidak dipilih',
    ];
    $perluDitinjau = $ringkasan[\App\Models\PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH]['jumlah'];
@endphp

@section('content')

<div class="page-heading">
    <h1>Kolaborasi</h1>
    <p>Semua penawaran investor ke UMKM. @if ($perluDitinjau > 0)<a href="{{ route('pemerintah.kolaborasi.index', ['status' => \App\Models\PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH]) }}" class="tautan-teks">{{ $perluDitinjau }} perlu ditinjau</a>@else Tidak ada yang perlu ditinjau.@endif</p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<form method="GET" action="{{ route('pemerintah.kolaborasi.index') }}" class="form-saring" role="search">
    <div class="cari">
        <label for="q" class="form-label">Cari</label>
        <input type="search" id="q" name="q" value="{{ $cari }}" class="form-control" placeholder="Nama UMKM, investor, atau inovasi">
    </div>
    <div style="flex-basis: 230px">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select">
            <option value="">Semua ({{ $totalSemua }})</option>
            @foreach ($statusMeta as $status => $meta)
                <option value="{{ $status }}" @selected($filter === $status)>{{ $namaStatus[$status] ?? $meta['label'] }} ({{ $ringkasan[$status]['jumlah'] }})</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-dashboard">Tampilkan</button>
</form>

<section class="kartu" aria-label="Daftar kolaborasi">
    @if ($penawarans->isEmpty())
        <div class="kosong">
            <i class="bi bi-people" aria-hidden="true"></i>
            <h2>Tidak ada data kolaborasi yang sesuai.</h2>
            @if ($filter || $cari !== '')
                <p>Coba kata lain atau pilih semua status.</p>
                <a href="{{ route('pemerintah.kolaborasi.index') }}" class="btn-dashboard">Lihat semua kolaborasi</a>
            @else
                <p>Penawaran dari investor akan muncul di sini.</p>
            @endif
        </div>
    @else
        <ul class="daftar-tinjau">
            @foreach ($penawarans as $p)
                @php
                    $tinjau = $p->status === \App\Models\PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH;
                    $judul = $p->proposal->judul ?? 'Proposal tidak tersedia';
                @endphp
                <li>
                    <span class="judul">{{ $judul }} <small>UMKM: {{ $p->proposal->umkm->nama_usaha ?? 'tidak tersedia' }}</small></span>
                    <span><small>Investor</small> {{ $p->investor->nama_investor ?? 'Tidak tersedia' }}</span>
                    <span class="angka"><small>Dana ditawarkan</small> {{ $rupiah($p->jumlah_dana) }} <small>{{ $p->tanggal_penawaran?->locale('id')->translatedFormat('j M Y') }}</small></span>
                    <span><span class="status-badge {{ $p->status_badge }}">{{ $namaStatus[$p->status] ?? $p->status_label }}</span></span>
                    <a href="{{ route('pemerintah.kolaborasi.show', $p->id_penawaran) }}" class="tombol-daftar {{ $tinjau ? 'penting' : '' }}"
                       aria-label="{{ $tinjau ? 'Tinjau' : 'Lihat detail' }} {{ $judul }}, investor {{ $p->investor->nama_investor ?? 'tidak tersedia' }}">{{ $tinjau ? 'Tinjau' : 'Lihat detail' }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@if ($penawarans->hasPages())
    <nav class="halaman" aria-label="Halaman">
        @if (! $penawarans->onFirstPage())
            <a href="{{ $penawarans->previousPageUrl() }}" class="tombol-daftar" rel="prev">Sebelumnya</a>
        @endif
        <span>Halaman {{ $penawarans->currentPage() }} dari {{ $penawarans->lastPage() }}</span>
        @if ($penawarans->hasMorePages())
            <a href="{{ $penawarans->nextPageUrl() }}" class="tombol-daftar" rel="next">Berikutnya</a>
        @endif
    </nav>
@endif

@endsection
