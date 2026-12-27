@extends('layouts.pemerintah')

@section('title', 'Regulasi Usaha')

@push('styles')
<style>
    .regulasi-kelola li {
        grid-template-columns: minmax(0, 1.9fr) minmax(0, 0.8fr) minmax(0, 0.7fr) auto;
    }

    .regulasi-kelola .judul a {
        color: var(--navy);
        text-decoration: underline;
        text-decoration-color: var(--garis-biru);
        text-underline-offset: 4px;
    }

    .regulasi-kelola .judul a:hover {
        color: var(--aksen);
        text-decoration-color: currentColor;
    }

    .regulasi-kelola .judul small {
        margin-top: 4px;
    }

    .aksi-regulasi {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .aksi-regulasi .tombol-daftar {
        width: auto;
        min-width: 0;
    }

    .tombol-hapus {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        padding: 0;
        border: 1px solid var(--kontrol);
        border-radius: 50%;
        background: transparent;
        color: var(--merah);
        font-size: 17px;
    }

    .tombol-hapus:hover {
        border-color: var(--merah);
        background: var(--merah-soft);
    }

    @media (max-width: 1099.98px) {
        .regulasi-kelola li {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .aksi-regulasi {
            grid-column: 1 / -1;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading dengan-aksi">
    <div>
        <h1>Regulasi Usaha</h1>
        <p>{{ $totalRegulasi }} aturan yang bisa dibaca UMKM dan investor.</p>
    </div>
    <a href="{{ route('pemerintah.regulasi.create') }}" class="btn-dashboard"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah regulasi</a>
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

<section class="kartu" aria-label="Daftar regulasi">
    @if ($regulasis->isEmpty())
        <div class="kosong">
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            <h2>Belum ada regulasi</h2>
            <p>Aturan yang kamu tambahkan juga jadi daftar cek saat meninjau kolaborasi.</p>
        </div>
    @else
        <ul class="daftar-tinjau regulasi-kelola">
            @foreach ($regulasis as $item)
                @php $berlaku = $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku) : null; @endphp
                <li>
                    <span class="judul"><a href="{{ route('pemerintah.regulasi.show', $item->id_regulasi) }}">{{ $item->judul }}</a> <small>{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</small></span>
                    <span><small>Jenis</small> {{ $item->jenis_regulasi }}</span>
                    <span class="angka"><small>{{ $berlaku?->isFuture() ? 'Mulai berlaku' : 'Berlaku sejak' }}</small> {{ $berlaku?->locale('id')->translatedFormat('j M Y') ?? 'Belum diisi' }}</span>
                    <div class="aksi-regulasi">
                        <a href="{{ route('pemerintah.regulasi.edit', $item->id_regulasi) }}" class="tombol-daftar" aria-label="Ubah {{ $item->judul }}">Ubah</a>
                        <form action="{{ route('pemerintah.regulasi.destroy', $item->id_regulasi) }}" method="POST"
                              data-tanya="Hapus regulasi &quot;{{ $item->judul }}&quot;? Tindakan ini tidak bisa dibatalkan." onsubmit="return confirm(this.dataset.tanya)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol-hapus" aria-label="Hapus {{ $item->judul }}" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@endsection
