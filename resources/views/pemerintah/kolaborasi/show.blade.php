@extends('layouts.pemerintah')

@section('title', 'Tinjau Kolaborasi')

@php
    use App\Models\PenawaranPendanaan;

    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $proposal = $penawaran->proposal;
    $umkm = $proposal?->umkm;
    $investor = $penawaran->investor;
    $penawar = collect($proposal?->penawaran)->sortBy(fn ($tawaran) => $tawaran->status === PenawaranPendanaan::STATUS_TIDAK_DIPILIH);

    // Pemerintah baru memutuskan setelah UMKM memilih penawaran ini
    $belumGiliran = in_array($penawaran->status, [PenawaranPendanaan::STATUS_MENUNGGU, PenawaranPendanaan::STATUS_TIDAK_DIPILIH], true);
    $keputusan = [
        PenawaranPendanaan::STATUS_DISETUJUI => ['Setujui', 'Proyek mulai berjalan.'],
        PenawaranPendanaan::STATUS_REVISI => ['Minta revisi', 'UMKM diminta memperbaiki dulu.'],
        PenawaranPendanaan::STATUS_DITOLAK => ['Tolak', 'Kolaborasi tidak dilanjutkan.'],
    ];
    $diputus = isset($keputusan[$penawaran->status]);
    $sudahDirevisi = $penawaran->status === PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH && $penawaran->catatan_pemerintah;
    $dicentang = array_map('intval', old('regulasi_terpenuhi', $penawaran->regulasi_terpenuhi ?? []));
@endphp

