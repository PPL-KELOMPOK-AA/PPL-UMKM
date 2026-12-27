@extends('layouts.pemerintah')

@section('title', 'Riwayat Aktivitas Kolaborasi')

@php
    $disaring = $jenis || $cari !== '' || $dari || $sampai;
    $peran = fn ($r) => $r->aktor_peran === 'umkm' ? 'UMKM' : \Illuminate\Support\Str::ucfirst((string) $r->aktor_peran);

    // Dikelompokkan per hari supaya tanggalnya tidak ditulis di tiap baris
    $perHari = $riwayat->getCollection()->groupBy(fn ($r) => $r->created_at?->format('Y-m-d') ?? '');
    $namaHari = fn ($r) => match (true) {
        ! $r->created_at => 'Tanggal tidak tercatat',
        $r->created_at->isToday() => 'Hari ini',
        $r->created_at->isYesterday() => 'Kemarin',
        default => $r->created_at->locale('id')->translatedFormat('l, j F Y'),
    };
@endphp

@push('styles')
<style>
    .daftar-tinjau.aktivitas {
        margin-top: 4px;
    }

    .aktivitas li {
        grid-template-columns: 52px minmax(0, 1.6fr) minmax(0, 1.1fr) minmax(0, 0.8fr) 118px;
        align-items: start;
    }

    .aktivitas .jam {
        color: var(--text-muted);
        font-variant-numeric: tabular-nums;
    }

    .aktivitas .jam small {
        font-size: 12px;
    }

    .aktivitas .judul small {
        margin-top: 2px;
    }

    @media (max-width: 1099.98px) {
        .aktivitas li {
            grid-template-columns: 52px repeat(2, minmax(0, 1fr));
        }

        .aktivitas .judul {
            grid-column: 2 / -1;
        }

        .aktivitas .judul + span {
            grid-column: 2;
        }

        .aktivitas .tombol-daftar {
            grid-column: 2 / -1;
            justify-self: start;
        }
    }

    @media (max-width: 575.98px) {
        .aktivitas li > span:not(.jam) {
            grid-column: 2 / -1;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Riwayat Aktivitas Kolaborasi</h1>
    <p>{{ number_format($totalSemua, 0, ',', '.') }} aktivitas tercatat, {{ number_format($tujuhHari, 0, ',', '.') }} dalam 7 hari terakhir.</p>
</div>

<form method="GET" action="{{ route('pemerintah.riwayat.index') }}" class="form-saring" role="search">
    <div class="cari">
        <label for="q" class="form-label">Cari</label>
        <input type="search" id="q" name="q" value="{{ $cari }}" class="form-control" placeholder="UMKM, investor, atau inovasi">
    </div>
    <div style="flex-basis: 200px">
        <label for="jenis" class="form-label">Aktivitas</label>
        <select id="jenis" name="jenis" class="form-select">
            <option value="">Semua ({{ $totalSemua }})</option>
            @foreach ($jenisMeta as $kunci => $meta)
                <option value="{{ $kunci }}" @selected($jenis === $kunci)>{{ $meta['label'] }} ({{ $perJenis[$kunci] ?? 0 }})</option>
            @endforeach
        </select>
    </div>
    <div style="flex-basis: 152px">
        <label for="dari" class="form-label">Dari tanggal</label>
        <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
    </div>
    <div style="flex-basis: 152px">
        <label for="sampai" class="form-label">Sampai tanggal</label>
        <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
    </div>
    <button type="submit" class="btn-dashboard">Tampilkan</button>
</form>

@if ($riwayat->isEmpty())
    <div class="kartu kosong">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <h2>Belum ada riwayat aktivitas yang sesuai.</h2>
        @if ($disaring)
            <p>Coba kata lain atau perlebar tanggalnya.</p>
            <a href="{{ route('pemerintah.riwayat.index') }}" class="btn-dashboard">Lihat semua aktivitas</a>
        @else
            <p>Penawaran, pilihan UMKM, dan keputusanmu akan tercatat di sini.</p>
        @endif
    </div>
@else
    <div class="tumpuk">
        @foreach ($perHari as $isi)
            <section class="kartu">
                <h2>{{ $namaHari($isi->first()) }}</h2>
                <ul class="daftar-tinjau aktivitas">
                    @foreach ($isi as $r)
                        @php $p = $r->penawaran; @endphp
                        <li>
                            <span class="jam">{{ $r->created_at?->format('H.i') ?? '' }} @if ($r->perkiraan)<small>kira-kira</small>@endif</span>
                            <span class="judul">{{ $r->jenis_label }} @if ($r->keterangan)<small>{{ \Illuminate\Support\Str::limit($r->keterangan, 140) }}</small>@endif</span>
                            <span><small>Inovasi</small> {{ $p->proposal->judul ?? 'Tidak tersedia' }} @if ($r->aktor_peran !== 'umkm')<small>UMKM: {{ $p->proposal->umkm->nama_usaha ?? 'tidak tersedia' }}</small>@endif @if ($r->aktor_peran !== 'investor')<small>Investor: {{ $p->investor->nama_investor ?? 'tidak tersedia' }}</small>@endif</span>
                            <span><small>Dilakukan oleh</small> {{ $r->aktor_nama ?? 'Sistem' }} @if ($r->aktor_nama)<small>{{ $peran($r) }}</small>@endif</span>
                            @if ($p)
                                <a href="{{ route('pemerintah.kolaborasi.show', $p->id_penawaran) }}" class="tombol-daftar" aria-label="Lihat detail kolaborasi {{ $p->proposal->judul ?? '' }}">Lihat detail</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>

    @if ($riwayat->hasPages())
        <nav class="halaman" aria-label="Halaman">
            @if (! $riwayat->onFirstPage())
                <a href="{{ $riwayat->previousPageUrl() }}" class="tombol-daftar" rel="prev">Sebelumnya</a>
            @endif
            <span>Halaman {{ $riwayat->currentPage() }} dari {{ $riwayat->lastPage() }}</span>
            @if ($riwayat->hasMorePages())
                <a href="{{ $riwayat->nextPageUrl() }}" class="tombol-daftar" rel="next">Berikutnya</a>
            @endif
        </nav>
    @endif
@endif

@endsection
