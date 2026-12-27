@extends('layouts.umkm')

@section('title', 'Regulasi Usaha')
@section('navbar-title', 'Regulasi Usaha')

@section('content')

<div class="page-heading">
    <h1>Regulasi Usaha</h1>
    <p>Aturan pemerintah yang perlu kamu tahu sebelum bekerja sama dengan investor.</p>
</div>

<section class="kartu" aria-label="Daftar regulasi">
    @if ($regulasis->isEmpty())
        <div class="kosong">
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            <h2>Belum ada regulasi</h2>
            <p>Aturan yang diterbitkan pemerintah akan muncul di sini.</p>
        </div>
    @else
        <ul class="daftar-regulasi">
            @foreach ($regulasis as $item)
                <li>
                    <a href="{{ route('umkm.regulasi.show', $item->id_regulasi) }}">
                        <div>
                            <h2>{{ $item->judul }}</h2>
                            <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 140) }}</p>
                        </div>
                        <div class="info">
                            <strong>{{ $item->jenis_regulasi }}</strong>
                            {{ $item->tanggal_berlaku ? ($item->tanggal_berlaku->isFuture() ? 'Mulai ' : 'Sejak ') . $item->tanggal_berlaku->locale('id')->translatedFormat('j M Y') : 'Tanggal belum diisi' }}
                        </div>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@endsection