@push('styles')
<style>
    .cek-regulasi {
        display: grid;
        gap: 10px;
        margin-top: 16px;
    }

    .cek-regulasi label {
        display: flex;
        gap: 14px;
        padding: 14px 16px;
        border: 1px solid var(--kontrol);
        border-radius: 16px;
        color: var(--text-muted);
        font-size: 14px;
        line-height: 1.5;
        cursor: pointer;
    }

    .cek-regulasi label:hover {
        background: var(--lembut);
    }

    .cek-regulasi label:has(input:checked) {
        border-color: var(--aksen);
        background: var(--blue-soft);
    }

    .cek-regulasi strong {
        display: block;
        color: var(--navy);
        font-size: 15px;
        font-weight: 600;
    }

    .cek-regulasi .form-check-input {
        width: 1.4em;
        height: 1.4em;
        flex-shrink: 0;
        margin: 0;
    }

    .penawar {
        margin: 8px 0 -18px;
    }

    @media (min-width: 768px) {
        .penawar li {
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 0.8fr);
        }
    }

    .tinjauan {
        margin-bottom: 24px;
    }

    @media (min-width: 1200px) {
        .tinjauan .keputusan {
            position: sticky;
            top: 24px;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <a href="{{ route('pemerintah.kolaborasi.index') }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kolaborasi</a>
    <h1>{{ $proposal->judul ?? 'Proposal tidak tersedia' }}</h1>
    <p><span class="status-badge {{ $penawaran->status_badge }}">{{ $penawaran->status_label }}</span></p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Keputusan belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<form action="{{ route('pemerintah.kolaborasi.tinjau', $penawaran->id_penawaran) }}" method="POST" class="dua-kolom tinjauan">
    @csrf
    @method('PUT')

    <div class="tumpuk">
        <section class="kartu">
            <h2>Penawaran</h2>
            <dl class="data-baris">
                <div><dt>Dana ditawarkan</dt><dd>{{ $rupiah($penawaran->jumlah_dana) }}</dd></div>
                <div><dt>Dana dibutuhkan UMKM</dt><dd>{{ $rupiah($proposal->dana_dibutuhkan ?? 0) }}</dd></div>
                <div><dt>Persyaratan investor</dt><dd>{{ $penawaran->persyaratan }}</dd></div>
                <div><dt>Investor</dt><dd>{{ $investor->nama_investor ?? 'Tidak tersedia' }}{{ $investor?->jenis_investor ? ', ' . $investor->jenis_investor : '' }}</dd></div>
                <div><dt>UMKM</dt><dd>{{ $umkm->nama_usaha ?? 'Tidak tersedia' }}{{ $umkm?->bidang_usaha ? ', bidang ' . $umkm->bidang_usaha : '' }}</dd></div>
                <div><dt>NIB UMKM</dt><dd>{{ $umkm->NIB ?? 'Belum diisi' }}</dd></div>
            </dl>
        </section>

        <section class="kartu">
            <h2>Isi proposal</h2>
            <div class="isi-regulasi">{{ $proposal->deskripsi_inovasi ?? 'Tidak tersedia' }}</div>
            @if ($proposal?->file_proposal)
                <a href="{{ str_starts_with($proposal->file_proposal, 'https://') ? $proposal->file_proposal : asset('storage/' . $proposal->file_proposal) }}" target="_blank" rel="noopener noreferrer" class="btn-dashboard btn-dashboard-outline mt-3">Buka dokumen proposal</a>
            @endif
        </section>

        @if ($penawar->count() > 1)
            <section class="kartu">
                <h2>Investor yang menawar</h2>
                <p>{{ $penawar->count() }} investor menawar proposal ini. UMKM memilih satu.</p>
                <ul class="daftar-tinjau penawar">
                    @foreach ($penawar as $tawaran)
                        @php
                            [$hasil, $warna] = match ($tawaran->status) {
                                PenawaranPendanaan::STATUS_TIDAK_DIPILIH => ['Tidak dipilih', 'muted'],
                                PenawaranPendanaan::STATUS_MENUNGGU => ['Menunggu UMKM', 'muted'],
                                default => ['Dipilih UMKM', 'info'],
                            };
                        @endphp
                        <li>
                            <span class="judul">{{ $tawaran->investor->nama_investor ?? 'Tidak tersedia' }} <small>{{ $tawaran->investor?->jenis_investor }}</small></span>
                            <span class="angka"><small>Dana ditawarkan</small> {{ $rupiah($tawaran->jumlah_dana) }}</span>
                            <span><span class="status-badge {{ $warna }}">{{ $hasil }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @unless ($belumGiliran)
            <fieldset class="kartu" aria-describedby="ket-regulasi">
                <legend class="visually-hidden">Regulasi yang dipenuhi</legend>
                <h2>Cek regulasi</h2>
                <p id="ket-regulasi">Centang aturan yang sudah dipenuhi kolaborasi ini.</p>
                @if ($regulasis->isEmpty())
                    <p class="daftar-kosong">Belum ada regulasi. <a href="{{ route('pemerintah.regulasi.create') }}">Tambah regulasi</a></p>
                @else
                    <div class="cek-regulasi">
                        @foreach ($regulasis as $reg)
                            <label>
                                <input type="checkbox" name="regulasi_terpenuhi[]" value="{{ $reg->id_regulasi }}" class="form-check-input" @checked(in_array((int) $reg->id_regulasi, $dicentang, true))>
                                <span><strong>{{ $reg->judul }}</strong> {{ $reg->deskripsi }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </fieldset>
        @endunless
    </div>

    @if ($belumGiliran)
        <section class="kartu">
            <h2>Keputusan</h2>
            <p class="kotak-catatan">{{ $penawaran->status === PenawaranPendanaan::STATUS_MENUNGGU ? 'UMKM belum memilih penawaran ini, jadi belum ada yang perlu kamu putuskan.' : 'UMKM memilih investor lain, jadi penawaran ini tidak perlu ditinjau.' }}</p>
        </section>
    @else
        <section class="kartu keputusan">
            <h2>{{ $diputus ? 'Ubah keputusan' : ($sudahDirevisi ? 'Tinjau ulang' : 'Keputusanmu') }}</h2>
            @if ($penawaran->ditinjau_pada)
                <p>Terakhir ditinjau {{ $penawaran->ditinjau_oleh ?? 'petugas' }}, {{ $penawaran->ditinjau_pada->locale('id')->translatedFormat('j M Y, H.i') }}.</p>
            @endif

            @if ($sudahDirevisi)
                <p class="kotak-catatan"><strong>UMKM sudah mengirim perbaikan.</strong> Catatan revisi sebelumnya: {{ $penawaran->catatan_pemerintah }}</p>
            @endif

            <div class="isian">
                <fieldset>
                    <legend class="visually-hidden">Hasil tinjauan</legend>
                    <div class="pilihan-status">
                        @foreach ($keputusan as $nilai => [$nama, $akibat])
                            <label>
                                <input type="radio" name="status" value="{{ $nilai }}" class="form-check-input" data-keputusan required @checked(old('status', $penawaran->status) === $nilai)>
                                <span><strong>{{ $nama }}</strong> {{ $akibat }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="salah">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div data-wajib-saat="{{ PenawaranPendanaan::STATUS_REVISI }},{{ PenawaranPendanaan::STATUS_DITOLAK }}">
                    <label for="catatan_pemerintah" class="form-label">Catatan</label>
                    <textarea id="catatan_pemerintah" name="catatan_pemerintah" rows="3" maxlength="1000" class="form-control @error('catatan_pemerintah') is-invalid @enderror"
                              aria-describedby="catatan-bantuan @error('catatan_pemerintah') catatan-salah @enderror" @error('catatan_pemerintah') aria-invalid="true" @enderror>{{ old('catatan_pemerintah', $sudahDirevisi ? '' : $penawaran->catatan_pemerintah) }}</textarea>
                    @error('catatan_pemerintah')
                        <p class="salah" id="catatan-salah">{{ $message }}</p>
                    @enderror
                    <p class="bantuan" id="catatan-bantuan">Wajib diisi kalau minta revisi atau menolak.</p>
                </div>
            </div>

            <button type="submit" class="btn-dashboard">Simpan keputusan</button>
        </section>
    @endif
</form>

@include('pemerintah.riwayat._timeline', ['riwayat' => $riwayat])

@endsection
