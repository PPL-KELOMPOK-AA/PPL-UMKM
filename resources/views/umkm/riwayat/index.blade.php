@extends('layouts.umkm')

@section('title', 'Riwayat Inovasi')
@section('navbar-title', 'Riwayat Inovasi')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $tanggal = fn ($nilai) => $nilai ? \Carbon\Carbon::parse($nilai)->locale('id')->translatedFormat('j M Y') : '-';

    // Jumlah di tombol saringan tetap lengkap walaupun daftarnya sedang disaring
    $keputusan = \App\Models\PenawaranPendanaan::whereIn('status', ['disetujui_pemerintah', 'ditolak_pemerintah'])
        ->whereHas('proposal', fn ($q) => $q->where('id_UMKM', session('auth_id')))
        ->get(['id_proposal', 'status']);
    $saring = [
        '' => ['Semua', $keputusan->pluck('id_proposal')->unique()->count()],
        'disetujui' => ['Disetujui', $keputusan->where('status', 'disetujui_pemerintah')->pluck('id_proposal')->unique()->count()],
        'ditolak' => ['Ditolak', $keputusan->where('status', 'ditolak_pemerintah')->pluck('id_proposal')->unique()->count()],
    ];
    $dipilih = array_key_exists((string) $status, $saring) ? (string) $status : '';
@endphp

@push('styles')
<style>
    .daftar-riwayat {
        margin: -14px 0 -10px;
    }

    .daftar-riwayat li:first-child {
        border-top: 0;
    }

    .daftar-riwayat .ubin.setuju {
        background: var(--hijau-soft);
        color: var(--hijau);
    }

    .daftar-riwayat .ubin.tolak {
        background: var(--merah-soft);
        color: var(--merah);
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Riwayat Inovasi</h1>
    <p>Proposal yang sudah diputuskan pemerintah.</p>
</div>

@if ($saring[''][1] > 0)
    <nav class="saringan" aria-label="Saring riwayat">
        @foreach ($saring as $nilai => [$nama, $jumlah])
            <a href="{{ route('umkm.riwayat.index', $nilai ? ['status' => $nilai] : []) }}" @if ($dipilih === (string) $nilai) aria-current="true" @endif>{{ $nama }} <span>{{ $jumlah }}</span></a>
        @endforeach
    </nav>
@endif

<section class="kartu" aria-label="Daftar riwayat">
    @if ($riwayatProposal->isEmpty())
        <div class="kosong">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            <h2>{{ $dipilih ? 'Tidak ada proposal yang ' . $dipilih : 'Belum ada riwayat' }}</h2>
            <p>{{ $dipilih ? 'Lihat semua riwayat untuk keputusan lainnya.' : 'Setelah pemerintah menyetujui atau menolak proposalmu, hasilnya tersimpan di sini.' }}</p>
            <a href="{{ $dipilih ? route('umkm.riwayat.index') : route('umkm.inovasi.index') . '#penawaran' }}" class="btn-dashboard">{{ $dipilih ? 'Lihat semua' : 'Lihat proposal berjalan' }}</a>
        </div>
    @else
        <ul class="daftar-isi daftar-riwayat">
            @foreach ($riwayatProposal as $proposal)
                @foreach ($proposal->penawaran as $penawaran)
                    @php $setuju = $penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI; @endphp
                    <li>
                        <span class="ubin {{ $setuju ? 'setuju' : 'tolak' }}"><i class="bi bi-{{ $setuju ? 'check-lg' : 'x-lg' }}" aria-hidden="true"></i></span>
                        <strong class="nama">{{ $proposal->judul }}</strong>
                        <span class="kolom"><small>{{ $setuju ? 'Dana disepakati' : 'Dana ditawarkan' }}</small> {{ $rupiah($penawaran->jumlah_dana) }} <small>{{ $penawaran->investor->nama_investor ?? 'Investor tidak tersedia' }}</small></span>
                        <span class="kolom"><small>Keputusan</small> {{ $setuju ? 'Disetujui' : 'Ditolak' }} <small>{{ $tanggal($penawaran->ditinjau_pada) }}</small></span>
                        <a href="{{ route('umkm.riwayat.show', $proposal->id_proposal) }}" class="tombol-daftar" aria-label="Lihat detail {{ $proposal->judul }}">Lihat detail</a>
                        @if (! $setuju && $penawaran->catatan_pemerintah)
                            <p class="catatan"><strong>Alasan:</strong> {{ $penawaran->catatan_pemerintah }}</p>
                        @endif
                    </li>
                @endforeach
            @endforeach
        </ul>
    @endif
</section>

@endsection
