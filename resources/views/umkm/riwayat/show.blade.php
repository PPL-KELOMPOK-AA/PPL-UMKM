@extends('layouts.umkm')

@section('title', 'Detail Riwayat')
@section('navbar-title', 'Riwayat Inovasi')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $tanggal = fn ($nilai) => $nilai ? \Carbon\Carbon::parse($nilai)->locale('id')->translatedFormat('j F Y') : '-';
@endphp

@push('styles')
<style>
    .kartu > p.teks-panjang {
        max-width: 42.7em;
        margin: 12px 0 0;
        color: var(--text-dark);
        white-space: pre-line;
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('umkm.riwayat.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Riwayat Inovasi</a>
    <h1>{{ $proposal->judul }}</h1>
    <p>Butuh {{ $rupiah($proposal->dana_dibutuhkan) }}, diajukan {{ $tanggal($proposal->tanggal_pengajuan) }}</p>
</div>

<div class="dua-kolom">
    <div class="tumpuk">
        @foreach ($proposal->penawaran as $penawaran)
            @php $setuju = $penawaran->status === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI; @endphp
            <section class="kartu">
                <div class="daftar-kepala">
                    <h2>Keputusan pemerintah</h2>
                    <span class="status-badge {{ $setuju ? '' : 'rejected' }}">{{ $setuju ? 'Disetujui' : 'Ditolak' }}</span>
                </div>
                <dl class="data-baris">
                    <div><dt>Tanggal keputusan</dt><dd>{{ $tanggal($penawaran->ditinjau_pada) }}</dd></div>
                    <div><dt>Investor</dt><dd>{{ $penawaran->investor->nama_investor ?? 'Investor tidak tersedia' }}</dd></div>
                    <div><dt>{{ $setuju ? 'Dana disepakati' : 'Dana ditawarkan' }}</dt><dd>{{ $rupiah($penawaran->jumlah_dana) }}</dd></div>
                    <div><dt>Persyaratan</dt><dd>{{ $penawaran->persyaratan }}</dd></div>
                    <div><dt>Catatan pemerintah</dt><dd>{{ $penawaran->catatan_pemerintah ?: 'Tidak ada catatan.' }}</dd></div>
                </dl>
            </section>
        @endforeach

        <section class="kartu">
            <h2>Isi proposal</h2>
            <p class="teks-panjang">{{ $proposal->deskripsi_inovasi }}</p>
        </section>
    </div>

    <div class="tumpuk">
        @if ($proposal->file_proposal)
            <section class="kartu">
                <h2>Dokumen proposal</h2>
                <p>{{ \Illuminate\Support\Str::upper(pathinfo($proposal->file_proposal, PATHINFO_EXTENSION)) }}, dibuka di tab baru</p>
                <a href="{{ str_starts_with($proposal->file_proposal, 'https://') ? $proposal->file_proposal : asset('storage/' . $proposal->file_proposal) }}" target="_blank" rel="noopener noreferrer" class="btn-dashboard btn-dashboard-outline w-100 mt-3">Buka dokumen</a>
            </section>
        @endif

        @if ($proposal->penawaran->contains('status', \App\Models\PenawaranPendanaan::STATUS_DISETUJUI))
            <section class="kartu">
                <h2>Proposal ini sudah jadi proyek</h2>
                <p>Kerjakan checklist supaya investor bisa memantau.</p>
                <a href="{{ route('umkm.inovasi.index') }}#proyek" class="btn-dashboard w-100 mt-3">Lihat proyek</a>
            </section>
        @else
            <section class="kartu">
                <h2>Mau coba lagi?</h2>
                <p>Perbaiki sesuai catatan pemerintah, lalu kirim sebagai proposal baru.</p>
                <a href="{{ route('umkm.proposal.create') }}" class="btn-dashboard w-100 mt-3">Ajukan proposal baru</a>
            </section>
        @endif
    </div>
</div>

@endsection
