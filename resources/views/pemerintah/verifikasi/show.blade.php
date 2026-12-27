@extends('layouts.pemerintah')

@section('title', 'Tinjau Investor: ' . $investor->nama_investor)

@php
    $diputus = in_array($investor->status_verifikasi, ['Terverifikasi', 'Ditolak'], true);
    $pilihan = old('status_verifikasi', $diputus ? $investor->status_verifikasi : null);
    $keputusan = [
        'Terverifikasi' => ['Setujui', 'Statusnya jadi terverifikasi.'],
        'Ditolak' => ['Tolak', 'Investor harus memperbaiki datanya.'],
    ] + ($diputus ? ['Menunggu' => ['Kembalikan ke menunggu', 'Keputusan sebelumnya dihapus.']] : []);
@endphp

@section('content')

<div class="page-heading">
    <a href="{{ route('pemerintah.verifikasi.investor.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Verifikasi Investor</a>
    <h1>{{ $investor->nama_investor }}</h1>
    <p><span class="status-badge {{ ['Terverifikasi' => '', 'Ditolak' => 'rejected'][$investor->status_verifikasi] ?? 'pending' }}">{{ $diputus ? $investor->status_verifikasi : 'Menunggu Verifikasi' }}</span></p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Keputusan belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<div class="dua-kolom">
    <section class="kartu">
        <h2>Data investor</h2>
        <dl class="data-baris">
            <div><dt>Jenis investor</dt><dd>{{ $investor->jenis_investor ?? 'Belum diisi' }}</dd></div>
            <div><dt>Dana tersedia</dt><dd>Rp{{ number_format((float) $investor->dana_tersedia, 0, ',', '.') }}</dd></div>
            <div><dt>Username akun</dt><dd>{{ $investor->username }}</dd></div>
            <div><dt>Tanggal daftar</dt><dd>{{ $investor->created_at?->locale('id')->translatedFormat('j F Y, H.i') ?? 'Tidak tercatat' }}</dd></div>
        </dl>
    </section>

    <form action="{{ route('pemerintah.verifikasi.investor.update', $investor->id_investor) }}" method="POST" class="kartu keputusan">
        @csrf
        @method('PUT')
        <h2>{{ $diputus ? 'Ubah keputusan' : 'Keputusanmu' }}</h2>

        <div class="isian">
            <fieldset>
                <legend class="visually-hidden">Keputusan verifikasi</legend>
                <div class="pilihan-status">
                    @foreach ($keputusan as $nilai => [$nama, $akibat])
                        <label>
                            <input type="radio" name="status_verifikasi" value="{{ $nilai }}" class="form-check-input" data-keputusan required @checked($pilihan === $nilai)>
                            <span><strong>{{ $nama }}</strong> {{ $akibat }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status_verifikasi')
                    <p class="salah">{{ $message }}</p>
                @enderror
            </fieldset>

            <div data-wajib-saat="Ditolak" data-sembunyi @if ($pilihan !== 'Ditolak') hidden @endif>
                <label for="catatan_verifikasi" class="form-label">Alasan penolakan</label>
                <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="3" maxlength="500" class="form-control @error('catatan_verifikasi') is-invalid @enderror"
                          aria-describedby="catatan-bantuan @error('catatan_verifikasi') catatan-salah @enderror" @error('catatan_verifikasi') aria-invalid="true" @enderror>{{ old('catatan_verifikasi', $investor->catatan_verifikasi) }}</textarea>
                @error('catatan_verifikasi')
                    <p class="salah" id="catatan-salah">{{ $message }}</p>
                @enderror
                <p class="bantuan" id="catatan-bantuan">Investor akan membacanya. Contoh: nama lembaga tidak sesuai.</p>
            </div>
        </div>

        <button type="submit" class="btn-dashboard">Simpan keputusan</button>
    </form>
</div>

@endsection
