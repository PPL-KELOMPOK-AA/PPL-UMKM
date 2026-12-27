@extends('layouts.investor')

@section('title', 'Regulasi Investasi')

@section('content')

<div class="page-heading">
    <h1>Regulasi Investasi</h1>
    <p>Aturan yang perlu kamu baca sebelum mendanai UMKM.</p>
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
                @php $berlaku = $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku) : null; @endphp
                <li>
                    <a href="{{ route('investor.regulasi.show', $item->id_regulasi) }}">
                        <div>
                            <h2>{{ $item->judul }}</h2>
                            <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 140) }}</p>
                        </div>
                        <div class="info">
                            <strong>{{ $item->jenis_regulasi }}</strong>
                            {{ $berlaku ? ($berlaku->isFuture() ? 'Mulai ' : 'Sejak ') . $berlaku->locale('id')->translatedFormat('j M Y') : 'Tanggal belum diisi' }}
                        </div>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

@endsection
