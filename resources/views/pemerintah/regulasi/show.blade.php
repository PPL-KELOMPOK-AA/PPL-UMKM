@extends('layouts.pemerintah')

@section('title', $regulasi->judul)

@php $berlaku = $regulasi->tanggal_berlaku ? \Carbon\Carbon::parse($regulasi->tanggal_berlaku) : null; @endphp

@push('styles')
<style>
    .aksi-aturan {
        display: grid;
        gap: 12px;
        margin-top: 24px;
    }

    .aksi-aturan .btn-dashboard {
        width: 100%;
    }

    .aksi-aturan .hapus {
        color: var(--merah);
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('pemerintah.regulasi.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Regulasi Usaha</a>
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
                <dt>{{ $berlaku?->isFuture() ? 'Mulai berlaku' : 'Berlaku sejak' }}</dt>
                <dd>{{ $berlaku?->locale('id')->translatedFormat('j F Y') ?? 'Belum diisi' }}</dd>
            </div>
            <div><dt>Ditambahkan</dt><dd>{{ $regulasi->created_at?->locale('id')->translatedFormat('j F Y') ?? 'Tidak tercatat' }}</dd></div>
        </dl>
        <div class="aksi-aturan">
            <a href="{{ route('pemerintah.regulasi.edit', $regulasi->id_regulasi) }}" class="btn-dashboard">Ubah regulasi</a>
            <form action="{{ route('pemerintah.regulasi.destroy', $regulasi->id_regulasi) }}" method="POST"
                  data-tanya="Hapus regulasi &quot;{{ $regulasi->judul }}&quot;? Tindakan ini tidak bisa dibatalkan." onsubmit="return confirm(this.dataset.tanya)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-dashboard btn-dashboard-outline hapus">Hapus regulasi</button>
            </form>
        </div>
    </section>
</div>

@endsection
