{{-- Dipakai untuk tambah dan ubah. Halaman ubah (edit.blade.php) mengirim $regulasi. --}}
@extends('layouts.pemerintah')

@php
    $regulasi = $regulasi ?? null;
    $jenisDipilih = old('jenis_regulasi', $regulasi?->jenis_regulasi);
    $jenisTersedia = ['Hukum & Perizinan', 'Perjanjian Investasi', 'Kepatuhan UMKM', 'Teknologi & Digitalisasi', 'Lainnya'];

    if ($jenisDipilih && ! in_array($jenisDipilih, $jenisTersedia, true)) {
        $jenisTersedia[] = $jenisDipilih;
    }

    $tanggalIsi = $regulasi ? ($regulasi->tanggal_berlaku ? \Carbon\Carbon::parse($regulasi->tanggal_berlaku)->format('Y-m-d') : '') : date('Y-m-d');
    $kembali = $regulasi ? route('pemerintah.regulasi.show', $regulasi->id_regulasi) : route('pemerintah.regulasi.index');
@endphp

@section('title', $regulasi ? 'Ubah Regulasi' : 'Tambah Regulasi')

@push('styles')
<style>
    .form-regulasi {
        max-width: 860px;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ $kembali }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $regulasi ? 'Detail regulasi' : 'Regulasi Usaha' }}</a>
    <h1>{{ $regulasi ? 'Ubah Regulasi' : 'Tambah Regulasi' }}</h1>
    <p>UMKM dan investor bisa membacanya setelah disimpan.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<form action="{{ $regulasi ? route('pemerintah.regulasi.update', $regulasi->id_regulasi) : route('pemerintah.regulasi.store') }}" method="POST" class="kartu form-regulasi">
    @csrf
    @if ($regulasi)
        @method('PUT')
    @endif

    <div class="isian" style="margin-top: 0">
        <div class="penuh">
            <label for="judul" class="form-label">Judul regulasi</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $regulasi?->judul) }}" maxlength="255" required class="form-control @error('judul') is-invalid @enderror" @error('judul') aria-invalid="true" aria-describedby="judul-salah" @enderror>
            @error('judul')
                <p class="salah" id="judul-salah">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="jenis_regulasi" class="form-label">Jenis regulasi</label>
            <select id="jenis_regulasi" name="jenis_regulasi" required class="form-select @error('jenis_regulasi') is-invalid @enderror" @error('jenis_regulasi') aria-invalid="true" aria-describedby="jenis-salah" @enderror>
                <option value="">Pilih jenis</option>
                @foreach ($jenisTersedia as $jenis)
                    <option value="{{ $jenis }}" @selected($jenisDipilih === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
            @error('jenis_regulasi')
                <p class="salah" id="jenis-salah">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="tanggal_berlaku" class="form-label">Mulai berlaku</label>
            <input type="date" id="tanggal_berlaku" name="tanggal_berlaku" value="{{ old('tanggal_berlaku', $tanggalIsi) }}" required class="form-control @error('tanggal_berlaku') is-invalid @enderror" @error('tanggal_berlaku') aria-invalid="true" aria-describedby="tanggal-salah" @enderror>
            @error('tanggal_berlaku')
                <p class="salah" id="tanggal-salah">{{ $message }}</p>
            @enderror
        </div>
        <div class="penuh">
            <label for="deskripsi" class="form-label">Isi aturan</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="255" required class="form-control @error('deskripsi') is-invalid @enderror"
                      aria-describedby="deskripsi-bantuan @error('deskripsi') deskripsi-salah @enderror" @error('deskripsi') aria-invalid="true" @enderror>{{ old('deskripsi', $regulasi?->deskripsi) }}</textarea>
            <p class="bantuan" id="deskripsi-bantuan">Maksimal 255 karakter.</p>
            @error('deskripsi')
                <p class="salah" id="deskripsi-salah">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="baris-tombol">
        <a href="{{ $kembali }}" class="btn-dashboard btn-dashboard-outline">Batal</a>
        <button type="submit" class="btn-dashboard">{{ $regulasi ? 'Simpan perubahan' : 'Simpan regulasi' }}</button>
    </div>
</form>

@endsection
