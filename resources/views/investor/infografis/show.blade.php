@extends('layouts.investor')

@section('title', 'Progres ' . $proposal->judul)

@push('styles')
<style>
    .pilih-bintang {
        display: flex;
        margin-left: -8px;
    }

    .pilih-bintang label {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--kontrol);
        font-size: 26px;
        cursor: pointer;
    }

    /* Bintang yang dipilih dan semua bintang sebelum itu ikut terisi */
    .pilih-bintang label:has(input:checked),
    .pilih-bintang label:has(~ label input:checked) {
        color: var(--kuning);
    }

    .pilih-bintang label:has(input:checked) i::before,
    .pilih-bintang label:has(~ label input:checked) i::before {
        content: '\f586';
    }

    .pilih-bintang label:hover {
        background: var(--isian);
    }

    .pilih-bintang label:has(input:focus-visible) {
        outline: 3px solid var(--aksen);
        outline-offset: -2px;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('investor.infografis.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Pantau Investasi</a>
    <h1>Progres Proyek</h1>
    <p>UMKM yang memperbarui checklist-nya.</p>
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@include('partials.infografis-proyek-card', [
    'proposal'         => $proposal,
    'canEditChecklist' => false,
])

@if ($proposal->sudahSelesaiSeratusPersen() && ! $proposal->ratingUmkm)
    <form method="POST" action="{{ route('investor.infografis.rating.store', $proposal->id_proposal) }}" class="kartu">
        @csrf
        <h2>Nilai kerja {{ $proposal->umkm->nama_usaha ?? 'UMKM' }}</h2>
        <p>Semua pekerjaan sudah selesai. Penilaianmu dilihat UMKM dan tidak bisa diubah setelah dikirim.</p>

        <div class="isian">
            <fieldset class="penuh" @error('rating') aria-describedby="rating-salah" @enderror>
                <legend class="form-label">Rating</legend>
                <div class="pilih-bintang">
                    @for ($i = 1; $i <= 5; $i++)
                        <label>
                            <input type="radio" name="rating" value="{{ $i }}" class="visually-hidden" required @checked((int) old('rating') === $i)>
                            <i class="bi bi-star" aria-hidden="true"></i>
                            <span class="visually-hidden">{{ $i }} dari 5 bintang</span>
                        </label>
                    @endfor
                </div>
                @error('rating')
                    <p class="salah" id="rating-salah">{{ $message }}</p>
                @enderror
            </fieldset>
            <div class="penuh">
                <label for="ulasan" class="form-label">Ulasan (opsional)</label>
                <textarea id="ulasan" name="ulasan" rows="3" maxlength="500" class="form-control @error('ulasan') is-invalid @enderror"
                          aria-describedby="ulasan-bantuan @error('ulasan') ulasan-salah @enderror" @error('ulasan') aria-invalid="true" @enderror>{{ old('ulasan') }}</textarea>
                <p class="bantuan" id="ulasan-bantuan">Contoh: laporannya rapi dan selesai tepat waktu. Maksimal 500 karakter.</p>
                @error('ulasan')
                    <p class="salah" id="ulasan-salah">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="baris-tombol">
            <button type="submit" class="btn-dashboard">Kirim rating</button>
        </div>
    </form>
@endif

@endsection
