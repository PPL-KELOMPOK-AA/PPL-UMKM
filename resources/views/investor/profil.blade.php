@extends('layouts.investor')

@section('title', 'Profil Investor')

@php
    $status = $investor->status_verifikasi ?? 'Menunggu Verifikasi';

    [$jenisStatus, $arti] = match ($status) {
        'Terverifikasi' => ['', 'Kalau data di atas diubah, statusnya kembali ke Menunggu Verifikasi.'],
        'Ditolak' => ['rejected', 'Status dikelola oleh pemerintah.'],
        default => ['pending', 'Pemerintah sedang memeriksa data profilmu.'],
    };
    $catatanVerifikasi = $investor->catatan_verifikasi ?? null;
@endphp

@push('styles')
<style>
    .isian > .judul-password,
    .isian > .pemisah {
        margin: 4px 0 0;
        padding-top: 24px;
        border-top: 1px solid var(--border);
    }

    .isian > .judul-password {
        color: var(--navy);
        font-size: 16px;
        font-weight: 700;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Profil Investor</h1>
    <p>Kelola data investasi dan akunmu.</p>
</div>

@foreach (['error' => 'danger', 'success_profil' => 'success', 'success_akun' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<div class="tumpuk">
    <section class="kartu">
        <h2>Data Investasi</h2>
        <p>Pemerintah mengecek data ini saat verifikasi.</p>

        @if ($status === 'Ditolak')
            <p class="kotak-catatan">
                <strong>Verifikasi ditolak.</strong>
                Alasan: {{ $catatanVerifikasi ?: 'tidak ada catatan.' }}
                Perbaiki lalu simpan, profilmu otomatis diajukan ulang.
            </p>
        @endif

        <form action="{{ route('investor.profil.update') }}" method="POST">
            @csrf

            <div class="isian">
                <div class="penuh">
                    <label for="nama_investor" class="form-label">Nama Investor</label>
                    <input type="text" id="nama_investor" name="nama_investor" class="form-control @error('nama_investor') is-invalid @enderror" value="{{ old('nama_investor', $investor->nama_investor) }}" maxlength="255" required @error('nama_investor') aria-invalid="true" aria-describedby="nama_investor-salah" @enderror>
                    @error('nama_investor')
                        <p class="salah" id="nama_investor-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="jenis_investor" class="form-label">Jenis Investor</label>
                    <select id="jenis_investor" name="jenis_investor" class="form-select @error('jenis_investor') is-invalid @enderror" required @error('jenis_investor') aria-invalid="true" aria-describedby="jenis_investor-salah" @enderror>
                        <option value="">Pilih jenis investor</option>
                        @foreach (['Individu', 'Perusahaan', 'Lembaga'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_investor', $investor->jenis_investor) === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                    @error('jenis_investor')
                        <p class="salah" id="jenis_investor-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="dana_tersedia" class="form-label">Dana Tersedia (Rp)</label>
                    <input type="number" id="dana_tersedia" name="dana_tersedia" class="form-control @error('dana_tersedia') is-invalid @enderror" value="{{ old('dana_tersedia', $investor->dana_tersedia) }}" min="0" step="1" inputmode="numeric" required aria-describedby="dana_tersedia-bantuan @error('dana_tersedia') dana_tersedia-salah @enderror" @error('dana_tersedia') aria-invalid="true" @enderror>
                    <p class="bantuan" id="dana_tersedia-bantuan"><span id="danaTerbaca">Rp{{ number_format((float) old('dana_tersedia', $investor->dana_tersedia), 0, ',', '.') }}</span>. Dana ini berkurang otomatis setelah UMKM memilih penawaranmu, tanpa verifikasi ulang. Kalau pemerintah menolak, dananya kembali.</p>
                    @error('dana_tersedia')
                        <p class="salah" id="dana_tersedia-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <p class="form-label">Status Verifikasi</p>
                    <span class="status-badge {{ $jenisStatus }}">{{ $status }}</span>
                    <p class="bantuan">{{ $arti }}</p>
                </div>
            </div>

            <div class="baris-tombol">
                <a href="{{ route('investor.dashboard') }}" class="btn-dashboard btn-dashboard-outline">Kembali</a>
                <button type="submit" class="btn-dashboard">Simpan Perubahan</button>
            </div>
        </form>
    </section>

    <section class="kartu">
        <h2>Keamanan Akun</h2>
        <p>Ganti username atau password. Dua-duanya butuh password lama.</p>

        <form action="{{ route('investor.akun.update') }}" method="POST">
            @csrf

            <div class="isian">
                <div class="penuh">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $investor->username) }}" maxlength="255" autocomplete="username" autocapitalize="none" required @error('username') aria-invalid="true" aria-describedby="username-salah" @enderror>
                    @error('username')
                        <p class="salah" id="username-salah">{{ $message }}</p>
                    @enderror
                </div>
                <h3 class="penuh judul-password">Ganti Password</h3>
                <div class="penuh">
                    <label for="password_baru" class="form-label">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" class="form-control @error('password_baru') is-invalid @enderror" minlength="8" autocomplete="new-password" @error('password_baru') aria-invalid="true" aria-describedby="password_baru-salah" @else aria-describedby="password_baru-bantuan" @enderror>
                    <p class="bantuan" id="password_baru-bantuan">Minimal 8 karakter. Kosongkan kalau tidak mau ganti password.</p>
                    @error('password_baru')
                        <p class="salah" id="password_baru-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="password_baru_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" class="form-control @error('password_baru_confirmation') is-invalid @enderror" minlength="8" autocomplete="new-password" @error('password_baru_confirmation') aria-invalid="true" aria-describedby="password_baru_confirmation-salah" @enderror>
                    @error('password_baru_confirmation')
                        <p class="salah" id="password_baru_confirmation-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh pemisah">
                    <label for="password_lama" class="form-label">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" autocomplete="current-password" required @error('password_lama') aria-invalid="true" aria-describedby="password_lama-salah" @else aria-describedby="password_lama-bantuan" @enderror>
                    <p class="bantuan" id="password_lama-bantuan">Wajib diisi untuk menyimpan perubahan di bagian ini.</p>
                    @error('password_lama')
                        <p class="salah" id="password_lama-salah">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="baris-tombol">
                <button type="submit" class="btn-dashboard">Simpan Akun</button>
            </div>
        </form>
    </section>
</div>

@endsection

@push('scripts')
<script>
    // Menampilkan angka yang diketik dalam bentuk rupiah supaya jumlah nolnya gampang dicek
    document.getElementById('dana_tersedia').addEventListener('input', function () {
        document.getElementById('danaTerbaca').textContent = 'Rp' + Number(this.value || 0).toLocaleString('id-ID');
    });
</script>
@endpush
