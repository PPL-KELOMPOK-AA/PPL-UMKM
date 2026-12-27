@extends('layouts.pemerintah')

@section('title', 'Verifikasi Investor')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $lencana = ['Terverifikasi' => '', 'Ditolak' => 'rejected'];

    // Selain Terverifikasi dan Ditolak berarti masih menunggu, apa pun tulisan statusnya
    $menungguSemua = $investors->reject(fn ($i) => isset($lencana[$i->status_verifikasi]));
    $saringan = [
        '' => ['Semua', $investors],
        'menunggu' => ['Menunggu', $menungguSemua],
        'terverifikasi' => ['Terverifikasi', $investors->where('status_verifikasi', 'Terverifikasi')],
        'ditolak' => ['Ditolak', $investors->where('status_verifikasi', 'Ditolak')],
    ];
    $dipilih = isset($saringan[(string) request('status')]) ? (string) request('status') : '';

    // Yang menunggu keputusan selalu di atas
    $daftar = $saringan[$dipilih][1]->sortBy(fn ($i) => isset($lencana[$i->status_verifikasi]) ? 1 : 0);
@endphp

@section('content')

<div class="page-heading">
    <h1>Verifikasi Investor</h1>
    <p>Periksa profil investor, lalu setujui atau tolak.</p>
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
    @foreach ($saringan as $kode => [$nama, $isi])
        <a href="{{ route('pemerintah.verifikasi.investor.index', $kode ? ['status' => $kode] : []) }}" @if ($dipilih === $kode) aria-current="true" @endif>{{ $nama }} ({{ $isi->count() }})</a>
    @endforeach
</nav>

<section class="kartu" aria-label="Daftar investor">
    @if ($daftar->isEmpty())
        <div class="kosong">
            <i class="bi bi-person" aria-hidden="true"></i>
            <h2>{{ $dipilih === 'menunggu' ? 'Tidak ada yang menunggu' : ($dipilih ? 'Tidak ada investor dengan status ini' : 'Belum ada investor') }}</h2>
            <p>{{ $dipilih ? 'Pilih status lain untuk melihat investor lainnya.' : 'Investor yang mendaftar akan muncul di sini.' }}</p>
        </div>
    @else
        <ul class="daftar-tinjau">
            @foreach ($daftar as $investor)
                @php $menunggu = ! isset($lencana[$investor->status_verifikasi]); @endphp
                <li>
                    <span class="judul">{{ $investor->nama_investor }} <small>Username: {{ $investor->username }}</small></span>
                    <span><small>Jenis investor</small> {{ $investor->jenis_investor ?? 'Belum diisi' }}</span>
                    <span class="angka"><small>Dana tersedia</small> {{ $rupiah($investor->dana_tersedia) }}</span>
                    <span><span class="status-badge {{ $lencana[$investor->status_verifikasi] ?? 'pending' }}">{{ $menunggu ? 'Menunggu' : $investor->status_verifikasi }}</span></span>
                    <a href="{{ route('pemerintah.verifikasi.investor.show', $investor->id_investor) }}" class="tombol-daftar {{ $menunggu ? 'penting' : '' }}" aria-label="{{ $menunggu ? 'Tinjau' : 'Lihat detail' }} {{ $investor->nama_investor }}">{{ $menunggu ? 'Tinjau' : 'Lihat detail' }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@endsection
