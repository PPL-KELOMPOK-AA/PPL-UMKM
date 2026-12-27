@extends('layouts.investor')

@section('title', 'Ajukan Penawaran')

@php $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.'); @endphp

@section('content')

<div class="page-heading">
    <a href="{{ route('investor.proposal.show', $proposal->id_proposal) }}" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Detail proposal</a>
    <h1>Ajukan Penawaran</h1>
    <p>Untuk {{ $proposal->judul }}. UMKM memilih satu dari semua penawaran yang masuk.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Belum terkirim. Periksa kolom yang ditandai merah.</div>
@endif

<div class="dua-kolom">
    <form method="POST" action="{{ route('investor.penawaran.store', $proposal->id_proposal) }}" class="kartu">
        @csrf
        <h2>Penawaranmu</h2>

        <div class="isian">
            <div class="penuh">
                <label for="jumlah_dana" class="form-label">Jumlah Dana (Rp)</label>
                <input type="number" id="jumlah_dana" name="jumlah_dana" min="1" max="{{ (int) $danaInvestor }}" inputmode="numeric" class="form-control @error('jumlah_dana') is-invalid @enderror"
                       value="{{ old('jumlah_dana', (int) $proposal->dana_dibutuhkan) }}" required aria-describedby="jumlah_dana-bantuan @error('jumlah_dana') jumlah_dana-salah @enderror" @error('jumlah_dana') aria-invalid="true" @enderror>
                <p class="bantuan" id="jumlah_dana-bantuan"><span id="danaTerbaca">{{ $rupiah(old('jumlah_dana', $proposal->dana_dibutuhkan)) }}</span>. Dana tersediamu {{ $rupiah($danaInvestor) }}.</p>
                @error('jumlah_dana')
                    <p class="salah" id="jumlah_dana-salah">{{ $message }}</p>
                @enderror
            </div>
            <div class="penuh">
                <label for="persyaratan" class="form-label">Persyaratan</label>
                <textarea id="persyaratan" name="persyaratan" rows="4" maxlength="255" class="form-control @error('persyaratan') is-invalid @enderror" required
                          aria-describedby="persyaratan-bantuan @error('persyaratan') persyaratan-salah @enderror" @error('persyaratan') aria-invalid="true" @enderror>{{ old('persyaratan') }}</textarea>
                <p class="bantuan" id="persyaratan-bantuan">Contoh: bagi hasil 10%, laporan keuangan tiap bulan. Maksimal 255 karakter.</p>
                @error('persyaratan')
                    <p class="salah" id="persyaratan-salah">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <p class="kotak-catatan">Satu proposal hanya bisa kamu tawar sekali, dan isinya tidak bisa diubah setelah dikirim.</p>

        <div class="baris-tombol">
            <a href="{{ route('investor.proposal.show', $proposal->id_proposal) }}" class="btn-dashboard btn-dashboard-outline">Batal</a>
            <button type="submit" class="btn-dashboard">Kirim penawaran</button>
        </div>
    </form>

    <section class="kartu">
        <h2>Yang dibutuhkan UMKM</h2>
        <dl class="data-baris sempit">
            <div><dt>Dana dibutuhkan</dt><dd>{{ $rupiah($proposal->dana_dibutuhkan) }}</dd></div>
            <div><dt>Nama usaha</dt><dd>{{ $proposal->nama_usaha }}</dd></div>
            <div><dt>Bidang usaha</dt><dd>{{ $proposal->bidang_usaha }}</dd></div>
        </dl>
    </section>
</div>

@endsection

@push('scripts')
<script>
    // Menampilkan angka yang diketik dalam bentuk rupiah supaya jumlah nolnya gampang dicek
    document.getElementById('jumlah_dana').addEventListener('input', function () {
        document.getElementById('danaTerbaca').textContent = 'Rp' + Number(this.value || 0).toLocaleString('id-ID');
    });
</script>
@endpush
