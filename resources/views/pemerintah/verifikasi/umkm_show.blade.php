@extends('layouts.pemerintah')

@section('title', 'Tinjau UMKM: ' . $umkm->nama_usaha)

@php
    $diputus = in_array($umkm->status_verifikasi, ['Terverifikasi', 'Ditolak'], true);
    $pilihan = old('status_verifikasi', $diputus ? $umkm->status_verifikasi : null);
    $keputusan = [
        'Terverifikasi' => ['Setujui', 'UMKM bisa mengajukan proposal.'],
        'Ditolak' => ['Tolak', 'UMKM harus memperbaiki datanya.'],
    ] + ($diputus ? ['Menunggu Verifikasi' => ['Kembalikan ke menunggu', 'Keputusan sebelumnya dihapus.']] : []);
    $waktu = fn ($w) => $w?->locale('id')->translatedFormat('j F Y, H.i');
@endphp

@push('styles')
<style>
    .cek-nib {
        display: grid;
        gap: 4px;
        margin-top: 6px;
        font-size: 14px;
        font-weight: 500;
    }

    .cek-nib span {
        color: var(--hijau);
    }

    .cek-nib .gagal {
        color: var(--merah);
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('pemerintah.umkm.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Verifikasi UMKM</a>
    <h1>{{ $umkm->nama_usaha }}</h1>
    <p><span class="status-badge {{ ['Terverifikasi' => '', 'Ditolak' => 'rejected'][$umkm->status_verifikasi] ?? 'pending' }}">{{ $diputus ? $umkm->status_verifikasi : 'Menunggu Verifikasi' }}</span></p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Keputusan belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<div class="dua-kolom">
    <section class="kartu">
        <h2>Data usaha</h2>
        <dl class="data-baris">
            <div>
                <dt>NIB</dt>
                <dd>
                    {{ $umkm->NIB ?? 'Belum diisi' }}
                    <div class="cek-nib">
                        @if ($nibFormatValid)
                            <span><i class="bi bi-check-circle" aria-hidden="true"></i> Format NIB valid (13 digit)</span>
                        @else
                            <span class="gagal"><i class="bi bi-x-circle" aria-hidden="true"></i> Format NIB tidak valid, seharusnya 13 digit angka</span>
                        @endif
                        @if ($nibKembar > 0)
                            <span class="gagal"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> NIB yang sama dipakai {{ $nibKembar }} UMKM lain</span>
                        @else
                            <span><i class="bi bi-check-circle" aria-hidden="true"></i> NIB tidak dipakai UMKM lain</span>
                        @endif
                    </div>
                </dd>
            </div>
            <div><dt>Bidang usaha</dt><dd>{{ $umkm->bidang_usaha ?? 'Belum diisi' }}</dd></div>
            <div><dt>Alamat</dt><dd>{{ $umkm->alamat ?? 'Belum diisi' }}</dd></div>
            <div><dt>Username akun</dt><dd>{{ $umkm->username }}</dd></div>
            <div><dt>Proposal diajukan</dt><dd>{{ $umkm->proposals_count }}</dd></div>
            <div><dt>Tanggal daftar</dt><dd>{{ $waktu($umkm->created_at) ?? 'Tidak tercatat' }}</dd></div>
            @if ($umkm->tanggal_verifikasi)
                <div><dt>Keputusan terakhir</dt><dd>{{ $waktu($umkm->tanggal_verifikasi) }}, oleh {{ $umkm->diverifikasi_oleh ?? 'petugas' }}</dd></div>
            @endif
        </dl>
    </section>

    <form action="{{ route('pemerintah.umkm.update', $umkm->id_UMKM) }}" method="POST" class="kartu keputusan">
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
                          aria-describedby="catatan-bantuan @error('catatan_verifikasi') catatan-salah @enderror" @error('catatan_verifikasi') aria-invalid="true" @enderror>{{ old('catatan_verifikasi', $umkm->catatan_verifikasi) }}</textarea>
                @error('catatan_verifikasi')
                    <p class="salah" id="catatan-salah">{{ $message }}</p>
                @enderror
                <p class="bantuan" id="catatan-bantuan">Pemilik UMKM akan membacanya. Contoh: alamat tidak sesuai NIB.</p>
            </div>
        </div>

        <button type="submit" class="btn-dashboard">Simpan keputusan</button>
    </form>
</div>

@endsection
