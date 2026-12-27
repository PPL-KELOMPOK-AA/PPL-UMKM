@extends('layouts.pemerintah')

@section('title', 'Verifikasi UMKM')

@php
    $saringan = [
        '' => ['Semua', $totalUmkm],
        'menunggu' => ['Menunggu', $menungguCount],
        'terverifikasi' => ['Terverifikasi', $terverifikasiCount],
        'ditolak' => ['Ditolak', $ditolakCount],
    ];
    $dipilih = isset($saringan[$filter ?? '']) ? ($filter ?? '') : '';
    $lencana = ['Terverifikasi' => '', 'Ditolak' => 'rejected'];

    // Yang menunggu keputusan selalu di atas
    $daftar = $umkms->sortBy(fn ($u) => isset($lencana[$u->status_verifikasi]) ? 1 : 0);
@endphp

@section('content')

<div class="page-heading">
    <h1>Verifikasi UMKM</h1>
    <p>Periksa NIB dan data usaha, lalu setujui atau tolak.</p>
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

<nav class="saringan" aria-label="Saring status verifikasi">
    @foreach ($saringan as $kode => [$nama, $jumlah])
        <a href="{{ route('pemerintah.umkm.index', $kode ? ['status' => $kode] : []) }}" @if ($dipilih === $kode) aria-current="true" @endif>{{ $nama }} ({{ $jumlah }})</a>
    @endforeach
</nav>

<section class="kartu" aria-label="Daftar UMKM">
    @if ($daftar->isEmpty())
        <div class="kosong">
            <i class="bi bi-shop" aria-hidden="true"></i>
            <h2>{{ $dipilih === 'menunggu' ? 'Tidak ada yang menunggu' : ($dipilih ? 'Tidak ada UMKM dengan status ini' : 'Belum ada UMKM') }}</h2>
            <p>{{ $dipilih ? 'Pilih status lain untuk melihat UMKM lainnya.' : 'UMKM yang mendaftar akan muncul di sini.' }}</p>
        </div>
    @else
        <ul class="daftar-tinjau">
            @foreach ($daftar as $umkm)
                @php $menunggu = ! isset($lencana[$umkm->status_verifikasi]); @endphp
                <li>
                    <span class="judul">{{ $umkm->nama_usaha }} <small>Bidang {{ $umkm->bidang_usaha ?? 'belum diisi' }}</small></span>
                    <span class="angka"><small>NIB</small> {{ $umkm->NIB ?? 'Belum diisi' }} @if (! $umkm->nibFormatValid())<small class="bahaya">Bukan 13 digit</small>@endif</span>
                    <span class="angka"><small>Proposal diajukan</small> {{ $umkm->proposals_count }}</span>
                    <span><span class="status-badge {{ $lencana[$umkm->status_verifikasi] ?? 'pending' }}">{{ $menunggu ? 'Menunggu' : $umkm->status_verifikasi }}</span></span>
                    <a href="{{ route('pemerintah.umkm.show', $umkm->id_UMKM) }}" class="tombol-daftar {{ $menunggu ? 'penting' : '' }}" aria-label="{{ $menunggu ? 'Tinjau' : 'Lihat detail' }} {{ $umkm->nama_usaha }}">{{ $menunggu ? 'Tinjau' : 'Lihat detail' }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@endsection
