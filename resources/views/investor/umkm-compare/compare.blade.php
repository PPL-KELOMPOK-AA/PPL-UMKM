@extends('layouts.investor')

@section('title', 'Hasil Perbandingan')

@push('styles')
<style>
    .banding {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        align-items: start;
    }

    .banding .portofolio {
        display: grid;
        gap: 16px;
        margin-top: 18px;
    }

    .banding h3.bagian {
        margin: 22px 0 0;
        padding-top: 22px;
        border-top: 1px solid var(--border);
        color: var(--navy);
        font-size: 16px;
        font-weight: 700;
    }

    .banding .kartu-portofolio {
        border-radius: 20px;
        background: var(--lembut);
    }

    @media (max-width: 767.98px) {
        .banding {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('investor.umkm.compare.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Pilih UMKM lain</a>
    <h1>{{ $umkms->pluck('nama_usaha')->join(' dan ') }}</h1>
</div>

<div class="banding">
    @foreach ($umkms as $umkm)
        @php $karya = $inovasis->get($umkm->id_UMKM, collect()); @endphp
        <section class="kartu" aria-labelledby="umkm-{{ $umkm->id_UMKM }}">
            <h2 id="umkm-{{ $umkm->id_UMKM }}">{{ $umkm->nama_usaha }}</h2>
            <dl class="data-baris">
                <div><dt>Bidang usaha</dt><dd>{{ $umkm->bidang_usaha ?: 'Belum diisi' }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $umkm->alamat ?: 'Belum diisi' }}</dd></div>
                <div><dt>Jumlah inovasi</dt><dd>{{ $karya->count() }}</dd></div>
            </dl>

            <h3 class="bagian">Portofolio inovasi</h3>
            @if ($karya->isEmpty())
                <p class="kotak-catatan">Usaha ini belum mengisi portofolio.</p>
            @else
                <div class="portofolio">
                    @foreach ($karya as $inovasi)
                        <article class="kartu-portofolio">
                            @if ($inovasi->gambar)
                                <div class="gambar"><img src="{{ str_starts_with($inovasi->gambar, 'https://') ? $inovasi->gambar : asset('storage/' . $inovasi->gambar) }}" alt="Foto {{ $inovasi->nama_inovasi }}" loading="lazy"></div>
                            @endif
                            <div class="isi">
                                <div class="atas">
                                    <span>Bidang {{ $inovasi->kategori ?: 'belum diisi' }}</span>
                                    <span class="status-badge {{ ['Berjalan' => 'info', 'Selesai' => ''][$inovasi->status] ?? 'muted' }}">{{ $inovasi->status ?: 'Status belum diisi' }}</span>
                                </div>
                                <h3>{{ $inovasi->nama_inovasi }}</h3>
                                <p>{{ $inovasi->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach
</div>

@endsection
